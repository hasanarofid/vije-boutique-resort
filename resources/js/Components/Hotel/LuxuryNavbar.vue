<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, X, ChevronDown, Calendar, Compass, UtensilsCrossed, Image as ImageIcon, MapPin, Info } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';

const { currentLocale, languages, t, switchLanguage } = useLocale();
const langDropdownOpen = ref(false);

const props = defineProps({
  user: Object,
  bookingHref: { type: String, default: '#booking' },
  solid: {
    type: Boolean,
    default: false,
  },
});

const isScrolled = ref(false);
const mobileMenuOpen = ref(false);

const handleScroll = () => {
  if (window.scrollY > 50) {
    isScrolled.value = true;
  } else {
    isScrolled.value = false;
  }
};

const currentPath = computed(() => {
  if (typeof window !== 'undefined') {
    return window.location.pathname.replace(/\/$/, '') || '/';
  }
  return '/';
});

const isSubActive = (url) => {
  if (!url) return false;
  const cleanUrl = url.replace(/\/$/, '');
  return currentPath.value === cleanUrl || currentPath.value.startsWith(cleanUrl + '/');
};

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  const activeParent = drawerMenus.value.find((m) => m.children?.some((s) => isSubActive(s.url)));
  if (activeParent) {
    openMenuId.value = activeParent.id;
  }
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});

const page = usePage();
const openMenuId = ref(null);

const toggleMainMenu = (id) => {
  openMenuId.value = openMenuId.value === id ? null : id;
};

const fallbackMenus = [
  {
    id: 1,
    title: 'Overview',
    children: [
      { id: 11, title: 'Our Heritage', url: '/overview/our-heritage' },
      { id: 12, title: 'Facilities', url: '/overview/facilities' },
      { id: 13, title: 'Discover Ubud', url: '/overview/discover-ubud' },
      { id: 14, title: 'News & Stories', url: '/overview/news-stories' },
    ],
  },
  {
    id: 2,
    title: 'Exclusive Offers',
    children: [
      { id: 21, title: 'Romantic Escape', url: '/offers/romantic-escape' },
      { id: 22, title: 'Extended Stay', url: '/offers/extended-stay' },
      { id: 23, title: 'Early Bird', url: '/offers/early-bird' },
      { id: 24, title: 'Seasonal Offers', url: '/offers/seasonal-offers' },
    ],
  },
  {
    id: 3,
    title: 'Suites & Villas',
    children: [
      { id: 31, title: 'Suite Garden View', url: '/suites-villas/suite-garden-view' },
      { id: 32, title: 'Suite Jungle View', url: '/suites-villas/suite-jungle-view' },
      { id: 33, title: 'Pool Villa Garden View', url: '/suites-villas/pool-villa-garden-view' },
      { id: 34, title: 'Pool Villa Jungle View', url: '/suites-villas/pool-villa-jungle-view' },
      { id: 35, title: 'One Bedroom Family Jungle View', url: '/suites-villas/one-bedroom-family-jungle-view' },
      { id: 36, title: 'Two Bedrooms Royal Family Jungle View', url: '/suites-villas/two-bedrooms-royal-family-jungle-view' },
    ],
  },
  {
    id: 4,
    title: 'Restaurant',
    children: [
      { id: 41, title: 'Menu', url: '/restaurant/menu' },
      { id: 42, title: 'Private Dinner Experience', url: '/restaurant/private-dinner-experience' },
      { id: 43, title: 'Reservation', url: '/restaurant/reservation' },
    ],
  },
  {
    id: 5,
    title: 'Wellness',
    children: [
      { id: 51, title: 'Spa', url: '/wellness/spa' },
      { id: 52, title: 'Yoga', url: '/wellness/yoga' },
      { id: 53, title: 'Energy Healing', url: '/wellness/energy-healing' },
      { id: 54, title: 'Balinese Purification', url: '/wellness/balinese-purification' },
    ],
  },
  {
    id: 6,
    title: 'Experiences',
    children: [
      { id: 61, title: 'Celebrations', url: '/experiences/celebrations' },
      { id: 62, title: 'Explore Bali', url: '/experiences/explore-bali' },
      { id: 63, title: 'Complimentary Experiences', url: '/experiences/complimentary-experiences' },
      { id: 64, title: 'Curate Your Stay', url: '/experiences/curate-your-stay' },
    ],
  },
];

const drawerMenus = computed(() => {
  const list = page.props?.navigationMenus;
  return Array.isArray(list) && list.length > 0 ? list : fallbackMenus;
});
</script>

<template>
  <header 
    :class="[
      'fixed top-0 left-0 right-0 z-50 transition-all duration-300 font-sans',
      (isScrolled || mobileMenuOpen || props.solid)
        ? 'bg-[#FAF8F5] md:bg-luxury-offwhite/95 md:backdrop-blur-md border-b border-luxury-sand/50 py-3.5 sm:py-4 shadow-sm text-luxury-charcoal' 
        : 'bg-gradient-to-b from-black/70 via-black/30 to-transparent py-5 sm:py-6 text-white'
    ]"
  >
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center">
      <!-- Left: Hamburger Menu Button + Language Dropdown (Kempinski Style) -->
      <div class="flex items-center gap-1 sm:gap-5">
        <button 
          type="button"
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="grid h-11 w-11 shrink-0 -ml-1 place-items-center rounded-lg transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 sm:h-12 sm:w-12"
          :class="(isScrolled || mobileMenuOpen || props.solid) ? 'text-luxury-charcoal hover:text-luxury-gold' : 'text-white hover:text-luxury-sand'"
          aria-label="Toggle menu"
          :aria-expanded="mobileMenuOpen"
        >
          <svg v-if="!mobileMenuOpen" class="h-7 w-7 sm:h-8 sm:w-8" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" aria-hidden="true">
            <line x1="3" y1="7" x2="25" y2="7" />
            <line x1="3" y1="14" x2="25" y2="14" />
            <line x1="3" y1="21" x2="25" y2="21" />
          </svg>
          <X v-else class="h-7 w-7 sm:h-8 sm:w-8" :stroke-width="2.2" aria-hidden="true" />
        </button>

        <!-- Language Dropdown -->
        <div class="relative">
          <button
            @click="langDropdownOpen = !langDropdownOpen"
            class="inline-flex items-center space-x-1 text-xs sm:text-[13px] tracking-[0.15em] uppercase font-medium py-1.5 px-2 rounded-md transition-colors focus:outline-none"
            :class="(isScrolled || mobileMenuOpen || props.solid) ? 'text-luxury-charcoal hover:text-luxury-gold' : 'text-white hover:text-luxury-sand'"
            aria-label="Select language"
          >
            <span>{{ currentLocale.toUpperCase() }}</span>
            <ChevronDown class="w-3.5 h-3.5 transition-transform duration-200" :class="langDropdownOpen ? 'rotate-180' : ''" />
          </button>

          <transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0 -translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-1"
          >
            <div
              v-if="langDropdownOpen"
              @mouseleave="langDropdownOpen = false"
              class="absolute left-0 mt-2 w-40 bg-[#FAF8F5] border border-[#E6DEC9] rounded-lg shadow-xl py-1.5 z-50 text-luxury-charcoal"
            >
              <button
                v-for="lang in languages"
                :key="lang.code"
                @click="langDropdownOpen = false; switchLanguage(lang.code)"
                class="w-full text-left px-3.5 py-2 text-xs flex items-center justify-between hover:bg-[#F4EFE6] transition-colors"
                :class="lang.code === currentLocale ? 'font-semibold text-luxury-gold' : 'text-luxury-charcoal/80'"
              >
                <span>{{ lang.native_name }}</span>
                <span class="text-[10px] uppercase tracking-wider opacity-60">{{ lang.code }}</span>
              </button>
            </div>
          </transition>
        </div>
      </div>

      <!-- Center: Brand Logo -->
      <a :href="'/' + currentLocale" class="group rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4">
        <img 
          src="/images/vije-logo.webp"
          alt="Vije Boutique Resort" 
          class="h-9 sm:h-10 lg:h-12 w-auto object-contain transition-all duration-300 group-hover:scale-105"
          :class="(isScrolled || mobileMenuOpen || props.solid) ? 'brightness-0 opacity-90' : 'brightness-100'"
        />
      </a>

      <!-- Right: Book Your Stay -->
      <div class="flex items-center justify-self-end">
        <a 
          :href="props.bookingHref"
          class="inline-flex items-center justify-center px-4 sm:px-5 lg:px-6 py-2 sm:py-2.5 text-[10px] sm:text-[11px] lg:text-xs uppercase tracking-[0.2em] font-semibold text-luxury-charcoal bg-luxury-gold hover:bg-luxury-bronze hover:text-white transition-all duration-300 shadow-sm"
        >
          {{ t('Book') }}
        </a>
      </div>

    </div>

  </header>

  <!-- Full-Height Slide-Over Drawer (Outside Header to prevent clipping) -->
  <Teleport to="body">
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="mobileMenuOpen"
        @click="mobileMenuOpen = false"
        class="fixed inset-0 bg-black/45 backdrop-blur-[2px] z-[60]"
      ></div>
    </transition>

    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="-translate-x-full"
      enter-to-class="translate-x-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="translate-x-0"
      leave-to-class="-translate-x-full"
    >
      <aside
        v-if="mobileMenuOpen"
        class="fixed top-0 left-0 bottom-0 w-full sm:w-[400px] bg-[#FAF8F5] text-luxury-charcoal z-[70] flex flex-col justify-between p-6 sm:p-8 lg:p-10 overflow-y-auto border-r border-[#E6DEC9] shadow-2xl"
      >
        <div class="flex flex-col space-y-6">
          <div class="pb-4 flex items-center justify-between border-b border-[#E6DEC9]">
            <div class="flex flex-col">
              <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-gold font-mono font-medium">{{ t('Resort Navigation') }}</span>
              <span class="text-[10px] uppercase tracking-wider text-luxury-charcoal/50 mt-0.5">Ubud, Bali — Indonesia</span>
            </div>
            <button
              @click="mobileMenuOpen = false"
              class="p-2 -mr-2 rounded-full text-luxury-charcoal/70 hover:text-luxury-charcoal hover:bg-[#E6DEC9]/40 transition-colors"
              aria-label="Close menu"
            >
              <X class="w-5 h-5" />
            </button>
          </div>

          <nav class="flex flex-col divide-y divide-[#E6DEC9]/60">
            <div v-for="menu in drawerMenus" :key="menu.id" class="py-1">
              <!-- Main Menu: Accordion Toggle Only (No Direct Link) -->
              <button
                type="button"
                @click="toggleMainMenu(menu.id)"
                class="w-full py-3.5 text-left text-xs sm:text-sm tracking-[0.2em] uppercase font-medium text-luxury-charcoal hover:text-luxury-gold transition-colors flex items-center justify-between group focus:outline-none"
              >
                <span class="group-hover:translate-x-1 transition-transform duration-300">{{ menu.title }}</span>
                <ChevronDown
                  class="w-4 h-4 text-luxury-gold/80 transition-transform duration-300"
                  :class="openMenuId === menu.id ? 'rotate-180' : ''"
                />
              </button>

              <!-- Sub-Menu Dropdown -->
              <div
                v-if="openMenuId === menu.id && menu.children?.length"
                class="pb-3 pl-4 flex flex-col space-y-1.5 border-l border-[#C5A059]/40 ml-1 mb-2"
              >
                <a
                  v-for="sub in menu.children"
                  :key="sub.id"
                  :href="sub.url"
                  @click="mobileMenuOpen = false"
                  class="py-1.5 px-2.5 rounded-md text-xs tracking-[0.12em] transition-all flex items-center justify-between"
                  :class="isSubActive(sub.url)
                    ? 'bg-[#C5A059]/15 text-[#C5A059] font-semibold'
                    : 'text-luxury-charcoal/80 hover:text-luxury-gold hover:translate-x-1'"
                >
                  <span>{{ sub.title }}</span>
                  <span v-if="isSubActive(sub.url)" class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                </a>
              </div>
            </div>
          </nav>
        </div>

        <div class="mt-8 pt-6 border-t border-[#E6DEC9] flex flex-col space-y-3">
          <a
            :href="props.bookingHref"
            @click="mobileMenuOpen = false"
            class="w-full text-center py-3.5 bg-luxury-gold text-luxury-charcoal uppercase tracking-[0.2em] text-xs font-semibold hover:bg-luxury-bronze hover:text-white transition-all shadow-sm"
          >
            {{ t('Book Your Stay') }}
          </a>
        </div>
      </aside>
    </transition>
  </Teleport>
</template>
