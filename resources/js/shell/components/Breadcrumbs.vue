<script setup>
import { Link } from '@inertiajs/vue3';
import IconChevronRight from '../icons/IconChevronRight.vue';

defineProps({
    items: { type: Array, required: true },
    label: { type: String, default: '' },
});
</script>

<template>
    <nav v-if="items.length > 0" :aria-label="label">
        <ol class="flex flex-wrap items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
            <li v-for="(item, index) in items" :key="item.url" class="flex items-center gap-1.5">
                <IconChevronRight v-if="index > 0" class="h-3 w-3 text-gray-400 dark:text-gray-500" />
                <span v-if="index === items.length - 1" aria-current="page" class="text-gray-700 dark:text-gray-300">{{ item.label }}</span>
                <Link v-else :href="item.url" prefetch class="rounded transition-colors hover:text-gray-900 dark:hover:text-white">
                    {{ item.label }}
                </Link>
            </li>
        </ol>
    </nav>
</template>
