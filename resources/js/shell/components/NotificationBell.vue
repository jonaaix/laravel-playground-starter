<script setup>
import { router } from '@inertiajs/vue3';
import { Button, IconButton, Popover, Skeleton } from '@cape-ui/cape-ui/vue';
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
    <div ref="trigger" class="relative">
        <IconButton
            :label="unread > 0 ? `${labels.notifications} – ${labels.notificationsUnread.replace(':count', unread)}` : labels.notifications"
            size="lg"
            :variant="open ? 'active' : 'quiet'"
            :tooltip="!open"
            aria-haspopup="dialog"
            :aria-expanded="open"
            @click="toggle"
        >
            <IconBell />
        </IconButton>
        <span
            v-if="unread > 0"
            class="pointer-events-none absolute left-[1.375rem] top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-cape-danger-600 px-1 text-[10px] font-semibold tabular-nums leading-none text-white ring-2 ring-white dark:ring-cape-neutral-950"
            aria-hidden="true"
        >
            {{ unread > 99 ? '99+' : unread }}
        </span>
    </div>

    <Popover :anchor="trigger" :open="open" :width="PANEL_WIDTH" :offset="8" align="end" @close="open = false">
        <section role="dialog" :aria-label="labels.notifications">
            <header class="flex h-11 items-center justify-between gap-3 border-b border-cape-neutral-200 px-4 dark:border-white/10">
                <h2 class="text-sm font-semibold text-cape-neutral-900 dark:text-white">{{ labels.notifications }}</h2>
                <Button v-if="unread > 0" variant="ghost" size="sm" class="-mr-2" @click="markAllAsRead">{{ labels.markAllAsRead }}</Button>
            </header>

            <div class="max-h-[26rem] min-h-24 overflow-y-auto">
                <div v-if="failed" class="flex items-center justify-between gap-3 px-4 py-4 text-sm text-cape-danger-700 dark:text-cape-danger-400">
                    <span>{{ labels.notificationsFailed }}</span>
                    <Button variant="outlined" size="sm" @click="load">{{ labels.retry }}</Button>
                </div>

                <div v-else-if="loading && items.length === 0" class="space-y-3 px-4 py-4" aria-busy="true">
                    <div v-for="row in 3" :key="row" class="flex gap-3">
                        <Skeleton :width="20" :height="20" />
                        <Skeleton variant="text" :lines="2" class="flex-1" />
                    </div>
                </div>

                <p v-else-if="items.length === 0" class="px-4 py-8 text-center text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
                    {{ labels.notificationsEmpty }}
                </p>

                <ul v-else class="divide-y divide-cape-neutral-100 dark:divide-white/5">
                    <li v-for="item in items" :key="item.id">
                        <button
                            type="button"
                            class="flex w-full items-start gap-3 px-4 py-3 text-left transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-cape-primary-500"
                            :class="item.read
                                ? 'hover:bg-cape-neutral-50 dark:hover:bg-white/5'
                                : 'bg-cape-primary-50 hover:bg-cape-primary-100/70 dark:bg-cape-primary-500/10 dark:hover:bg-cape-primary-500/15'"
                            @click="openItem(item)"
                        >
                            <MarkupIcon
                                :svg="item.icon"
                                class="mt-0.5 h-5 w-5"
                                :class="item.read ? 'text-cape-neutral-400 dark:text-cape-neutral-500' : 'text-cape-primary-600 dark:text-cape-primary-400'"
                            />
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm text-cape-neutral-900 dark:text-white" :class="item.read ? '' : 'font-medium'">{{ item.title }}</span>
                                <span v-if="item.body" class="block text-sm text-cape-neutral-600 dark:text-cape-neutral-400">{{ item.body }}</span>
                                <span class="mt-0.5 block text-xs text-cape-neutral-500 dark:text-cape-neutral-400">{{ relativeTime(item.createdAt, locale) }}</span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </section>
    </Popover>
</template>
