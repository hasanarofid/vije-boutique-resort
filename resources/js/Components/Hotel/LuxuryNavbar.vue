<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Menu, X, ChevronDown, Calendar, Compass, UtensilsCrossed, Image as ImageIcon, MapPin, Info } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';

const { currentLocale, languages, t, switchLanguage } = useLocale();
const langDropdownOpen = ref(false);

defineProps({
  user: Object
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

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});

const navLinks = [
  { name: 'Overview', href: '/overview/our-heritage', icon: Info },
  { name: 'Exclusive Offers', href: '/offers/romantic-escape', icon: Compass },
  { name: 'Suites & Villas', href: '/suites-villas/suite-garden-view', icon: Compass },
  { name: 'Restaurant', href: '/restaurant/menu', icon: UtensilsCrossed },
  { name: 'Wellness', href: '/wellness/spa', icon: Compass },
  { name: 'Experiences', href: '/experiences/curate-your-stay', icon: ImageIcon },
  { name: 'News & Stories', href: '/overview/news-stories', icon: Compass },
];
</script>

<template>
  <header 
    :class="[
      'fixed top-0 left-0 right-0 z-50 transition-all duration-300 font-sans',
      (isScrolled || mobileMenuOpen)
        ? 'bg-[#FAF8F5] md:bg-luxury-offwhite/95 md:backdrop-blur-md border-b border-luxury-sand/50 py-3.5 sm:py-4 shadow-sm text-luxury-charcoal' 
        : 'bg-gradient-to-b from-black/70 via-black/30 to-transparent py-5 sm:py-6 text-white'
    ]"
  >
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 flex items-center justify-between">
      <!-- Left: Hamburger Menu Button + Language Dropdown (Kempinski Style) -->
      <div class="flex items-center space-x-3 sm:space-x-5">
        <button 
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="p-2 -ml-1 rounded-lg focus:outline-none transition-colors"
          :class="(isScrolled || mobileMenuOpen) ? 'text-luxury-charcoal hover:text-luxury-gold' : 'text-white hover:text-luxury-sand'"
          aria-label="Toggle menu"
        >
          <Menu v-if="!mobileMenuOpen" class="w-6 h-6" />
          <X v-else class="w-6 h-6" />
        </button>

        <!-- Language Dropdown -->
        <div class="relative">
          <button
            @click="langDropdownOpen = !langDropdownOpen"
            class="inline-flex items-center space-x-1 text-xs sm:text-[13px] tracking-[0.15em] uppercase font-medium py-1.5 px-2 rounded-md transition-colors focus:outline-none"
            :class="(isScrolled || mobileMenuOpen) ? 'text-luxury-charcoal hover:text-luxury-gold' : 'text-white hover:text-luxury-sand'"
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
      <a href="#" class="flex items-center space-x-2.5 sm:space-x-3 group">
        <img 
          src="/images/vije-logo.webp" 
          alt="Vije Boutique Resort" 
          class="h-9 sm:h-10 lg:h-12 w-auto object-contain transition-all duration-300 group-hover:scale-105"
          :class="(isScrolled || mobileMenuOpen) ? 'brightness-0 opacity-90' : 'brightness-100'"
        />
        <div class="flex flex-col">
          <span 
            class="font-serif text-lg sm:text-xl lg:text-2xl font-light tracking-widest uppercase transition-colors" 
            :class="(isScrolled || mobileMenuOpen) ? 'text-luxury-charcoal' : 'text-white'"
          >
            Vije
          </span>
          <span 
            class="text-[7.5px] sm:text-[8px] lg:text-[9px] uppercase tracking-[0.3em] font-medium transition-colors" 
            :class="(isScrolled || mobileMenuOpen) ? 'text-luxury-gold' : 'text-luxury-sand'"
          >
            Boutique Resort
          </span>
        </div>
      </a>

      <!-- Right: Book Your Stay -->
      <div class="flex items-center">
        <a 
          href="#booking"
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
            <a
              v-for="link in navLinks"
              :key="link.name"
              :href="link.href"
              @click="mobileMenuOpen = false"
              class="py-4 text-xs sm:text-sm tracking-[0.2em] uppercase font-medium text-luxury-charcoal hover:text-luxury-gold transition-colors flex items-center justify-between group"
            >
              <span class="group-hover:translate-x-1.5 transition-transform duration-300">{{ t(link.name) }}</span>
              <component :is="link.icon" class="w-4 h-4 text-luxury-gold/70 group-hover:text-luxury-gold transition-colors" />
            </a>
          </nav>
        </div>

        <div class="mt-8 pt-6 border-t border-[#E6DEC9] flex flex-col space-y-3">
          <a
            href="#booking"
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
