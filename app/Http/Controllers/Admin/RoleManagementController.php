<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\SyncRolePermissionsRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Services\Security\RbacService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class RoleManagementController extends Controller implements HasMiddleware
{
    public function __construct(private readonly RbacService $rbacService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('role:superAdmin'),
            new Middleware('permission:roles.view', only: ['index', 'show']),
            new Middleware('permission:roles.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
            new Middleware('permission:permissions.manage', only: ['updatePermissions']),
        ];
    }


    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,15,25,50'],
        ]);

        $search = isset($validated['search']) ? trim((string) $validated['search']) : null;
        $perPage = (int) ($validated['per_page'] ?? 15);

        $query = Role::query()
            ->withCount(['permissions', 'users'])
            ->orderBy('name');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query
            ->paginate($perPage)
            ->withQueryString()
            ->through(function (Role $role): array {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'permissions_count' => (int) $role->permissions_count,
                    'users_count' => (int) $role->users_count,
                    'is_protected' => $this->rbacService->isProtectedRole($role->name),
                    'is_sensitive' => $this->rbacService->isSensitiveRole($role->name),
                ];
            });

        return Inertia::render('Admin/Roles/Index', [
            'roles' => $roles,
            'filters' => [
                'search' => $search ?? '',
                'per_page' => $perPage,
            ],
            'meta' => [
                'protected_roles' => $this->rbacService->protectedRoles(),
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('manage-role-permissions');

        $permissions = Permission::query()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Roles/Create', [
            'permissions' => [
                'all' => $permissions->pluck('name')->values()->all(),
                'grouped' => $this->rbacService->groupPermissions($permissions),
            ],
            'meta' => [
                'protected_roles' => $this->rbacService->protectedRoles(),
            ],
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Gate::authorize('manage-role-permissions');

        $validated = $request->validated();
        $permissionNames = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        $role = DB::transaction(function () use ($validated, $permissionNames): Role {
            $createdRole = Role::query()->create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);

            $createdRole->syncPermissions($permissionNames);

            return $createdRole;
        });

        $this->rbacService->clearCapabilitiesForRole($role);

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('success', 'Role created successfully.');
    }

    public function show(Role $role): Response
    {
        $role->loadMissing(['permissions:id,name']);
        $permissions = Permission::query()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Roles/Show', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'is_protected' => $this->rbacService->isProtectedRole($role->name),
                'is_sensitive' => $this->rbacService->isSensitiveRole($role->name),
                'permissions' => $role->permissions->pluck('name')->values()->all(),
            ],
            'permissions' => [
                'grouped' => $this->rbacService->groupPermissions($permissions),
            ],
        ]);
    }

    public function edit(Role $role): Response
    {
        Gate::authorize('manage-role-permissions');

        $role->loadMissing(['permissions:id,name']);
        $permissions = Permission::query()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Roles/Edit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'is_protected' => $this->rbacService->isProtectedRole($role->name),
                'is_sensitive' => $this->rbacService->isSensitiveRole($role->name),
                'permissions' => $role->permissions->pluck('name')->values()->all(),
            ],
            'permissions' => [
                'all' => $permissions->pluck('name')->values()->all(),
                'grouped' => $this->rbacService->groupPermissions($permissions),
            ],
            'meta' => [
                'protected_roles' => $this->rbacService->protectedRoles(),
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
            ],
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('manage-role-permissions');

        $validated = $request->validated();
        $this->rbacService->assertRoleCanBeRenamed($role, $validated['name']);

        DB::transaction(function () use ($role, $validated): void {
            $role->update(['name' => $validated['name']]);
        });

        $this->rbacService->clearCapabilitiesForRole($role);

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('success', 'Role updated successfully.');
    }

    public function updatePermissions(SyncRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('manage-role-permissions');

        $permissionNames = $request->validated('permissions', []);

        DB::transaction(function () use ($role, $permissionNames): void {
            $role->syncPermissions($permissionNames);
        });

        $this->rbacService->clearCapabilitiesForRole($role);

        return redirect()
            ->back()
            ->with('success', 'Role permissions updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('manage-role-permissions');

        $this->rbacService->assertRoleCanBeDeleted($role);

        DB::transaction(function () use ($role): void {
            $role->delete();
        });

        $this->rbacService->clearCapabilitiesForRole($role);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}

