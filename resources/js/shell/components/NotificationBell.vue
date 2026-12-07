<script setup>
import { router } from '@inertiajs/vue3';
import { Popover, vRipple } from '@aaix/laravel-islands/vue/helpers';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import IconBell from '../icons/IconBell.vue';
import { requestJson } from '../support/http.js';
import { relativeTime } from '../support/time.js';
import MarkupIcon from './MarkupIcon.vue';

const props = defineProps({
    notifications: { type: Object, required: true },
    labels: { type: Object, required: true },
    locale: { type: String, default: undefined },
});

const PANEL_WIDTH = 360;

const trigger = ref(null);
const open = ref(false);
const loading = ref(false);
const failed = ref(false);
const items = ref([]);
const unread = ref(props.notifications.unread);

watch(() => props.notifications.unread, (count) => (unread.value = count));

function onArrival() {
    unread.value += 1;

    if (open.value) {
        load();
    }
}

onMounted(() => window.Echo?.private(props.notifications.channel).notification(onArrival));
onBeforeUnmount(() => window.Echo?.leave(props.notifications.channel));

async function load() {
    loading.value = true;
    failed.value = false;

    try {
        const { data } = await requestJson(props.notifications.indexUrl);

        items.value = data.items;
        unread.value = data.unread;
    } catch {
        failed.value = true;
    } finally {
        loading.value = false;
    }
}

function toggle() {
    open.value = !open.value;

    if (open.value) {
        load();
    }
}

async function openItem(item) {
    if (!item.read) {
        item.read = true;
        unread.value = Math.max(0, unread.value - 1);

        requestJson(props.notifications.readUrl.replace('__ID__', item.id), 'POST')
            .then(({ data }) => (unread.value = data.unread))
            .catch(() => {});
    }

    if (item.url) {
        open.value = false;
        router.visit(item.url);
    }
}

async function markAllAsRead() {
    const previous = items.value.map((item) => item.read);

    items.value.forEach((item) => (item.read = true));
    unread.value = 0;

    try {
        await requestJson(props.notifications.readAllUrl, 'POST');
    } catch {
        items.value.forEach((item, index) => (item.read = previous[index]));
        load();
    }
}
</script>

<template>
    <div class="relative">
        <button
            ref="trigger"
            v-ripple
            type="button"
            class="grid h-9 w-9 place-items-center rounded-lg text-gray-600 transition-colors hover:bg-gray-200/70 hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-gray-400 dark:hover:bg-white/10 dark:hover:text-white"
            :class="open ? 'bg-gray-200/70 text-gray-900 dark:bg-white/10 dark:text-white' : ''"
            :aria-label="unread > 0 ? `${labels.notifications} – ${labels.notificationsUnread.replace(':count', unread)}` : labels.notifications"
            aria-haspopup="dialog"
            :aria-expanded="open"
            @click="toggle"
        >
            <IconBell class="h-5 w-5" />
        </button>
        <span
            v-if="unread > 0"
            class="pointer-events-none absolute left-[1.375rem] top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-red-500 px-1 text-[10px] font-semibold tabular-nums leading-none text-white ring-2 ring-gray-100 dark:ring-gray-950"
            aria-hidden="true"
        >
            {{ unread > 99 ? '99+' : unread }}
        </span>
    </div>

    <Popover :anchor="trigger" :open="open" :width="PANEL_WIDTH" :offset="8" align="end" @close="open = false">
        <section role="dialog" :aria-label="labels.notifications">
            <header class="flex h-11 items-center justify-between gap-3 border-b border-gray-200 px-4 dark:border-white/10">
                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">{{ labels.notifications }}</h2>
                <button
                    v-if="unread > 0"
                    type="button"
                    class="rounded text-sm font-medium text-primary-600 hover:text-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-primary-400"
                    @click="markAllAsRead"
                >
                    {{ labels.markAllAsRead }}
                </button>
            </header>

            <div class="max-h-[26rem] min-h-24 overflow-y-auto">
                <div v-if="failed" class="flex items-center justify-between gap-3 px-4 py-4 text-sm text-red-700 dark:text-red-400">
                    <span>{{ labels.notificationsFailed }}</span>
                    <button type="button" class="font-medium underline-offset-2 hover:underline" @click="load">{{ labels.retry }}</button>
                </div>

                <div v-else-if="loading && items.length === 0" class="space-y-3 px-4 py-4" aria-busy="true">
                    <div v-for="row in 3" :key="row" class="flex gap-3">
                        <div class="h-5 w-5 animate-pulse rounded bg-gray-100 dark:bg-white/5"></div>
                        <div class="flex-1 space-y-1.5">
                            <div class="h-4 w-2/3 animate-pulse rounded bg-gray-100 dark:bg-white/5"></div>
                            <div class="h-3 w-1/3 animate-pulse rounded bg-gray-100 dark:bg-white/5"></div>
                        </div>
                    </div>
                </div>

                <p v-else-if="items.length === 0" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    {{ labels.notificationsEmpty }}
                </p>

                <ul v-else class="divide-y divide-gray-100 dark:divide-white/5">
                    <li v-for="item in items" :key="item.id">
                        <button
                            type="button"
                            class="flex w-full items-start gap-3 px-4 py-3 text-left transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary-500"
                            :class="item.read
                                ? 'hover:bg-gray-50 dark:hover:bg-white/5'
                                : 'bg-primary-50 hover:bg-primary-100/70 dark:bg-primary-500/10 dark:hover:bg-primary-500/15'"
                            @click="openItem(item)"
                        >
                            <MarkupIcon
                                :svg="item.icon"
                                class="mt-0.5 h-5 w-5"
                                :class="item.read ? 'text-gray-400 dark:text-gray-500' : 'text-primary-600 dark:text-primary-400'"
                            />
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm text-gray-900 dark:text-white" :class="item.read ? '' : 'font-medium'">{{ item.title }}</span>
                                <span v-if="item.body" class="block text-sm text-gray-600 dark:text-gray-400">{{ item.body }}</span>
                                <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ relativeTime(item.createdAt, locale) }}</span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </section>
    </Popover>
</template>
