<script setup>
import { useTranslations, useViewWidth } from '@aaix/laravel-islands/vue';
import { PageHeader } from '@shell';
import QuickAccessCard from './Components/QuickAccessCard.vue';

const props = defineProps({
    userName: { type: String, required: true },
    quickAccess: { type: Array, required: true },
    modulesUrl: { type: String, required: true },
});
const { t } = useTranslations();
const { root, rootStyle } = useViewWidth();
</script>

<template>
    <div ref="root" class="island-view dashboard mx-auto w-full space-y-8" :style="rootStyle">
        <PageHeader :title="t('Welcome back, :name', { name: props.userName })" />

        <div class="grid gap-6 lg:grid-cols-3">
            <QuickAccessCard :entries="props.quickAccess" :modules-url="props.modulesUrl" />
        </div>
    </div>
</template>
