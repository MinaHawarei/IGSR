import ActionButtons from '@/components/actions/action-buttons'
import { DataTable, type Column } from '@/components/data/data-table'
import PermissionGate from '@/components/permissions/permission-gate'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, router, usePage } from '@inertiajs/react'

type OfferingRow = {
    id: number
    course_name: string[]
    semester_name: string
    capacity: number
    enrolled_count: number
    available_seats: number
    status: string
}

interface PageProps {
    courses: OfferingRow[]
    [key: string]: unknown
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Course Offerings', href: '/CourseOffering' },
]

const columns: Column<OfferingRow>[] = [
    {
        key: 'course_name',
        header: 'Course',
        render: (row) => (
            <div className="flex flex-col">
                {row.course_name.map((name, index) => (
                    <span key={`${row.id}-${index}`}>{name}</span>
                ))}
            </div>
        ),
    },
    { key: 'semester_name', header: 'Semester' },
    { key: 'capacity', header: 'Capacity' },
    { key: 'enrolled_count', header: 'Enrolled' },
    { key: 'available_seats', header: 'Available Seats' },
    { key: 'status', header: 'Status' },
]

export default function CourseOfferingIndex() {
    const { courses } = usePage<PageProps>().props

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Course Offerings" />

            <div className="mb-4 flex items-center justify-between">
                <h1 className="text-xl font-semibold">Course Offerings</h1>
                <PermissionGate anyPermission="course_offerings.manage">
                    <Link href="/CourseOffering/create">
                        <Button>Add Offering</Button>
                    </Link>
                </PermissionGate>
            </div>

            <DataTable
                rows={courses}
                columns={columns}
                page={1}
                perPage={10}
                total={courses.length}
                actions={(row) => (
                    <ActionButtons
                        onView={() => router.visit(`/CourseOffering/${row.id}`)}
                        onEdit={() => router.visit(`/CourseOffering/${row.id}/edit`)}
                        onDelete={() => {
                            if (confirm('Delete this offering?')) {
                                router.delete(`/CourseOffering/${row.id}`)
                            }
                        }}
                        viewPermission="course_offerings.view"
                        editPermission="course_offerings.manage"
                        deletePermission="course_offerings.manage"
                    />
                )}
            />
        </AppLayout>
    )
}

