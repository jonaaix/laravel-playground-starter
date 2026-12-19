<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { Alert, Badge, Button, FormModal, useTranslator } from '@cape-ui/cape-ui/vue';
import FormField from '@shared/Components/FormField.vue';
import { formatRelative } from '@shared/format.js';
import IconComputerDesktop from '@shared/Icons/IconComputerDesktop.vue';
import IconDevicePhoneMobile from '@shared/Icons/IconDevicePhoneMobile.vue';
import { computed, ref } from 'vue';
import SectionCard from './SectionCard.vue';

const props = defineProps({
    sessions: { type: Array, default: null },
    url: { type: String, required: true },
    signedOut: { type: Boolean, default: false },
});

const { t } = useTranslator();
const locale = usePage().props.locale;

const PREVIEW = 5;

const open = ref(false);
const expanded = ref(false);

const visible = computed(() => (expanded.value ? props.sessions : (props.sessions ?? []).slice(0, PREVIEW)));
const form = useForm({ password: '' });

function start() {
    form.reset();
    form.clearErrors();
    open.value = true;
}

function submit() {
    form.delete(props.url, {
        errorBag: 'otherSessions',
        preserveScroll: true,
        onSuccess: () => (open.value = false),
    });
}

function name(session) {
    return [session.browser, session.platform].filter(Boolean).join(' · ') || t('Unknown device');
}
</script>

<template>
    <SectionCard :title="t('Active sessions')">
        <template #actions>
            <Button variant="secondary" @click="start">{{ t('Sign out other sessions') }}</Button>
        </template>

        <div v-if="signedOut || sessions" class="flex flex-col gap-3">
            <Alert v-if="signedOut" variant="success" icon="cape:outline:check-circle">{{ t('Other sessions signed out.') }}</Alert>

            <ul v-if="sessions" class="divide-y divide-cape-neutral-100 dark:divide-white/5">
                <li v-for="(session, index) in visible" :key="index" class="flex items-center gap-3 py-2.5 first:pt-0 last:pb-0">
                    <component
                        :is="session.device === 'mobile' ? IconDevicePhoneMobile : IconComputerDesktop"
                        class="h-5 w-5 shrink-0 text-cape-neutral-400 dark:text-cape-neutral-500"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-cape-neutral-900 dark:text-white">{{ name(session) }}</p>
                        <p class="text-xs tabular-nums text-cape-neutral-500 dark:text-cape-neutral-400">{{ session.ip }}</p>
                    </div>
                    <Badge v-if="session.isCurrent" variant="success">{{ t('This device') }}</Badge>
                    <span v-else class="text-xs text-cape-neutral-500 dark:text-cape-neutral-400">{{ formatRelative(session.lastActiveAt, { locale }) }}</span>
                </li>
            </ul>

            <div v-if="sessions && sessions.length > PREVIEW">
                <Button variant="ghost" size="sm" :aria-expanded="expanded" @click="expanded = !expanded">
                    {{ expanded ? t('Show fewer') : t('Show all :count', { count: sessions.length }) }}
                </Button>
            </div>
        </div>

        <FormModal
            :open="open"
            :title="t('Sign out other sessions')"
            :cancel-label="t('Cancel')"
            :submit-label="t('Sign out')"
            :busy="form.processing"
            @cancel="open = false"
            @submit="submit"
        >
            <FormField v-model="form.password" :label="t('Password')" :error="form.errors.password" type="password" autocomplete="current-password" required />
        </FormModal>
    </SectionCard>
</template>
