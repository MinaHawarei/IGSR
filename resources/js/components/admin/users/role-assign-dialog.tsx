import InputError from '@/components/input-error'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import type { RoleOption } from './user-form'

interface RoleAssignDialogProps {
    open: boolean
    user: { id: number; name: string } | null
    roles: RoleOption[]
    selectedRoles: string[]
    processing: boolean
    roleError?: string
    onOpenChange: (open: boolean) => void
    onToggleRole: (roleName: string) => void
    onSave: () => void
}

export default function RoleAssignDialog({
    open,
    user,
    roles,
    selectedRoles,
    processing,
    roleError,
    onOpenChange,
    onToggleRole,
    onSave,
}: RoleAssignDialogProps) {
    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Assign roles</DialogTitle>
                    <DialogDescription>
                        Update roles for {user?.name ?? 'selected user'}.
                    </DialogDescription>
                </DialogHeader>

                <div className="space-y-3">
                    <div className="flex flex-wrap items-center gap-1.5">
                        {selectedRoles.length === 0 ? (
                            <Badge variant="outline">No roles selected</Badge>
                        ) : (
                            selectedRoles.map((roleName) => (
                                <Badge key={roleName} variant="secondary">
                                    {roleName}
                                </Badge>
                            ))
                        )}
                    </div>

                    <div className="grid max-h-72 grid-cols-1 gap-2 overflow-y-auto rounded-md border p-3 md:grid-cols-2">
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
                                        checked={selectedRoles.includes(role.name)}
                                        onChange={() => onToggleRole(role.name)}
                                        disabled={!role.assignable || processing}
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
                    <InputError message={roleError} />
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        onClick={() => onOpenChange(false)}
                        disabled={processing}
                    >
                        Cancel
                    </Button>
                    <Button type="button" onClick={onSave} disabled={processing}>
                        {processing ? 'Saving...' : 'Save roles'}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    )
}

