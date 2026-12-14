import InputError from '@/components/input-error'
import PermissionGate from '@/components/permissions/permission-gate'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm, usePage } from '@inertiajs/react'

interface PageProps {
    id: number
    [key: string]: unknown
}

export default function LessonsEdit() {
    const { id } = usePage<PageProps>().props
    const form = useForm({
        title: '',
    })

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Lessons', href: '/lessons' },
        { title: `Edit #${id}`, href: `/lessons/${id}/edit` },
    ]

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        form.put(`/lessons/${id}`, { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit Lesson #${id}`} />

            <PermissionGate anyPermission="lessons.edit">
                <div className="space-y-4 rounded-xl border p-6">
                    <div className="flex items-center justify-between">
                        <h1 className="text-xl font-semibold">Edit Lesson #{id}</h1>
                        <Link href="/lessons">
                            <Button variant="outline">Back</Button>
                        </Link>
                    </div>

                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div className="space-y-1.5">
                            <Label htmlFor="title">Title</Label>
                            <Input
                                id="title"
                                value={form.data.title}
                                onChange={(event) => form.setData('title', event.target.value)}
                                required
                            />
                            <InputError message={form.errors.title} />
                        </div>

                        <div className="flex justify-end">
                            <Button type="submit" disabled={form.processing}>
                                {form.processing ? 'Saving...' : 'Save changes'}
                            </Button>
                        </div>
                    </form>
                </div>
            </PermissionGate>
        </AppLayout>
    )
}

