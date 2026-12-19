<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { FormField, FormModal, Switch, TextField, useHttpClient, useTranslator } from '@cape-ui/cape-ui/vue';

const props = defineProps({
    open: { type: Boolean, default: false },
    user: { type: Object, default: null },
    storeUrl: { type: String, required: true },
    updateUrl: { type: String, required: true },
});

const emit = defineEmits(['cancel', 'saved']);

const { t } = useTranslator();
const http = useHttpClient();

const form = reactive({ name: '', email: '', password: '', emailVerified: true, isDisabled: false });
const errors = ref({});
const busy = ref(false);

const isEditing = computed(() => props.user !== null);

watch(
    () => props.open,
    (open) => {
        if (!open) {
            return;
        }

        Object.assign(form, {
            name: props.user?.name ?? '',
            email: props.user?.email ?? '',
            password: '',
            emailVerified: props.user?.emailVerified ?? true,
            isDisabled: props.user?.isDisabled ?? false,
        });
        errors.value = {};
    },
);

async function submit() {
    busy.value = true;
    errors.value = {};

    try {
        if (isEditing.value) {
            await http.send(props.updateUrl.replace('__ID__', props.user.id), 'PUT', form);
            emit('saved', t('User updated.'));
        } else {
            await http.send(props.storeUrl, 'POST', form);
            emit('saved', t('User created.'));
        }
    } catch (exception) {
        errors.value = exception.payload?.errors ?? { name: [t('Could not save the user.')] };
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <FormModal
        :open="open"
        :title="isEditing ? t('Edit user') : t('New user')"
        :cancel-label="t('Cancel')"
        :submit-label="isEditing ? t('Save') : t('Create')"
        :busy="busy"
        @cancel="emit('cancel')"
        @submit="submit"
    >
        <FormField :label="t('Name')" :error="errors.name?.[0] ?? ''">
            <TextField v-model="form.name" required />
        </FormField>

        <FormField :label="t('Email')" :error="errors.email?.[0] ?? ''">
            <TextField v-model="form.email" type="email" required />
        </FormField>

        <FormField :label="t('Password')" :error="errors.password?.[0] ?? ''">
            <TextField
                v-model="form.password"
                type="password"
                :required="!isEditing"
                :placeholder="isEditing ? t('Leave empty to keep the current password') : ''"
            />
        </FormField>

        <label class="flex items-center justify-between gap-4">
            <span class="text-sm text-cape-neutral-700 dark:text-cape-neutral-300">{{ t('Email verified') }}</span>
            <Switch v-model="form.emailVerified" />
        </label>

        <label v-if="!user?.isSelf" class="flex items-center justify-between gap-4">
            <span class="flex flex-col">
                <span class="text-sm text-cape-neutral-700 dark:text-cape-neutral-300">{{ t('Disabled') }}</span>
                <span class="text-xs text-cape-neutral-500 dark:text-cape-neutral-400">{{ t('Disabled accounts cannot sign in.') }}</span>
            </span>
            <Switch v-model="form.isDisabled" variant="danger" />
        </label>
    </FormModal>
</template>
