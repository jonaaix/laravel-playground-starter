<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useTranslator } from '@cape-ui/cape-ui/vue';
import SignInPanel from './Components/SignInPanel.vue';

const props = defineProps({
    urls: { type: Object, required: true },
    canRegister: { type: Boolean, default: false },
    status: { type: String, default: null },
});

const { t } = useTranslator();

const form = useForm({ email: '', password: '', remember: false });

const error = computed(() => form.errors.email ?? form.errors.password ?? '');

function signIn(credentials) {
    Object.assign(form, credentials);
    form.post(props.urls.login, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head :title="t('Sign in')" />

    <SignInPanel
        :busy="form.processing"
        :error="error"
        :status="status ?? ''"
        :forgot-password-url="urls.forgotPassword"
        :register-url="canRegister ? urls.register : null"
        @password="signIn"
        @change-method="form.clearErrors()"
    />
</template>
