<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useTranslator } from '@cape-ui/cape-ui/vue';
import SignInPanel from './Components/SignInPanel.vue';

const props = defineProps({
    urls: { type: Object, required: true },
});

const { t } = useTranslator();

const form = useForm({ code: '', recovery_code: '' });

const error = computed(() => form.errors.code ?? form.errors.recovery_code ?? '');

function confirm({ code, recovery }) {
    form.transform(() => (recovery ? { recovery_code: code } : { code })).post(props.urls.challenge);
}
</script>

<template>
    <Head :title="t('Two-factor authentication')" />

    <SignInPanel
        step="two-factor"
        :busy="form.processing"
        :error="error"
        @code="confirm"
        @change-method="form.clearErrors()"
        @update:step="router.visit(urls.login)"
    />
</template>
