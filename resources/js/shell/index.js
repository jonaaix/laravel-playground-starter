import { cape, createHttpClient } from '@cape-ui/cape-ui/vue';
import { router } from '@inertiajs/vue3';
import AppShell from './layouts/AppShell.vue';
import AuthShell from './layouts/AuthShell.vue';
import { SHELL_BRAND_KEY, SHELL_LABELS_KEY, SHELL_LOCALE_KEY } from './context.js';
import { csrfToken } from './support/http.js';

const GUEST_PAGES = /(^|\/)Auth\//;

export function layoutFor(name, page) {
    return page.props.auth?.user && page.props.shell && !GUEST_PAGES.test(name) ? AppShell : AuthShell;
}

function keepCsrfTokenCurrent() {
    router.on('navigate', (event) => {
        const token = event.detail.page.props.csrfToken;
        const meta = document.querySelector('meta[name="csrf-token"]');

        if (token && meta) {
            meta.content = token;
        }
    });
}

export function installShell(app, { labels, locale, t, theme = undefined, brand = {} }) {
    keepCsrfTokenCurrent();

    app.provide(SHELL_LABELS_KEY, labels);
    app.provide(SHELL_LOCALE_KEY, locale);
    app.provide(SHELL_BRAND_KEY, { logo: null, artwork: null, ...brand });

    app.use(cape, {
        theme,
        t,
        locale,
        http: createHttpClient({ headers: () => ({ 'X-CSRF-TOKEN': csrfToken() }) }),
        navigate: (url) => router.visit(url),
    });
}

export { createTranslator } from './support/translator.js';
export { requestJson } from './support/http.js';
export { useShell, useShellBrand, useShellLabels } from './composables/useShell.js';
export { useAppearance } from './composables/useAppearance.js';
export { useUnsavedChanges } from './composables/useUnsavedChanges.js';
export { default as AppShell } from './layouts/AppShell.vue';
export { default as AuthShell } from './layouts/AuthShell.vue';
export { default as PageHeader } from './components/PageHeader.vue';
export { default as MarkupIcon } from './components/MarkupIcon.vue';
