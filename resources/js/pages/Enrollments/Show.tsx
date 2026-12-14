import AppLayout from '@/layouts/app-layout'
import { Head, Link } from '@inertiajs/react'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Enrollments', href: '/enrollments' },
    { title: 'Details', href: '/enrollments/1' },
]

export default function EnrollmentsShow() {
    const entity = { id: 1, student: 'Alice Johnson', course: 'CS101' }
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Enrollment Details" />
            <div className="space-y-1">
                <div className="text-sm text-gray-600 dark:text-gray-300">ID: {entity.id}</div>
                <div className="text-sm">Student: {entity.student}</div>
                <div className="text-sm">Course: {entity.course}</div>
            </div>
            <div className="mt-4 flex gap-2">
                <Link href="/enrollments" className="text-blue-600 hover:underline">Back to list</Link>
            </div>
        </AppLayout>
    )
}


