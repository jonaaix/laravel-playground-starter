<script setup>
import { useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import FormField from '@shared/Components/FormField.vue';
import { Alert, useUnsavedChanges } from '@shell';
import SectionCard from './SectionCard.vue';

const props = defineProps({
    url: { type: String, required: true },
    saved: { type: Boolean, default: false },
});

const { t } = useTranslations();

const form = useForm({ current_password: '', password: '', password_confirmation: '' });

useUnsavedChanges(() => form.isDirty);

function submit() {
    form.put(props.url, {
        errorBag: 'updatePassword',
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <SectionCard :title="t('Password')">
        <form class="flex flex-col gap-4" @submit.prevent="submit">
            <Alert v-if="saved && !form.isDirty" tone="success">{{ t('Password changed.') }}</Alert>

            <div class="grid gap-4 sm:grid-cols-3">
                <FormField
                    v-model="form.current_password"
                    :label="t('Current password')"
                    :error="form.errors.current_password"
                    type="password"
                    autocomplete="current-password"
                    required
                />
                <FormField v-model="form.password" :label="t('New password')" :error="form.errors.password" type="password" autocomplete="new-password" required />
                <FormField
                    v-model="form.password_confirmation"
                    :label="t('Confirm password')"
                    :error="form.errors.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                />
            </div>

            <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-white/10">
                <Button type="submit" tone="cta" :loading="form.processing" :disabled="!form.isDirty">{{ t('Change password') }}</Button>
            </div>
        </form>
    </SectionCard>
</template>
