<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Calendar, ChevronLeft, ChevronRight, X } from 'lucide-vue-next';
import { useAlaricBooking } from '@/composables/useAlaricBooking';
import { useLocale } from '@/composables/useLocale';
import { bookingDays, nextBookingDay, validStay } from '@/utils/bookingDates';

const { getBookingHref, getRoomSearchHref, submitAlaricPost, trackBookNow } = useAlaricBooking();
const { currentLocale, t } = useLocale();
const props = defineProps({
  roomName: { type: String, default: '' },
  roomId: { type: String, default: '' },
  maxAdults: { type: Number, default: 4 },
  sourcePage: { type: String, default: 'booking_bar' },
});
const dialog = ref(null);
const [today] = new Date().toLocaleString('sv-SE', { timeZone: 'Asia/Makassar' }).split(' ');
const checkIn = ref('');
const checkOut = ref('');
const guestLimit = computed(() => Math.min(7, Math.max(1, props.maxAdults || 4)));
const adults = ref(Math.min(2, guestLimit.value));
const offerCode = ref('');
const month = ref(0);
const valid = computed(() => validStay(checkIn.value, checkOut.value, today));
const minCheckOut = computed(() => checkIn.value ? nextBookingDay(checkIn.value) : today);
const calendars = computed(() => [month.value, month.value + 1].map((offset) => bookingDays(today, offset)));
const dateLabel = (date, options) => new Intl.DateTimeFormat(currentLocale.value, { ...options, timeZone: 'UTC' }).format(new Date(date));
const dayNames = computed(() => Array.from({ length: 7 }, (_, i) => dateLabel(`2026-01-${12 + i}`, { weekday: 'short' })));

function selectDay(day) {
  if (checkIn.value && !checkOut.value && day > checkIn.value) {
    checkOut.value = day;
  } else {
    checkIn.value = day;
    checkOut.value = '';
  }
}

function openBooking() {
  if (!dialog.value.open) dialog.value.showModal();
}

function handleBookingLink(event) {
  if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  if (!event.target.closest?.('a[href="#booking"]')) return;
  event.preventDefault();
  openBooking();
}

onMounted(() => {
  if (props.roomName) return;
  document.addEventListener('click', handleBookingLink);
  if (window.location.hash === '#booking') openBooking();
});
onUnmounted(() => document.removeEventListener('click', handleBookingLink));

function submitBooking() {
  if (!valid.value || !Number.isInteger(adults.value) || adults.value < 1 || adults.value > guestLimit.value) return;
  if (props.roomName) {
    const targetUrl = getRoomSearchHref({ checkin: checkIn.value, checkout: checkOut.value, adults: adults.value, room: props.roomId, promocode: offerCode.value.trim() });
    trackBookNow(props.sourcePage, props.roomName, { checkIn: checkIn.value, checkOut: checkOut.value, guestsCount: adults.value, targetUrl });
    window.location.assign(targetUrl);
    return;
  }

  const targetUrl = getBookingHref({ checkin: checkIn.value, checkout: checkOut.value, group_adults: adults.value });
  trackBookNow('booking_bar', null, { checkIn: checkIn.value, checkOut: checkOut.value, guestsCount: adults.value, targetUrl });
  submitAlaricPost({ checkIn: checkIn.value, checkOut: checkOut.value, adults: adults.value, offerCode: offerCode.value });
}
</script>

<template>
  <div id="booking" class="mx-auto max-w-4xl scroll-mt-24 px-4">
    <div v-if="!roomName" class="flex flex-col gap-4 border border-luxury-sand bg-luxury-offwhite p-4 shadow-lg sm:flex-row sm:items-center sm:justify-between sm:px-6">
      <div class="flex items-center gap-3 text-luxury-charcoal">
        <Calendar class="h-5 w-5 shrink-0 text-luxury-bronze" aria-hidden="true" />
        <div>
          <p class="font-serif text-xl">{{ t('Book Your Stay') }}</p>
          <p class="text-sm">{{ valid ? `${checkIn} — ${checkOut}` : t('Select dates') }} · {{ adults }} {{ t('Adults') }}</p>
        </div>
      </div>
      <button type="button" aria-haspopup="dialog" class="min-h-11 bg-luxury-gold px-6 py-2 text-xs font-semibold uppercase tracking-widest text-luxury-charcoal hover:bg-luxury-sand" @click="openBooking">
        {{ t('Check Availability') }}
      </button>
    </div>

    <Teleport to="body" :disabled="!!roomName">
      <component :is="roomName ? 'section' : 'dialog'" ref="dialog" aria-labelledby="booking-title"
        :class="roomName ? 'border border-luxury-sand bg-luxury-offwhite' : 'fixed inset-0 m-0 h-[100dvh] max-h-none w-full max-w-none overflow-y-auto overscroll-contain bg-luxury-offwhite p-0 text-luxury-charcoal'">
        <form class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-8 sm:py-10" @submit.prevent="submitBooking">
          <div class="flex items-center justify-between gap-3 border-b border-luxury-sand pb-4">
            <h2 id="booking-title" class="pb-4 font-serif text-2xl sm:text-4xl">{{ roomName ? t('Check Availability') : 'Vije Boutique Resort' }}</h2>
            <button v-if="!roomName" type="button" autofocus :aria-label="t('Close booking')" class="grid h-11 w-11 shrink-0 place-items-center hover:bg-luxury-sand/40" @click="dialog.close()">
              <X class="h-6 w-6" aria-hidden="true" />
            </button>
          </div>

          <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:items-start">
            <label class="min-w-0 border border-luxury-sand px-2 pt-2 text-xs sm:px-3">
              {{ t('Check In') }}
              <input v-model="checkIn" type="date" required :min="today" class="block h-11 w-full min-w-0 border-0 bg-transparent p-0 text-base" @change="checkOut = valid ? checkOut : ''" />
            </label>
            <label class="min-w-0 border border-luxury-sand px-2 pt-2 text-xs sm:px-3">
              {{ t('Check Out') }}
              <input v-model="checkOut" type="date" required :min="minCheckOut" class="block h-11 w-full min-w-0 border-0 bg-transparent p-0 text-base" />
            </label>
            <label class="border border-luxury-sand px-2 pt-2 text-xs sm:px-3">
              {{ t('Adults') }}
              <select v-model="adults" class="block h-11 w-full border-0 bg-transparent pl-0 text-base">
                <option v-for="count in guestLimit" :key="count" :value="count">{{ count }}</option>
              </select>
            </label>
            <details class="border border-luxury-sand px-2 text-sm sm:px-3">
              <summary class="min-h-[3.25rem] cursor-pointer py-4">{{ t('Promo code') }}</summary>
              <input v-model="offerCode" type="text" :aria-label="t('Promo code')" class="mb-2 h-11 w-full border-luxury-sand bg-white text-base" />
            </details>
          </div>

          <div>
            <div class="mb-3 flex items-center justify-between gap-2">
              <button type="button" :disabled="month === 0" :aria-label="t('Previous month')" class="grid h-11 w-11 place-items-center disabled:opacity-30" @click="month--">
                <ChevronLeft class="h-5 w-5" aria-hidden="true" />
              </button>
              <p aria-live="polite" class="text-center text-sm">{{ t(valid ? 'Dates selected' : checkIn ? 'Select check-out date' : 'Select check-in date') }}</p>
              <button type="button" :aria-label="t('Next month')" class="grid h-11 w-11 place-items-center" @click="month++">
                <ChevronRight class="h-5 w-5" aria-hidden="true" />
              </button>
            </div>

            <div class="grid gap-8 md:grid-cols-2">
              <section v-for="(days, index) in calendars" :key="index" :class="index ? 'hidden md:block' : ''">
                <h3 class="mb-3 text-center font-serif text-2xl">{{ dateLabel(days.find(Boolean), { month: 'long', year: 'numeric' }) }}</h3>
                <div class="grid grid-cols-7 text-center">
                  <span v-for="(name, i) in dayNames" :key="`weekday-${i}`" class="py-2 text-xs font-medium">{{ name }}</span>
                  <template v-for="(day, i) in days" :key="day || `blank-${i}`">
                    <button v-if="day" type="button" :disabled="day < today" :aria-label="dateLabel(day, { dateStyle: 'full' })" :aria-pressed="day === checkIn || day === checkOut"
                      class="min-h-11 border border-transparent text-sm hover:border-luxury-gold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] disabled:opacity-30"
                      :class="day === checkIn || day === checkOut ? 'bg-luxury-forest text-white' : (day > checkIn && day < checkOut ? 'bg-luxury-sand/60' : '')" @click="selectDay(day)">
                      {{ Number(day.slice(-2)) }}
                    </button>
                    <span v-else aria-hidden="true"></span>
                  </template>
                </div>
              </section>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 border-t border-luxury-sand pt-4">
            <p class="text-sm">{{ t('Availability and rates on the booking page') }}</p>
            <button type="submit" :disabled="!valid" class="min-h-11 w-full bg-luxury-gold px-6 py-3 text-xs font-semibold uppercase tracking-widest text-luxury-charcoal disabled:opacity-50 sm:w-auto">
              {{ t('Check Availability') }}
            </button>
          </div>
        </form>
      </component>
    </Teleport>
  </div>
</template>

<style scoped>
dialog[open] {
  overscroll-behavior: contain;
}

:global(html:has(dialog[aria-labelledby='booking-title'][open])) {
  overflow: hidden;
}
</style>