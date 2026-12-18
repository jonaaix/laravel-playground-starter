<script setup>
defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <div class="mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-cape-neutral-900 dark:text-white">{{ title }}</h1>
        <p v-if="description" class="mt-1 text-sm text-cape-neutral-500 dark:text-cape-neutral-400">{{ description }}</p>
    </div>
</template>
