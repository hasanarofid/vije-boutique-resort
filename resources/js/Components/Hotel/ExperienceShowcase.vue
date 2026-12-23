<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const page = usePage();
const { currentLocale, t } = useLocale();
const { imageSource } = useOptimizedImages();

const activeLinks = computed(() => (page.props.navigationMenus || []).flatMap((menu) => menu.children || []));

const resolveLink = (path, fallbackTitle) => {
  const target = `/${currentLocale.value}/${path}`;
  const found = activeLinks.value.find((link) => link.url?.replace(/\/$/, '') === target);
  return {
    title: found?.title || fallbackTitle,
    url: found?.url || target,
  };
};

const wellnessLinks = computed(() => [
  resolveLink('wellness/spa', 'Spa'),
  resolveLink('wellness/yoga', 'Yoga'),
  resolveLink('wellness/energy-healing', 'Energy Healing'),
  resolveLink('wellness/balinese-purification', 'Balinese Purification'),
]);

const experiences = computed(() => [
  {
    ...resolveLink('experiences/explore-bali', 'Explore Bali'),
    category: 'LOCAL IMMERSION',
    image: '/images/vije-ubud-trekking.webp',
    description: 'Guided private journeys through sacred temples, lush rice terraces, and hidden Ubud trails beyond the resort.',
  },
  {
    ...resolveLink('experiences/celebrations', 'Celebrations'),
    category: 'INTIMATE MOMENTS',
    image: '/images/hero/hero-2-private-pool.jpg',
    description: 'Celebrate honeymoons, anniversaries, and private poolside candlelight dinners tailored by our dedicated team.',
  },
  {
    ...resolveLink('experiences/complimentary-experiences', 'Complimentary Experiences'),
    category: 'DAILY PRIVILEGE',
    image: '/images/hero/hero-3-royal-villa.jpg',
    description: 'Enjoy complimentary morning walks, daily afternoon tea, and curated resort activities throughout your stay.',
  },
]);

const curateExperience = computed(() => ({
  ...resolveLink('experiences/curate-your-stay', 'Curate Your Stay'),
  category: 'BESPOKE JOURNEYS',
  image: '/images/vije-cooking-class.webp',
  description: 'Design your own Ubud itinerary—from authentic Balinese cooking classes and spiritual blessings to private cultural excursions crafted around your pace.',
}));
</script>

<template>
  <!-- Wellness Full-Width Banner (Kempinski Style) -->
  <section id="wellness" aria-labelledby="wellness-title" class="scroll-mt-24 relative w-full min-h-[520px] lg:min-h-[600px] flex items-center overflow-hidden bg-[#121212] text-white">
    <img
      :src="imageSource('/images/vije-yoga.webp', 1600)"
      alt="Wellness & Yoga at Vije Boutique Resort"
      loading="lazy"
      decoding="async"
      class="absolute inset-0 w-full h-full object-cover object-center"
    />
    <div class="absolute inset-0 bg-gradient-to-r from-[#121212]/90 via-[#121212]/65 to-[#121212]/25"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-6 lg:px-12 py-20 lg:py-28">
      <div class="max-w-xl space-y-6">
        <div>
          <span class="text-xs uppercase tracking-[0.35em] text-luxury-sand font-medium block mb-3">
            {{ t('RENEWAL & BALANCE') }}
          </span>
          <h2 id="wellness-title" class="font-serif text-4xl lg:text-6xl font-light tracking-wide text-white">
            {{ t('Wellness') }}
          </h2>
        </div>
        <div class="w-16 h-[1px] bg-luxury-gold/70"></div>
        <p class="text-sm lg:text-base leading-relaxed text-luxury-ivory/90 font-light">
          {{ t('Make time for quiet and movement in Ubud. Explore spa treatments, yoga, energy healing, and Balinese purification at Vije.') }}
        </p>

        <div class="flex flex-wrap gap-3 pt-2">
          <Link
            v-for="item in wellnessLinks"
            :key="item.url"
            :href="item.url"
            class="inline-flex min-h-11 items-center gap-2 border border-white/40 bg-black/25 backdrop-blur-sm px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-luxury-gold hover:border-luxury-gold hover:text-luxury-charcoal transition-colors"
          >
            <span>{{ item.title }}</span>
            <ArrowRight class="w-3.5 h-3.5" />
          </Link>
        </div>
      </div>
    </div>
  </section>

  <!-- Curated Experiences: 3 Boxes + Stand-out Curate Your Stay Banner -->
  <section id="experiences" aria-labelledby="experiences-title" class="scroll-mt-24 bg-luxury-cream/40 py-20 lg:py-28 text-luxury-charcoal border-b border-luxury-sand/40">
    <div class="mx-auto max-w-7xl px-6 lg:px-12 space-y-12">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between pb-6 border-b border-luxury-sand/50">
        <div class="max-w-2xl">
          <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-medium block mb-3">
            {{ t('BEYOND ACCOMMODATION') }}
          </span>
          <h2 id="experiences-title" class="font-serif text-4xl lg:text-5xl font-light tracking-wide text-luxury-charcoal">
            {{ t('Experiences') }}
          </h2>
        </div>
        <p class="text-luxury-charcoal/75 text-sm max-w-md mt-4 lg:mt-0 leading-relaxed font-light">
          {{ t('Experiences Subtitle') }}
        </p>
      </div>

      <!-- 3 Experience Boxes -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-7 lg:gap-8">
        <article
          v-for="item in experiences"
          :key="item.url"
          class="group bg-white border border-luxury-sand/50 overflow-hidden shadow-sm hover:shadow-md transition-all duration-500 flex flex-col"
        >
          <div class="relative aspect-[16/10] overflow-hidden bg-luxury-sand/30">
            <img
              :src="imageSource(item.image, 900)"
              :alt="item.title"
              loading="lazy"
              decoding="async"
              class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700 ease-out"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent opacity-60"></div>
            <div class="absolute top-4 left-4 bg-luxury-gold/95 text-luxury-charcoal px-3 py-1 text-[9px] uppercase tracking-[0.25em] font-semibold">
              {{ t(item.category) }}
            </div>
          </div>

          <div class="p-6 lg:p-7 flex-1 flex flex-col justify-between space-y-4">
            <div>
              <h3 class="font-serif text-2xl text-luxury-charcoal font-light mb-2.5 group-hover:text-luxury-gold transition-colors">
                {{ item.title }}
              </h3>
              <p class="text-luxury-charcoal/75 text-sm leading-relaxed font-light">
                {{ t(item.description) }}
              </p>
            </div>
            <Link
              :href="item.url"
              class="inline-flex min-h-10 items-center gap-2 self-start border-b border-luxury-gold pb-1 text-xs font-semibold uppercase tracking-widest text-luxury-forest hover:text-luxury-bronze transition-colors"
            >
              <span>{{ t('Discover') }}</span>
              <ArrowRight class="w-3.5 h-3.5" />
            </Link>
          </div>
        </article>
      </div>

      <!-- Featured Highlight: Curate Your Stay -->
      <article class="grid grid-cols-1 lg:grid-cols-12 items-center bg-[#1C2826] text-[#FAF8F5] border border-[#2B3023] overflow-hidden shadow-xl group">
        <div class="lg:col-span-7 relative aspect-[16/10] lg:aspect-auto lg:h-full min-h-[300px] overflow-hidden">
          <img
            :src="imageSource(curateExperience.image, 1200)"
            :alt="curateExperience.title"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700 ease-out"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-[#1C2826]/60 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:to-[#1C2826]/40"></div>
        </div>

        <div class="lg:col-span-5 p-8 lg:p-12 space-y-5">
          <span class="text-[11px] uppercase tracking-[0.35em] text-[#C5A059] font-medium block">
            {{ t(curateExperience.category) }}
          </span>
          <h3 class="font-serif text-3xl lg:text-4xl font-light text-white tracking-wide">
            {{ curateExperience.title }}
          </h3>
          <div class="w-14 h-[1px] bg-[#C5A059]/70"></div>
          <p class="text-sm lg:text-base leading-relaxed text-[#FAF8F5]/80 font-light">
            {{ t(curateExperience.description) }}
          </p>
          <div class="pt-2">
            <Link
              :href="curateExperience.url"
              class="inline-flex min-h-11 items-center gap-2.5 px-7 py-3 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] text-xs font-semibold uppercase tracking-[0.22em] transition-colors"
            >
              <span>{{ curateExperience.title }}</span>
              <ArrowRight class="w-4 h-4" />
            </Link>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>
