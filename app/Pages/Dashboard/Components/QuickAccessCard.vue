<script setup>
import { Link, router } from '@inertiajs/vue3';
import { Button, Card, useTranslator } from '@cape-ui/cape-ui/vue';
import { MarkupIcon } from '@shell';

defineProps({
    entries: { type: Array, required: true },
    modulesUrl: { type: String, required: true },
});

const { t } = useTranslator();
</script>

<template>
    <Card :interactive="false">
        <template #header>
            <h2 class="text-base font-semibold text-cape-neutral-900 dark:text-white">{{ t('Quick access') }}</h2>
        </template>

        <ul v-if="entries.length > 0" class="-mx-2">
            <li v-for="entry in entries" :key="entry.url">
                <Link
                    :href="entry.url"
                    prefetch
                    class="flex h-9 items-center gap-2.5 rounded-cape-control px-2 text-sm text-cape-neutral-700 transition-colors hover:bg-cape-neutral-100 hover:text-cape-neutral-900 focus-visible:outline-2 focus-visible:outline-cape-primary-500 dark:text-cape-neutral-300 dark:hover:bg-white/5 dark:hover:text-white"
                >
                    <MarkupIcon :svg="entry.icon" class="h-4 w-4 text-cape-neutral-400 dark:text-cape-neutral-500" />
                    <span class="min-w-0 flex-1">{{ entry.label }}</span>
                    <span class="text-xs text-cape-neutral-500 dark:text-cape-neutral-400">{{ entry.group }}</span>
                </Link>
            </li>
        </ul>

        <div v-else class="space-y-3">
            <p class="text-sm text-cape-neutral-500 dark:text-cape-neutral-400">{{ t('Modules you open show up here.') }}</p>
            <Button variant="secondary" @click="router.visit(modulesUrl)">{{ t('Browse modules') }}</Button>
        </div>
    </Card>
</template>
