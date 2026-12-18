<script setup>
import { useShellBrand } from '../composables/useShell.js';

defineProps({
    size: { type: String, default: 'h-7 w-7' },
});

const { logo } = useShellBrand();
</script>

<template>
    <img v-if="logo" :src="logo" alt="" :class="size" class="shrink-0 object-contain" aria-hidden="true" />
    <span v-else :class="size" class="shrink-0 rounded-lg bg-cape-primary-600" aria-hidden="true"></span>
</template>
