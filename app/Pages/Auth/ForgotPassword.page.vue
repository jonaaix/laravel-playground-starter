<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Alert, Button, useTranslator } from '@cape-ui/cape-ui/vue';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

defineProps({
    urls: { type: Object, required: true },
    status: { type: String, default: null },
});

const { t } = useTranslator();

const form = useForm({ email: '' });
</script>

<template>
    <Head :title="t('Reset password')" />

    <AuthHeading :title="t('Reset password')" :description="t('We email you a link to set a new password.')" />

    <form class="flex flex-col gap-4" @submit.prevent="form.post(urls.email)">
        <Alert v-if="status" variant="success" icon="cape:outline:check-circle">{{ status }}</Alert>

        <FormField class="radius-pill w-full px-4" v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required autofocus />

        <Button type="submit" variant="cta" size="lg" full-width :loading="form.processing">{{ t('Send reset link') }}</Button>

        <p class="text-center">
            <Link :href="urls.login" class="rounded text-sm font-medium text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Back to sign in') }}</Link>
        </p>
    </form>
</template>
