<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import AppearanceTabs from '@/components/AppearanceTabs.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { type BreadcrumbItem } from '@/types';

import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { onMounted } from 'vue';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Appearance settings',
        href: '/settings/appearance',
    },
];

onMounted(() => {
    // If Google Translate script is already loaded, initialize again on mount
    if (window.google && window.google.translate) {
      new window.google.translate.TranslateElement(
        {pageLanguage: 'en', includedLanguages: 'en,hi,fr,es,de,zh-CN,ja,ko'},
        'google_translate_element'
      );
    }
});
</script>
<style>
/* Add this to your styles.css or Tailwind overrides */
.goog-te-gadget {
  font-family: inherit;
  font-size: 14px;
  color: #333;
}
/* Hides the Google Translate toolbar/status bar */
iframe {
  display: none !important;
}
#tradingview_chart iframe{
    display: block !important;
}
body {
  top: 0px !important;
}
</style>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Appearance settings" />

        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall title="Appearance settings" description="Update your account's appearance settings" />
                <AppearanceTabs />
            </div>

            <div>
                <!-- Translate Dropdown -->
                <div id="google_translate_element" class="mb-4" style="display: block !important;"></div>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
