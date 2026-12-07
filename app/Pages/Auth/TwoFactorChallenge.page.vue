<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import { ref } from 'vue';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
});

const { t } = useTranslations();

const usesRecoveryCode = ref(false);

const form = useForm({ code: '', recovery_code: '' });

function toggleMode() {
    usesRecoveryCode.value = !usesRecoveryCode.value;
    form.reset();
    form.clearErrors();
}

function submit() {
    form.transform((data) => (usesRecoveryCode.value ? { recovery_code: data.recovery_code } : { code: data.code })).post(props.urls.challenge);
}
</script>

<template>
    <Head :title="t('Two-factor authentication')" />

    <AuthHeading
        :title="t('Two-factor authentication')"
        :description="usesRecoveryCode ? t('Enter one of your recovery codes.') : t('Enter the code from your authenticator app.')"
    />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <FormField
            v-if="usesRecoveryCode"
            key="recovery"
            v-model="form.recovery_code"
            :label="t('Recovery code')"
            :error="form.errors.recovery_code"
            autocomplete="one-time-code"
            mono
            required
            autofocus
        />
        <FormField
            v-else
            key="code"
            v-model="form.code"
            :label="t('Code')"
            :error="form.errors.code"
            inputmode="numeric"
            autocomplete="one-time-code"
            mono
            required
            autofocus
        />

        <Button type="submit" tone="cta" full-width :loading="form.processing">{{ t('Sign in') }}</Button>

        <Button tone="ghost" full-width @click="toggleMode">
            {{ usesRecoveryCode ? t('Use authenticator code') : t('Use recovery code') }}
        </Button>
    </form>
</template>
