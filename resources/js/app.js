import './echo';
import { startLiveReload } from './live-reload';

if (__WATCH_BUILD__) {
    // Through a variable, because Vite rewrites a literal new URL('…', import.meta.url) into an asset import.
    const bundleUrl = import.meta.url;
    startLiveReload(new URL('../manifest.json', bundleUrl));
}
