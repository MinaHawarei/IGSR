import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible'
import { ChevronDown, ChevronUp } from 'lucide-react'
import { useMemo, useState } from 'react'

interface PermissionGroupCardProps {
    module: string
    permissions: string[]
    selectedPermissions: string[]
    readOnly?: boolean
    disabled?: boolean
    onTogglePermission?: (permission: string, checked: boolean) => void
    onToggleGroup?: (permissions: string[], checked: boolean) => void
}

export default function PermissionGroupCard({
    module,
    permissions,
    selectedPermissions,
    readOnly = false,
    disabled = false,
    onTogglePermission,
    onToggleGroup,
}: PermissionGroupCardProps) {
    const [open, setOpen] = useState(true)

    const selectedInGroup = useMemo(
        () =>
            permissions.filter((permission) => selectedPermissions.includes(permission)),
        [permissions, selectedPermissions],
    )

    const allSelected =
        permissions.length > 0 && selectedInGroup.length === permissions.length

    return (
        <Card className="gap-0 py-0">
            <Collapsible open={open} onOpenChange={setOpen}>
                <CardHeader className="py-4">
                    <div className="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div>
                            <CardTitle className="text-base">{module}</CardTitle>
                            <CardDescription>
                                {selectedInGroup.length} / {permissions.length} selected
                            </CardDescription>
                        </div>

                        <div className="flex items-center gap-2">
                            {!readOnly && onToggleGroup && (
                                <>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        onClick={() => onToggleGroup(permissions, true)}
                                        disabled={disabled}
                                    >
                                        Select all
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        onClick={() => onToggleGroup(permissions, false)}
                                        disabled={disabled || !allSelected}
                                    >
                                        Clear
                                    </Button>
                                </>
                            )}
                            <CollapsibleTrigger asChild>
                                <Button type="button" variant="ghost" size="icon">
                                    {open ? (
                                        <ChevronUp className="h-4 w-4" />
                                    ) : (
                                        <ChevronDown className="h-4 w-4" />
                                    )}
                                </Button>
                            </CollapsibleTrigger>
                        </div>
                    </div>
                </CardHeader>

                <CollapsibleContent>
                    <CardContent className="pb-4">
                        <div className="grid grid-cols-1 gap-2 md:grid-cols-2">
                            {permissions.map((permission) => {
                                const checked = selectedPermissions.includes(permission)

                                if (readOnly) {
                                    if (!checked) {
                                        return null
                                    }

                                    return (
                                        <Badge
                                            key={permission}
                                            variant="secondary"
                                            className="justify-start"
                                        >
                                            {permission}
                                        </Badge>
                                    )
                                }

                                return (
                                    <label
                                        key={permission}
                                        className={`flex items-center gap-2 rounded-md border px-3 py-2 text-sm ${
                                            disabled
                                                ? 'cursor-not-allowed opacity-70'
                                                : 'cursor-pointer'
                                        }`}
                                    >
                                        <input
                                            type="checkbox"
                                            checked={checked}
                                            disabled={disabled}
                                            onChange={(event) =>
                                                onTogglePermission?.(
                                                    permission,
                                                    event.target.checked,
                                                )
                                            }
                                        />
                                        <span className="break-all">{permission}</span>
                                    </label>
                                )
                            })}
                            {readOnly && selectedInGroup.length === 0 && (
                                <span className="text-sm text-muted-foreground">
                                    No permissions assigned in this module.
                                </span>
                            )}
                        </div>
                    </CardContent>
                </CollapsibleContent>
            </Collapsible>
        </Card>
    )
}

