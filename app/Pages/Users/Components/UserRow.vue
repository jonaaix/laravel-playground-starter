<script setup>
import { Badge, IconButton, useTranslator } from '@cape-ui/cape-ui/vue';
import { formatRelative } from '@shared/format.js';
import IconPencilSquare from '@shared/Icons/IconPencilSquare.vue';
import IconTrash from '@shared/Icons/IconTrash.vue';

defineProps({
    row: { type: Object, required: true },
    columns: { type: Array, required: true },
});

const emit = defineEmits(['edit', 'delete']);

const { t } = useTranslator();
</script>

<template>
    <tr class="text-sm text-cape-neutral-700 dark:text-cape-neutral-300">
        <td v-if="columns.includes('name')">
            <div class="flex items-center gap-2 font-medium text-cape-neutral-900 dark:text-white">
                {{ row.name }}
                <Badge v-if="row.isSelf" variant="neutral">{{ t('You') }}</Badge>
            </div>
        </td>
        <td v-if="columns.includes('email')">
            <div class="flex items-center gap-2 whitespace-nowrap">
                {{ row.email }}
                <Badge v-if="!row.emailVerified" variant="warning">{{ t('Unverified') }}</Badge>
            </div>
        </td>
        <td v-if="columns.includes('status')">
            <Badge :variant="row.isDisabled ? 'danger' : 'success'">
                {{ row.isDisabled ? t('Disabled') : t('Active') }}
            </Badge>
        </td>
        <td v-if="columns.includes('last_login_at')" class="whitespace-nowrap tabular-nums text-cape-neutral-500 dark:text-cape-neutral-400">
            {{ row.lastLoginAt ? formatRelative(row.lastLoginAt) : '—' }}
        </td>
        <td v-if="columns.includes('created_at')" class="whitespace-nowrap tabular-nums text-cape-neutral-500 dark:text-cape-neutral-400">
            {{ formatRelative(row.createdAt) }}
        </td>
        <td v-if="columns.includes('actions')">
            <div class="flex items-center justify-end gap-1">
                <IconButton :label="t('Edit')" @click="emit('edit', row)">
                    <IconPencilSquare />
                </IconButton>
                <IconButton
                    v-if="!row.isSelf"
                    :label="t('Delete')"
                    variant="danger"
                    @click="emit('delete', row)"
                >
                    <IconTrash />
                </IconButton>
            </div>
        </td>
    </tr>
</template>
