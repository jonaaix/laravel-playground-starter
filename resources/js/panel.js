import './echo';
import { startLiveReload } from './live-reload';

import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import { createTranslator, installShell, layoutFor } from '@shell';
import { shellLabels } from './shell-labels';
import signInArtwork from '../images/auth/sign-in.webp';
import logo from '../images/brand/logo.svg';

const pages = import.meta.glob('../../app/{Pages,Modules}/**/*.page.vue');

createInertiaApp({
    title: (title, page) => [title, page?.props?.app?.name].filter(Boolean).join(' · '),
    resolve: async (name) => {
        const load = pages[`../../app/${name}.page.vue`];

        if (!load) {
            throw new Error(`Page not found: ${name}`);
        }

        return (await load()).default;
    },
    layout: (name, page) => layoutFor(name, page),
    setup({ el, App, props, plugin }) {
        const shared = props.initialPage.props;
        const t = createTranslator(shared.translations);

        const app = createApp({ render: () => h(App, props) }).use(plugin);

        installShell(app, {
            labels: shellLabels(t),
            locale: shared.locale,
            t,
            brand: { logo, artwork: signInArtwork },
        });

        app.mount(el);
    },
    progress: { color: 'var(--color-primary-500)', delay: 150 },
});

if (__WATCH_BUILD__) {
    // Through a variable, because Vite rewrites a literal new URL('…', import.meta.url) into an asset import.
    const bundleUrl = import.meta.url;
    startLiveReload(new URL('../manifest.json', bundleUrl));
}
