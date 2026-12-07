<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import { Alert } from '@shell';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

defineProps({
    urls: { type: Object, required: true },
    status: { type: String, default: null },
});

const { t } = useTranslations();

const form = useForm({ email: '' });
</script>

<template>
    <Head :title="t('Reset password')" />

    <AuthHeading :title="t('Reset password')" :description="t('We email you a link to set a new password.')" />

    <form class="flex flex-col gap-4" @submit.prevent="form.post(urls.email)">
        <Alert v-if="status" tone="success">{{ status }}</Alert>

        <FormField v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required autofocus />

        <Button type="submit" tone="cta" full-width :loading="form.processing">{{ t('Send reset link') }}</Button>

        <p class="text-center">
            <Link :href="urls.login" class="rounded text-sm font-medium text-primary-600 hover:text-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-primary-400">{{ t('Back to sign in') }}</Link>
        </p>
    </form>
</template>
