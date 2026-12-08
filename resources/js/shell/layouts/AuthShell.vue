<script setup>
import { useShell } from '../composables/useShell.js';

const { app } = useShell();
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center p-4">
        <main class="w-full max-w-sm rounded-il-card bg-white p-6 ring-1 ring-gray-200 sm:p-8 dark:bg-gray-900 dark:ring-white/10">
            <div class="mb-5 flex items-center gap-2.5">
                <span class="h-7 w-7 shrink-0 rounded-lg bg-primary-600" aria-hidden="true"></span>
                <span class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ app.name }}</span>
            </div>

            <slot />
        </main>
    </div>
</template>
