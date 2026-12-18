<script setup>
import { FormField, TextField } from '@cape-ui/cape-ui/vue';

defineOptions({ inheritAttrs: false });

defineProps({
    label: { type: String, required: true },
    error: { type: String, default: '' },
});

const model = defineModel({ type: String, default: '' });
</script>

<template>
    <FormField :label="label" :error="error">
        <template v-if="$slots.aside" #hint><slot name="aside" /></template>
        <TextField v-model="model" v-bind="$attrs" />
    </FormField>
</template>
