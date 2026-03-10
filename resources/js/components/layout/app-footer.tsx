import { cn } from '@/lib/utils';
import { type ComponentProps } from 'react';

type AppFooterProps = ComponentProps<'footer'>;

export function AppFooter({ className, ...props }: AppFooterProps) {
    return (
        <footer
            className={cn(
                'mt-auto border-t border-sidebar-border/50 px-6 py-4 md:px-4',
                className,
            )}
            {...props}
        >
            <p className="text-center text-xs text-muted-foreground/90">
                &copy; 2026 Mina Hawarei. All rights reserved.
            </p>
        </footer>
    );
}
