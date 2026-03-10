import { Badge } from '@/components/ui/badge'

interface RoleBadgeListProps {
    roles: string[]
    sensitiveRoles?: string[]
    maxVisible?: number
}

export default function RoleBadgeList({
    roles,
    sensitiveRoles = [],
    maxVisible = 3,
}: RoleBadgeListProps) {
    if (roles.length === 0) {
        return <span className="text-sm text-muted-foreground">No roles</span>
    }

    const visibleRoles = roles.slice(0, maxVisible)
    const remainingCount = roles.length - visibleRoles.length

    return (
        <div className="flex flex-wrap items-center gap-1.5">
            {visibleRoles.map((role) => (
                <Badge
                    key={role}
                    variant={sensitiveRoles.includes(role) ? 'destructive' : 'secondary'}
                    className="font-medium"
                >
                    {role}
                </Badge>
            ))}
            {remainingCount > 0 && (
                <Badge variant="outline">+{remainingCount}</Badge>
            )}
        </div>
    )
}

