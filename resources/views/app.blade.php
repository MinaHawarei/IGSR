<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Restore the saved theme before React renders to avoid flash --}}
        <script>
            (function() {
                const root = document.documentElement;
                const storageKey = 'igsr-theme';
                const legacyKey = 'appearance';
                const isTheme = (value) => value === 'light' || value === 'dark';
                let theme = 'light';

                try {
                    const storedTheme = localStorage.getItem(storageKey);
                    const legacyTheme = localStorage.getItem(legacyKey);

                    if (isTheme(storedTheme)) {
                        theme = storedTheme;
                    } else if (isTheme(legacyTheme)) {
                        theme = legacyTheme;
                        localStorage.setItem(storageKey, theme);
                    }
                } catch (error) {
                    // Ignore storage failures and keep the default theme.
                }

                root.classList.toggle('dark', theme === 'dark');
                root.style.colorScheme = theme;
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/logo.png" sizes="any">
        <link rel="icon" href="/logo.png" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @viteReactRefresh
        @vite(['resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
