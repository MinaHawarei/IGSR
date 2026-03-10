<?php

namespace App\Services\Security;

use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacService
{
    /**
     * @return array<int, string>
     */
    public function protectedRoles(): array
    {
        return array_values(config('rbac.protected_roles', []));
    }

    /**
     * @return array<int, string>
     */
    public function sensitiveRoles(): array
    {
        return array_values(config('rbac.sensitive_roles', []));
    }

    public function isProtectedRole(string $roleName): bool
    {
        return in_array($roleName, $this->protectedRoles(), true);
    }

    public function isSensitiveRole(string $roleName): bool
    {
        return in_array($roleName, $this->sensitiveRoles(), true);
    }

    /**
     * @return array<int, string>
     */
    public function nonSuperAdminAssignableRoles(): array
    {
        return array_values(config('rbac.non_super_admin_assignable_roles', []));
    }

    public function isRoleAssignableByNonSuperAdmin(string $roleName): bool
    {
        return in_array($roleName, $this->nonSuperAdminAssignableRoles(), true);
    }

    /**
     * @param array<int, string> $roleNames
     */
    public function assertCanAssignRoles(User $actor, array $roleNames): void
    {
        if ($actor->hasRole('superAdmin')) {
            return;
        }

        $forbiddenRoles = collect($roleNames)
            ->filter(function (string $roleName): bool {
                return $this->isSensitiveRole($roleName)
                    || !$this->isRoleAssignableByNonSuperAdmin($roleName);
            })
            ->values()
            ->all();

        if ($forbiddenRoles !== []) {
            throw new AuthorizationException('You are not allowed to assign one or more selected roles.');
        }
    }

    /**
     * @param array<int, string> $newRoleNames
     */
    public function assertCanModifyRoleAssignment(User $actor, User $target, array $newRoleNames): void
    {
        if ($actor->hasRole('superAdmin')) {
            return;
        }

        if ($target->hasAnyRole($this->sensitiveRoles())) {
            throw new AuthorizationException('Only super administrators can modify sensitive role assignments.');
        }

        $this->assertCanAssignRoles($actor, $newRoleNames);
    }

    public function assertCanDeleteUser(User $actor, User $target): void
    {
        if ($actor->id === $target->id) {
            throw ValidationException::withMessages([
                'user' => 'You cannot delete your own account from user management.',
            ]);
        }

        if ($actor->hasRole('superAdmin')) {
            return;
        }

        if ($target->hasAnyRole($this->sensitiveRoles())) {
            throw new AuthorizationException('Only super administrators can delete users with sensitive roles.');
        }
    }

    public function assertRoleCanBeRenamed(Role $role, string $newName): void
    {
        if ($this->isProtectedRole($role->name) && $role->name !== $newName) {
            throw ValidationException::withMessages([
                'name' => 'This system role name is protected and cannot be renamed.',
            ]);
        }
    }

    public function assertRoleCanBeDeleted(Role $role): void
    {
        if ($this->isProtectedRole($role->name)) {
            throw ValidationException::withMessages([
                'role' => 'This system role is protected and cannot be deleted.',
            ]);
        }

        if ($role->users()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'This role is assigned to users and cannot be deleted.',
            ]);
        }
    }

    public function clearCapabilitiesForUser(User $user): void
    {
        AppServiceProvider::clearCapabilitiesCacheFor($user->id);
    }

    public function clearCapabilitiesForRole(Role $role): void
    {
        User::query()
            ->whereHas('roles', function ($query) use ($role): void {
                $query->where('name', $role->name);
            })
            ->select('id')
            ->orderBy('id')
            ->chunkById(200, function (Collection $users): void {
                foreach ($users as $user) {
                    AppServiceProvider::clearCapabilitiesCacheFor((int) $user->id);
                }
            });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @param Collection<int, Permission>|Collection<int, string>|array<int, string> $permissions
     * @return array<int, array{module: string, permissions: array<int, string>}>
     */
    public function groupPermissions(Collection|array $permissions): array
    {
        $groupOrder = [
            'departments',
            'programs',
            'courses',
            'semesters',
            'course_offerings',
            'enrollment',
            'assignments',
            'exams',
            'grading',
            'lessons',
            'live_classes',
            'dashboard',
            'users',
            'roles',
            'permissions',
        ];

        $collection = $permissions instanceof Collection ? $permissions : collect($permissions);

        $grouped = $collection
            ->map(function (Permission|string $permission): string {
                return $permission instanceof Permission ? $permission->name : $permission;
            })
            ->groupBy(function (string $permissionName): string {
                return str_contains($permissionName, '.')
                    ? (string) str($permissionName)->before('.')
                    : 'misc';
            })
            ->map(function (Collection $names): array {
                return $names->unique()->sort()->values()->all();
            });

        $sorted = collect($groupOrder)
            ->filter(fn (string $module): bool => $grouped->has($module))
            ->map(fn (string $module): array => [
                'module' => $module,
                'permissions' => $grouped->get($module, []),
            ]);

        $remaining = $grouped
            ->except($groupOrder)
            ->sortKeys()
            ->map(fn (array $names, string $module): array => [
                'module' => $module,
                'permissions' => $names,
            ])
            ->values();

        return $sorted->concat($remaining)->values()->all();
    }
}
