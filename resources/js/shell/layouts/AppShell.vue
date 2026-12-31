<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { Alert, AppShell, ConfirmHost, GlobalSearch, NavTree, provideConfirm, provideIcons } from '@cape-ui/cape-ui/vue';
import { computed, onBeforeUnmount, ref, shallowReactive, watch, watchEffect } from 'vue';
import BrandMark from '../components/BrandMark.vue';
import NotificationBell from '../components/NotificationBell.vue';
import UserMenu from '../components/UserMenu.vue';
import { useAppearance } from '../composables/useAppearance.js';
import { useShell } from '../composables/useShell.js';
import { installUnsavedChangesGuard } from '../composables/useUnsavedChanges.js';
import { iconFromMarkup } from '../support/icon.js';
import { applyPrimary } from '../support/primary.js';

const { shell, user, app, flash, meta, url, locale, labels } = useShell();

const { appearance, set: setAppearance } = useAppearance(shell.value.preferences.appearance, () => shell.value.preferencesUrl);

const confirm = provideConfirm().ask;

onBeforeUnmount(installUnsavedChangesGuard(() => confirm({
    title: labels.unsavedTitle,
    message: labels.unsavedMessage,
    confirmLabel: labels.unsavedDiscard,
    cancelLabel: labels.unsavedKeep,
    variant: 'danger',
})));

const navigationOpen = ref(false);
const dismissed = ref([]);

const ALERT_ICONS = {
    success: 'cape:outline:check-circle',
    danger: 'cape:outline:exclamation-triangle',
};

const navigationGroups = computed(() => [{
    label: labels.menu,
    items: shell.value.navigation.map((item) => ({ label: item.label, href: item.url, icon: item.url })),
}]);

const navigationIcons = shallowReactive({});

provideIcons(navigationIcons);

function pathOf(address) {
    return new URL(address, window.location.origin).pathname.replace(/\/$/, '');
}

const currentNavigation = computed(() => {
    const activePaths = [url.value, ...(meta.value?.breadcrumbs ?? []).map((crumb) => crumb.url)].map(pathOf);

    return shell.value.navigation.find((item) => activePaths.includes(pathOf(item.url)))?.url ?? '';
});

const alerts = computed(() => [
    { variant: 'success', message: flash.value.success },
    { variant: 'danger', message: flash.value.error },
].filter((alert) => alert.message && !dismissed.value.includes(alert.message)));

watch(flash, () => (dismissed.value = []));
watch(url, () => (navigationOpen.value = false));
watchEffect(() => shell.value.navigation.forEach((item) => (navigationIcons[item.url] = iconFromMarkup(item.icon))));
watchEffect(() => applyPrimary(shell.value.panel.primary));

function openNavigationItem(item, event) {
    event.preventDefault();
    navigationOpen.value = false;
    router.visit(item.href);
}
</script>

<template>
    <Head :title="meta?.title ?? ''" />

    <div>
        <a
            href="#shell-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-cape-control focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-medium focus:text-cape-neutral-900 focus:ring-2 focus:ring-cape-primary-500 dark:focus:bg-cape-neutral-900 dark:focus:text-white"
        >
            {{ labels.skipToContent }}
        </a>

        <AppShell v-model:navigation-open="navigationOpen">
            <template #header>
                <div class="flex items-center gap-3">
                    <Link
                        :href="shell.panel.homeUrl"
                        class="flex min-w-0 shrink-0 items-center gap-2.5 rounded-cape-control focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500"
                    >
                        <BrandMark />
                        <span class="hidden truncate text-sm font-semibold text-cape-neutral-900 sm:block dark:text-white">{{ app.name }}</span>
                    </Link>

                    <div class="flex min-w-0 flex-1 justify-center">
                        <div v-if="shell.searchUrl" class="w-full max-w-md">
                            <GlobalSearch :search-url="shell.searchUrl" :recent-key="`shell.search.recent.${user.id}`" />
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-4">
                        <NotificationBell v-if="shell.notifications" :notifications="shell.notifications" :labels="labels" :locale="locale" />
                        <UserMenu
                            :user="user"
                            :account-url="shell.accountUrl"
                            :logout-url="shell.logoutUrl"
                            :appearance="appearance"
                            :labels="labels"
                            @appearance="setAppearance"
                        />
                    </div>
                </div>
            </template>

            <template v-if="shell.navigation.length > 0" #sidebar>
                <NavTree :groups="navigationGroups" :current="currentNavigation" :label="labels.navigation" highlight-color="neutral" text-color="neutral" @navigate="openNavigationItem" />
            </template>

            <div id="shell-content" tabindex="-1" class="space-y-4 focus:outline-none" style="--table-float-top: 3.5rem">
                <Alert
                    v-for="alert in alerts"
                    :key="alert.message"
                    :variant="alert.variant"
                    :icon="ALERT_ICONS[alert.variant]"
                    :description="alert.message"
                    :close-label="labels.dismiss"
                    @close="dismissed.push(alert.message)"
                />

                <slot />
            </div>
        </AppShell>

        <ConfirmHost />
    </div>
</template>
