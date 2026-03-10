import UserForm, {
    type LookupOption,
    type ProgramLookupOption,
    type RoleOption,
    type UserFormData,
} from '@/components/admin/users/user-form'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'
import { FormEvent } from 'react'

interface CreateUserProps {
    lookups: {
        roles: RoleOption[]
        departments: LookupOption[]
        programs: ProgramLookupOption[]
        statuses: string[]
    }
    meta: {
        default_status: string
        sensitive_roles: string[]
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Users', href: '/admin/users' },
    { title: 'Create', href: '/admin/users/create' },
]

export default function UsersCreate() {
    const { lookups, meta } = usePage<CreateUserProps>().props

    const { data, setData, post, processing, errors } = useForm<UserFormData>({
        name: '',
        user_name: '',
        email: '',
        acadimic_email: '',
        password: '',
        password_confirmation: '',
        status: meta.default_status ?? 'pending',
        department_id: '',
        program_id: '',
        national_id: '',
        phone_number: '',
        roles: [],
    })

    const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        post('/admin/users', { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create User" />

            <div className="space-y-4 rounded-xl border p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-xl font-semibold">Create user</h1>
                        <p className="text-sm text-muted-foreground">
                            Add a new account and assign business roles safely.
                        </p>
                    </div>
                    <Link href="/admin/users">
                        <Button variant="outline">Back to users</Button>
                    </Link>
                </div>

                <UserForm
                    mode="create"
                    data={data}
                    errors={errors as Record<string, string>}
                    processing={processing}
                    roles={lookups.roles}
                    departments={lookups.departments}
                    programs={lookups.programs}
                    statuses={lookups.statuses}
                    showRoles
                    submitLabel="Create user"
                    onChange={(field, value) =>
                        setData(field, value as UserFormData[typeof field])
                    }
                    onSubmit={handleSubmit}
                />
            </div>
        </AppLayout>
    )
}

