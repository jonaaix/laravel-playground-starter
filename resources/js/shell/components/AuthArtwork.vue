<script setup>
import { useId } from 'vue';

const id = useId();
const shifted = (shade, degrees) => `oklch(from var(--color-primary-${shade}) l c calc(h + ${degrees}))`;
</script>

<template>
    <div class="absolute inset-0 overflow-hidden bg-cape-neutral-950" aria-hidden="true">
        <div class="absolute -bottom-32 -left-24 h-[28rem] w-[28rem] rounded-full opacity-80 blur-[110px]" style="background: var(--color-primary-600)"></div>
        <div class="absolute -top-32 -right-24 h-[26rem] w-[26rem] rounded-full opacity-70 blur-[110px]" :style="{ background: shifted(600, 60) }"></div>
        <div class="absolute top-1/2 left-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full opacity-30 blur-[90px]" :style="{ background: shifted(400, -60) }"></div>

        <svg class="absolute inset-0 h-full w-full [mask-image:radial-gradient(ellipse_at_center,black_35%,transparent_80%)]">
            <defs>
                <pattern :id="`${id}-hex`" width="34.64" height="60" patternUnits="userSpaceOnUse">
                    <path d="M0 10 L17.32 0 L34.64 10 M0 10 V30 L17.32 40 L34.64 30 V10 M17.32 40 V60" fill="none" stroke="white" stroke-width="1" />
                </pattern>
                <mask :id="`${id}-mask`">
                    <rect width="100%" height="100%" :fill="`url(#${id}-hex)`" />
                </mask>
                <linearGradient :id="`${id}-tint`" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0" style="stop-color: var(--color-primary-400)" />
                    <stop offset="0.55" :style="{ stopColor: shifted(400, -60) }" />
                    <stop offset="1" :style="{ stopColor: shifted(400, 60) }" />
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" :fill="`url(#${id}-tint)`" :mask="`url(#${id}-mask)`" opacity="0.85" />
        </svg>

        <div class="absolute inset-0 bg-gradient-to-t from-cape-neutral-950/70 via-transparent to-transparent"></div>
    </div>
</template>
