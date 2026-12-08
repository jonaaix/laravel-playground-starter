<script setup>
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button, Menu, MenuItem, MenuSeparator, OptionStrip } from '@aaix/laravel-islands/vue/helpers';
import IconArrowRightOnRectangle from '../icons/IconArrowRightOnRectangle.vue';
import IconComputerDesktop from '../icons/IconComputerDesktop.vue';
import IconMoon from '../icons/IconMoon.vue';
import IconSun from '../icons/IconSun.vue';
import IconUserCircle from '../icons/IconUserCircle.vue';
import { CHROME_BUTTON_ACTIVE } from '../support/chrome.js';
import Avatar from './Avatar.vue';

const props = defineProps({
    user: { type: Object, required: true },
    accountUrl: { type: String, default: null },
    logoutUrl: { type: String, required: true },
    appearance: { type: String, required: true },
    labels: { type: Object, required: true },
});

const emit = defineEmits(['appearance']);

const firstName = computed(() => props.user.name.trim().split(/\s+/)[0]);

const appearances = computed(() => [
    { value: 'system', label: props.labels.appearanceSystem, icon: IconComputerDesktop, hideLabel: true },
    { value: 'light', label: props.labels.appearanceLight, icon: IconSun, hideLabel: true },
    { value: 'dark', label: props.labels.appearanceDark, icon: IconMoon, hideLabel: true },
]);

function openAccount(close) {
    close();
    router.visit(props.accountUrl);
}

function signOut(close) {
    close();
    router.post(props.logoutUrl);
}
</script>

<template>
    <Menu :width="240" align="end" :offset="8" :label="labels.userMenu">
        <template #trigger="{ toggle, open }">
            <Button tone="ghost" shape="pill" class="hover:!bg-gray-200/70 dark:hover:!bg-white/10" :class="open ? CHROME_BUTTON_ACTIVE : ''" :aria-label="labels.userMenu" aria-haspopup="menu" :aria-expanded="open" @click="toggle">
                <span class="-ml-2.5 -mr-0.5 flex items-center gap-2">
                    <Avatar :initials="user.initials" />
                    <span class="hidden max-w-32 truncate sm:block">{{ firstName }}</span>
                </span>
            </Button>
        </template>

        <template #default="{ close }">
            <div class="px-3 pb-2 pt-1.5">
                <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ user.name }}</p>
                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ user.email }}</p>
            </div>

            <MenuSeparator />

            <MenuItem v-if="accountUrl" @click="openAccount(close)">
                <template #icon><IconUserCircle class="h-5 w-5 text-gray-500 dark:text-gray-400" /></template>
                {{ labels.account }}
            </MenuItem>

            <MenuSeparator v-if="accountUrl" />

            <div class="flex items-center justify-between gap-3 px-3 py-1.5">
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ labels.appearance }}</span>
                <OptionStrip
                    variant="segmented"
                    size="sm"
                    :options="appearances"
                    :model-value="appearance"
                    :aria-label="labels.appearance"
                    @update:model-value="emit('appearance', $event)"
                />
            </div>

            <MenuSeparator />

            <MenuItem @click="signOut(close)">
                <template #icon><IconArrowRightOnRectangle class="h-5 w-5 text-gray-500 dark:text-gray-400" /></template>
                {{ labels.signOut }}
            </MenuItem>
        </template>
    </Menu>
</template>
