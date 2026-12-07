// The helpers read their translations from this key, and the package does not export it.
import { ISLAND_KEY } from '../../../vendor/aaix/laravel-islands/resources/js/vue/context.js';
import { resolveTheme, THEME_KEY } from '@aaix/laravel-islands/vue/helpers';
import { router } from '@inertiajs/vue3';
import AppShell from './layouts/AppShell.vue';
import AuthShell from './layouts/AuthShell.vue';
import { SHELL_LABELS_KEY, SHELL_LOCALE_KEY } from './context.js';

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

export function installShell(app, { labels, locale, translations = {}, theme = undefined }) {
    keepCsrfTokenCurrent();

    app.provide(SHELL_LABELS_KEY, labels);
    app.provide(SHELL_LOCALE_KEY, locale);
    app.provide(THEME_KEY, resolveTheme(theme));
    app.provide(ISLAND_KEY, { props: {}, _island: { translations, subscriptions: {}, locale } });
}

export { createTranslator } from './support/translator.js';
export { requestJson } from './support/http.js';
export { useShell, useShellLabels } from './composables/useShell.js';
export { useAppearance } from './composables/useAppearance.js';
export { useUnsavedChanges } from './composables/useUnsavedChanges.js';
export { default as AppShell } from './layouts/AppShell.vue';
export { default as AuthShell } from './layouts/AuthShell.vue';
export { default as PageHeader } from './components/PageHeader.vue';
export { default as Alert } from './components/Alert.vue';
export { default as Avatar } from './components/Avatar.vue';
export { default as MarkupIcon } from './components/MarkupIcon.vue';
