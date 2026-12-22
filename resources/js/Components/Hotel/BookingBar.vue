<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { Calendar, Users, Home, ArrowRight, Sparkles, Tag } from 'lucide-vue-next';
import { useAlaricBooking } from '@/composables/useAlaricBooking';
import { useLocale } from '@/composables/useLocale';

const { getBookingHref, submitAlaricPost, trackBookNow } = useAlaricBooking();
const { t } = useLocale();

const props = defineProps({
  rooms: {
    type: Array,
    default: () => [],
  },
});

const checkInDate = ref('');
const checkOutDate = ref('');
const guestsCount = ref(2);
const selectedRoomId = ref('');
const offerCode = ref('');
const calendarDates = ref({});
const isSubmitting = ref(false);

onMounted(async () => {
  try {
    const res = await fetch('/api/alaric/calendar', { headers: { Accept: 'application/json' } });
    if (res.ok) {
      const json = await res.json();
      if (json?.dates && typeof json.dates === 'object') {
        calendarDates.value = json.dates;
      }
    }
  } catch {
    // Keep silent fallback to static room price
  }
});

const today = new Date();
const tomorrow = new Date(today);
tomorrow.setDate(tomorrow.getDate() + 1);
const nextDay = new Date(today);
nextDay.setDate(nextDay.getDate() + 4);

checkInDate.value = tomorrow.toISOString().split('T')[0];
checkOutDate.value = nextDay.toISOString().split('T')[0];

const todayIso = today.toISOString().split('T')[0];

const minCheckOutDate = computed(() => {
  if (!checkInDate.value) return todayIso;
  const d = new Date(checkInDate.value);
  d.setDate(d.getDate() + 1);
  return d.toISOString().split('T')[0];
});

watch(checkInDate, (newVal) => {
  if (!newVal) return;
  if (!checkOutDate.value || checkOutDate.value <= newVal) {
    checkOutDate.value = minCheckOutDate.value;
  }
});

watch(
  () => props.rooms,
  (list) => {
    if (list?.length && !selectedRoomId.value) {
      selectedRoomId.value = list[0].id;
    }
  },
  { immediate: true }
);

const selectedRoom = computed(() => {
  return props.rooms.find((r) => r.id === Number(selectedRoomId.value)) || props.rooms[0] || null;
});

const liveCheckInStatus = computed(() => {
  if (!checkInDate.value || !calendarDates.value) return null;
  return calendarDates.value[checkInDate.value] || null;
});

const nightsCount = computed(() => {
  if (!checkInDate.value || !checkOutDate.value) return 1;
  const d1 = new Date(checkInDate.value);
  const d2 = new Date(checkOutDate.value);
  const diffDays = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
  return diffDays > 0 ? diffDays : 1;
});

const calculatedTotal = computed(() => {
  if (!selectedRoom.value) return 0;
  return nightsCount.value * Number(selectedRoom.value.price_per_night || 0);
});

const handleBookingSubmit = () => {
  isSubmitting.value = true;

  const targetUrl = getBookingHref({
    checkin: checkInDate.value,
    checkout: checkOutDate.value,
    group_adults: guestsCount.value,
  });

  trackBookNow('booking_bar', selectedRoom.value?.name || null, {
    checkIn: checkInDate.value,
    checkOut: checkOutDate.value,
    guestsCount: guestsCount.value,
    targetUrl,
  });

  submitAlaricPost({
    checkIn: checkInDate.value,
    checkOut: checkOutDate.value,
    adults: guestsCount.value,
    offerCode: offerCode.value,
  });

  isSubmitting.value = false;
};
</script>

<template>
  <div id="booking" class="w-full max-w-5xl mx-auto px-4 my-4 scroll-mt-24">
    <div class="bg-[#FAF8F5] border border-[#E6DEC9] p-5 lg:p-7 shadow-2xl rounded-3xl relative z-30 font-sans text-left space-y-4">
      <!-- Compact Header + Estimated Total -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E6DEC9] pb-3.5">
        <div>
          <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-[#C5A059]/15 text-[#C5A059] rounded-full text-[10px] font-mono tracking-widest uppercase mb-1">
            <Sparkles class="w-3 h-3" />
            <span>Direct Reservation Channel</span>
          </div>
          <h3 class="font-serif text-xl lg:text-2xl text-[#1C2826]">{{ t('Reservasi Langsung Resort') }}</h3>
        </div>

        <div v-if="selectedRoom" class="text-left sm:text-right bg-[#F4EFE6] px-4 py-2 rounded-2xl border border-[#E6DEC9]">
          <span class="text-[10px] font-mono uppercase text-[#1C2826]/60 block">{{ t('Estimated Total') }} ({{ nightsCount }} {{ t('Nights') }})</span>
          <span class="font-serif text-lg lg:text-xl font-bold text-[#1C2826]">
            Rp {{ Number(calculatedTotal).toLocaleString('id-ID') }}
          </span>
          <span v-if="liveCheckInStatus?.formatted_price" class="block text-[10px] font-mono text-[#1C2826]/65">
            Alaric live rate from {{ liveCheckInStatus.formatted_price }} / night
          </span>
          <span v-if="liveCheckInStatus && !liveCheckInStatus.allotment" class="block text-[10px] text-rose-600 font-medium">
            Sold out on selected check-in
          </span>
        </div>
      </div>

      <!-- Compact Direct Booking Form -->
      <form @submit.prevent="handleBookingSubmit" class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <!-- Check In -->
          <div class="flex flex-col space-y-1 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
            <label class="text-[10px] uppercase tracking-wider text-[#1C2826]/70 font-mono flex items-center gap-1.5">
              <Calendar class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>{{ t('Check In') }}</span>
            </label>
            <input
              type="date"
              v-model="checkInDate"
              :min="todayIso"
              required
              class="bg-transparent border-0 p-0 text-xs font-medium text-[#1C2826] focus:ring-0 cursor-pointer"
            />
          </div>

          <!-- Check Out -->
          <div class="flex flex-col space-y-1 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
            <label class="text-[10px] uppercase tracking-wider text-[#1C2826]/70 font-mono flex items-center gap-1.5">
              <Calendar class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>{{ t('Check Out') }}</span>
            </label>
            <input
              type="date"
              v-model="checkOutDate"
              :min="minCheckOutDate"
              required
              class="bg-transparent border-0 p-0 text-xs font-medium text-[#1C2826] focus:ring-0 cursor-pointer"
            />
          </div>

          <!-- Guests -->
          <div class="flex flex-col space-y-1 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
            <label class="text-[10px] uppercase tracking-wider text-[#1C2826]/70 font-mono flex items-center gap-1.5">
              <Users class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>{{ t('Guests') }}</span>
            </label>
            <select
              v-model="guestsCount"
              class="bg-transparent border-0 p-0 text-xs font-medium text-[#1C2826] focus:ring-0 cursor-pointer"
            >
              <option :value="1">1 {{ t('Guest') }}</option>
              <option :value="2">2 {{ t('Guests') }}</option>
              <option :value="3">3 {{ t('Guests') }}</option>
              <option :value="4">4-5 {{ t('Guests') }} ({{ t('Family') }})</option>
            </select>
          </div>

          <!-- Select Suite / Villa -->
          <div class="flex flex-col space-y-1 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
            <label class="text-[10px] uppercase tracking-wider text-[#1C2826]/70 font-mono flex items-center gap-1.5">
              <Home class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>{{ t('Select Suite / Villa') }}</span>
            </label>
            <select
              v-model="selectedRoomId"
              required
              class="bg-transparent border-0 p-0 text-xs font-medium text-[#1C2826] focus:ring-0 cursor-pointer"
            >
              <option v-for="rm in rooms" :key="rm.id" :value="rm.id">
                {{ rm.name }} (Rp {{ Number(rm.price_per_night).toLocaleString('id-ID') }})
              </option>
            </select>
          </div>
        </div>

        <!-- Compact Bottom Action Row: Promo Code + Submit -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
          <div class="flex-1 flex items-center gap-2.5 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
            <Tag class="w-3.5 h-3.5 text-[#C5A059] shrink-0" />
            <input
              type="text"
              v-model="offerCode"
              :placeholder="t('Promo / Offer Code (Optional)')"
              class="w-full bg-transparent border-0 p-0 text-xs text-[#1C2826] placeholder-[#1C2826]/45 focus:ring-0"
            />
          </div>

          <button
            type="submit"
            :disabled="isSubmitting"
            class="sm:w-auto px-7 py-3 bg-[#1C2826] hover:bg-[#C5A059] text-[#FAF8F5] hover:text-[#1C2826] uppercase tracking-[0.2em] text-xs font-semibold rounded-2xl transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shrink-0"
          >
            <span>{{ t('Check Availability') }}</span>
            <ArrowRight class="w-4 h-4" />
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
