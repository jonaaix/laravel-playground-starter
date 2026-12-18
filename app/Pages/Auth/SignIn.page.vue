<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Alert, Button, Checkbox, useTranslator } from '@cape-ui/cape-ui/vue';
import AuthHeading from './Components/AuthHeading.vue';
import FormField from '@shared/Components/FormField.vue';

const props = defineProps({
    urls: { type: Object, required: true },
    canRegister: { type: Boolean, default: false },
    status: { type: String, default: null },
});

const { t } = useTranslator();

const form = useForm({ email: '', password: '', remember: false });

function submit() {
    form.post(props.urls.login, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head :title="t('Sign in')" />

    <AuthHeading :title="t('Sign in')" />

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <Alert v-if="status" variant="success" icon="cape:outline:check-circle">{{ status }}</Alert>

        <FormField v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required autofocus />

        <FormField v-model="form.password" :label="t('Password')" :error="form.errors.password" type="password" autocomplete="current-password" required>
            <template #aside>
                <Link :href="urls.forgotPassword" class="rounded text-sm font-medium normal-case tracking-normal text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Forgot password?') }}</Link>
            </template>
        </FormField>

        <label class="flex items-center gap-2 text-sm text-cape-neutral-700 dark:text-cape-neutral-300">
            <Checkbox v-model="form.remember" />
            {{ t('Remember me') }}
        </label>

        <Button type="submit" variant="cta" full-width :loading="form.processing">{{ t('Sign in') }}</Button>

        <p v-if="canRegister" class="text-center text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
            {{ t('No account yet?') }}
            <Link :href="urls.register" class="rounded text-sm font-medium text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Create account') }}</Link>
        </p>
    </form>
</template>
