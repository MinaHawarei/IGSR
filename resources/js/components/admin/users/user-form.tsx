import InputError from '@/components/input-error'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Badge } from '@/components/ui/badge'
import { FormEvent } from 'react'

export interface RoleOption {
    id: number
    name: string
    is_sensitive: boolean
    is_protected: boolean
    assignable: boolean
}

export interface LookupOption {
    id: number
    name: string
}

export interface ProgramLookupOption extends LookupOption {
    department_id: number | null
}

export interface UserFormData {
    name: string
    user_name: string
    email: string
    acadimic_email: string
    password: string
    password_confirmation: string
    status: string
    department_id: string
    program_id: string
    national_id: string
    phone_number: string
    roles: string[]
}

interface UserFormProps {
    mode: 'create' | 'edit'
    data: UserFormData
    errors: Record<string, string>
    processing: boolean
    roles: RoleOption[]
    departments: LookupOption[]
    programs: ProgramLookupOption[]
    statuses: string[]
    showRoles?: boolean
    onChange: (field: keyof UserFormData, value: string | string[]) => void
    onSubmit: (event: FormEvent<HTMLFormElement>) => void
    submitLabel: string
}

export default function UserForm({
    mode,
    data,
    errors,
    processing,
    roles,
    departments,
    programs,
    statuses,
    showRoles = true,
    onChange,
    onSubmit,
    submitLabel,
}: UserFormProps) {
    const availablePrograms = data.department_id
        ? programs.filter(
              (program) => String(program.department_id ?? '') === data.department_id,
          )
        : programs

    const toggleRole = (roleName: string) => {
        const nextRoles = data.roles.includes(roleName)
            ? data.roles.filter((item) => item !== roleName)
            : [...data.roles, roleName]

        onChange('roles', nextRoles)
    }

    return (
        <form onSubmit={onSubmit} className="space-y-6">
            <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div className="space-y-1.5">
                    <Label htmlFor="name">Full name</Label>
                    <Input
                        id="name"
                        value={data.name}
                        onChange={(event) => onChange('name', event.target.value)}
                        required
                    />
                    <InputError message={errors.name} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="user_name">Username</Label>
                    <Input
                        id="user_name"
                        value={data.user_name}
                        onChange={(event) => onChange('user_name', event.target.value)}
                        required
                    />
                    <InputError message={errors.user_name} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="email">Email</Label>
                    <Input
                        id="email"
                        type="email"
                        value={data.email}
                        onChange={(event) => onChange('email', event.target.value)}
                        required
                    />
                    <InputError message={errors.email} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="acadimic_email">Academic email</Label>
                    <Input
                        id="acadimic_email"
                        type="email"
                        value={data.acadimic_email}
                        onChange={(event) => onChange('acadimic_email', event.target.value)}
                    />
                    <InputError message={errors.acadimic_email} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="status">Status</Label>
                    <select
                        id="status"
                        value={data.status}
                        onChange={(event) => onChange('status', event.target.value)}
                        className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                    >
                        {statuses.length === 0 && <option value="pending">pending</option>}
                        {statuses.map((status) => (
                            <option key={status} value={status}>
                                {status}
                            </option>
                        ))}
                    </select>
                    <InputError message={errors.status} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="department_id">Department</Label>
                    <select
                        id="department_id"
                        value={data.department_id}
                        onChange={(event) => onChange('department_id', event.target.value)}
                        className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                    >
                        <option value="">No department</option>
                        {departments.map((department) => (
                            <option key={department.id} value={String(department.id)}>
                                {department.name}
                            </option>
                        ))}
                    </select>
                    <InputError message={errors.department_id} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="program_id">Program</Label>
                    <select
                        id="program_id"
                        value={data.program_id}
                        onChange={(event) => onChange('program_id', event.target.value)}
                        className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                    >
                        <option value="">No program</option>
                        {availablePrograms.map((program) => (
                            <option key={program.id} value={String(program.id)}>
                                {program.name}
                            </option>
                        ))}
                    </select>
                    <InputError message={errors.program_id} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="national_id">National ID</Label>
                    <Input
                        id="national_id"
                        value={data.national_id}
                        onChange={(event) => onChange('national_id', event.target.value)}
                    />
                    <InputError message={errors.national_id} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="phone_number">Phone number</Label>
                    <Input
                        id="phone_number"
                        value={data.phone_number}
                        onChange={(event) => onChange('phone_number', event.target.value)}
                    />
                    <InputError message={errors.phone_number} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="password">
                        Password {mode === 'edit' ? '(leave blank to keep unchanged)' : ''}
                    </Label>
                    <Input
                        id="password"
                        type="password"
                        value={data.password}
                        onChange={(event) => onChange('password', event.target.value)}
                        required={mode === 'create'}
                    />
                    <InputError message={errors.password} />
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="password_confirmation">Password confirmation</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        value={data.password_confirmation}
                        onChange={(event) =>
                            onChange('password_confirmation', event.target.value)
                        }
                        required={mode === 'create'}
                    />
                    <InputError message={errors.password_confirmation} />
                </div>
            </div>

            {showRoles && (
                <div className="space-y-3 rounded-lg border p-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <h3 className="font-medium">Assigned roles</h3>
                            <p className="text-sm text-muted-foreground">
                                Role changes are validated on the server.
                            </p>
                        </div>
                        <div className="flex flex-wrap items-center gap-1.5">
                            {data.roles.map((roleName) => (
                                <Badge key={`selected-role-${roleName}`} variant="outline">
                                    {roleName}
                                </Badge>
                            ))}
                        </div>
                    </div>
                    <div className="grid grid-cols-1 gap-2 md:grid-cols-2 xl:grid-cols-3">
                        {roles.map((role) => (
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
                                        checked={data.roles.includes(role.name)}
                                        onChange={() => toggleRole(role.name)}
                                        disabled={!role.assignable}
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
                    <InputError message={errors.roles} />
                </div>
            )}

            <div className="flex justify-end">
                <Button type="submit" disabled={processing}>
                    {processing ? 'Saving...' : submitLabel}
                </Button>
            </div>
        </form>
    )
}

