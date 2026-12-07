<script setup>
import { TextField } from '@aaix/laravel-islands/vue/helpers';

defineOptions({ inheritAttrs: false });

defineProps({
    label: { type: String, required: true },
    error: { type: String, default: '' },
});

const model = defineModel({ type: String, default: '' });
</script>

<template>
    <label class="flex flex-col gap-1.5">
        <span class="flex items-center justify-between gap-3 text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ label }}
            <slot name="aside" />
        </span>
        <TextField v-model="model" v-bind="$attrs" :aria-invalid="error ? 'true' : undefined" />
        <span v-if="error" class="text-xs text-red-600 dark:text-red-400" role="alert">{{ error }}</span>
    </label>
</template>
