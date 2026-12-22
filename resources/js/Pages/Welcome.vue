<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import LuxuryNavbar from '@/Components/Hotel/LuxuryNavbar.vue';
import BookingBar from '@/Components/Hotel/BookingBar.vue';
import RoomCardEditorial from '@/Components/Hotel/RoomCardEditorial.vue';
import ExperienceShowcase from '@/Components/Hotel/ExperienceShowcase.vue';
import DiningEditorial from '@/Components/Hotel/DiningEditorial.vue';
import ImmersiveGallery from '@/Components/Hotel/ImmersiveGallery.vue';
import LuxuryFooter from '@/Components/Hotel/LuxuryFooter.vue';
import CookieConsentBanner from '@/Components/Hotel/CookieConsentBanner.vue';
import { Quote, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const { currentLocale, t } = useLocale();
const { imageSource, imageSrcset } = useOptimizedImages();

const props = defineProps({
  settings: Object,
  rooms: {
    type: Array,
    default: () => [],
  },
  sections: {
    type: Object,
    default: () => ({}),
  },
  navigation: Array,
});

const pageData = usePage();
const user = pageData.props.auth?.user;

// Hero Slider (Kempinski-style) sourced from CMS `hero` section
const defaultSlides = [
  {
    label: 'Jungle Sanctuary',
    eyebrow: 'UBUD, BALI — INDONESIA',
    title: 'Where Luxury Meets Serenity',
    subtitle: 'An intimate sanctuary in the lush hills of Ubud designed for slow living and timeless elegance.',
    image_url: '/images/hero/hero-1-jungle-sanctuary.jpg',
    primary_cta_text: 'Explore Residences',
    primary_cta_link: '#villas',
    secondary_cta_text: 'Book Your Stay',
    secondary_cta_link: '#booking',
  },
  {
    label: 'Private Pool Villas',
    eyebrow: 'QUIET LUXURY RETREAT',
    title: 'Private Sanctuaries in Nature',
    subtitle: 'Handcrafted Balinese teak, serene infinity pools, and uninterrupted rainforest views.',
    image_url: '/images/hero/hero-2-private-pool.jpg',
    primary_cta_text: 'View Pool Villas',
    primary_cta_link: '#villas',
    secondary_cta_text: 'Reserve Direct',
    secondary_cta_link: '#booking',
  },
  {
    label: 'Royal Family Living',
    eyebrow: 'TIMELESS HOSPITALITY',
    title: 'Crafted for Unhurried Stays',
    subtitle: 'Spacious two-bedroom royal residences and bespoke wellness journeys in the heart of Bali.',
    image_url: '/images/hero/hero-3-royal-villa.jpg',
    primary_cta_text: 'Discover Experiences',
    primary_cta_link: '#experiences',
    secondary_cta_text: 'Book Your Stay',
    secondary_cta_link: '#booking',
  },
];

const heroSection = computed(() => props.sections?.hero || null);
const heroSlides = computed(() => {
  const cmsSlides = heroSection.value?.content?.slides;
  return Array.isArray(cmsSlides) && cmsSlides.length ? cmsSlides : defaultSlides;
});

const activeSlideIndex = ref(0);
const visitedSlides = ref(new Set([0]));
const isHeroPaused = ref(false);
let heroTimer = null;

const currentSlide = computed(() => heroSlides.value[activeSlideIndex.value] || heroSlides.value[0]);

const goToSlide = (idx) => {
  const total = heroSlides.value.length;
  activeSlideIndex.value = ((idx % total) + total) % total;
  visitedSlides.value.add(activeSlideIndex.value);
};

const nextSlide = () => goToSlide(activeSlideIndex.value + 1);
const prevSlide = () => goToSlide(activeSlideIndex.value - 1);

onMounted(() => {
  heroTimer = setInterval(() => {
    if (!isHeroPaused.value && heroSlides.value.length > 1) {
      nextSlide();
    }
  }, 6500);
});

onUnmounted(() => {
  if (heroTimer) clearInterval(heroTimer);
});

// Editorial & Testimonials from CMS
const editorialSection = computed(() => props.sections?.editorial || null);
const intro = computed(() => editorialSection.value?.content || {});
const introLinks = computed(() => {
  const menus = (pageData.props.navigationMenus || []).flatMap((menu) => menu.children || []);
  return ['our-heritage', 'discover-ubud'].flatMap((slug) => {
    const url = `/${currentLocale.value}/overview/${slug}`;
    const menu = menus.find((item) => item.url?.replace(/\/$/, '') === url);
    return menu ? [{ ...menu, primary: slug === 'our-heritage' }] : [];
  });
});
const testimonialsSection = computed(() => props.sections?.testimonials || null);
const offersSection = computed(() => props.sections?.exclusive_offers);
const offers = computed(() => offersSection.value?.content?.items || []);

const defaultTestimonials = [
  {
    quote: 'Vije Boutique Resort is the epitome of quiet luxury. From the breathtaking pool sunset to the impeccably warm butler service, every detail felt like a dream.',
    author: 'Elena Rostova',
    location: 'Zurich, Switzerland',
  },
  {
    quote: 'If you appreciate slow living, organic architecture, and genuine Balinese hospitality, this is paradise. We left completely renewed.',
    author: 'Julian & Marcus Vance',
    location: 'London, United Kingdom',
  },
];

const testimonialsList = computed(() => {
  const items = testimonialsSection.value?.content?.items;
  return Array.isArray(items) && items.length ? items : defaultTestimonials;
});
const activeTestimonialIdx = ref(0);
const activeTestimonial = computed(() => testimonialsList.value[activeTestimonialIdx.value] || testimonialsList.value[0]);
</script>

<template>
  <Head>
    <title>Vije Boutique Resort | Luxury Resort &amp; Direct Booking System</title>
    <meta name="description" content="Experience quiet luxury and natural serenity at Vije Boutique Resort in Ubud, Bali. Exclusive suites, private pool villas, fine dining, and direct booking." />
  </Head>

  <div class="min-h-screen bg-luxury-offwhite text-luxury-charcoal font-sans selection:bg-luxury-gold selection:text-luxury-charcoal">
    <!-- Quiet Luxury Navbar -->
    <LuxuryNavbar :user="user" />

    <!-- 1. Kempinski-Style Fullscreen Hero Slider -->
    <section
      v-if="!heroSection || heroSection.is_active !== false"
      @mouseenter="isHeroPaused = true"
      @mouseleave="isHeroPaused = false"
      class="relative h-[92vh] min-h-[640px] max-h-[960px] flex items-center justify-center overflow-hidden bg-[#121212]"
    >
      <!-- Background Slides with Crossfade & Subtle Ken Burns -->
      <div
        v-for="(slide, idx) in heroSlides"
        :key="idx"
        class="absolute inset-0 transition-opacity duration-1000 ease-out"
        :class="idx === activeSlideIndex ? 'opacity-100 z-0' : 'opacity-0 pointer-events-none z-0'"
      >
        <img
          v-if="visitedSlides.has(idx)"
          :src="imageSource(slide.image_url || defaultSlides[0].image_url)"
          :srcset="imageSrcset(slide.image_url || defaultSlides[0].image_url)"
          sizes="100vw"
          :fetchpriority="idx === 0 ? 'high' : 'auto'"
          alt=""
          class="w-full h-full object-cover object-center transition-transform duration-[7000ms] ease-out"
          :class="idx === activeSlideIndex ? 'scale-105' : 'scale-100'"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-[#121212]/90 via-[#121212]/40 to-[#121212]/35"></div>
      </div>

      <!-- Hero Content -->
      <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-6 pb-20 pt-16">
        <span class="text-[11px] lg:text-xs uppercase tracking-[0.4em] text-[#E6DEC9] font-medium block mb-4">
          {{ currentSlide.eyebrow || 'UBUD, BALI — INDONESIA' }}
        </span>
        <h1 class="font-serif text-4xl sm:text-5xl md:text-7xl lg:text-[78px] font-light tracking-wide leading-[1.08] mb-6 text-white drop-shadow-sm">
          {{ t(currentSlide.title || 'Where Luxury Meets Serenity') }}
        </h1>
        <div class="w-20 h-[1px] bg-[#C5A059]/80 mx-auto mb-7"></div>
        <p class="text-[#FAF8F5]/90 text-sm md:text-base lg:text-lg max-w-2xl mx-auto font-light leading-relaxed mb-9">
          {{ t(currentSlide.subtitle || 'Hero Subtitle') }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
          <a
            :href="currentSlide.primary_cta_link || '#villas'"
            class="px-8 py-3.5 bg-[#C5A059] text-[#1C2826] uppercase tracking-[0.25em] text-xs font-semibold hover:bg-[#D9CEB2] transition-all duration-300 shadow-lg"
          >
            {{ t(currentSlide.primary_cta_text || 'Explore Residences') }}
          </a>
          <a
            :href="currentSlide.secondary_cta_link || '#booking'"
            class="px-8 py-3.5 border border-white/40 hover:border-[#C5A059] text-white hover:text-[#C5A059] uppercase tracking-[0.25em] text-xs font-semibold backdrop-blur-sm transition-all duration-300"
          >
            {{ t(currentSlide.secondary_cta_text || 'Book Your Stay') }}
          </a>
        </div>
      </div>

      <!-- Kempinski-Style Bottom Slider Strip -->
      <div
        v-if="heroSlides.length > 1"
        class="absolute bottom-20 sm:bottom-24 left-0 right-0 z-20 px-6"
      >
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-6 border-t border-white/20 pt-4">
          <!-- Slide Tabs -->
          <div class="hidden md:flex items-center gap-8 flex-1">
            <button
              v-for="(slide, idx) in heroSlides"
              :key="`tab-${idx}`"
              type="button"
              @click="goToSlide(idx)"
              class="group text-left transition-all duration-300 pb-2 relative"
            >
              <span
                class="block text-[10px] font-mono tracking-[0.2em] uppercase mb-0.5 transition-colors"
                :class="idx === activeSlideIndex ? 'text-[#C5A059]' : 'text-white/45 group-hover:text-white/75'"
              >
                0{{ idx + 1 }}
              </span>
              <span
                class="block text-xs tracking-[0.14em] uppercase transition-colors"
                :class="idx === activeSlideIndex ? 'text-white font-medium' : 'text-white/60 group-hover:text-white/90'"
              >
                {{ slide.label || slide.title }}
              </span>
              <span
                class="absolute bottom-0 left-0 h-[2px] bg-[#C5A059] transition-all duration-500"
                :class="idx === activeSlideIndex ? 'w-full opacity-100' : 'w-0 opacity-0'"
              ></span>
            </button>
          </div>

          <!-- Mobile Dots -->
          <div class="flex md:hidden items-center gap-2">
            <button
              v-for="(slide, idx) in heroSlides"
              :key="`dot-${idx}`"
              type="button"
              @click="goToSlide(idx)"
              class="h-1.5 rounded-full transition-all duration-300"
              :class="idx === activeSlideIndex ? 'w-8 bg-[#C5A059]' : 'w-2.5 bg-white/40'"
              :aria-label="`Slide ${idx + 1}`"
            ></button>
          </div>

          <!-- Arrows & Counter -->
          <div class="flex items-center gap-3 text-white/80">
            <span class="text-[11px] font-mono tracking-widest text-white/70 mr-1">
              0{{ activeSlideIndex + 1 }} / 0{{ heroSlides.length }}
            </span>
            <button
              type="button"
              @click="prevSlide"
              class="w-9 h-9 rounded-full border border-white/30 hover:border-[#C5A059] hover:text-[#C5A059] flex items-center justify-center transition-colors backdrop-blur-sm"
              aria-label="Previous Slide"
            >
              <ChevronLeft class="w-4 h-4" />
            </button>
            <button
              type="button"
              @click="nextSlide"
              class="w-9 h-9 rounded-full border border-white/30 hover:border-[#C5A059] hover:text-[#C5A059] flex items-center justify-center transition-colors backdrop-blur-sm"
              aria-label="Next Slide"
            >
              <ChevronRight class="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Floating Direct Booking Reservation Section (#booking) -->
    <div class="relative -mt-16 z-30">
      <BookingBar :rooms="props.rooms || []" />
    </div>

    <!-- 2. Editorial Introduction Section (Centered Quiet Luxury + Heritage Links) -->
    <section
      v-if="!editorialSection || editorialSection.is_active !== false"
      id="about"
      class="py-20 lg:py-28 px-6 lg:px-12 max-w-6xl mx-auto text-center"
      aria-labelledby="intro-heading"
    >
      <span class="text-xs uppercase tracking-[0.35em] text-luxury-bronze font-medium block mb-3">
        {{ t(intro.eyebrow || 'SANCTUARY OF CALM') }}
      </span>
      <h2 id="intro-heading" class="font-serif text-3xl md:text-5xl lg:text-6xl text-luxury-charcoal font-light leading-tight mb-7">
        {{ t(intro.title || 'An intimate retreat designed for those who appreciate the beauty of slow living.') }}
      </h2>
      <div class="w-16 h-[1px] bg-luxury-gold/50 mx-auto mb-8"></div>
      <p class="text-luxury-charcoal/80 text-sm md:text-base lg:text-lg max-w-3xl mx-auto font-light leading-relaxed mb-10">
        {{ t(intro.description || 'Discover the story of Vije Boutique Resort in Bentuyung and explore the culture and landscapes of Ubud.') }}
      </p>

      <div v-if="introLinks.length" class="flex flex-wrap justify-center gap-4 mb-14">
        <Link
          v-for="link in introLinks"
          :key="link.id"
          :href="link.url"
          class="inline-flex min-h-11 items-center border border-luxury-forest px-6 text-xs font-semibold uppercase tracking-wider transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
          :class="link.primary ? 'bg-luxury-forest text-white hover:bg-luxury-charcoal' : 'text-luxury-forest hover:bg-luxury-sand/40'"
        >
          {{ link.title }}
        </Link>
      </div>

      <!-- Grid Highlights -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
        <div class="p-8 border border-luxury-sand/60 bg-white/50 backdrop-blur-sm space-y-3">
          <div class="w-10 h-10 rounded-full bg-luxury-ivory border border-luxury-sand flex items-center justify-center text-luxury-gold font-serif text-lg">01</div>
          <h3 class="font-serif text-xl text-luxury-charcoal font-medium">{{ t('Bespoke Butler Service') }}</h3>
          <p class="text-xs text-luxury-charcoal/70 leading-relaxed font-light">{{ t('Bespoke Butler Desc') }}</p>
        </div>

        <div class="p-8 border border-luxury-sand/60 bg-white/50 backdrop-blur-sm space-y-3">
          <div class="w-10 h-10 rounded-full bg-luxury-ivory border border-luxury-sand flex items-center justify-center text-luxury-gold font-serif text-lg">02</div>
          <h3 class="font-serif text-xl text-luxury-charcoal font-medium">{{ t('Private Pool Sanctuaries') }}</h3>
          <p class="text-xs text-luxury-charcoal/70 leading-relaxed font-light">{{ t('Private Ocean Desc') }}</p>
        </div>

        <div class="p-8 border border-luxury-sand/60 bg-white/50 backdrop-blur-sm space-y-3">
          <div class="w-10 h-10 rounded-full bg-luxury-ivory border border-luxury-sand flex items-center justify-center text-luxury-gold font-serif text-lg">03</div>
          <h3 class="font-serif text-xl text-luxury-charcoal font-medium">{{ t('Organic Architecture') }}</h3>
          <p class="text-xs text-luxury-charcoal/70 leading-relaxed font-light">{{ t('Organic Architecture Desc') }}</p>
        </div>
      </div>
    </section>

    <section v-if="offers.length" id="exclusive-offers" aria-labelledby="exclusive-offers-title" class="border-y border-luxury-sand/60 bg-luxury-ivory py-14 lg:py-20">
      <div class="mx-auto max-w-6xl px-6 lg:px-12">
        <div class="mb-7 max-w-2xl space-y-3">
          <h2 id="exclusive-offers-title" class="font-serif text-4xl font-light text-luxury-charcoal lg:text-5xl">{{ t(offersSection.title) }}</h2>
          <p v-if="offersSection.content.description" class="text-sm leading-relaxed text-luxury-charcoal/80 md:text-base">{{ t(offersSection.content.description) }}</p>
        </div>
        <div class="grid gap-5 md:gap-6" :class="[offers.length > 1 && 'grid-flow-col auto-cols-[85%] snap-x snap-mandatory overflow-x-auto pb-3 md:grid-flow-row md:auto-cols-auto md:grid-cols-2', offers.length === 3 && 'lg:grid-cols-3']">
          <article v-for="offer in offers" :key="offer.slug" class="flex min-w-0 snap-start flex-col border border-luxury-sand bg-luxury-offwhite" :class="offers.length === 1 && offer.image_url ? 'md:grid md:grid-cols-2 md:items-center' : ''">
            <img v-if="offer.image_url" :src="imageSource(offer.image_url)" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
            <div class="flex flex-1 flex-col gap-3 p-6">
              <h3 class="font-serif text-2xl text-luxury-charcoal">{{ t(offer.title) }}</h3>
              <p class="flex-1 text-sm leading-relaxed text-luxury-charcoal/80">{{ t(offer.description) }}</p>
              <Link :href="`/${currentLocale}/offers/${offer.slug}`" :aria-label="`${t('View Offer')}: ${t(offer.title)}`" class="inline-flex min-h-11 items-center self-start border-b border-luxury-gold text-xs font-semibold uppercase tracking-widest text-luxury-forest hover:text-luxury-bronze focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">{{ t('View Offer') }}</Link>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 3. Rooms & Villas Showcase Section -->
    <RoomCardEditorial :villas="props.rooms || []" />

    <!-- 4. Experience & Wellness Section -->
    <ExperienceShowcase />

    <!-- 5. Fine Dining Showcase Section -->
    <DiningEditorial />

    <!-- 6. Immersive Photo Gallery -->
    <ImmersiveGallery />

    <!-- 7. Guest Testimonials Section -->
    <section
      v-if="!testimonialsSection || testimonialsSection.is_active !== false"
      class="py-24 bg-white border-t border-luxury-sand/50"
    >
      <div class="max-w-4xl mx-auto px-6 text-center space-y-10">
        <Quote class="w-12 h-12 text-luxury-gold/40 mx-auto" />

        <div class="space-y-6">
          <p class="font-serif text-2xl md:text-3xl text-luxury-charcoal font-light italic leading-relaxed">
            "{{ t(activeTestimonial.quote) }}"
          </p>
          <div>
            <span class="font-serif text-lg text-luxury-charcoal font-medium block">{{ activeTestimonial.author }}</span>
            <span v-if="activeTestimonial.location" class="text-xs uppercase tracking-[0.2em] text-luxury-bronze font-light">{{ activeTestimonial.location }}</span>
          </div>
        </div>

        <div v-if="testimonialsList.length > 1" class="flex justify-center gap-2 pt-2">
          <button
            v-for="(item, idx) in testimonialsList"
            :key="`t-${idx}`"
            type="button"
            @click="activeTestimonialIdx = idx"
            class="h-1.5 rounded-full transition-all duration-300"
            :class="idx === activeTestimonialIdx ? 'w-7 bg-[#C5A059]' : 'w-2 bg-[#D9CEB2]'"
            :aria-label="`Testimonial ${idx + 1}`"
          ></button>
        </div>
      </div>
    </section>

    <!-- 8. Conversion Section CTA -->
    <section class="relative py-28 bg-luxury-forest text-white overflow-hidden text-center">
      <div class="absolute inset-0 opacity-25 pointer-events-none">
        <img src="/images/hero/hero-2-private-pool.jpg" alt="Vije Boutique Resort Pool" class="w-full h-full object-cover" />
      </div>

      <div class="relative z-10 max-w-3xl mx-auto px-6 space-y-8">
        <span class="text-xs uppercase tracking-[0.4em] text-luxury-sand font-medium block">
          {{ t('YOUR PRIVATE ESCAPE AWAITS') }}
        </span>
        <h2 class="font-serif text-4xl md:text-6xl font-light text-white leading-tight">
          {{ t('Reserve Your Stay at Vije Boutique Resort') }}
        </h2>
        <p class="text-luxury-ivory/80 text-sm md:text-base font-light max-w-xl mx-auto leading-relaxed">
          {{ t('CTA Subtitle') }}
        </p>

        <div class="pt-4">
          <a
            href="#booking"
            class="inline-block px-10 py-4 bg-luxury-gold text-luxury-charcoal uppercase tracking-[0.25em] text-xs font-semibold hover:bg-luxury-bronze hover:text-white transition-all duration-300 shadow-2xl"
          >
            {{ t('Book Your Stay Now') }}
          </a>
        </div>
      </div>
    </section>

    <!-- Quiet Luxury Footer -->
    <LuxuryFooter />
    <CookieConsentBanner />

  </div>
</template>
