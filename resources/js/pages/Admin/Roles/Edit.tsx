import PermissionMatrix, {
    type PermissionGroup,
} from '@/components/admin/permissions/permission-matrix'
import InputError from '@/components/input-error'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'
import { FormEvent } from 'react'

interface EditRoleProps {
    role: {
        id: number
        name: string
        is_protected: boolean
        is_sensitive: boolean
        permissions: string[]
    }
    permissions: {
        all: string[]
        grouped: PermissionGroup[]
    }
}

export default function RolesEdit() {
    const { role, permissions } = usePage<EditRoleProps>().props

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Roles', href: '/admin/roles' },
        { title: role.name, href: `/admin/roles/${role.id}` },
        { title: 'Edit', href: `/admin/roles/${role.id}/edit` },
    ]

    const roleForm = useForm<{ name: string }>({ name: role.name })
    const permissionsForm = useForm<{ permissions: string[] }>({
        permissions: [...role.permissions],
    })

    const submitRoleName = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        roleForm.put(`/admin/roles/${role.id}`, { preserveScroll: true })
    }

    const submitPermissions = () => {
        permissionsForm.put(`/admin/roles/${role.id}/permissions`, {
            preserveScroll: true,
        })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit role ${role.name}`} />

            <div className="space-y-4">
                <div className="rounded-xl border p-6">
                    <div className="mb-4 flex items-center justify-between">
                        <div>
                            <h1 className="text-xl font-semibold">Edit role</h1>
                            <p className="text-sm text-muted-foreground">
                                Manage role identity and permission matrix.
                            </p>
                        </div>
                        <div className="flex items-center gap-2">
                            <Link href={`/admin/roles/${role.id}`}>
                                <Button variant="outline">View details</Button>
                            </Link>
                            <Link href="/admin/roles">
                                <Button variant="outline">Back to roles</Button>
                            </Link>
                        </div>
                    </div>

                    <form onSubmit={submitRoleName} className="space-y-3">
                        <div className="max-w-xl space-y-1.5">
                            <Label htmlFor="role-name">Role name</Label>
                            <Input
                                id="role-name"
                                value={roleForm.data.name}
                                onChange={(event) =>
                                    roleForm.setData('name', event.target.value)
                                }
                                disabled={role.is_protected}
                            />
                            <InputError message={roleForm.errors.name} />
                        </div>

                        <div className="flex items-center gap-2">
                            {role.is_protected && (
                                <Badge variant="outline">
                                    Protected system role
                                </Badge>
                            )}
                            {role.is_sensitive && (
                                <Badge variant="destructive">Sensitive role</Badge>
                            )}
                        </div>

                        <div className="flex justify-end">
                            <Button
                                type="submit"
                                disabled={role.is_protected || roleForm.processing}
                            >
                                {roleForm.processing ? 'Saving...' : 'Save role name'}
                            </Button>
                        </div>
                    </form>
                </div>

                <div className="rounded-xl border p-6">
                    <div className="mb-4">
                        <h2 className="font-semibold">Role permissions</h2>
                        <p className="text-sm text-muted-foreground">
                            Only super administrators can update permission matrices.
                        </p>
                    </div>

                    <PermissionMatrix
                        groups={permissions.grouped}
                        selectedPermissions={permissionsForm.data.permissions}
                        disabled={permissionsForm.processing}
                        onChange={(nextPermissions) =>
                            permissionsForm.setData('permissions', nextPermissions)
                        }
                    />
                    <InputError message={permissionsForm.errors.permissions} />

                    <div className="mt-4 flex justify-end">
                        <Button
                            type="button"
                            onClick={submitPermissions}
                            disabled={permissionsForm.processing}
                        >
                            {permissionsForm.processing
                                ? 'Saving...'
                                : 'Save permission matrix'}
                        </Button>
                    </div>
                </div>
            </div>
        </AppLayout>
    )
}

