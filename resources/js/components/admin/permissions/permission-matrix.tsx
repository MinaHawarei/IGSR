import { Button } from '@/components/ui/button'
import PermissionGroupCard from './permission-group-card'

export interface PermissionGroup {
    module: string
    permissions: string[]
}

interface PermissionMatrixProps {
    groups: PermissionGroup[]
    selectedPermissions: string[]
    readOnly?: boolean
    disabled?: boolean
    onChange?: (permissions: string[]) => void
}

export default function PermissionMatrix({
    groups,
    selectedPermissions,
    readOnly = false,
    disabled = false,
    onChange,
}: PermissionMatrixProps) {
    const allPermissions = groups.flatMap((group) => group.permissions)

    const togglePermission = (permission: string, checked: boolean) => {
        const nextPermissions = checked
            ? Array.from(new Set([...selectedPermissions, permission]))
            : selectedPermissions.filter((item) => item !== permission)

        onChange?.(nextPermissions)
    }

    const toggleGroup = (permissions: string[], checked: boolean) => {
        const nextPermissions = checked
            ? Array.from(new Set([...selectedPermissions, ...permissions]))
            : selectedPermissions.filter((item) => !permissions.includes(item))

        onChange?.(nextPermissions)
    }

    const selectAll = () => {
        onChange?.(Array.from(new Set(allPermissions)))
    }

    const clearAll = () => {
        onChange?.([])
    }

    return (
        <div className="space-y-4">
            {!readOnly && (
                <div className="flex flex-wrap items-center gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onClick={selectAll}
                        disabled={disabled}
                    >
                        Select all permissions
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onClick={clearAll}
                        disabled={disabled || selectedPermissions.length === 0}
                    >
                        Clear all
                    </Button>
                </div>
            )}

            <div className="space-y-3">
                {groups.map((group) => (
                    <PermissionGroupCard
                        key={group.module}
                        module={group.module}
                        permissions={group.permissions}
                        selectedPermissions={selectedPermissions}
                        readOnly={readOnly}
                        disabled={disabled}
                        onTogglePermission={togglePermission}
                        onToggleGroup={toggleGroup}
                    />
                ))}
            </div>
        </div>
    )
}

