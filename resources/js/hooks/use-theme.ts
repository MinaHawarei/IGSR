import { useCallback, useSyncExternalStore } from 'react';

export type Theme = 'light' | 'dark';

export const THEME_STORAGE_KEY = 'igsr-theme';
const LEGACY_THEME_STORAGE_KEY = 'appearance';
const THEME_CHANGE_EVENT = 'igsr-theme-change';
const DEFAULT_THEME: Theme = 'light';

let currentTheme: Theme = DEFAULT_THEME;
let isInitialized = false;

const isTheme = (value: unknown): value is Theme =>
    value === 'light' || value === 'dark';

const readLocalStorage = (key: string): string | null => {
    if (typeof window === 'undefined') {
        return null;
    }

    try {
        return window.localStorage.getItem(key);
    } catch {
        return null;
    }
};

const writeLocalStorage = (key: string, value: string) => {
    if (typeof window === 'undefined') {
        return;
    }

    try {
        window.localStorage.setItem(key, value);
    } catch {
        // Ignore write errors (for example, disabled storage).
    }
};

const readStoredTheme = (): Theme | null => {
    const storedTheme = readLocalStorage(THEME_STORAGE_KEY);

    if (isTheme(storedTheme)) {
        return storedTheme;
    }

    const legacyTheme = readLocalStorage(LEGACY_THEME_STORAGE_KEY);

    return isTheme(legacyTheme) ? legacyTheme : null;
};

const readDocumentTheme = (): Theme => {
    if (typeof document === 'undefined') {
        return DEFAULT_THEME;
    }

    return document.documentElement.classList.contains('dark')
        ? 'dark'
        : 'light';
};

const applyTheme = (theme: Theme) => {
    if (typeof document === 'undefined') {
        return;
    }

    const root = document.documentElement;

    root.classList.toggle('dark', theme === 'dark');
    root.style.colorScheme = theme;
};

const dispatchThemeChange = () => {
    if (typeof window === 'undefined') {
        return;
    }

    window.dispatchEvent(new Event(THEME_CHANGE_EVENT));
};

const resolveTheme = (): Theme => readStoredTheme() ?? readDocumentTheme();

const commitTheme = (theme: Theme, persist = true) => {
    currentTheme = theme;
    applyTheme(theme);

    if (persist) {
        writeLocalStorage(THEME_STORAGE_KEY, theme);
    }

    dispatchThemeChange();
};

const ensureThemeInitialized = (): Theme => {
    if (!isInitialized) {
        isInitialized = true;
        commitTheme(resolveTheme());
    }

    return currentTheme;
};

const subscribe = (onStoreChange: () => void) => {
    if (typeof window === 'undefined') {
        return () => {};
    }

    const handleThemeChange = () => onStoreChange();
    const handleStorageChange = (event: StorageEvent) => {
        if (
            event.key !== THEME_STORAGE_KEY &&
            event.key !== LEGACY_THEME_STORAGE_KEY
        ) {
            return;
        }

        const nextTheme = resolveTheme();

        if (nextTheme === currentTheme) {
            return;
        }

        currentTheme = nextTheme;
        applyTheme(nextTheme);
        onStoreChange();
    };

    window.addEventListener(THEME_CHANGE_EVENT, handleThemeChange);
    window.addEventListener('storage', handleStorageChange);

    return () => {
        window.removeEventListener(THEME_CHANGE_EVENT, handleThemeChange);
        window.removeEventListener('storage', handleStorageChange);
    };
};

const getSnapshot = () => ensureThemeInitialized();

const getServerSnapshot = (): Theme => DEFAULT_THEME;

export const setTheme = (theme: Theme) => {
    const activeTheme = ensureThemeInitialized();

    if (activeTheme === theme) {
        return;
    }

    commitTheme(theme);
};

export const toggleTheme = () => {
    const activeTheme = ensureThemeInitialized();
    setTheme(activeTheme === 'dark' ? 'light' : 'dark');
};

export const initializeTheme = (): Theme => ensureThemeInitialized();

export function useTheme() {
    const theme = useSyncExternalStore(subscribe, getSnapshot, getServerSnapshot);

    const onSetTheme = useCallback((nextTheme: Theme) => {
        setTheme(nextTheme);
    }, []);

    const onToggleTheme = useCallback(() => {
        toggleTheme();
    }, []);

    return {
        theme,
        isDark: theme === 'dark',
        setTheme: onSetTheme,
        toggleTheme: onToggleTheme,
    } as const;
}
