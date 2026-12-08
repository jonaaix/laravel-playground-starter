<script setup>
defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <section class="rounded-il-card bg-white ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-white/10">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-4 py-3 dark:border-white/10">
            <div class="min-w-0">
                <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900 dark:text-white">
                    {{ title }}
                    <slot name="badge" />
                </h2>
                <p v-if="description" class="text-sm text-gray-500 dark:text-gray-400">{{ description }}</p>
            </div>
            <div v-if="$slots.actions" class="flex shrink-0 flex-wrap items-center gap-2"><slot name="actions" /></div>
        </header>
        <div v-if="$slots.default" class="p-4"><slot /></div>
        <slot name="overlays" />
    </section>
</template>
