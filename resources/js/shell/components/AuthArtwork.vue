<script setup>
import { useId } from 'vue';

const WIDTH = 520;
const HEIGHT = 640;
const STEP = 13;
const SPARKS = 70;

const id = useId();

function seeded(seed) {
    return () => {
        seed = (seed + 0x6d2b79f5) | 0;
        let value = Math.imul(seed ^ (seed >>> 15), 1 | seed);
        value = (value + Math.imul(value ^ (value >>> 7), 61 | value)) ^ value;

        return ((value ^ (value >>> 14)) >>> 0) / 4294967296;
    };
}

function brightnessAt(x, y) {
    const wave = (Math.sin(x / 47 + y / 90) + Math.sin(y / 37 - x / 120) + Math.sin((x + y) / 70)) / 3;
    const distance = Math.hypot((x - WIDTH / 2) / 300, (y - HEIGHT / 2) / 340);

    return Math.pow(Math.max(0, wave * 0.5 + 0.5) * Math.max(0, 1 - distance * distance), 1.3);
}

function tintAt(x, y) {
    const position = (x / WIDTH + 1 - y / HEIGHT) / 2;

    return position < 0.5
        ? `color-mix(in oklch, var(--artwork-spark-from) ${Math.round((1 - position * 2) * 100)}%, var(--artwork-spark-middle))`
        : `color-mix(in oklch, var(--artwork-spark-middle) ${Math.round((2 - position * 2) * 100)}%, var(--artwork-spark-to))`;
}

const random = seeded(9);
const dots = [];

for (let y = 6; y < HEIGHT; y += STEP) {
    for (let x = 6; x < WIDTH; x += STEP) {
        const level = brightnessAt(x, y);

        if (level >= 0.04) {
            dots.push({ x, y, opacity: Math.min(1, level * 1.25).toFixed(2), level });
        }
    }
}

const candidates = dots.filter((dot) => dot.level > 0.15);
const sparks = candidates
    .filter(() => random() < SPARKS / candidates.length)
    .map((dot) => ({
        x: dot.x,
        y: dot.y,
        style: {
            fill: tintAt(dot.x, dot.y),
            animationDuration: `${(3 + random() * 6).toFixed(2)}s`,
            animationDelay: `${(-random() * 9).toFixed(2)}s`,
        },
    }));
</script>

<template>
    <div class="auth-artwork absolute inset-0 overflow-hidden bg-white dark:bg-cape-neutral-950" aria-hidden="true">
        <div class="auth-artwork__glow absolute -bottom-32 -left-24 h-[28rem] w-[28rem] rounded-full blur-[110px]" style="background: var(--artwork-glow-from)"></div>
        <div class="auth-artwork__glow absolute -top-32 -right-24 h-[26rem] w-[26rem] rounded-full blur-[110px]" style="background: var(--artwork-glow-to)"></div>

        <svg class="absolute inset-0 h-full w-full" :viewBox="`0 0 ${WIDTH} ${HEIGHT}`" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient :id="`${id}-tint`" gradientUnits="userSpaceOnUse" x1="0" :y1="HEIGHT" :x2="WIDTH" y2="0">
                    <stop offset="0" style="stop-color: var(--artwork-dot-from)" />
                    <stop offset="0.5" style="stop-color: var(--artwork-dot-middle)" />
                    <stop offset="1" style="stop-color: var(--artwork-dot-to)" />
                </linearGradient>
                <filter :id="`${id}-glow`" x="-10%" y="-10%" width="120%" height="120%">
                    <feGaussianBlur stdDeviation="1.6" result="blur" />
                    <feMerge>
                        <feMergeNode in="blur" />
                        <feMergeNode in="SourceGraphic" />
                    </feMerge>
                </filter>
                <mask :id="`${id}-dots`" maskUnits="userSpaceOnUse" x="0" y="0" :width="WIDTH" :height="HEIGHT">
                    <rect :width="WIDTH" :height="HEIGHT" fill="black" />
                    <rect v-for="dot in dots" :key="`${dot.x}-${dot.y}`" :x="dot.x - 1.4" :y="dot.y - 1.4" width="2.8" height="2.8" rx="0.6" fill="white" :fill-opacity="dot.opacity" />
                </mask>
            </defs>

            <g :filter="`url(#${id}-glow)`" opacity="0.9">
                <rect :width="WIDTH" :height="HEIGHT" :fill="`url(#${id}-tint)`" :mask="`url(#${id}-dots)`" />
            </g>
            <g :filter="`url(#${id}-glow)`">
                <rect v-for="spark in sparks" :key="`${spark.x}-${spark.y}`" class="auth-artwork__spark" :x="spark.x - 2.4" :y="spark.y - 2.4" width="4.8" height="4.8" rx="1" :style="spark.style" />
            </g>
        </svg>
    </div>
</template>

<style scoped>
.auth-artwork {
    --artwork-glow-from: var(--color-primary-300);
    --artwork-glow-to: oklch(from var(--color-primary-300) l c calc(h + 60));
    --artwork-glow-opacity: 0.35;
    --artwork-dot-from: var(--color-primary-600);
    --artwork-dot-middle: oklch(from var(--color-primary-600) l c calc(h - 60));
    --artwork-dot-to: oklch(from var(--color-primary-600) l c calc(h + 60));
    --artwork-spark-from: var(--color-primary-500);
    --artwork-spark-middle: oklch(from var(--color-primary-500) l c calc(h - 60));
    --artwork-spark-to: oklch(from var(--color-primary-500) l c calc(h + 60));
}

:global(.dark .auth-artwork) {
    --artwork-glow-from: var(--color-primary-600);
    --artwork-glow-to: oklch(from var(--color-primary-600) l c calc(h + 60));
    --artwork-glow-opacity: 0.48;
    --artwork-dot-from: var(--color-primary-400);
    --artwork-dot-middle: oklch(from var(--color-primary-400) l c calc(h - 60));
    --artwork-dot-to: oklch(from var(--color-primary-400) l c calc(h + 60));
    --artwork-spark-from: var(--color-primary-300);
    --artwork-spark-middle: oklch(from var(--color-primary-300) l c calc(h - 60));
    --artwork-spark-to: oklch(from var(--color-primary-300) l c calc(h + 60));
}

.auth-artwork__glow {
    opacity: var(--artwork-glow-opacity);
}

@keyframes auth-artwork-spark {
    0%,
    70%,
    100% {
        opacity: 0;
    }

    80% {
        opacity: 1;
    }
}

.auth-artwork__spark {
    opacity: 0;
    animation: auth-artwork-spark ease-in-out infinite;
}

@media (prefers-reduced-motion: reduce) {
    .auth-artwork__spark {
        animation: none;
        opacity: 0.6;
    }
}
</style>
