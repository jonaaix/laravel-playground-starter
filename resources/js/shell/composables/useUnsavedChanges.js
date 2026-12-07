import { router } from '@inertiajs/vue3';
import { onBeforeUnmount } from 'vue';

const guards = new Set();

let leaving = false;

function hasUnsavedChanges() {
    return [...guards].some((isDirty) => isDirty());
}

function leavesThePage(visit) {
    return visit.method === 'get' && !visit.prefetch && visit.only.length === 0 && visit.url.pathname !== window.location.pathname;
}

export function installUnsavedChangesGuard(confirmLeave) {
    const stopBefore = router.on('before', (event) => {
        const { visit } = event.detail;

        if (leaving || !leavesThePage(visit) || !hasUnsavedChanges()) {
            return;
        }

        event.preventDefault();

        confirmLeave().then((accepted) => {
            if (!accepted) {
                return;
            }

            leaving = true;
            router.visit(visit.url, { onFinish: () => (leaving = false) });
        });
    });

    const onBeforeUnload = (event) => {
        if (hasUnsavedChanges()) {
            event.preventDefault();
        }
    };

    window.addEventListener('beforeunload', onBeforeUnload);

    return () => {
        stopBefore();
        window.removeEventListener('beforeunload', onBeforeUnload);
    };
}

export function useUnsavedChanges(isDirty) {
    guards.add(isDirty);
    onBeforeUnmount(() => guards.delete(isDirty));
}
