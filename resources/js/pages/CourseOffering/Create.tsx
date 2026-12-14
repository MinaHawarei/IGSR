import InputError from '@/components/input-error'
import PermissionGate from '@/components/permissions/permission-gate'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'

type CourseOption = {
    id: number
    code: string
    name: string
    name_ar: string | null
}

type SemesterOption = {
    id: number
    name: string
    status: string
}

interface PageProps {
    courses: CourseOption[]
    semesters: SemesterOption[]
    [key: string]: unknown
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Course Offerings', href: '/CourseOffering' },
    { title: 'Create', href: '/CourseOffering/create' },
]

export default function CourseOfferingCreate() {
    const { courses, semesters } = usePage<PageProps>().props
    const form = useForm({
        course_id: '',
        semester_id: '',
        capacity: '30',
        status: 'open',
    })

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        form.post('/CourseOffering', { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Course Offering" />

            <PermissionGate anyPermission="course_offerings.manage">
                <div className="space-y-4 rounded-xl border p-6">
                    <div className="flex items-center justify-between">
                        <h1 className="text-xl font-semibold">Create Course Offering</h1>
                        <Link href="/CourseOffering">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>

                    <form onSubmit={handleSubmit} className="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div className="space-y-1.5">
                            <Label htmlFor="course_id">Course</Label>
                            <select
                                id="course_id"
                                value={form.data.course_id}
                                onChange={(event) => form.setData('course_id', event.target.value)}
                                className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                                required
                            >
                                <option value="">Select course</option>
                                {courses.map((course) => (
                                    <option key={course.id} value={String(course.id)}>
                                        {course.code} - {course.name}
                                    </option>
                                ))}
                            </select>
                            <InputError message={form.errors.course_id} />
                        </div>

                        <div className="space-y-1.5">
                            <Label htmlFor="semester_id">Semester</Label>
                            <select
                                id="semester_id"
                                value={form.data.semester_id}
                                onChange={(event) => form.setData('semester_id', event.target.value)}
                                className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                                required
                            >
                                <option value="">Select semester</option>
                                {semesters.map((semester) => (
                                    <option key={semester.id} value={String(semester.id)}>
                                        {semester.name} ({semester.status})
                                    </option>
                                ))}
                            </select>
                            <InputError message={form.errors.semester_id} />
                        </div>

                        <div className="space-y-1.5">
                            <Label htmlFor="capacity">Capacity</Label>
                            <Input
                                id="capacity"
                                type="number"
                                min={1}
                                max={500}
                                value={form.data.capacity}
                                onChange={(event) => form.setData('capacity', event.target.value)}
                                required
                            />
                            <InputError message={form.errors.capacity} />
                        </div>

                        <div className="space-y-1.5">
                            <Label htmlFor="status">Status</Label>
                            <select
                                id="status"
                                value={form.data.status}
                                onChange={(event) => form.setData('status', event.target.value)}
                                className="w-full rounded-md border bg-background px-3 py-2 text-sm"
                            >
                                <option value="open">open</option>
                                <option value="closed">closed</option>
                            </select>
                            <InputError message={form.errors.status} />
                        </div>

                        <div className="md:col-span-2 flex justify-end">
                            <Button type="submit" disabled={form.processing}>
                                {form.processing ? 'Saving...' : 'Create offering'}
                            </Button>
                        </div>
                    </form>
                </div>
            </PermissionGate>
        </AppLayout>
    )
}

