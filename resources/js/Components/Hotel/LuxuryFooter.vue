<script setup>
import { Link } from '@inertiajs/vue3';
import { useAlaricBooking, pushDataLayer } from '@/composables/useAlaricBooking';
import { useLocale } from '@/composables/useLocale';

const { getModifyHref } = useAlaricBooking();
const { currentLocale, t } = useLocale();
</script>

<template>
  <footer class="bg-[#1A1A1A] text-[#FAF8F5]/80 font-sans border-t border-[#2B3023]">
    <div class="max-w-7xl mx-auto px-6 py-16 lg:py-20 grid grid-cols-1 md:grid-cols-3 gap-12 text-xs tracking-[0.12em]">
      <!-- Column 1 -->
      <div class="flex flex-col gap-3.5 uppercase">
        <Link :href="`/${currentLocale}/overview/news-stories`" class="hover:text-[#C5A059] transition-colors">{{ t("What's New?") }}</Link>
        <Link :href="`/${currentLocale}/overview/our-heritage`" class="hover:text-[#C5A059] transition-colors">{{ t('Our Heritage') }}</Link>
        <Link :href="`/${currentLocale}/getting-here`" class="hover:text-[#C5A059] transition-colors">{{ t('Getting Here') }}</Link>
        <Link :href="`/${currentLocale}/contact-us`" class="hover:text-[#C5A059] transition-colors">{{ t('Contact Us') }}</Link>
      </div>

      <!-- Column 2 -->
      <div class="flex flex-col gap-3.5 uppercase">
        <Link :href="`/${currentLocale}/price-match-promise`" class="hover:text-[#C5A059] transition-colors">{{ t('Price Match Promise') }}</Link>
        <a
          :href="getModifyHref()"
          target="_blank"
          rel="noopener noreferrer"
          class="text-[#C5A059] hover:underline"
        >
          {{ t('Modify or cancel your booking') }}
        </a>
        <Link :href="`/${currentLocale}/careers`" class="hover:text-[#C5A059] transition-colors">{{ t('Careers') }}</Link>
      </div>

      <!-- Column 3: Social Media (Email Subscription hidden for now) -->
      <div class="space-y-5">
        <!--
        <div>
          <p class="uppercase text-[#C5A059] mb-2 font-medium">{{ t('Email Subscription') }}</p>
          <p class="text-[#FAF8F5]/65 normal-case tracking-normal mb-3">
            {{ t($page.props.footer?.newsletter_title || 'Receive quiet stories and seasonal privileges.') }}
          </p>
          <form @submit.prevent="pushDataLayer('submit_newsletter', { page: 'home' })" class="flex gap-2">
            <input
              type="email"
              required
              :placeholder="t('Your email address')"
              class="flex-1 bg-[#121212] border border-[#2B3023] rounded-lg px-3 py-2.5 text-xs text-[#FAF8F5] placeholder-[#FAF8F5]/40 focus:outline-none focus:border-[#C5A059]"
            />
            <button type="submit" class="px-5 py-2.5 bg-[#C5A059] text-[#1C2826] uppercase tracking-wider text-[11px] font-semibold rounded-lg hover:bg-[#D9CEB2] transition-colors">
              {{ t('Join') }}
            </button>
          </form>
        </div>
        -->

        <div>
          <p class="uppercase text-[#C5A059] mb-3 font-medium">{{ t('Connect With Us') }}</p>
          <p class="text-[#FAF8F5]/65 normal-case tracking-normal mb-4 leading-relaxed">
            Jalan Suweta, Ubud, Bali<br />
            reservation@vijeboutiqueresort.com
          </p>
          <div class="flex flex-wrap gap-5 uppercase pt-1">
            <a :href="$page.props.footer?.instagram || 'https://www.instagram.com/vijeboutiqueresort/'" target="_blank" rel="noopener noreferrer" class="hover:text-[#C5A059] transition-colors">Instagram</a>
            <a :href="$page.props.footer?.facebook || 'https://www.facebook.com/vijeboutiqueresort/'" target="_blank" rel="noopener noreferrer" class="hover:text-[#C5A059] transition-colors">Facebook</a>
            <a v-if="$page.props.footer?.youtube" :href="$page.props.footer.youtube" target="_blank" rel="noopener noreferrer" class="hover:text-[#C5A059] transition-colors">YouTube</a>
            <a v-if="$page.props.footer?.whatsapp" :href="$page.props.footer.whatsapp" target="_blank" rel="noopener noreferrer" class="hover:text-[#C5A059] transition-colors">WhatsApp</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="border-t border-white/10">
      <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-[11px] text-[#FAF8F5]/50 font-light">
        <div>
          &copy; {{ new Date().getFullYear() }} Vije Boutique Resort. Developed by <a href="https://synbarra.com" target="_blank" class="text-[#C5A059] hover:underline">Hasan Arofid</a>. All Rights Reserved.
        </div>
        <div class="flex items-center gap-6">
          <Link href="/privacy" class="hover:text-[#C5A059] transition-colors">Privacy Policy</Link>
          <Link href="/terms" class="hover:text-[#C5A059] transition-colors">Terms of Service</Link>
        </div>
      </div>
    </div>
  </footer>
</template>
