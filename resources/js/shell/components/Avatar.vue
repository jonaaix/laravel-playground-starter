<script setup>
defineProps({
    initials: { type: String, default: '' },
});
</script>

<template>
    <span
        class="inline-flex h-7 w-7 shrink-0 select-none items-center justify-center rounded-full bg-primary-600 text-[11px] font-semibold uppercase text-white"
        aria-hidden="true"
    >
        {{ initials }}
    </span>
</template>
