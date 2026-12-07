<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
});

const { t } = useTranslations();

const form = useForm({ password: '' });

function submit() {
    form.post(props.urls.confirm, { onFinish: () => form.reset() });
}
</script>

<template>
    <Head :title="t('Confirm password')" />

    <AuthHeading :title="t('Confirm password')" :description="t('Enter your password to continue.')" />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <FormField v-model="form.password" :label="t('Password')" :error="form.errors.password" type="password" autocomplete="current-password" required autofocus />

        <Button type="submit" tone="cta" full-width :loading="form.processing">{{ t('Continue') }}</Button>
    </form>
</template>
