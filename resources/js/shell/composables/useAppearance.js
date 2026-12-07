import { onBeforeUnmount, onMounted, ref } from 'vue';
import { requestJson } from '../support/http.js';

const SYSTEM = 'system';

function apply(appearance) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    document.documentElement.dataset.appearance = appearance;
    document.documentElement.classList.toggle('dark', appearance === 'dark' || (appearance === SYSTEM && prefersDark));
}

export function useAppearance(initial, preferencesUrl) {
    const appearance = ref(initial ?? SYSTEM);
    const media = window.matchMedia('(prefers-color-scheme: dark)');

    const followSystem = () => {
        if (appearance.value === SYSTEM) {
            apply(SYSTEM);
        }
    };

    onMounted(() => media.addEventListener('change', followSystem));
    onBeforeUnmount(() => media.removeEventListener('change', followSystem));

    async function set(value) {
        const previous = appearance.value;

        appearance.value = value;
        apply(value);

        try {
            await requestJson(preferencesUrl(), 'PATCH', { key: 'appearance', value });
        } catch {
            appearance.value = previous;
            apply(previous);
        }
    }

    return { appearance, set };
}
