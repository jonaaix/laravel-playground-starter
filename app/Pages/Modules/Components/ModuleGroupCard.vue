<script setup>
import { Link } from '@inertiajs/vue3';
import { Badge, Card } from '@cape-ui/cape-ui/vue';
import { accentStyle } from '@shared/accent.js';
import { MarkupIcon } from '@shell';

defineProps({
    group: { type: Object, required: true },
});
</script>

<template>
    <Card :interactive="false" class="mb-4 break-inside-avoid" :style="accentStyle(group.accent)">
        <template #header>
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-(--accent)/10 text-(--accent)">
                    <MarkupIcon :svg="group.icon" class="h-4 w-4" />
                </span>
                <h2 class="text-sm font-semibold text-(--accent)">{{ group.label }}</h2>
                <Badge class="ml-auto" size="sm" numeric>{{ group.entries.length }}</Badge>
            </div>
        </template>

        <ul class="-mx-2">
            <li v-for="entry in group.entries" :key="entry.url">
                <Link
                    :href="entry.url"
                    prefetch
                    class="flex h-9 items-center gap-2.5 rounded-cape-control px-2 text-sm text-cape-neutral-700 transition-colors hover:bg-cape-neutral-100 hover:text-cape-neutral-900 focus-visible:outline-2 focus-visible:outline-cape-primary-500 dark:text-cape-neutral-300 dark:hover:bg-white/5 dark:hover:text-white"
                >
                    <MarkupIcon :svg="entry.icon" class="h-4 w-4 text-cape-neutral-400 dark:text-cape-neutral-500" />
                    {{ entry.label }}
                </Link>
            </li>
        </ul>
    </Card>
</template>
