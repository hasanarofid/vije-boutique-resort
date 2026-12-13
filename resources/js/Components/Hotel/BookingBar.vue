<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { Calendar, Users, Home, Search, ArrowRight, User, Mail, Phone, CreditCard, Sparkles, MessageSquare, Tag } from 'lucide-vue-next';
import { useAlaricBooking } from '@/composables/useAlaricBooking';
import { useLocale } from '@/composables/useLocale';

const { getBookingHref, submitAlaricPost, trackBookNow } = useAlaricBooking();
const { t } = useLocale();

const props = defineProps({
  rooms: {
    type: Array,
    default: () => [],
  }
});

const emit = defineEmits(['bookingSuccess']);

const checkInDate = ref('');
const checkOutDate = ref('');
const guestsCount = ref(2);
const selectedRoomId = ref('');
const guestName = ref('');
const guestEmail = ref('');
const guestPhone = ref('');
const paymentMethod = ref('QRIS');
const specialRequests = ref('');
const offerCode = ref('');
const calendarDates = ref({});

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

const liveCheckInStatus = computed(() => {
  if (!checkInDate.value || !calendarDates.value) return null;
  return calendarDates.value[checkInDate.value] || null;
});

const isSubmitting = ref(false);
const errorMessage = ref('');

// Default dates: Tomorrow & +3 days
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

if (props.rooms && props.rooms.length > 0) {
  selectedRoomId.value = props.rooms[0].id;
}

const selectedRoom = computed(() => {
  return props.rooms.find(r => r.id === Number(selectedRoomId.value)) || props.rooms[0] || null;
});

const nightsCount = computed(() => {
  if (!checkInDate.value || !checkOutDate.value) return 1;
  const d1 = new Date(checkInDate.value);
  const d2 = new Date(checkOutDate.value);
  const diffTime = d2 - d1;
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
  return diffDays > 0 ? diffDays : 1;
});

const calculatedTotal = computed(() => {
  if (!selectedRoom.value) return 0;
  return nightsCount.value * Number(selectedRoom.value.price_per_night);
});

const handleBookingSubmit = () => {
  errorMessage.value = '';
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
  <div id="booking" class="w-full max-w-5xl mx-auto px-4 my-8">
    <div class="bg-[#FAF8F5] border border-[#E6DEC9] p-6 lg:p-10 shadow-2xl rounded-3xl relative z-30 font-sans text-left space-y-6">
      
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#E6DEC9] pb-5">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#C5A059]/15 text-[#C5A059] rounded-full text-[10px] font-mono tracking-widest uppercase mb-1">
            <Sparkles class="w-3.5 h-3.5" />
            <span>Direct Reservation Channel</span>
          </div>
          <h3 class="font-serif text-2xl lg:text-3xl text-[#1C2826]">{{ t('Reservasi Langsung Resort') }}</h3>
          <p class="text-xs text-[#1C2826]/70 font-light mt-0.5">{{ t('Best Rate Guarantee') }}</p>
        </div>

        <div v-if="selectedRoom" class="text-left sm:text-right bg-[#F4EFE6] px-4 py-2.5 rounded-2xl border border-[#E6DEC9]">
          <span class="text-[10px] font-mono uppercase text-[#1C2826]/60 block">{{ t('Estimated Total') }} ({{ nightsCount }} {{ t('Nights') }})</span>
          <span class="font-serif text-xl font-bold text-[#1C2826]">
            Rp {{ Number(calculatedTotal).toLocaleString('id-ID') }}
          </span>
          <span v-if="liveCheckInStatus?.formatted_price" class="block text-[10px] font-mono text-[#1C2826]/65 mt-0.5">
            Alaric live rate from {{ liveCheckInStatus.formatted_price }} / night
          </span>
          <span v-if="liveCheckInStatus && !liveCheckInStatus.allotment" class="block text-[10px] text-rose-600 font-medium">
            Sold out on selected check-in
          </span>
        </div>
      </div>

      <!-- Error Message Alert -->
      <div v-if="errorMessage" class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-medium">
        ⚠️ {{ errorMessage }}
      </div>

      <!-- Direct Booking Form -->
      <form @submit.prevent="handleBookingSubmit" class="space-y-6">
        <!-- Row 1: Dates & Villa Choice -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Check In -->
          <div class="flex flex-col space-y-1.5 p-3.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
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
          <div class="flex flex-col space-y-1.5 p-3.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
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
          <div class="flex flex-col space-y-1.5 p-3.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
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

          <!-- Accommodation Selection -->
          <div class="flex flex-col space-y-1.5 p-3.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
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

          <!-- Promo / Offer Code -->
          <div class="lg:col-span-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
            <div class="flex-1 flex items-center gap-2.5 px-3.5 py-2.5 bg-[#F4EFE6] rounded-2xl border border-[#E6DEC9]">
              <Tag class="w-3.5 h-3.5 text-[#C5A059] shrink-0" />
              <input
                type="text"
                v-model="offerCode"
                placeholder="Promo / Offer Code (Optional)"
                class="w-full bg-transparent border-0 p-0 text-xs text-[#1C2826] placeholder-[#1C2826]/40 focus:ring-0"
              />
            </div>
          </div>
        </div>

        <!-- Row 2: Guest Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
          <!-- Guest Name -->
          <div>
            <label class="block text-xs font-mono text-[#1C2826]/80 uppercase tracking-wider mb-1">{{ t('Full Guest Name') }} *</label>
            <input 
              type="text" 
              v-model="guestName"
              required
              :placeholder="t('As shown on ID / Passport')"
              class="w-full h-11 bg-white border border-[#E6DEC9] rounded-xl px-3.5 text-xs text-[#1C2826] placeholder-[#1C2826]/30 focus:outline-none focus:border-[#C5A059]"
            />
          </div>

          <!-- Guest Email -->
          <div>
            <label class="block text-xs font-mono text-[#1C2826]/80 uppercase tracking-wider mb-1">{{ t('Email Address') }} *</label>
            <input 
              type="email" 
              v-model="guestEmail"
              required
              :placeholder="t('For reservation confirmation')"
              class="w-full h-11 bg-white border border-[#E6DEC9] rounded-xl px-3.5 text-xs text-[#1C2826] placeholder-[#1C2826]/30 focus:outline-none focus:border-[#C5A059]"
            />
          </div>

          <!-- Guest WhatsApp -->
          <div>
            <label class="block text-xs font-mono text-[#1C2826]/80 uppercase tracking-wider mb-1">{{ t('WhatsApp Number') }} *</label>
            <input 
              type="tel" 
              v-model="guestPhone"
              required
              :placeholder="t('Active WhatsApp (+62...)')"
              class="w-full h-11 bg-white border border-[#E6DEC9] rounded-xl px-3.5 text-xs text-[#1C2826] placeholder-[#1C2826]/30 focus:outline-none focus:border-[#C5A059]"
            />
          </div>
        </div>

        <!-- Row 3: Special Requests & Payment Method -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Special Requests -->
          <div>
            <label class="block text-xs font-mono text-[#1C2826]/80 uppercase tracking-wider mb-1">{{ t('Special Requests (Optional)') }}</label>
            <textarea 
              v-model="specialRequests"
              rows="2"
              :placeholder="t('e.g. Honeymoon setup, airport transfer, quiet room...')"
              class="w-full bg-white border border-[#E6DEC9] rounded-xl p-3 text-xs text-[#1C2826] placeholder-[#1C2826]/30 focus:outline-none focus:border-[#C5A059]"
            ></textarea>
          </div>

          <!-- Payment Method Selection -->
          <div>
            <label class="block text-xs font-mono text-[#1C2826]/80 uppercase tracking-wider mb-1">{{ t('Preferred Payment Method') }} *</label>
            <div class="grid grid-cols-2 gap-2">
              <label :class="[paymentMethod === 'QRIS' ? 'border-[#C5A059] bg-[#C5A059]/10' : 'border-[#E6DEC9] bg-white', 'p-3 border rounded-xl flex items-center gap-2 cursor-pointer transition-all']">
                <input type="radio" v-model="paymentMethod" value="QRIS" class="text-[#C5A059] focus:ring-0 cursor-pointer" />
                <div class="text-left">
                  <span class="block text-xs font-semibold text-[#1C2826]">QRIS Instant</span>
                  <span class="block text-[9px] text-[#1C2826]/60">BCA, GoPay, OVO, QR</span>
                </div>
              </label>

              <label :class="[paymentMethod === 'VA_BCA' ? 'border-[#C5A059] bg-[#C5A059]/10' : 'border-[#E6DEC9] bg-white', 'p-3 border rounded-xl flex items-center gap-2 cursor-pointer transition-all']">
                <input type="radio" v-model="paymentMethod" value="VA_BCA" class="text-[#C5A059] focus:ring-0 cursor-pointer" />
                <div class="text-left">
                  <span class="block text-xs font-semibold text-[#1C2826]">Virtual Account</span>
                  <span class="block text-[9px] text-[#1C2826]/60">BCA / Mandiri / BRI</span>
                </div>
              </label>
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
          <button 
            type="submit"
            :disabled="isSubmitting"
            class="w-full bg-[#1C2826] hover:bg-[#2B3023] text-white py-4 px-6 transition-all duration-300 flex items-center justify-center space-x-2 text-xs uppercase tracking-[0.2em] font-medium rounded-xl shadow-lg cursor-pointer disabled:opacity-50"
          >
            <span>{{ isSubmitting ? t('Processing Reservation...') : t('Confirm & Book Now') }}</span>
            <ArrowRight class="w-4 h-4" />
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
