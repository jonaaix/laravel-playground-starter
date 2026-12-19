<script setup>
import { useForm } from '@inertiajs/vue3';
import { Alert, Button, useTranslator } from '@cape-ui/cape-ui/vue';
import FormField from '@shared/Components/FormField.vue';
import { useUnsavedChanges } from '@shell';
import SectionCard from './SectionCard.vue';

const props = defineProps({
    profile: { type: Object, required: true },
    url: { type: String, required: true },
    saved: { type: Boolean, default: false },
});

const { t } = useTranslator();

const form = useForm({ name: props.profile.name, email: props.profile.email });

useUnsavedChanges(() => form.isDirty);

function submit() {
    form.put(props.url, { errorBag: 'updateProfileInformation', preserveScroll: true });
}
</script>

<template>
    <SectionCard :title="t('Profile')">
        <form class="flex flex-col gap-4" @submit.prevent="submit">
            <Alert v-if="saved && !form.isDirty" variant="success" icon="cape:outline:check-circle">{{ t('Profile saved.') }}</Alert>

            <div class="grid gap-4 sm:grid-cols-2">
                <FormField v-model="form.name" :label="t('Name')" :error="form.errors.name" autocomplete="name" required />
                <FormField v-model="form.email" :label="t('Email')" :error="form.errors.email" type="email" autocomplete="username" required />
            </div>

            <div class="flex justify-end border-t border-cape-neutral-200 pt-4 dark:border-white/10">
                <Button type="submit" variant="cta" :loading="form.processing" :disabled="!form.isDirty">{{ t('Save') }}</Button>
            </div>
        </form>
    </SectionCard>
</template>
