<script setup>
defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <section class="rounded-xl bg-shell-1">
        <header class="flex flex-wrap items-center justify-between gap-3 px-4 pt-3.5" :class="$slots.default ? 'pb-1' : 'pb-3.5'">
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
