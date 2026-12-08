<script setup>
import { router } from '@inertiajs/vue3';
import { Button, Skeleton } from '@aaix/laravel-islands/vue/helpers';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import IconMagnifyingGlass from '../icons/IconMagnifyingGlass.vue';
import DefinedIcon from './DefinedIcon.vue';

const props = defineProps({
    url: { type: String, required: true },
    labels: { type: Object, required: true },
});

const DEBOUNCE_MS = 150;

const input = ref(null);
const query = ref('');
const groups = ref([]);
const icons = ref({});
const open = ref(false);
const loading = ref(false);
const failed = ref(false);
const activeIndex = ref(0);

let controller = null;
let timer = null;

const isMac = typeof navigator !== 'undefined' && /Mac|iPhone|iPad/.test(navigator.platform);
const shortcut = isMac ? '⌘K' : 'Ctrl K';

const term = computed(() => query.value.trim());
const hits = computed(() => groups.value.flatMap((group) => group.hits));
const showPanel = computed(() => open.value && term.value !== '');

function indexOf(hit) {
    return hits.value.indexOf(hit);
}

async function search() {
    controller?.abort();

    if (term.value === '') {
        groups.value = [];
        loading.value = false;

        return;
    }

    controller = new AbortController();
    loading.value = true;
    failed.value = false;

    try {
        const target = new URL(props.url, window.location.origin);
        target.searchParams.set('q', term.value);

        const response = await fetch(target, {
            credentials: 'same-origin',
            signal: controller.signal,
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });

        if (!response.ok) {
            throw new Error(String(response.status));
        }

        const { data } = await response.json();

        groups.value = data.groups;
        icons.value = { ...icons.value, ...data.icons };
        activeIndex.value = 0;
        loading.value = false;
    } catch (error) {
        if (error.name !== 'AbortError') {
            failed.value = true;
            loading.value = false;
        }
    }
}

watch(term, () => {
    clearTimeout(timer);
    open.value = true;
    timer = setTimeout(search, DEBOUNCE_MS);
});

function close() {
    open.value = false;
    controller?.abort();
}

function visit(hit) {
    close();
    query.value = '';
    input.value?.blur();
    router.visit(hit.url);
}

function move(step) {
    if (hits.value.length === 0) {
        return;
    }

    activeIndex.value = (activeIndex.value + step + hits.value.length) % hits.value.length;
}

function onKeydown(event) {
    if (event.key === 'ArrowDown') {
        event.preventDefault();
        move(1);
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        move(-1);
    } else if (event.key === 'Enter' && hits.value[activeIndex.value]) {
        event.preventDefault();
        visit(hits.value[activeIndex.value]);
    } else if (event.key === 'Escape') {
        close();
        input.value?.blur();
    }
}

function onShortcut(event) {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        input.value?.focus();
        input.value?.select();
    }
}

onMounted(() => window.addEventListener('keydown', onShortcut));

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onShortcut);
    clearTimeout(timer);
    controller?.abort();
});
</script>

<template>
    <div class="relative w-full max-w-md" role="search">
        <div
            class="flex h-9 items-center gap-2 rounded-il-control bg-il-neutral-100 px-3 text-sm ring-1 ring-transparent transition-shadow focus-within:ring-2 focus-within:ring-primary-500 dark:bg-white/5 dark:ring-white/10 dark:focus-within:ring-primary-400"
        >
            <IconMagnifyingGlass class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" />
            <input
                ref="input"
                v-model="query"
                type="search"
                autocomplete="off"
                spellcheck="false"
                role="combobox"
                aria-autocomplete="list"
                aria-controls="shell-search-results"
                :aria-expanded="showPanel"
                :aria-label="labels.search"
                :placeholder="labels.search"
                class="h-full min-w-0 flex-1 appearance-none border-0 bg-transparent p-0 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 dark:text-white dark:placeholder:text-gray-500 [&::-webkit-search-cancel-button]:hidden"
                @focus="open = true"
                @keydown="onKeydown"
            />
            <kbd
                class="hidden shrink-0 rounded border border-gray-200 px-1.5 font-sans text-[11px] leading-5 text-gray-400 sm:block dark:border-white/10 dark:text-gray-500"
                aria-hidden="true"
            >
                {{ shortcut }}
            </kbd>
        </div>

        <div v-if="showPanel" class="fixed inset-0 z-[60]" @click="close"></div>

        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="-translate-y-1 opacity-0"
            leave-active-class="transition duration-100 ease-in"
            leave-to-class="-translate-y-1 opacity-0"
        >
            <div
                v-if="showPanel"
                id="shell-search-results"
                role="listbox"
                :aria-label="labels.search"
                class="absolute inset-x-0 top-full z-[61] mt-2 max-h-[70vh] overflow-y-auto rounded-il-menu bg-white py-1.5 shadow-xl shadow-gray-900/10 ring-1 ring-gray-200 dark:bg-gray-900 dark:shadow-black/40 dark:ring-white/10"
            >
                <div v-if="failed" class="flex items-center justify-between gap-3 px-4 py-3 text-sm text-red-700 dark:text-red-400">
                    <span>{{ labels.searchFailed }}</span>
                    <Button tone="outlined" size="sm" @click="search">{{ labels.retry }}</Button>
                </div>

                <template v-else-if="hits.length > 0">
                    <section v-for="group in groups" :key="group.key" class="py-1">
                        <h3 class="px-4 pb-1 pt-1.5 text-[11px] font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">
                            {{ group.label }}
                        </h3>
                        <button
                            v-for="hit in group.hits"
                            :key="hit.url"
                            type="button"
                            role="option"
                            :aria-selected="indexOf(hit) === activeIndex"
                            class="flex h-10 w-full items-center gap-3 px-4 text-left text-sm transition-colors"
                            :class="indexOf(hit) === activeIndex
                                ? 'bg-gray-100 text-gray-900 dark:bg-white/10 dark:text-white'
                                : 'text-gray-700 dark:text-gray-300'"
                            @mouseenter="activeIndex = indexOf(hit)"
                            @click="visit(hit)"
                        >
                            <DefinedIcon v-if="icons[hit.icon]" :icon="icons[hit.icon]" class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" />
                            <span class="min-w-0 flex-1 truncate">{{ hit.title }}</span>
                            <span v-if="hit.subtitle" class="shrink-0 text-xs text-gray-500 dark:text-gray-400">{{ hit.subtitle }}</span>
                        </button>
                    </section>
                </template>

                <div v-else-if="loading" class="space-y-2 px-4 py-3" :aria-label="labels.searchLoading" aria-busy="true">
                    <Skeleton v-for="row in 3" :key="row" :height="20" />
                </div>

                <p v-else class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ labels.searchEmpty }}</p>
            </div>
        </Transition>
    </div>
</template>
