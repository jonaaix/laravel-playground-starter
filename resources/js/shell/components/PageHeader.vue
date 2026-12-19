<script setup>
import { router } from '@inertiajs/vue3';
import { Breadcrumbs } from '@cape-ui/cape-ui/vue';
import { computed } from 'vue';
import { useShell } from '../composables/useShell.js';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});

const { meta } = useShell();

const crumbs = computed(() => (meta.value?.breadcrumbs ?? []).map((crumb) => ({ label: crumb.label, href: crumb.url })));

function openCrumb(crumb, event) {
    event.preventDefault();
    router.visit(crumb.href);
}
</script>

<template>
    <header class="space-y-2">
        <Breadcrumbs v-if="crumbs.length > 0" :items="crumbs" @navigate="openCrumb" />

        <div class="flex flex-wrap items-center gap-3">
            <slot name="leading" />
            <div class="min-w-0">
                <h1 class="text-2xl font-bold tracking-tight text-cape-neutral-900 dark:text-white">{{ title }}</h1>
                <p v-if="description" class="mt-1 text-sm text-cape-neutral-500 dark:text-cape-neutral-400">{{ description }}</p>
            </div>
            <slot name="badge" />
            <div v-if="$slots.actions" class="flex w-full items-center gap-2 sm:ml-auto sm:w-auto"><slot name="actions" /></div>
        </div>
    </header>
</template>
