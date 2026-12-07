<script setup>
import { useShell } from '../composables/useShell.js';
import Breadcrumbs from './Breadcrumbs.vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});

const { meta, labels } = useShell();
</script>

<template>
    <header class="space-y-2">
        <Breadcrumbs v-if="meta?.breadcrumbs?.length" :items="meta.breadcrumbs" :label="labels.breadcrumbs" />

        <div class="flex flex-wrap items-center gap-3">
            <slot name="leading" />
            <div class="min-w-0">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ title }}</h1>
                <p v-if="description" class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ description }}</p>
            </div>
            <slot name="badge" />
            <div v-if="$slots.actions" class="flex w-full items-center gap-2 sm:ml-auto sm:w-auto"><slot name="actions" /></div>
        </div>
    </header>
</template>
