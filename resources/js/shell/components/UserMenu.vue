<script setup>
import { router } from '@inertiajs/vue3';
import { Menu, MenuGroup, MenuItem, MenuSeparator } from '@aaix/laravel-islands/vue/helpers';
import IconArrowRightOnRectangle from '../icons/IconArrowRightOnRectangle.vue';
import IconChevronDown from '../icons/IconChevronDown.vue';
import IconComputerDesktop from '../icons/IconComputerDesktop.vue';
import IconMoon from '../icons/IconMoon.vue';
import IconSun from '../icons/IconSun.vue';
import IconUserCircle from '../icons/IconUserCircle.vue';
import Avatar from './Avatar.vue';

const props = defineProps({
    user: { type: Object, required: true },
    accountUrl: { type: String, default: null },
    logoutUrl: { type: String, required: true },
    appearance: { type: String, required: true },
    labels: { type: Object, required: true },
});

const emit = defineEmits(['appearance']);

const APPEARANCES = [
    { value: 'system', label: 'appearanceSystem', icon: IconComputerDesktop },
    { value: 'light', label: 'appearanceLight', icon: IconSun },
    { value: 'dark', label: 'appearanceDark', icon: IconMoon },
];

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
            <button
                type="button"
                class="flex h-9 items-center gap-1.5 rounded-lg pl-1 pr-2 text-gray-500 transition-colors hover:bg-gray-200/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 dark:text-gray-400 dark:hover:bg-white/10"
                :class="open ? 'bg-gray-200/70 dark:bg-white/10' : ''"
                :aria-label="labels.userMenu"
                aria-haspopup="menu"
                :aria-expanded="open"
                @click="toggle"
            >
                <Avatar :initials="user.initials" />
                <IconChevronDown class="h-3.5 w-3.5" />
            </button>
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

            <MenuGroup :label="labels.appearance">
                <MenuItem
                    v-for="option in APPEARANCES"
                    :key="option.value"
                    :checked="appearance === option.value"
                    keep-open
                    @click="emit('appearance', option.value)"
                >
                    <template #icon><component :is="option.icon" class="h-5 w-5 text-gray-500 dark:text-gray-400" /></template>
                    {{ labels[option.label] }}
                </MenuItem>
            </MenuGroup>

            <MenuSeparator />

            <MenuItem @click="signOut(close)">
                <template #icon><IconArrowRightOnRectangle class="h-5 w-5 text-gray-500 dark:text-gray-400" /></template>
                {{ labels.signOut }}
            </MenuItem>
        </template>
    </Menu>
</template>
