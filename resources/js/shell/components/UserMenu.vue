<script setup>
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Avatar, IconButton, Menu,MenuItem, MenuSeparator, OptionStrip } from '@cape-ui/cape-ui/vue';
import IconArrowRightOnRectangle from '../icons/IconArrowRightOnRectangle.vue';
import IconComputerDesktop from '../icons/IconComputerDesktop.vue';
import IconMoon from '../icons/IconMoon.vue';
import IconSun from '../icons/IconSun.vue';
import IconUserCircle from '../icons/IconUserCircle.vue';

const props = defineProps({
    user: { type: Object, required: true },
    accountUrl: { type: String, default: null },
    logoutUrl: { type: String, required: true },
    appearance: { type: String, required: true },
    labels: { type: Object, required: true },
});

const emit = defineEmits(['appearance']);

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
            <IconButton
                :label="labels.userMenu"
                size="lg"
                :variant="open ? 'active' : 'quiet'"
                :tooltip="false"
                aria-haspopup="menu"
                :aria-expanded="open"
                @click="toggle"
            >
                <Avatar :name="user.name" size="sm" />
            </IconButton>
        </template>

        <template #default="{ close }">
            <div class="px-3 pb-2 pt-1.5">
                <p class="truncate text-sm font-medium text-cape-neutral-900 dark:text-white">{{ user.name }}</p>
                <p class="truncate text-xs text-cape-neutral-500 dark:text-cape-neutral-400">{{ user.email }}</p>
            </div>

            <MenuSeparator />

            <MenuItem v-if="accountUrl" @click="openAccount(close)">
                <template #icon><IconUserCircle class="h-5 w-5" /></template>
                {{ labels.account }}
            </MenuItem>

            <MenuSeparator v-if="accountUrl" />

            <div class="flex items-center justify-between gap-3 px-3 py-1.5">
                <span class="text-sm text-cape-neutral-700 dark:text-cape-neutral-300">{{ labels.appearance }}</span>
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
                <template #icon><IconArrowRightOnRectangle class="h-5 w-5" /></template>
                {{ labels.signOut }}
            </MenuItem>
        </template>
    </Menu>
</template>
