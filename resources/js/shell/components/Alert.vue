<script setup>
import { computed } from 'vue';
import IconCheckCircle from '../icons/IconCheckCircle.vue';
import IconExclamationTriangle from '../icons/IconExclamationTriangle.vue';
import IconInformationCircle from '../icons/IconInformationCircle.vue';
import IconXMark from '../icons/IconXMark.vue';

const props = defineProps({
    tone: { type: String, default: 'info' },
    title: { type: String, default: '' },
    dismissLabel: { type: String, default: '' },
});

defineEmits(['dismiss']);

const TONES = {
    success: {
        icon: IconCheckCircle,
        surface: 'bg-emerald-50 text-emerald-900 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-100 dark:ring-emerald-400/20',
        glyph: 'text-emerald-600 dark:text-emerald-400',
    },
    warning: {
        icon: IconExclamationTriangle,
        surface: 'bg-amber-50 text-amber-900 ring-amber-200 dark:bg-amber-500/10 dark:text-amber-100 dark:ring-amber-400/20',
        glyph: 'text-amber-600 dark:text-amber-400',
    },
    danger: {
        icon: IconExclamationTriangle,
        surface: 'bg-red-50 text-red-900 ring-red-200 dark:bg-red-500/10 dark:text-red-100 dark:ring-red-400/20',
        glyph: 'text-red-600 dark:text-red-400',
    },
    info: {
        icon: IconInformationCircle,
        surface: 'bg-gray-50 text-gray-900 ring-gray-200 dark:bg-white/5 dark:text-gray-100 dark:ring-white/10',
        glyph: 'text-gray-500 dark:text-gray-400',
    },
};

const look = computed(() => TONES[props.tone] ?? TONES.info);
</script>

<template>
    <div class="flex items-start gap-3 rounded-xl p-3 text-sm ring-1" :class="look.surface" :role="tone === 'danger' ? 'alert' : 'status'">
        <component :is="look.icon" class="mt-0.5 h-5 w-5 shrink-0" :class="look.glyph" />
        <div class="min-w-0 flex-1">
            <p v-if="title" class="font-semibold">{{ title }}</p>
            <div :class="title ? 'opacity-90' : ''"><slot /></div>
        </div>
        <button
            v-if="dismissLabel"
            type="button"
            class="-m-1 rounded-md p-1 opacity-70 transition-opacity hover:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current"
            :aria-label="dismissLabel"
            @click="$emit('dismiss')"
        >
            <IconXMark class="h-4 w-4" />
        </button>
    </div>
</template>
