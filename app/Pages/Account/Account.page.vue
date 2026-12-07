<script setup>
import { useTranslations } from '@aaix/laravel-islands/vue';
import { ConfirmHost, provideConfirm } from '@aaix/laravel-islands/vue/helpers';
import { PageHeader } from '@shell';
import PasswordCard from './Components/PasswordCard.vue';
import ProfileCard from './Components/ProfileCard.vue';
import SessionsCard from './Components/SessionsCard.vue';
import TwoFactorCard from './Components/TwoFactorCard.vue';

defineProps({
    profile: { type: Object, required: true },
    twoFactor: { type: Object, required: true },
    sessions: { type: Array, default: null },
    status: { type: String, default: null },
    urls: { type: Object, required: true },
});

const { t } = useTranslations();

provideConfirm();
</script>

<template>
    <div class="mx-auto w-full max-w-3xl space-y-4">
        <PageHeader :title="t('Account')" />

        <ProfileCard :profile="profile" :url="urls.profile" :saved="status === 'profile-information-updated'" />
        <PasswordCard :url="urls.password" :saved="status === 'password-updated'" />
        <TwoFactorCard :enabled="twoFactor.enabled" :urls="urls" />
        <SessionsCard :sessions="sessions" :url="urls.otherSessions" :signed-out="status === 'other-sessions-signed-out'" />

        <ConfirmHost />
    </div>
</template>
