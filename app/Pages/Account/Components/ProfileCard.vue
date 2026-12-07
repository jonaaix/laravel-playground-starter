<script setup>
import { useForm } from '@inertiajs/vue3';
import { useTranslations } from '@aaix/laravel-islands/vue';
import { Button } from '@aaix/laravel-islands/vue/helpers';
import FormField from '@shared/Components/FormField.vue';
import { Alert, useUnsavedChanges } from '@shell';
import SectionCard from './SectionCard.vue';

const props = defineProps({
    profile: { type: Object, required: true },
    url: { type: String, required: true },
    saved: { type: Boolean, default: false },
});

const { t } = useTranslations();

const form = useForm({ name: props.profile.name, email: props.profile.email });

useUnsavedChanges(() => form.isDirty);

function submit() {
    form.put(props.url, { errorBag: 'updateProfileInformation', preserveScroll: true });
}
</script>

<template>
    <SectionCard :title="t('Profile')">
        <form class="flex flex-col gap-4" @submit.prevent="submit">
            <Alert v-if="saved && !form.isDirty" tone="success">{{ t('Profile saved.') }}</Alert>

            <div class="grid gap-4 sm:grid-cols-2">
                <FormField v-model="form.name" :label="t('Name')" :error="form.errors.name" autocomplete="name" required />
                <FormField v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required />
            </div>

            <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-white/10">
                <Button type="submit" tone="cta" :loading="form.processing" :disabled="!form.isDirty">{{ t('Save') }}</Button>
            </div>
        </form>
    </SectionCard>
</template>
