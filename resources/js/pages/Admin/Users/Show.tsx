import RoleBadgeList from '@/components/admin/role-badge-list'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, usePage } from '@inertiajs/react'

interface ShowUserProps {
    user: {
        id: number
        name: string
        user_name: string
        email: string
        acadimic_email: string | null
        status: string | null
        national_id: string | null
        phone_number: string | null
        department: string | null
        program: string | null
        roles: string[]
        created_at: string | null
        updated_at: string | null
    }
    meta: {
        sensitive_roles: string[]
    }
}

export default function UsersShow() {
    const { user, meta } = usePage<ShowUserProps>().props

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Users', href: '/admin/users' },
        { title: user.name, href: `/admin/users/${user.id}` },
    ]

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`User ${user.name}`} />

            <div className="space-y-4 rounded-xl border p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-xl font-semibold">{user.name}</h1>
                        <p className="text-sm text-muted-foreground">
                            User profile and assigned access
                        </p>
                    </div>
                    <div className="flex items-center gap-2">
                        <Link href={`/admin/users/${user.id}/edit`}>
                            <Button>Edit user</Button>
                        </Link>
                        <Link href="/admin/users">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>
                </div>

                <dl className="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <dt className="text-sm text-muted-foreground">Username</dt>
                        <dd className="font-medium">{user.user_name}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Status</dt>
                        <dd className="font-medium">{user.status ?? 'n/a'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Email</dt>
                        <dd className="font-medium">{user.email}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Academic email</dt>
                        <dd className="font-medium">{user.acadimic_email ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Department</dt>
                        <dd className="font-medium">{user.department ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Program</dt>
                        <dd className="font-medium">{user.program ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">National ID</dt>
                        <dd className="font-medium">{user.national_id ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Phone</dt>
                        <dd className="font-medium">{user.phone_number ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Created at</dt>
                        <dd className="font-medium">{user.created_at ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Updated at</dt>
                        <dd className="font-medium">{user.updated_at ?? '-'}</dd>
                    </div>
                </dl>

                <div className="space-y-2">
                    <h2 className="font-semibold">Roles</h2>
                    <RoleBadgeList
                        roles={user.roles}
                        sensitiveRoles={meta.sensitive_roles}
                        maxVisible={10}
                    />
                </div>
            </div>
        </AppLayout>
    )
}

