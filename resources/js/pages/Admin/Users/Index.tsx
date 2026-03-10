import ConfirmActionDialog from '@/components/admin/confirm-action-dialog'
import DataTableToolbar from '@/components/admin/data-table-toolbar'
import RoleBadgeList from '@/components/admin/role-badge-list'
import RoleAssignDialog from '@/components/admin/users/role-assign-dialog'
import UserFilters, {
    type UserFiltersState,
} from '@/components/admin/users/user-filters'
import type {
    LookupOption,
    ProgramLookupOption,
    RoleOption,
} from '@/components/admin/users/user-form'
import { DataTable, type Column } from '@/components/data/data-table'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { useCan, useHasRole } from '@/hooks/use-permissions'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, router, useForm, usePage } from '@inertiajs/react'
import { MoreHorizontal } from 'lucide-react'
import { FormEvent, useEffect, useMemo, useState } from 'react'

interface UserRow {
    id: number
    name: string
    user_name: string
    email: string
    acadimic_email: string | null
    status: string | null
    department: string | null
    program: string | null
    roles: string[]
    created_at: string | null
}

interface Paginated<T> {
    data: T[]
    current_page: number
    last_page: number
    per_page: number
    total: number
}

interface UsersIndexProps {
    users: Paginated<UserRow>
    filters: {
        search: string
        role: string
        category: string
        department_id: number | null
        program_id: number | null
        status: string
        sort: string
        per_page: number
    }
    lookups: {
        roles: RoleOption[]
        departments: LookupOption[]
        programs: ProgramLookupOption[]
        statuses: string[]
    }
    meta: {
        sensitive_roles: string[]
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Users', href: '/admin/users' },
]

export default function UsersIndex() {
    const { users, filters, lookups, meta } = usePage<UsersIndexProps>().props

    const canCreateUsers = useCan('users.create')
    const canUpdateUsers = useCan('users.update')
    const canDeleteUsers = useCan('users.delete')
    const isSuperAdmin = useHasRole('superAdmin')

    const [localFilters, setLocalFilters] = useState<UserFiltersState>({
        search: filters.search ?? '',
        role: filters.role ?? '',
        category: filters.category ?? '',
        department_id: filters.department_id ? String(filters.department_id) : '',
        program_id: filters.program_id ? String(filters.program_id) : '',
        status: filters.status ?? '',
        sort: filters.sort ?? 'newest',
        per_page: String(filters.per_page ?? 15),
    })

    useEffect(() => {
        setLocalFilters({
            search: filters.search ?? '',
            role: filters.role ?? '',
            category: filters.category ?? '',
            department_id: filters.department_id ? String(filters.department_id) : '',
            program_id: filters.program_id ? String(filters.program_id) : '',
            status: filters.status ?? '',
            sort: filters.sort ?? 'newest',
            per_page: String(filters.per_page ?? 15),
        })
    }, [filters])

    const [deleteTarget, setDeleteTarget] = useState<UserRow | null>(null)

    const [roleDialogOpen, setRoleDialogOpen] = useState(false)
    const [roleTarget, setRoleTarget] = useState<UserRow | null>(null)
    const roleForm = useForm<{ roles: string[] }>({ roles: [] })

    const columns = useMemo<Column<UserRow>[]>(
        () => [
            { key: 'name', header: 'Full name' },
            {
                key: 'email',
                header: 'Email',
                render: (row) => (
                    <div className="space-y-0.5">
                        <p>{row.email}</p>
                        {row.acadimic_email && (
                            <p className="text-xs text-muted-foreground">
                                {row.acadimic_email}
                            </p>
                        )}
                    </div>
                ),
            },
            {
                key: 'roles',
                header: 'Roles',
                render: (row) => (
                    <RoleBadgeList
                        roles={row.roles}
                        sensitiveRoles={meta.sensitive_roles}
                    />
                ),
            },
            {
                key: 'department',
                header: 'Department / Program',
                render: (row) => (
                    <div className="space-y-0.5">
                        <p>{row.department ?? '-'}</p>
                        <p className="text-xs text-muted-foreground">
                            {row.program ?? '-'}
                        </p>
                    </div>
                ),
            },
            {
                key: 'status',
                header: 'Status',
                render: (row) => (
                    <Badge
                        variant={
                            row.status === 'active'
                                ? 'default'
                                : row.status === 'pending'
                                ? 'outline'
                                : 'secondary'
                        }
                    >
                        {row.status ?? 'n/a'}
                    </Badge>
                ),
            },
            { key: 'created_at', header: 'Created at' },
        ],
        [meta.sensitive_roles],
    )

    const setFilterValue = (field: keyof UserFiltersState, value: string) => {
        setLocalFilters((previous) => ({ ...previous, [field]: value }))
    }

    const buildQuery = (page?: number): Record<string, string | number> => {
        const query: Record<string, string | number> = {
            sort: localFilters.sort,
            per_page: localFilters.per_page,
        }

        if (localFilters.search) query.search = localFilters.search
        if (localFilters.role) query.role = localFilters.role
        if (localFilters.category) query.category = localFilters.category
        if (localFilters.department_id)
            query.department_id = localFilters.department_id
        if (localFilters.program_id) query.program_id = localFilters.program_id
        if (localFilters.status) query.status = localFilters.status
        if (page) query.page = page

        return query
    }

    const applyFilters = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()

        router.get('/admin/users', buildQuery(), {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        })
    }

    const resetFilters = () => {
        const resetState: UserFiltersState = {
            search: '',
            role: '',
            category: '',
            department_id: '',
            program_id: '',
            status: '',
            sort: 'newest',
            per_page: '15',
        }

        setLocalFilters(resetState)

        router.get('/admin/users', { sort: 'newest', per_page: 15 }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        })
    }

    const openRoleDialog = (user: UserRow) => {
        setRoleTarget(user)
        roleForm.setData('roles', [...user.roles])
        roleForm.clearErrors()
        setRoleDialogOpen(true)
    }

    const toggleRole = (roleName: string) => {
        const nextRoles = roleForm.data.roles.includes(roleName)
            ? roleForm.data.roles.filter((name) => name !== roleName)
            : [...roleForm.data.roles, roleName]

        roleForm.setData('roles', nextRoles)
    }

    const saveRoles = () => {
        if (!roleTarget) {
            return
        }

        roleForm.put(`/admin/users/${roleTarget.id}/roles`, {
            preserveScroll: true,
            onSuccess: () => {
                setRoleDialogOpen(false)
                setRoleTarget(null)
            },
        })
    }

    const confirmDelete = () => {
        if (!deleteTarget) {
            return
        }

        router.delete(`/admin/users/${deleteTarget.id}`, {
            preserveScroll: true,
            onFinish: () => setDeleteTarget(null),
        })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User Management" />

            <div className="space-y-4">
                <DataTableToolbar
                    search={localFilters.search}
                    searchPlaceholder="Search by name, email, academic email..."
                    onSearchChange={(value) => setFilterValue('search', value)}
                    onSubmit={applyFilters}
                    onReset={resetFilters}
                    actions={
                        canCreateUsers ? (
                            <Link href="/admin/users/create">
                                <Button>Create user</Button>
                            </Link>
                        ) : null
                    }
                >
                    <UserFilters
                        filters={localFilters}
                        roles={lookups.roles}
                        departments={lookups.departments}
                        programs={lookups.programs}
                        statuses={lookups.statuses}
                        onChange={setFilterValue}
                    />
                </DataTableToolbar>

                <DataTable
                    rows={users.data}
                    columns={columns}
                    page={users.current_page}
                    perPage={users.per_page}
                    total={users.total}
                    onPageChange={(page) => {
                        router.get('/admin/users', buildQuery(page), {
                            preserveState: true,
                            preserveScroll: true,
                        })
                    }}
                    actions={(row) => (
                        <DropdownMenu>
                            <DropdownMenuTrigger asChild>
                                <Button variant="outline" size="sm">
                                    <MoreHorizontal className="h-4 w-4" />
                                </Button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end">
                                <DropdownMenuItem
                                    onClick={() => router.visit(`/admin/users/${row.id}`)}
                                >
                                    View details
                                </DropdownMenuItem>
                                {canUpdateUsers && (
                                    <>
                                        <DropdownMenuItem
                                            onClick={() =>
                                                router.visit(`/admin/users/${row.id}/edit`)
                                            }
                                        >
                                            Edit user
                                        </DropdownMenuItem>
                                        {(isSuperAdmin ||
                                            !row.roles.some((role) =>
                                                meta.sensitive_roles.includes(role),
                                            )) && (
                                            <DropdownMenuItem
                                                onClick={() => openRoleDialog(row)}
                                            >
                                                Assign roles
                                            </DropdownMenuItem>
                                        )}
                                    </>
                                )}
                                {canDeleteUsers && (
                                    <>
                                        <DropdownMenuSeparator />
                                        <DropdownMenuItem
                                            variant="destructive"
                                            onClick={() => setDeleteTarget(row)}
                                        >
                                            Delete user
                                        </DropdownMenuItem>
                                    </>
                                )}
                            </DropdownMenuContent>
                        </DropdownMenu>
                    )}
                />
            </div>

            <RoleAssignDialog
                open={roleDialogOpen}
                user={roleTarget ? { id: roleTarget.id, name: roleTarget.name } : null}
                roles={lookups.roles}
                selectedRoles={roleForm.data.roles}
                processing={roleForm.processing}
                roleError={roleForm.errors.roles}
                onOpenChange={setRoleDialogOpen}
                onToggleRole={toggleRole}
                onSave={saveRoles}
            />

            <ConfirmActionDialog
                open={deleteTarget !== null}
                title="Delete user"
                description={`Are you sure you want to delete ${
                    deleteTarget?.name ?? 'this user'
                }? This action cannot be undone.`}
                confirmLabel="Delete user"
                confirmVariant="destructive"
                onConfirm={confirmDelete}
                onOpenChange={(open) => {
                    if (!open) {
                        setDeleteTarget(null)
                    }
                }}
            />
        </AppLayout>
    )
}
