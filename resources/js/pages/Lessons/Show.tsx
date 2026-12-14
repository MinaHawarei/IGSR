import PermissionGate from '@/components/permissions/permission-gate'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, usePage } from '@inertiajs/react'

interface PageProps {
    id: number
    [key: string]: unknown
}

export default function LessonsShow() {
    const { id } = usePage<PageProps>().props

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Lessons', href: '/lessons' },
        { title: `Lesson #${id}`, href: `/lessons/${id}` },
    ]

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Lesson #${id}`} />

            <div className="space-y-4 rounded-xl border p-6">
                <h1 className="text-xl font-semibold">Lesson #{id}</h1>
                <p className="text-sm text-muted-foreground">
                    Lesson details page is active and connected to backend routing.
                </p>

                <div className="flex items-center gap-2">
                    <PermissionGate anyPermission="lessons.edit">
                        <Link href={`/lessons/${id}/edit`}>
                            <Button>Edit lesson</Button>
                        </Link>
                    </PermissionGate>
                    <Link href="/lessons">
                        <Button variant="outline">Back</Button>
                    </Link>
                </div>
            </div>
        </AppLayout>
    )
}

