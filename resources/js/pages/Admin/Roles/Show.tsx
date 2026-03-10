import PermissionMatrix, {
    type PermissionGroup,
} from '@/components/admin/permissions/permission-matrix'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, usePage } from '@inertiajs/react'

interface ShowRoleProps {
    role: {
        id: number
        name: string
        is_protected: boolean
        is_sensitive: boolean
        permissions: string[]
    }
    permissions: {
        grouped: PermissionGroup[]
    }
}

export default function RolesShow() {
    const { role, permissions } = usePage<ShowRoleProps>().props

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Roles', href: '/admin/roles' },
        { title: role.name, href: `/admin/roles/${role.id}` },
    ]

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Role ${role.name}`} />

            <div className="space-y-4 rounded-xl border p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-xl font-semibold">{role.name}</h1>
                        <p className="text-sm text-muted-foreground">
                            Role details and assigned permissions.
                        </p>
                    </div>
                    <div className="flex items-center gap-2">
                        <Link href={`/admin/roles/${role.id}/edit`}>
                            <Button>Edit role</Button>
                        </Link>
                        <Link href="/admin/roles">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>
                </div>

                <div className="flex items-center gap-2">
                    {role.is_protected && (
                        <Badge variant="outline">Protected system role</Badge>
                    )}
                    {role.is_sensitive && (
                        <Badge variant="destructive">Sensitive role</Badge>
                    )}
                    <Badge variant="secondary">
                        {role.permissions.length} permissions
                    </Badge>
                </div>

                <PermissionMatrix
                    groups={permissions.grouped}
                    selectedPermissions={role.permissions}
                    readOnly
                />
            </div>
        </AppLayout>
    )
}

