<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button, useTranslator } from '@cape-ui/cape-ui/vue';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
});

const { t } = useTranslator();

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

function submit() {
    form.post(props.urls.register, { onFinish: () => form.reset('password', 'password_confirmation') });
}
</script>

<template>
    <Head :title="t('Create account')" />

    <AuthHeading :title="t('Create account')" />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <FormField class="radius-pill w-full px-4" v-model="form.name" :label="t('Name')" :error="form.errors.name" autocomplete="name" required autofocus />
        <FormField class="radius-pill w-full px-4" v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required />
        <FormField class="radius-pill w-full px-4" v-model="form.password" :label="t('Password')" :error="form.errors.password" type="password" autocomplete="new-password" required />
        <FormField class="radius-pill w-full px-4"
            v-model="form.password_confirmation"
            :label="t('Confirm password')"
            :error="form.errors.password_confirmation"
            type="password"
            autocomplete="new-password"
            required
        />

        <Button type="submit" variant="cta" size="lg" full-width :loading="form.processing">{{ t('Create account') }}</Button>

        <p class="text-center text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
            {{ t('Already registered?') }}
            <Link :href="urls.login" class="rounded text-sm font-medium text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Sign in') }}</Link>
        </p>
    </form>
</template>
