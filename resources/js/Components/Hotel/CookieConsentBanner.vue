<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const STORAGE_KEY = 'vije_cookie_consent';
const isVisible = ref(false);
const showDetails = ref(false);

const consent = ref({
  necessary: true,
  preferences: true,
  statistics: true,
  marketing: true,
});

const pushConsentToDataLayer = (prefs) => {
  if (typeof window === 'undefined') return;
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: 'cookie_consent_updated',
    consent_preferences: prefs,
    ad_storage: prefs.marketing ? 'granted' : 'denied',
    analytics_storage: prefs.statistics ? 'granted' : 'denied',
    personalization_storage: prefs.preferences ? 'granted' : 'denied',
  });
};

onMounted(() => {
  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) {
      isVisible.value = true;
    } else {
      pushConsentToDataLayer(JSON.parse(saved));
    }
  } catch {
    isVisible.value = true;
  }
});

const saveConsent = (prefs) => {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
  } catch {
    // Ignore storage quota errors
  }
  pushConsentToDataLayer(prefs);
  isVisible.value = false;
};

const allowAll = () => {
  saveConsent({ necessary: true, preferences: true, statistics: true, marketing: true });
};

const necessaryOnly = () => {
  saveConsent({ necessary: true, preferences: false, statistics: false, marketing: false });
};

const allowSelections = () => {
  saveConsent({ ...consent.value, necessary: true });
};
</script>

<template>
  <transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="translate-y-full opacity-0"
    enter-to-class="translate-y-0 opacity-100"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="translate-y-0 opacity-100"
    leave-to-class="translate-y-full opacity-0"
  >
    <div
      v-if="isVisible"
      class="fixed bottom-0 inset-x-0 z-50 bg-[#FAF8F5] border-t border-[#E6DEC9] shadow-2xl px-6 py-6 md:px-12 font-sans"
    >
      <div class="max-w-7xl mx-auto space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="max-w-3xl space-y-1.5">
            <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-[#1C2826]">
              This Website Uses Cookies
            </h3>
            <p class="text-xs text-[#2B3023]/80 leading-relaxed">
              We use cookies to enhance your browsing experience, analyze site traffic (GA4), and personalize marketing (Meta Pixel). Read our
              <Link href="/privacy" class="underline text-[#1C2826] hover:text-[#C5A059]">Privacy Policy</Link>.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <button
              type="button"
              @click="allowAll"
              class="px-5 py-2.5 bg-[#C5A059] text-[#1C2826] text-[11px] uppercase tracking-[0.18em] font-semibold hover:bg-[#D9CEB2] transition-colors"
            >
              Allow All Cookies
            </button>
            <button
              type="button"
              @click="showDetails ? allowSelections() : (showDetails = true)"
              class="px-5 py-2.5 border border-[#1C2826]/30 text-[#1C2826] text-[11px] uppercase tracking-[0.18em] font-medium hover:border-[#C5A059] transition-colors"
            >
              {{ showDetails ? 'Save Selections' : 'Customize' }}
            </button>
            <button
              type="button"
              @click="necessaryOnly"
              class="px-3 py-2.5 text-[11px] uppercase tracking-[0.15em] text-[#2B3023]/70 hover:text-[#1C2826]"
            >
              Necessary Only
            </button>
          </div>
        </div>

        <div v-if="showDetails" class="pt-3 border-t border-[#E6DEC9] flex flex-wrap gap-6 text-xs text-[#1C2826]">
          <label class="inline-flex items-center gap-2 opacity-70">
            <input type="checkbox" checked disabled class="rounded border-[#D9CEB2] text-[#1C2826]" />
            <span>Necessary</span>
          </label>
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input v-model="consent.preferences" type="checkbox" class="rounded border-[#D9CEB2] text-[#1C2826]" />
            <span>Preferences</span>
          </label>
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input v-model="consent.statistics" type="checkbox" class="rounded border-[#D9CEB2] text-[#1C2826]" />
            <span>Statistics (GA4)</span>
          </label>
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input v-model="consent.marketing" type="checkbox" class="rounded border-[#D9CEB2] text-[#1C2826]" />
            <span>Marketing (Meta Pixel)</span>
          </label>
        </div>
      </div>
    </div>
  </transition>
</template>

