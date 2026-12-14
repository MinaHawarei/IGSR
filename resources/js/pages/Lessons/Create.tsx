import InputError from '@/components/input-error'
import PermissionGate from '@/components/permissions/permission-gate'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/app-layout'
import type { BreadcrumbItem } from '@/types'
import { Head, Link, useForm } from '@inertiajs/react'

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Lessons', href: '/lessons' },
    { title: 'Create', href: '/lessons/create' },
]

export default function LessonsCreate() {
    const form = useForm({
        title: '',
    })

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        form.post('/lessons', { preserveScroll: true })
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Lesson" />

            <PermissionGate anyPermission="lessons.create">
                <div className="space-y-4 rounded-xl border p-6">
                    <div className="flex items-center justify-between">
                        <h1 className="text-xl font-semibold">Create Lesson</h1>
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
                                {form.processing ? 'Saving...' : 'Create lesson'}
                            </Button>
                        </div>
                    </form>
                </div>
            </PermissionGate>
        </AppLayout>
    )
}

