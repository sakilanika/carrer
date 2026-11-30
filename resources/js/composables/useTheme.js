import { ref, watch } from 'vue';

const isDark = ref(false);
let initialised = false;

export function useTheme() {
    if (!initialised && typeof window !== 'undefined') {
        initialised = true;
        let stored = null;
        try {
            stored = localStorage.getItem('portfolio-theme');
        } catch {}
        isDark.value = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;

        watch(
            isDark,
            (enabled) => {
                document.documentElement.classList.toggle('dark', enabled);
                try {
                    localStorage.setItem('portfolio-theme', enabled ? 'dark' : 'light');
                } catch {}
            },
            { immediate: true },
        );
    }

    const toggle = () => {
        isDark.value = !isDark.value;
    };

    return { isDark, toggle };
}
