<script setup>
import { Link } from '@inertiajs/vue3';
import { nextTick, onMounted, ref, watch } from 'vue';
import { Alert, Button, Checkbox, FormField, Icon, TextField, useTranslator } from '@cape-ui/cape-ui/vue';

const props = defineProps({
    step: { type: String, default: 'credentials' },
    busy: { type: Boolean, default: false },
    error: { type: String, default: '' },
    status: { type: String, default: '' },
    forgotPasswordUrl: { type: String, default: null },
    registerUrl: { type: String, default: null },
});

const emit = defineEmits(['update:step', 'password', 'code', 'change-method']);

const { t } = useTranslator();

const email = ref('');
const password = ref('');
const remember = ref(false);
const code = ref('');
const usesRecoveryCode = ref(false);

const emailField = ref(null);
const codeField = ref(null);

function focus(field) {
    nextTick(() => field.value?.focus());
}

onMounted(() => focus(props.step === 'two-factor' ? codeField : emailField));

watch(() => props.step, (step) => {
    code.value = '';
    usesRecoveryCode.value = false;

    if (step === 'two-factor') {
        password.value = '';
        focus(codeField);
    }
});

function toggleRecoveryCode() {
    usesRecoveryCode.value = !usesRecoveryCode.value;
    code.value = '';
    emit('change-method');
    focus(codeField);
}

function submitPassword() {
    emit('password', { email: email.value, password: password.value, remember: remember.value });
}

function submitCode() {
    emit('code', { code: code.value.trim(), recovery: usesRecoveryCode.value });
}
</script>

<template>
    <div class="cape-sign-in-panel__form" :data-step="step">
        <template v-if="step !== 'two-factor'">
            <h1 class="text-3xl font-bold tracking-tight text-cape-neutral-950 dark:text-white">{{ t('Sign in') }}</h1>

            <Alert v-if="status" class="mt-6" variant="success" icon="cape:outline:check-circle" :title="status" />

            <form class="mt-8 space-y-4 px-0.5 pb-1" @submit.prevent="submitPassword">
                <FormField :label="t('Email')">
                    <TextField ref="emailField" v-model="email" type="email" autocomplete="username" required class="radius-pill w-full px-4" />
                </FormField>
                <FormField :label="t('Password')">
                    <template v-if="forgotPasswordUrl" #hint>
                        <Link :href="forgotPasswordUrl" class="rounded text-sm font-medium normal-case tracking-normal text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Forgot password?') }}</Link>
                    </template>
                    <TextField v-model="password" type="password" autocomplete="current-password" required class="radius-pill w-full px-4" />
                </FormField>
                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-cape-neutral-700 dark:text-cape-neutral-300">
                    <Checkbox v-model="remember" />
                    {{ t('Remember me') }}
                </label>
                <Button type="submit" variant="cta" size="lg" full-width :loading="busy">{{ t('Sign in') }}</Button>
            </form>

            <p v-if="registerUrl" class="mt-6 text-center text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
                {{ t('No account yet?') }}
                <Link :href="registerUrl" class="rounded font-medium text-cape-primary-600 hover:text-cape-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cape-primary-500 dark:text-cape-primary-400">{{ t('Create account') }}</Link>
            </p>
        </template>

        <template v-else>
            <h1 class="text-3xl font-bold tracking-tight text-cape-neutral-950 dark:text-white">{{ t('Two-factor authentication') }}</h1>
            <p class="mt-2 mb-8 text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
                {{ usesRecoveryCode ? t('Enter one of your recovery codes.') : t('Enter the code from your authenticator app.') }}
            </p>

            <form class="space-y-4" @submit.prevent="submitCode">
                <FormField :label="usesRecoveryCode ? t('Recovery code') : t('Code')">
                    <TextField
                        ref="codeField"
                        v-model="code"
                        :inputmode="usesRecoveryCode ? 'text' : 'numeric'"
                        :autocomplete="usesRecoveryCode ? 'off' : 'one-time-code'"
                        :maxlength="usesRecoveryCode ? 64 : 6"
                        required
                        mono
                        class="radius-pill w-full px-4 tracking-widest"
                    />
                </FormField>
                <Button type="submit" variant="cta" size="lg" full-width class="mt-2" :loading="busy">{{ t('Sign in') }}</Button>
            </form>

            <div class="mt-3 flex items-center justify-between text-sm">
                <button
                    type="button"
                    class="flex h-9 cursor-pointer items-center gap-1.5 font-medium text-cape-neutral-500 hover:text-cape-neutral-800 dark:text-cape-neutral-400 dark:hover:text-cape-neutral-200"
                    @click="emit('update:step', 'credentials')"
                >
                    <Icon name="cape:outline:chevron-left" class="h-4 w-4" />
                    {{ t('Back') }}
                </button>
                <button
                    type="button"
                    class="h-9 cursor-pointer font-medium text-cape-primary-600 hover:text-cape-primary-500 dark:text-cape-primary-400"
                    @click="toggleRecoveryCode"
                >
                    {{ usesRecoveryCode ? t('Use authenticator code') : t('Use recovery code') }}
                </button>
            </div>
        </template>

        <Alert v-if="error" class="mt-6" variant="danger" icon="cape:outline:exclamation-triangle" :title="error" />
    </div>
</template>
