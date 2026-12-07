import { usePage } from '@inertiajs/vue3';
import { computed, inject } from 'vue';
import { SHELL_LABELS_KEY, SHELL_LOCALE_KEY } from '../context.js';

export function useShellLabels() {
    return inject(SHELL_LABELS_KEY, {});
}

export function useShell() {
    const page = usePage();

    return {
        shell: computed(() => page.props.shell ?? null),
        user: computed(() => page.props.auth?.user ?? null),
        app: computed(() => page.props.app ?? {}),
        flash: computed(() => page.props.flash ?? {}),
        meta: computed(() => page.props.page ?? null),
        url: computed(() => page.url),
        locale: inject(SHELL_LOCALE_KEY, undefined),
        labels: useShellLabels(),
    };
}
