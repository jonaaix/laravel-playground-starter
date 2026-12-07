<script setup>
defineProps({
    icon: { type: Object, required: true },
});
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        :viewBox="icon.box"
        :fill="icon.stroke ? 'none' : 'currentColor'"
        :stroke="icon.stroke ? 'currentColor' : undefined"
        :stroke-width="icon.stroke ? 1.5 : undefined"
        aria-hidden="true"
        v-html="icon.html"
    />
</template>
