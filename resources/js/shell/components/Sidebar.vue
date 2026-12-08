<script setup>
import { Link } from '@inertiajs/vue3';
import { Tooltip, vRipple } from '@aaix/laravel-islands/vue/helpers';
import MarkupIcon from './MarkupIcon.vue';

const props = defineProps({
    items: { type: Array, required: true },
    activeUrls: { type: Array, required: true },
    collapsed: { type: Boolean, default: false },
    label: { type: String, default: '' },
});

defineEmits(['navigate']);

function pathOf(url) {
    return new URL(url, window.location.origin).pathname.replace(/\/$/, '');
}

function isActive(item) {
    const path = pathOf(item.url);

    return props.activeUrls.some((url) => pathOf(url) === path);
}
</script>

<template>
    <nav :aria-label="label" class="flex flex-col gap-0.5">
        <component :is="collapsed ? Tooltip : 'div'" v-for="item in items" :key="item.url" :text="collapsed ? item.label : undefined" placement="right">
            <Link
                v-ripple
                :href="item.url"
                prefetch
                :aria-current="isActive(item) ? 'page' : undefined"
                :aria-label="collapsed ? item.label : undefined"
                class="flex h-9 items-center gap-2.5 rounded-lg text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500"
                :class="[
                    collapsed ? 'w-9 justify-center' : 'px-2.5',
                    isActive(item)
                        ? 'bg-white font-medium text-primary-700 shadow-sm shadow-primary-950/10 dark:bg-white/10 dark:text-white dark:shadow-none'
                        : 'text-gray-600 hover:bg-white/60 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-white',
                ]"
                @click="$emit('navigate')"
            >
                <MarkupIcon :svg="item.icon" class="h-5 w-5" />
                <span v-if="!collapsed" class="truncate">{{ item.label }}</span>
            </Link>
        </component>
    </nav>
</template>
