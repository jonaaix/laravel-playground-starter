<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { Button, useTranslator } from '@cape-ui/cape-ui/vue';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
    token: { type: String, required: true },
    email: { type: String, default: '' },
});

const { t } = useTranslator();

const form = useForm({ token: props.token, email: props.email, password: '', password_confirmation: '' });

function submit() {
    form.post(props.urls.update, { onFinish: () => form.reset('password', 'password_confirmation') });
}
</script>

<template>
    <Head :title="t('Set new password')" />

    <AuthHeading :title="t('Set new password')" />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <FormField class="radius-pill w-full px-4" v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required />
        <FormField class="radius-pill w-full px-4" v-model="form.password" :label="t('New password')" :error="form.errors.password" type="password" autocomplete="new-password" required autofocus />
        <FormField class="radius-pill w-full px-4"
            v-model="form.password_confirmation"
            :label="t('Confirm password')"
            :error="form.errors.password_confirmation"
            type="password"
            autocomplete="new-password"
            required
        />

        <Button type="submit" variant="cta" size="lg" full-width :loading="form.processing">{{ t('Save password') }}</Button>
    </form>
</template>
