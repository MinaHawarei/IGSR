import { Label } from '@/components/ui/label'

export interface UserFiltersState {
    search: string
    role: string
    category: string
    department_id: string
    program_id: string
    status: string
    sort: string
    per_page: string
}

interface RoleLookup {
    id: number
    name: string
}

interface DepartmentLookup {
    id: number
    name: string
}

interface ProgramLookup {
    id: number
    name: string
    department_id: number | null
}

interface UserFiltersProps {
    filters: UserFiltersState
    roles: RoleLookup[]
    departments: DepartmentLookup[]
    programs: ProgramLookup[]
    statuses: string[]
    onChange: (field: keyof UserFiltersState, value: string) => void
}

export default function UserFilters({
    filters,
    roles,
    departments,
    programs,
    statuses,
    onChange,
}: UserFiltersProps) {
    const filteredPrograms = filters.department_id
        ? programs.filter(
              (program) => String(program.department_id ?? '') === filters.department_id,
          )
        : programs

    return (
        <div className="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div className="space-y-1.5">
                <Label htmlFor="role-filter">Role</Label>
                <select
                    id="role-filter"
                    value={filters.role}
                    onChange={(event) => onChange('role', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="">All roles</option>
                    {roles.map((role) => (
                        <option key={role.id} value={role.name}>
                            {role.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="category-filter">User category</Label>
                <select
                    id="category-filter"
                    value={filters.category}
                    onChange={(event) => onChange('category', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="">All categories</option>
                    {roles.map((role) => (
                        <option key={`category-${role.id}`} value={role.name}>
                            {role.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="department-filter">Department</Label>
                <select
                    id="department-filter"
                    value={filters.department_id}
                    onChange={(event) => onChange('department_id', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="">All departments</option>
                    {departments.map((department) => (
                        <option key={department.id} value={String(department.id)}>
                            {department.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="program-filter">Program</Label>
                <select
                    id="program-filter"
                    value={filters.program_id}
                    onChange={(event) => onChange('program_id', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="">All programs</option>
                    {filteredPrograms.map((program) => (
                        <option key={program.id} value={String(program.id)}>
                            {program.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="status-filter">Status</Label>
                <select
                    id="status-filter"
                    value={filters.status}
                    onChange={(event) => onChange('status', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="">All statuses</option>
                    {statuses.map((status) => (
                        <option key={status} value={status}>
                            {status}
                        </option>
                    ))}
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="sort-filter">Sort by</Label>
                <select
                    id="sort-filter"
                    value={filters.sort}
                    onChange={(event) => onChange('sort', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="newest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="name">Name</option>
                </select>
            </div>

            <div className="space-y-1.5">
                <Label htmlFor="per-page-filter">Rows per page</Label>
                <select
                    id="per-page-filter"
                    value={filters.per_page}
                    onChange={(event) => onChange('per_page', event.target.value)}
                    className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                >
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>
    )
}

