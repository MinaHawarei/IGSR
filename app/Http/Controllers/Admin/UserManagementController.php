<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\SyncUserRolesRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Department;
use App\Models\Program;
use App\Models\User;
use App\Services\Security\RbacService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;




class UserManagementController extends Controller implements HasMiddleware
{
    public function __construct(private readonly RbacService $rbacService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:users.view', only: ['index', 'show']),
            new Middleware('permission:users.create', only: ['create', 'store']),
            new Middleware('permission:users.update', only: ['edit', 'update', 'updateRoles']),
            new Middleware('permission:users.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'status' => ['nullable', 'string', 'max:50'],
            'sort' => ['nullable', 'in:newest,oldest,name'],
            'per_page' => ['nullable', 'integer', 'in:10,15,25,50'],
        ]);

        $search = isset($validated['search']) ? trim((string) $validated['search']) : null;
        $role = $validated['role'] ?? null;
        $category = $validated['category'] ?? null;
        $departmentId = $validated['department_id'] ?? null;
        $programId = $validated['program_id'] ?? null;
        $status = isset($validated['status']) ? trim((string) $validated['status']) : null;
        $sort = $validated['sort'] ?? 'newest';
        $perPage = (int) ($validated['per_page'] ?? 15);

        $query = User::query()
            ->with(['roles:id,name', 'department:id,name', 'program:id,name'])
            ->searchTerm($search)
            ->filterRole($role)
            ->filterCategory($category)
            ->filterDepartment($departmentId)
            ->filterProgram($programId)
            ->filterStatus($status)
            ->sortByOption($sort);

        $users = $query
            ->paginate($perPage)
            ->withQueryString()
            ->through(function (User $user): array {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'user_name' => $user->user_name,
                    'email' => $user->email,
                    'acadimic_email' => $user->acadimic_email,
                    'status' => $user->status,
                    'department' => $user->department?->name,
                    'program' => $user->program?->name,
                    'roles' => $user->roles->pluck('name')->values()->all(),
                    'created_at' => optional($user->created_at)->format('Y-m-d H:i'),
                ];
            });

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $search ?? '',
                'role' => $role ?? '',
                'category' => $category ?? '',
                'department_id' => $departmentId,
                'program_id' => $programId,
                'status' => $status ?? '',
                'sort' => $sort,
                'per_page' => $perPage,
            ],
            'lookups' => [
                'roles' => $this->roleOptions($request->user()),
                'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
                'programs' => Program::query()->orderBy('name')->get(['id', 'name', 'department_id']),
                'statuses' => User::query()
                    ->whereNotNull('status')
                    ->select('status')
                    ->distinct()
                    ->orderBy('status')
                    ->pluck('status')
                    ->values()
                    ->all(),
            ],
            'meta' => [
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Users/Create', [
            'lookups' => [
                'roles' => $this->roleOptions($request->user()),
                'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
                'programs' => Program::query()->orderBy('name')->get(['id', 'name', 'department_id']),
                'statuses' => User::query()
                    ->whereNotNull('status')
                    ->select('status')
                    ->distinct()
                    ->orderBy('status')
                    ->pluck('status')
                    ->values()
                    ->all(),
            ],
            'meta' => [
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
                'default_status' => 'pending',
            ],
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $roleNames = array_values($validated['roles'] ?? []);
        unset($validated['roles']);

        $this->rbacService->assertCanAssignRoles($request->user(), $roleNames);

        $validated['status'] = $validated['status'] ?? 'pending';
        $validated['password'] = Hash::make((string) $validated['password']);

        $user = DB::transaction(function () use ($validated, $roleNames): User {
            $newUser = User::query()->create($validated);

            if ($roleNames !== []) {
                $newUser->syncRoles($roleNames);
            }

            return $newUser;
        });

        $this->rbacService->clearCapabilitiesForUser($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user): Response
    {
        $user->loadMissing(['roles:id,name', 'department:id,name', 'program:id,name']);

        return Inertia::render('Admin/Users/Show', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'user_name' => $user->user_name,
                'email' => $user->email,
                'acadimic_email' => $user->acadimic_email,
                'status' => $user->status,
                'national_id' => $user->national_id,
                'phone_number' => $user->phone_number,
                'department' => $user->department?->name,
                'department_id' => $user->department_id,
                'program' => $user->program?->name,
                'program_id' => $user->program_id,
                'roles' => $user->roles->pluck('name')->values()->all(),
                'created_at' => optional($user->created_at)->format('Y-m-d H:i'),
                'updated_at' => optional($user->updated_at)->format('Y-m-d H:i'),
            ],
            'meta' => [
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
            ],
        ]);
    }

    public function edit(Request $request, User $user): Response
    {
        $user->loadMissing(['roles:id,name']);

        return Inertia::render('Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'user_name' => $user->user_name,
                'email' => $user->email,
                'acadimic_email' => $user->acadimic_email,
                'status' => $user->status,
                'program_id' => $user->program_id,
                'department_id' => $user->department_id,
                'national_id' => $user->national_id,
                'phone_number' => $user->phone_number,
                'roles' => $user->roles->pluck('name')->values()->all(),
            ],
            'lookups' => [
                'roles' => $this->roleOptions($request->user()),
                'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
                'programs' => Program::query()->orderBy('name')->get(['id', 'name', 'department_id']),
                'statuses' => User::query()
                    ->whereNotNull('status')
                    ->select('status')
                    ->distinct()
                    ->orderBy('status')
                    ->pluck('status')
                    ->values()
                    ->all(),
            ],
            'meta' => [
                'sensitive_roles' => $this->rbacService->sensitiveRoles(),
            ],
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make((string) $validated['password']);
        }

        if (!array_key_exists('status', $validated) || $validated['status'] === null) {
            $validated['status'] = 'pending';
        }

        DB::transaction(function () use ($user, $validated): void {
            $user->update($validated);
        });

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    public function updateRoles(SyncUserRolesRequest $request, User $user): RedirectResponse
    {
        $roleNames = $request->validated('roles', []);

        $this->rbacService->assertCanModifyRoleAssignment($request->user(), $user, $roleNames);

        DB::transaction(function () use ($user, $roleNames): void {
            $user->syncRoles($roleNames);
        });

        $this->rbacService->clearCapabilitiesForUser($user);

        return redirect()
            ->back()
            ->with('success', 'User roles updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->rbacService->assertCanDeleteUser($request->user(), $user);

        DB::transaction(function () use ($user): void {
            $user->syncRoles([]);
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * @return array<int, array{id: int, name: string, is_sensitive: bool, is_protected: bool, assignable: bool}>
     */
    private function roleOptions(User $actor): array
    {
        return Role::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function (Role $role) use ($actor): array {
                $isSensitive = $this->rbacService->isSensitiveRole($role->name);

                return [
                    'id' => (int) $role->id,
                    'name' => $role->name,
                    'is_sensitive' => $isSensitive,
                    'is_protected' => $this->rbacService->isProtectedRole($role->name),
                    'assignable' => $actor->hasRole('superAdmin')
                        || $this->rbacService->isRoleAssignableByNonSuperAdmin($role->name),
                ];
            })
            ->values()
            ->all();
    }
}
