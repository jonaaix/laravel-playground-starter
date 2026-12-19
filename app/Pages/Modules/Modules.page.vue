<script setup>
import { computed, ref } from 'vue';
import { Badge, Button, Card, SearchInput, useTranslator, useViewWidth } from '@cape-ui/cape-ui/vue';
import IconSquares2x2 from '@shared/Icons/IconSquares2x2.vue';
import { PageHeader } from '@shell';
import ModuleGroupCard from './Components/ModuleGroupCard.vue';

const props = defineProps({
    groups: { type: Array, required: true },
    initial: { type: Object, required: true },
});
const { t } = useTranslator();

const CATALOG_WIDTH = 1120;

const { root, rootStyle } = useViewWidth({ baseWidth: CATALOG_WIDTH });

const query = ref(props.initial.q);

const total = computed(() => props.groups.reduce((sum, group) => sum + group.entries.length, 0));

const visibleGroups = computed(() => {
    const needle = query.value.trim().toLowerCase();

    if (needle === '') {
        return props.groups;
    }

    return props.groups
        .map((group) => ({
            ...group,
            entries: group.label.toLowerCase().includes(needle)
                ? group.entries
                : group.entries.filter((entry) => entry.label.toLowerCase().includes(needle)),
        }))
        .filter((group) => group.entries.length > 0);
});

function setQuery(value) {
    query.value = value;

    const url = new URL(window.location.href);
    value.trim() === '' ? url.searchParams.delete('q') : url.searchParams.set('q', value);
    window.history.replaceState(window.history.state, '', url);
}
</script>

<template>
    <div ref="root" class="cape-view modules mx-auto w-full space-y-4" :style="rootStyle">
        <PageHeader :title="t('Modules')">
            <template #leading>
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-cape-primary-50 text-cape-primary-600 dark:bg-cape-primary-500/10 dark:text-cape-primary-400">
                    <IconSquares2x2 class="h-5 w-5" />
                </span>
            </template>
            <template #badge>
                <Badge numeric>{{ total }}</Badge>
            </template>
            <template #actions>
                <SearchInput
                    class="w-full sm:w-72"
                    :model-value="query"
                    :placeholder="t('Search modules…')"
                    @update:model-value="setQuery"
                    @clear="setQuery('')"
                />
            </template>
        </PageHeader>

        <div v-if="visibleGroups.length > 0" class="columns-1 gap-4 sm:columns-2 lg:columns-3">
            <ModuleGroupCard v-for="group in visibleGroups" :key="group.key" :group="group" />
        </div>

        <Card v-else :interactive="false">
            <div class="space-y-3 py-6 text-center">
                <p class="text-sm text-cape-neutral-500 dark:text-cape-neutral-400">{{ t('No modules match your search') }}</p>
                <Button variant="secondary" @click="setQuery('')">{{ t('Clear search') }}</Button>
            </div>
        </Card>
    </div>
</template>
