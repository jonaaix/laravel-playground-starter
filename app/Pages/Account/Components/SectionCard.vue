<script setup>
import { Card } from '@cape-ui/cape-ui/vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <Card :interactive="false">
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-3" :class="$slots.default ? '' : 'pb-3'">
                <div class="min-w-0">
                    <h2 class="flex items-center gap-2 text-base font-semibold text-cape-neutral-900 dark:text-white">
                        {{ title }}
                        <slot name="badge" />
                    </h2>
                    <p v-if="description" class="text-sm text-cape-neutral-500 dark:text-cape-neutral-400">{{ description }}</p>
                </div>
                <div v-if="$slots.actions" class="flex shrink-0 flex-wrap items-center gap-2"><slot name="actions" /></div>
            </div>
            <slot name="overlays" />
        </template>

        <template v-if="$slots.default" #default><slot /></template>
    </Card>
</template>
