import { useTheme } from '@/hooks/use-theme';
import { cn } from '@/lib/utils';
import { Moon, Sun } from 'lucide-react';
import { type ComponentProps } from 'react';

type ThemeToggleProps = Omit<
    ComponentProps<'button'>,
    'children' | 'onClick' | 'type'
>;

export function ThemeToggle({ className, ...props }: ThemeToggleProps) {
    const { theme, isDark, toggleTheme } = useTheme();
    const nextThemeLabel =
        theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';

    return (
        <button
            type="button"
            role="switch"
            aria-checked={isDark}
            onClick={toggleTheme}
            aria-label={nextThemeLabel}
            title={nextThemeLabel}
            className={cn(
                'group relative inline-flex h-8 w-14 shrink-0 items-center rounded-full border p-1 text-muted-foreground outline-none transition-colors duration-300 ease-in-out',
                'focus-visible:ring-2 focus-visible:ring-ring/70 focus-visible:ring-offset-2 focus-visible:ring-offset-background',
                'hover:text-foreground',
                isDark
                    ? 'border-border/80 bg-accent/80'
                    : 'border-border/80 bg-muted/90',
                className,
            )}
            {...props}
        >
            <span
                aria-hidden="true"
                className="pointer-events-none absolute inset-0 rounded-full bg-gradient-to-r from-transparent via-foreground/[0.03] to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
            />
            <Sun
                aria-hidden="true"
                className={cn(
                    'pointer-events-none absolute left-2 size-3.5 transition-all duration-300',
                    isDark ? 'scale-75 opacity-35' : 'scale-100 opacity-80',
                )}
            />
            <Moon
                aria-hidden="true"
                className={cn(
                    'pointer-events-none absolute right-2 size-3.5 transition-all duration-300',
                    isDark ? 'scale-100 opacity-80' : 'scale-75 opacity-35',
                )}
            />
            <span
                aria-hidden="true"
                className={cn(
                    'relative z-10 flex size-6 items-center justify-center rounded-full border border-border/80 bg-background shadow-sm transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]',
                    isDark ? 'translate-x-6' : 'translate-x-0',
                )}
            >
                <Sun
                    className={cn(
                        'absolute size-3.5 transition-all duration-300',
                        isDark
                            ? 'rotate-90 scale-0 opacity-0'
                            : 'rotate-0 scale-100 opacity-80',
                    )}
                />
                <Moon
                    className={cn(
                        'absolute size-3.5 transition-all duration-300',
                        isDark
                            ? 'rotate-0 scale-100 opacity-80'
                            : '-rotate-90 scale-0 opacity-0',
                    )}
                />
            </span>
            <span className="sr-only">{nextThemeLabel}</span>
        </button>
    );
}
