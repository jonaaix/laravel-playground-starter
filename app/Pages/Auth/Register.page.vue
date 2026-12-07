<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
});

const { t } = useTranslations();

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

function submit() {
    form.post(props.urls.register, { onFinish: () => form.reset('password', 'password_confirmation') });
}
</script>

<template>
    <Head :title="t('Create account')" />

    <AuthHeading :title="t('Create account')" />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <FormField v-model="form.name" :label="t('Name')" :error="form.errors.name" autocomplete="name" required autofocus />
        <FormField v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required />
        <FormField v-model="form.password" :label="t('Password')" :error="form.errors.password" type="password" autocomplete="new-password" required />
        <FormField
            v-model="form.password_confirmation"
            :label="t('Confirm password')"
            :error="form.errors.password_confirmation"
            type="password"
            autocomplete="new-password"
            required
        />

        <Button type="submit" tone="cta" full-width :loading="form.processing">{{ t('Create account') }}</Button>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            {{ t('Already registered?') }}
            <Link :href="urls.login" class="rounded text-sm font-medium text-primary-600 hover:text-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-primary-400">{{ t('Sign in') }}</Link>
        </p>
    </form>
</template>
