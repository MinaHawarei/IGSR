import PermissionGate from '@/components/permissions/permission-gate'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, usePage } from '@inertiajs/react'

type OfferingDetails = {
    id: number
    course: {
        code?: string
        name?: string
        name_ar?: string
    } | null
    semester: {
        name?: string
        status?: string
    } | null
    capacity: number
    enrolled_count: number
    status: string
    professors: Array<{ id: number; name: string }>
}

interface PageProps {
    offering: OfferingDetails
    [key: string]: unknown
}

export default function CourseOfferingShow() {
    const { offering } = usePage<PageProps>().props

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Course Offerings', href: '/CourseOffering' },
        { title: `Offering #${offering.id}`, href: `/CourseOffering/${offering.id}` },
    ]

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Offering #${offering.id}`} />

            <div className="space-y-4 rounded-xl border p-6">
                <div className="flex items-center justify-between">
                    <h1 className="text-xl font-semibold">Course Offering #{offering.id}</h1>
                    <div className="flex items-center gap-2">
                        <PermissionGate anyPermission="course_offerings.manage">
                            <Link href={`/CourseOffering/${offering.id}/edit`}>
                                <Button>Edit</Button>
                            </Link>
                        </PermissionGate>
                        <Link href="/CourseOffering">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>
                </div>

                <dl className="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <dt className="text-sm text-muted-foreground">Course</dt>
                        <dd className="font-medium">
                            {offering.course?.code} - {offering.course?.name}
                        </dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Semester</dt>
                        <dd className="font-medium">{offering.semester?.name ?? '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Capacity</dt>
                        <dd className="font-medium">{offering.capacity}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Enrolled</dt>
                        <dd className="font-medium">{offering.enrolled_count}</dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Available Seats</dt>
                        <dd className="font-medium">
                            {offering.capacity - offering.enrolled_count}
                        </dd>
                    </div>
                    <div>
                        <dt className="text-sm text-muted-foreground">Status</dt>
                        <dd>
                            <Badge variant={offering.status === 'open' ? 'default' : 'secondary'}>
                                {offering.status}
                            </Badge>
                        </dd>
                    </div>
                </dl>

                <div className="space-y-2">
                    <h2 className="font-semibold">Professors</h2>
                    {offering.professors.length === 0 ? (
                        <p className="text-sm text-muted-foreground">No professors assigned.</p>
                    ) : (
                        <div className="flex flex-wrap gap-2">
                            {offering.professors.map((professor) => (
                                <Badge key={professor.id} variant="outline">
                                    {professor.name}
                                </Badge>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    )
}

