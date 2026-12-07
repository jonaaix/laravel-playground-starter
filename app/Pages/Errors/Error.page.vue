<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import { computed } from 'vue';

const props = defineProps({
    status: { type: Number, required: true },
});

const { t } = useTranslations();
const page = usePage();

const MESSAGES = {
    403: () => [t('Access denied'), t('Your account cannot open this page.')],
    404: () => [t('Page not found'), t('The page may have moved or no longer exists.')],
    429: () => [t('Too many requests'), t('Wait a moment, then try again.')],
    500: () => [t('Something went wrong'), t('The error has been logged. Try again in a moment.')],
    503: () => [t('Under maintenance'), t('We are back shortly.')],
};

const message = computed(() => (MESSAGES[props.status] ?? MESSAGES[500])());
const shell = computed(() => page.props.shell);
const homeUrl = computed(() => shell.value?.panel?.homeUrl ?? '/');
const canOpenHome = computed(() => !shell.value || shell.value.navigation.length > 0);
</script>

<template>
    <Head :title="message[0]" />

    <div class="flex flex-col items-start gap-4" :class="shell ? 'mx-auto max-w-md py-16' : ''">
        <p class="text-sm font-semibold tabular-nums text-gray-500 dark:text-gray-400">{{ status }}</p>
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ message[0] }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ message[1] }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Button v-if="canOpenHome" tone="cta" @click="router.visit(homeUrl)">{{ t('Back to start') }}</Button>
            <Button v-if="shell && !canOpenHome" tone="cta" @click="router.post(shell.logoutUrl)">{{ t('Sign out') }}</Button>
            <Button v-if="status >= 500 || status === 429" tone="secondary" @click="router.reload()">{{ t('Try again') }}</Button>
        </div>
    </div>
</template>
