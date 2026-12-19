<script setup>
import { computed, ref } from 'vue';
import { Card, Switch, ToastHost, provideToasts, useHttpClient, useTranslator, useViewWidth } from '@cape-ui/cape-ui/vue';
import { PageHeader } from '@shell';
import VerticalTabs from './Components/VerticalTabs.vue';

const props = defineProps({
    updateUrl: { type: String, required: true },
    settings: { type: Object, required: true },
    tabs: { type: Array, required: true },
    initial: { type: Object, required: true },
});
const { t } = useTranslator();
const http = useHttpClient();
const SETTINGS_WIDTH = 992;

const { root, rootStyle } = useViewWidth({ baseWidth: SETTINGS_WIDTH });
const toast = provideToasts();

const TAB_LABELS = { general: () => t('General') };

const tabs = computed(() => props.tabs.map((key) => ({ key, label: TAB_LABELS[key]() })));
const activeTab = ref(props.initial.tab);

function setTab(key) {
    activeTab.value = key;

    const url = new URL(window.location.href);
    url.searchParams.set('tab', key);
    window.history.replaceState(window.history.state, '', url);
}

const registrationEnabled = ref(props.settings.registrationEnabled);
const saving = ref(false);

async function setRegistration(value) {
    const previous = registrationEnabled.value;
    registrationEnabled.value = value;
    saving.value = true;

    try {
        const { data } = await http.send(props.updateUrl, 'PUT', { registrationEnabled: value });
        registrationEnabled.value = data.data.registrationEnabled;
        toast.success(value ? t('Registration enabled.') : t('Registration disabled.'));
    } catch {
        registrationEnabled.value = previous;
        toast.danger(t('Could not save the setting.'));
    } finally {
        saving.value = false;
    }
}
</script>

<template>
    <div ref="root" class="cape-view app-settings mx-auto w-full space-y-4" :style="rootStyle">
        <PageHeader :title="t('App Settings')" />

        <div class="flex flex-col gap-4 md:flex-row md:items-start">
            <VerticalTabs
                class="md:w-52 md:shrink-0"
                :items="tabs"
                :model-value="activeTab"
                :label="t('Settings sections')"
                @update:model-value="setTab"
            />

            <div class="min-w-0 flex-1">
                <Card v-if="activeTab === 'general'" :interactive="false">
                    <template #header>
                        <h2 class="text-base font-semibold text-cape-neutral-900 dark:text-white">{{ t('General') }}</h2>
                    </template>

                    <label class="flex items-center justify-between gap-6">
                        <span class="flex max-w-prose flex-col gap-0.5">
                            <span class="text-sm font-medium text-cape-neutral-900 dark:text-white">{{ t('Public registration') }}</span>
                            <span class="text-sm text-cape-neutral-500 dark:text-cape-neutral-400">
                                {{ t('Anyone can create an account from the sign-in page. Turn this off once your team is set up.') }}
                            </span>
                        </span>
                        <Switch
                            :model-value="registrationEnabled"
                            :disabled="saving"
                            :aria-label="t('Public registration')"
                            @update:model-value="setRegistration"
                        />
                    </label>
                </Card>
            </div>
        </div>

        <ToastHost />
    </div>
</template>
