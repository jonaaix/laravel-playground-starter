<script setup>
import { router } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button, FormModal, Modal, useConfirm } from '@aaix/laravel-islands/vue/helpers';
import FormField from '@shared/Components/FormField.vue';
import { requestJson } from '@shell';
import { ref } from 'vue';
import SectionCard from './SectionCard.vue';

const props = defineProps({
    enabled: { type: Boolean, required: true },
    urls: { type: Object, required: true },
});

const PASSWORD_CONFIRMATION_REQUIRED = 423;

const { t } = useTranslations();
const confirm = useConfirm();

const busy = ref(false);
const failure = ref('');

const password = ref('');
const passwordError = ref('');
const passwordOpen = ref(false);
let pendingAction = null;

const setupOpen = ref(false);
const qrCode = ref('');
const secretKey = ref('');
const code = ref('');
const codeError = ref('');

const codesOpen = ref(false);
const recoveryCodes = ref([]);

async function guarded(action) {
    busy.value = true;
    failure.value = '';

    try {
        await action();
    } catch (error) {
        if (error.status === PASSWORD_CONFIRMATION_REQUIRED) {
            pendingAction = action;
            password.value = '';
            passwordError.value = '';
            passwordOpen.value = true;
        } else {
            failure.value = t('Could not complete the request. Try again.');
        }
    } finally {
        busy.value = false;
    }
}

async function confirmPassword() {
    busy.value = true;
    passwordError.value = '';

    try {
        await requestJson(props.urls.confirmPassword, 'POST', { password: password.value });
    } catch (error) {
        passwordError.value = error.payload?.errors?.password?.[0] ?? t('Could not confirm the password.');
        busy.value = false;

        return;
    }

    passwordOpen.value = false;

    const action = pendingAction;
    pendingAction = null;

    await guarded(action);
}

function refresh() {
    router.reload({ only: ['twoFactor'] });
}

function enable() {
    return guarded(async () => {
        await requestJson(props.urls.twoFactorEnable, 'POST', {});

        const [qr, secret] = await Promise.all([
            requestJson(props.urls.twoFactorQrCode),
            requestJson(props.urls.twoFactorSecretKey),
        ]);

        qrCode.value = qr.svg;
        secretKey.value = secret.secretKey;
        code.value = '';
        codeError.value = '';
        setupOpen.value = true;
    });
}

async function confirmSetup() {
    busy.value = true;
    codeError.value = '';

    try {
        await requestJson(props.urls.twoFactorConfirm, 'POST', { code: code.value });
    } catch (error) {
        codeError.value = error.payload?.errors?.code?.[0] ?? t('The code is not valid.');
        busy.value = false;

        return;
    }

    busy.value = false;
    setupOpen.value = false;
    refresh();
    await showRecoveryCodes();
}

function cancelSetup() {
    setupOpen.value = false;
    requestJson(props.urls.twoFactorDisable, 'DELETE').catch(() => {});
}

function showRecoveryCodes() {
    return guarded(async () => {
        recoveryCodes.value = await requestJson(props.urls.twoFactorRecoveryCodes);
        codesOpen.value = true;
    });
}

function regenerateRecoveryCodes() {
    return guarded(async () => {
        await requestJson(props.urls.twoFactorRegenerateRecoveryCodes, 'POST', {});
        recoveryCodes.value = await requestJson(props.urls.twoFactorRecoveryCodes);
    });
}

async function disable() {
    const accepted = await confirm({
        title: t('Turn off two-factor authentication'),
        message: t('Your account will be protected by the password alone.'),
        confirmLabel: t('Turn off'),
        cancelLabel: t('Cancel'),
        tone: 'danger',
    });

    if (!accepted) {
        return;
    }

    await guarded(async () => {
        await requestJson(props.urls.twoFactorDisable, 'DELETE');
        refresh();
    });
}
</script>

<template>
    <SectionCard :title="t('Two-factor authentication')" :description="t('Sign in with a code from your authenticator app.')">
        <template #badge>
            <span
                class="rounded-md px-2 py-0.5 text-xs font-medium"
                :class="enabled
                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                    : 'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300'"
            >
                {{ enabled ? t('On') : t('Off') }}
            </span>
        </template>

        <template #actions>
            <template v-if="enabled">
                <Button tone="secondary" :disabled="busy" @click="showRecoveryCodes">{{ t('Recovery codes') }}</Button>
                <Button tone="outlined" :disabled="busy" class="text-red-600 dark:text-red-400" @click="disable">{{ t('Turn off') }}</Button>
            </template>
            <Button v-else tone="cta" :loading="busy" @click="enable">{{ t('Turn on') }}</Button>
        </template>

        <template v-if="failure" #default>
            <p class="text-sm text-red-600 dark:text-red-400" role="alert">{{ failure }}</p>
        </template>

        <template #overlays>
        <FormModal
            :open="passwordOpen"
            :title="t('Confirm password')"
            :cancel-label="t('Cancel')"
            :submit-label="t('Continue')"
            :busy="busy"
            @cancel="passwordOpen = false"
            @submit="confirmPassword"
        >
            <FormField v-model="password" :label="t('Password')" :error="passwordError" type="password" autocomplete="current-password" required />
        </FormModal>

        <FormModal
            :open="setupOpen"
            :title="t('Set up authenticator app')"
            :cancel-label="t('Cancel')"
            :submit-label="t('Turn on')"
            :busy="busy"
            @cancel="cancelSetup"
            @submit="confirmSetup"
        >
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('Scan the code with your authenticator app, then enter the 6-digit code it shows.') }}</p>
            <div class="flex flex-col items-center gap-3">
                <div class="rounded-lg bg-white p-3 ring-1 ring-gray-200 [&>svg]:h-44 [&>svg]:w-44" v-html="qrCode"></div>
                <code class="select-all break-all rounded-md bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-white/10 dark:text-gray-300">{{ secretKey }}</code>
            </div>
            <FormField v-model="code" :label="t('Code')" :error="codeError" inputmode="numeric" autocomplete="one-time-code" mono required />
        </FormModal>

        <Modal :open="codesOpen" :title="t('Recovery codes')" :close-label="t('Close')" @close="codesOpen = false">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ t('Each code signs you in once if you lose your authenticator. Keep them somewhere safe.') }}
            </p>
            <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 rounded-lg bg-gray-50 p-3 font-mono text-sm text-gray-800 dark:bg-white/5 dark:text-gray-200">
                <li v-for="recoveryCode in recoveryCodes" :key="recoveryCode" class="select-all">{{ recoveryCode }}</li>
            </ul>

            <template #footer>
                <Button tone="secondary" :disabled="busy" @click="regenerateRecoveryCodes">{{ t('Generate new codes') }}</Button>
                <Button tone="cta" @click="codesOpen = false">{{ t('Done') }}</Button>
            </template>
        </Modal>
        </template>
    </SectionCard>
</template>
