import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Search, X } from 'lucide-react'
import { type FormEvent, type ReactNode } from 'react'

interface DataTableToolbarProps {
    search: string
    searchPlaceholder?: string
    processing?: boolean
    onSearchChange: (value: string) => void
    onSubmit: (event: FormEvent<HTMLFormElement>) => void
    onReset?: () => void
    children?: ReactNode
    actions?: ReactNode
}

export default function DataTableToolbar({
    search,
    searchPlaceholder = 'Search...',
    processing = false,
    onSearchChange,
    onSubmit,
    onReset,
    children,
    actions,
}: DataTableToolbarProps) {
    return (
        <form onSubmit={onSubmit} className="space-y-3 rounded-lg border p-4">
            <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div className="flex w-full items-center gap-2 lg:max-w-xl">
                    <div className="relative flex-1">
                        <Search className="text-muted-foreground absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2" />
                        <Input
                            value={search}
                            onChange={(event) => onSearchChange(event.target.value)}
                            placeholder={searchPlaceholder}
                            className="pl-9"
                        />
                    </div>
                    <Button type="submit" disabled={processing}>
                        Apply
                    </Button>
                    {onReset && (
                        <Button type="button" variant="outline" onClick={onReset}>
                            <X className="mr-1 h-4 w-4" />
                            Reset
                        </Button>
                    )}
                </div>
                {actions && <div className="flex items-center gap-2">{actions}</div>}
            </div>
            {children}
        </form>
    )
}

