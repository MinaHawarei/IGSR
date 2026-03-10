import ConfirmActionDialog from '@/components/admin/confirm-action-dialog'
import DataTableToolbar from '@/components/admin/data-table-toolbar'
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
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, router, usePage } from '@inertiajs/react'
import { MoreHorizontal } from 'lucide-react'
import { FormEvent, useEffect, useMemo, useState } from 'react'

interface RoleRow {
    id: number
    name: string
    permissions_count: number
    users_count: number
    is_protected: boolean
    is_sensitive: boolean
}

interface Paginated<T> {
    data: T[]
    current_page: number
    last_page: number
    per_page: number
    total: number
}

interface RolesIndexProps {
    roles: Paginated<RoleRow>
    filters: {
        search: string
        per_page: number
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Roles', href: '/admin/roles' },
]

export default function RolesIndex() {
    const { roles, filters } = usePage<RolesIndexProps>().props

    const [search, setSearch] = useState(filters.search ?? '')
    const [perPage, setPerPage] = useState(String(filters.per_page ?? 15))
    const [deleteTarget, setDeleteTarget] = useState<RoleRow | null>(null)

    useEffect(() => {
        setSearch(filters.search ?? '')
        setPerPage(String(filters.per_page ?? 15))
    }, [filters])

    const columns = useMemo<Column<RoleRow>[]>(
        () => [
            {
                key: 'name',
                header: 'Role',
                render: (row) => (
                    <div className="flex items-center gap-2">
                        <span className="font-medium">{row.name}</span>
                        {row.is_protected && (
                            <Badge variant="outline">Protected</Badge>
                        )}
                        {row.is_sensitive && (
                            <Badge variant="destructive">Sensitive</Badge>
                        )}
                    </div>
                ),
            },
            { key: 'permissions_count', header: 'Permissions' },
            { key: 'users_count', header: 'Assigned users' },
        ],
        [],
    )

    const query = (page?: number): Record<string, string | number> => {
        const params: Record<string, string | number> = {
            per_page: perPage,
        }

        if (search) {
            params.search = search
        }

        if (page) {
            params.page = page
        }

        return params
    }

    const applyFilters = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        router.get('/admin/roles', query(), {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        })
    }

    const resetFilters = () => {
        setSearch('')
        setPerPage('15')

        router.get('/admin/roles', { per_page: 15 }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        })
    }

    const deleteRole = () => {
        if (!deleteTarget) {
            return
        }

        router.delete(`/admin/roles/${deleteTarget.id}`, {
            preserveScroll: true,
            onFinish: () => setDeleteTarget(null),
        })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Role Management" />

            <div className="space-y-4">
                <DataTableToolbar
                    search={search}
                    searchPlaceholder="Search role..."
                    onSearchChange={setSearch}
                    onSubmit={applyFilters}
                    onReset={resetFilters}
                    actions={
                        <Link href="/admin/roles/create">
                            <Button>Create role</Button>
                        </Link>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div className="space-y-1.5">
                            <label
                                htmlFor="roles-per-page"
                                className="text-sm font-medium"
                            >
                                Rows per page
                            </label>
                            <select
                                id="roles-per-page"
                                value={perPage}
                                onChange={(event) => setPerPage(event.target.value)}
                                className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                            >
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                    </div>
                </DataTableToolbar>

                <DataTable
                    rows={roles.data}
                    columns={columns}
                    page={roles.current_page}
                    perPage={roles.per_page}
                    total={roles.total}
                    onPageChange={(page) => {
                        router.get('/admin/roles', query(page), {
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
                                    onClick={() => router.visit(`/admin/roles/${row.id}`)}
                                >
                                    View details
                                </DropdownMenuItem>
                                <DropdownMenuItem
                                    onClick={() =>
                                        router.visit(`/admin/roles/${row.id}/edit`)
                                    }
                                >
                                    Edit role
                                </DropdownMenuItem>
                                {!row.is_protected && (
                                    <>
                                        <DropdownMenuSeparator />
                                        <DropdownMenuItem
                                            variant="destructive"
                                            onClick={() => setDeleteTarget(row)}
                                        >
                                            Delete role
                                        </DropdownMenuItem>
                                    </>
                                )}
                            </DropdownMenuContent>
                        </DropdownMenu>
                    )}
                />
            </div>

            <ConfirmActionDialog
                open={deleteTarget !== null}
                title="Delete role"
                description={`Delete role ${deleteTarget?.name ?? ''}? This action is blocked for protected roles.`}
                confirmLabel="Delete role"
                confirmVariant="destructive"
                onConfirm={deleteRole}
                onOpenChange={(open) => {
                    if (!open) {
                        setDeleteTarget(null)
                    }
                }}
            />
        </AppLayout>
    )
}

