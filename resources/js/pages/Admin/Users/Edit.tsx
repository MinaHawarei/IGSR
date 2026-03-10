import InputError from '@/components/input-error'
import UserForm, {
    type LookupOption,
    type ProgramLookupOption,
    type RoleOption,
    type UserFormData,
} from '@/components/admin/users/user-form'
import { useHasRole } from '@/hooks/use-permissions'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'
import { FormEvent } from 'react'

interface EditUserProps {
    user: {
        id: number
        name: string
        user_name: string
        email: string
        acadimic_email: string | null
        status: string | null
        program_id: number | null
        department_id: number | null
        national_id: string | null
        phone_number: string | null
        roles: string[]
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

export default function UsersEdit() {
    const { user, lookups, meta } = usePage<EditUserProps>().props
    const isSuperAdmin = useHasRole('superAdmin')
    const targetHasSensitiveRole = user.roles.some((role) =>
        meta.sensitive_roles.includes(role),
    )
    const canModifyThisUserRoles = isSuperAdmin || !targetHasSensitiveRole

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Users', href: '/admin/users' },
        { title: user.name, href: `/admin/users/${user.id}` },
        { title: 'Edit', href: `/admin/users/${user.id}/edit` },
    ]

    const form = useForm<UserFormData>({
        name: user.name ?? '',
        user_name: user.user_name ?? '',
        email: user.email ?? '',
        acadimic_email: user.acadimic_email ?? '',
        password: '',
        password_confirmation: '',
        status: user.status ?? 'pending',
        department_id: user.department_id ? String(user.department_id) : '',
        program_id: user.program_id ? String(user.program_id) : '',
        national_id: user.national_id ?? '',
        phone_number: user.phone_number ?? '',
        roles: [...user.roles],
    })

    const rolesForm = useForm<{ roles: string[] }>({
        roles: [...user.roles],
    })

    const handleUpdateSubmit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        form.put(`/admin/users/${user.id}`, { preserveScroll: true })
    }

    const toggleRole = (roleName: string) => {
        const nextRoles = rolesForm.data.roles.includes(roleName)
            ? rolesForm.data.roles.filter((item) => item !== roleName)
            : [...rolesForm.data.roles, roleName]

        rolesForm.setData('roles', nextRoles)
    }

    const saveRoles = () => {
        rolesForm.put(`/admin/users/${user.id}/roles`, { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit ${user.name}`} />

            <div className="space-y-4">
                <div className="rounded-xl border p-6">
                    <div className="mb-4 flex items-center justify-between">
                        <div>
                            <h1 className="text-xl font-semibold">Edit user</h1>
                            <p className="text-sm text-muted-foreground">
                                Update profile information securely.
                            </p>
                        </div>
                        <div className="flex items-center gap-2">
                            <Link href={`/admin/users/${user.id}`}>
                                <Button variant="outline">View details</Button>
                            </Link>
                            <Link href="/admin/users">
                                <Button variant="outline">Back to users</Button>
                            </Link>
                        </div>
                    </div>

                    <UserForm
                        mode="edit"
                        data={form.data}
                        errors={form.errors as Record<string, string>}
                        processing={form.processing}
                        roles={lookups.roles}
                        departments={lookups.departments}
                        programs={lookups.programs}
                        statuses={lookups.statuses}
                        showRoles={false}
                        submitLabel="Save changes"
                        onChange={(field, value) =>
                            form.setData(field, value as UserFormData[typeof field])
                        }
                        onSubmit={handleUpdateSubmit}
                    />
                </div>

                <div className="rounded-xl border p-6">
                    <div className="mb-4">
                        <h2 className="font-semibold">Role assignment</h2>
                        <p className="text-sm text-muted-foreground">
                            Sensitive roles are protected for super administrators only.
                        </p>
                        {!canModifyThisUserRoles && (
                            <p className="mt-1 text-sm text-destructive">
                                This user has a sensitive role. Only superAdmin can modify
                                these assignments.
                            </p>
                        )}
                    </div>

                    <div className="grid grid-cols-1 gap-2 md:grid-cols-2 xl:grid-cols-3">
                        {lookups.roles.map((role) => (
                            <label
                                key={role.id}
                                className={`flex items-center justify-between rounded-md border px-3 py-2 text-sm ${
                                    role.assignable
                                        ? 'cursor-pointer'
                                        : 'cursor-not-allowed opacity-60'
                                }`}
                            >
                                <div className="flex items-center gap-2">
                                    <input
                                        type="checkbox"
                                        checked={rolesForm.data.roles.includes(role.name)}
                                        onChange={() => toggleRole(role.name)}
                                        disabled={
                                            !canModifyThisUserRoles ||
                                            !role.assignable ||
                                            rolesForm.processing
                                        }
                                    />
                                    <span>{role.name}</span>
                                </div>
                                {role.is_sensitive && (
                                    <Badge variant="destructive" className="text-[10px]">
                                        Sensitive
                                    </Badge>
                                )}
                            </label>
                        ))}
                    </div>

                    <InputError message={rolesForm.errors.roles} className="mt-2" />

                    <div className="mt-4 flex justify-end">
                        <Button
                            type="button"
                            onClick={saveRoles}
                            disabled={!canModifyThisUserRoles || rolesForm.processing}
                        >
                            {rolesForm.processing ? 'Saving...' : 'Update roles'}
                        </Button>
                    </div>
                </div>
            </div>
        </AppLayout>
    )
}
