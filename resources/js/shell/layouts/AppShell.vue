<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ConfirmHost, IconButton, provideConfirm } from '@aaix/laravel-islands/vue/helpers';
import { computed, onBeforeUnmount, ref, watch, watchEffect } from 'vue';
import Alert from '../components/Alert.vue';
import NotificationBell from '../components/NotificationBell.vue';
import SearchBox from '../components/SearchBox.vue';
import Sidebar from '../components/Sidebar.vue';
import UserMenu from '../components/UserMenu.vue';
import { useAppearance } from '../composables/useAppearance.js';
import { useShell } from '../composables/useShell.js';
import { installUnsavedChangesGuard } from '../composables/useUnsavedChanges.js';
import IconBars3 from '../icons/IconBars3.vue';
import IconXMark from '../icons/IconXMark.vue';
import { requestJson } from '../support/http.js';
import { CHROME_BUTTON } from '../support/chrome.js';
import { applyPrimary } from '../support/primary.js';

const DESKTOP = '(min-width: 1024px)';

const { shell, user, app, flash, meta, url, locale, labels } = useShell();

const { appearance, set: setAppearance } = useAppearance(shell.value.preferences.appearance, () => shell.value.preferencesUrl);

const confirm = provideConfirm().ask;

onBeforeUnmount(installUnsavedChangesGuard(() => confirm({
    title: labels.unsavedTitle,
    message: labels.unsavedMessage,
    confirmLabel: labels.unsavedDiscard,
    cancelLabel: labels.unsavedKeep,
    tone: 'danger',
})));

const collapsed = ref(shell.value.preferences.sidebar === 'collapsed');
const drawerOpen = ref(false);
const dismissed = ref([]);

const hasSidebar = computed(() => shell.value.navigation.length > 0);

const activeUrls = computed(() => [url.value, ...(meta.value?.breadcrumbs ?? []).map((crumb) => crumb.url)]);

const alerts = computed(() => [
    { tone: 'success', message: flash.value.success },
    { tone: 'danger', message: flash.value.error },
].filter((alert) => alert.message && !dismissed.value.includes(alert.message)));

watch(flash, () => (dismissed.value = []));
watch(url, () => (drawerOpen.value = false));
watchEffect(() => applyPrimary(shell.value.panel.primary));

function toggleSidebar() {
    if (!window.matchMedia(DESKTOP).matches) {
        drawerOpen.value = !drawerOpen.value;

        return;
    }

    collapsed.value = !collapsed.value;

    requestJson(shell.value.preferencesUrl, 'PATCH', {
        key: 'sidebar',
        value: collapsed.value ? 'collapsed' : 'expanded',
    }).catch(() => {});
}
</script>

<template>
    <Head :title="meta?.title ?? ''" />

    <div class="min-h-screen">
        <a
            href="#shell-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-lg focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-medium focus:text-gray-900 focus:ring-2 focus:ring-primary-500 dark:focus:bg-gray-900 dark:focus:text-white"
        >
            {{ labels.skipToContent }}
        </a>

        <div class="flex">
            <aside
                v-if="hasSidebar"
                class="sticky top-0 hidden h-screen shrink-0 flex-col overflow-y-auto border-r border-gray-200 transition-[width,padding] duration-200 ease-out lg:flex dark:border-white/10"
                :class="collapsed ? 'w-[4.5rem] px-[1.125rem]' : 'w-44 px-2 min-[1920px]:w-80 min-[1920px]:px-3'"
            >
                <div class="flex h-14 shrink-0 items-center gap-2">
                    <IconButton
                        :label="labels.toggleSidebar"
                        size="lg"
                        tone="plain"
                        class="group relative"
                        :class="CHROME_BUTTON"
                        :aria-expanded="!collapsed"
                        @click="toggleSidebar"
                    >
                        <span
                            class="absolute inset-1 rounded-lg bg-primary-600 transition-opacity duration-150 group-hover:opacity-0 group-focus-visible:opacity-0"
                            aria-hidden="true"
                        ></span>
                        <IconBars3 class="opacity-0 transition-opacity duration-150 group-hover:opacity-100 group-focus-visible:opacity-100" />
                    </IconButton>
                    <Link
                        v-if="!collapsed"
                        :href="shell.panel.homeUrl"
                        class="min-w-0 truncate rounded-lg text-sm font-semibold text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-white"
                    >
                        {{ app.name }}
                    </Link>
                </div>
                <Sidebar class="pt-2" :items="shell.navigation" :active-urls="activeUrls" :collapsed="collapsed" :label="labels.navigation" />
            </aside>

            <div class="min-w-0 flex-1">
                <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-gray-200 px-3 dark:border-white/10">
                    <div class="absolute inset-0 -z-10 bg-white/70 backdrop-blur-md dark:bg-gray-900/70" aria-hidden="true"></div>
                    <div class="flex shrink-0 items-center gap-2" :class="hasSidebar ? 'lg:hidden' : ''">
                        <IconButton
                            v-if="hasSidebar"
                            :label="labels.toggleSidebar"
                            size="lg"
                            tone="plain"
                            :class="CHROME_BUTTON"
                            :aria-expanded="drawerOpen"
                            @click="toggleSidebar"
                        >
                            <IconBars3 />
                        </IconButton>
                        <Link
                            :href="shell.panel.homeUrl"
                            class="flex min-w-0 items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500"
                        >
                            <span class="h-7 w-7 shrink-0 rounded-lg bg-primary-600" aria-hidden="true"></span>
                            <span class="hidden truncate text-sm font-semibold text-gray-900 sm:block dark:text-white">{{ app.name }}</span>
                        </Link>
                    </div>

                    <div class="flex min-w-0 flex-1 justify-center">
                        <SearchBox v-if="shell.searchUrl" :url="shell.searchUrl" :labels="labels" />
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
                </header>

                <main
                    id="shell-content"
                    tabindex="-1"
                    class="min-h-[calc(100vh-3.5rem)] bg-white p-4 focus:outline-none sm:p-6 dark:bg-gray-900"
                    style="--table-float-top: 3.5rem"
                >
                    <div class="space-y-4">
                        <Alert
                            v-for="alert in alerts"
                            :key="alert.message"
                            :tone="alert.tone"
                            :dismiss-label="labels.dismiss"
                            @dismiss="dismissed.push(alert.message)"
                        >
                            {{ alert.message }}
                        </Alert>

                        <slot />
                    </div>
                </main>
            </div>
        </div>

        <Transition
            enter-active-class="transition-opacity duration-200 ease-out"
            enter-from-class="opacity-0"
            leave-active-class="transition-opacity duration-150 ease-in"
            leave-to-class="opacity-0"
        >
            <div v-if="drawerOpen" class="fixed inset-0 z-30 bg-gray-900/40 lg:hidden dark:bg-black/60" @click="drawerOpen = false"></div>
        </Transition>

        <Transition
            enter-active-class="transition-transform duration-200 ease-out"
            enter-from-class="-translate-x-full"
            leave-active-class="transition-transform duration-150 ease-in"
            leave-to-class="-translate-x-full"
        >
            <aside
                v-if="drawerOpen"
                class="fixed inset-y-0 left-0 z-30 flex w-80 max-w-[85vw] flex-col gap-2 bg-gray-100 p-3 shadow-xl lg:hidden dark:bg-gray-950"
                @keydown.esc="drawerOpen = false"
            >
                <div class="flex h-9 items-center justify-between gap-2 pl-1">
                    <span class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ app.name }}</span>
                    <IconButton :label="labels.closeSidebar" size="lg" tone="plain" :class="CHROME_BUTTON" @click="drawerOpen = false">
                        <IconXMark />
                    </IconButton>
                </div>
                <Sidebar :items="shell.navigation" :active-urls="activeUrls" :label="labels.navigation" @navigate="drawerOpen = false" />
            </aside>
        </Transition>

        <ConfirmHost />
    </div>
</template>
