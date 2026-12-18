<script setup>
import { Badge, Card, IconButton, useTranslator } from '@cape-ui/cape-ui/vue';
import { formatRelative } from '@shared/format.js';
import IconPencilSquare from '@shared/Icons/IconPencilSquare.vue';
import IconTrash from '@shared/Icons/IconTrash.vue';

defineProps({
    row: { type: Object, required: true },
});

const emit = defineEmits(['edit', 'delete']);

const { t } = useTranslator();
</script>

<template>
    <Card :interactive="false">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-cape-neutral-950 dark:text-white">
                    {{ row.name }}
                    <Badge v-if="row.isSelf" variant="neutral">{{ t('You') }}</Badge>
                </p>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-sm break-all text-cape-neutral-600 dark:text-cape-neutral-300">
                    {{ row.email }}
                    <Badge v-if="!row.emailVerified" variant="warning">{{ t('Unverified') }}</Badge>
                </p>
            </div>
            <Badge :variant="row.isDisabled ? 'danger' : 'success'">
                {{ row.isDisabled ? t('Disabled') : t('Active') }}
            </Badge>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2">
            <p class="text-xs tabular-nums text-cape-neutral-500 dark:text-cape-neutral-400">
                {{ t('Last login') }}: {{ row.lastLoginAt ? formatRelative(row.lastLoginAt) : '—' }}
            </p>
            <div class="flex items-center gap-1">
                <IconButton :label="t('Edit')" @click="emit('edit', row)">
                    <IconPencilSquare />
                </IconButton>
                <IconButton v-if="!row.isSelf" :label="t('Delete')" variant="danger" @click="emit('delete', row)">
                    <IconTrash />
                </IconButton>
            </div>
        </div>
    </Card>
</template>
