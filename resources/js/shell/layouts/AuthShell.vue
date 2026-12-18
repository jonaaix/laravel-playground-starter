<script setup>
import { inject } from 'vue';
import { SHELL_ARTWORK_KEY } from '../context.js';
import { useShell } from '../composables/useShell.js';

const { app } = useShell();
const artwork = inject(SHELL_ARTWORK_KEY, null);
</script>

<template>
    <div class="flex min-h-dvh items-center justify-center bg-cape-neutral-100 p-3 sm:p-8 dark:bg-black">
        <main class="w-full">
            <section
                class="relative mx-auto w-full overflow-hidden rounded-[2rem] bg-white px-5 py-10 shadow-2xl shadow-black/20 ring-1 ring-cape-neutral-200 sm:px-10 lg:py-12 dark:bg-cape-neutral-950 dark:shadow-black/40 dark:ring-white/10"
                :class="artwork ? 'max-w-6xl' : 'max-w-lg'"
            >
                <div aria-hidden="true" class="absolute inset-x-[8%] top-0 h-px bg-gradient-to-r from-transparent via-cape-primary-400/80 to-transparent dark:via-cape-primary-400/90"></div>

                <div class="grid w-full items-center gap-10" :class="artwork ? 'lg:grid-cols-2' : ''">
                    <div class="flex justify-center" :class="artwork ? 'lg:justify-start' : ''">
                        <div class="w-full max-w-md lg:px-2">
                            <div class="mb-8 flex items-center gap-3">
                                <span class="h-8 w-8 shrink-0 rounded-lg bg-cape-primary-600" aria-hidden="true"></span>
                                <span class="truncate text-sm font-semibold text-cape-neutral-900 dark:text-white">{{ app.name }}</span>
                            </div>

                            <slot />
                        </div>
                    </div>

                    <div v-if="artwork" class="relative hidden h-[40rem] overflow-hidden rounded-[1.75rem] bg-cape-neutral-200 shadow-2xl shadow-black/20 ring-1 ring-black/5 lg:block dark:bg-cape-neutral-900 dark:ring-white/10">
                        <img :src="artwork" alt="" class="absolute inset-0 h-full w-full object-cover object-[78%_50%] invert hue-rotate-180 dark:invert-0 dark:hue-rotate-0" decoding="async" />
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
