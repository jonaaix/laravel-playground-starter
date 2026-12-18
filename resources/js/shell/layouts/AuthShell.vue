<script setup>
import { Card } from '@cape-ui/cape-ui/vue';
import { useShell } from '../composables/useShell.js';

const { app } = useShell();
</script>

<template>
    <div class="flex min-h-dvh flex-col items-center justify-center bg-cape-neutral-50 p-4 dark:bg-cape-neutral-950">
        <main class="w-full max-w-sm">
            <Card :interactive="false" class="[&>.cape-card\_\_body]:p-6 sm:[&>.cape-card\_\_body]:p-8">
                <div class="mb-5 flex items-center gap-2.5">
                    <span class="h-7 w-7 shrink-0 rounded-lg bg-cape-primary-600" aria-hidden="true"></span>
                    <span class="truncate text-sm font-semibold text-cape-neutral-900 dark:text-white">{{ app.name }}</span>
                </div>

                <slot />
            </Card>
        </main>
    </div>
</template>
