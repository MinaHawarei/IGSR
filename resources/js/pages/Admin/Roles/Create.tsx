import PermissionMatrix, {
    type PermissionGroup,
} from '@/components/admin/permissions/permission-matrix'
import InputError from '@/components/input-error'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'
import { FormEvent } from 'react'

interface CreateRoleProps {
    permissions: {
        all: string[]
        grouped: PermissionGroup[]
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Roles', href: '/admin/roles' },
    { title: 'Create', href: '/admin/roles/create' },
]

export default function RolesCreate() {
    const { permissions } = usePage<CreateRoleProps>().props

    const form = useForm<{ name: string; permissions: string[] }>({
        name: '',
        permissions: [],
    })

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        form.post('/admin/roles', { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Role" />

            <div className="space-y-4 rounded-xl border p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-xl font-semibold">Create role</h1>
                        <p className="text-sm text-muted-foreground">
                            Create a new role and define its permission matrix.
                        </p>
                    </div>
                    <Link href="/admin/roles">
                        <Button variant="outline">Back to roles</Button>
                    </Link>
                </div>

                <form onSubmit={submit} className="space-y-4">
                    <div className="max-w-xl space-y-1.5">
                        <Label htmlFor="role-name">Role name</Label>
                        <Input
                            id="role-name"
                            value={form.data.name}
                            onChange={(event) =>
                                form.setData('name', event.target.value)
                            }
                            required
                        />
                        <InputError message={form.errors.name} />
                    </div>

                    <PermissionMatrix
                        groups={permissions.grouped}
                        selectedPermissions={form.data.permissions}
                        onChange={(nextPermissions) =>
                            form.setData('permissions', nextPermissions)
                        }
                    />
                    <InputError message={form.errors.permissions} />

                    <div className="flex justify-end">
                        <Button type="submit" disabled={form.processing}>
                            {form.processing ? 'Saving...' : 'Create role'}
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    )
}

