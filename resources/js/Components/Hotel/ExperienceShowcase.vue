<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const page = usePage();
const { currentLocale, t } = useLocale();
const activeLinks = computed(() => (page.props.navigationMenus || []).flatMap((menu) => menu.children || []));
const menuLink = (path) => activeLinks.value.find((link) => link.url?.replace(/\/$/, '') === `/${currentLocale.value}/${path}`);
const wellness = computed(() => ['wellness/spa', 'wellness/yoga'].map(menuLink).filter(Boolean));
const experiences = computed(() => [
  { link: menuLink('experiences/explore-bali'), image: '/images/vije-ubud-trekking.webp', description: 'Explore Ubud’s trails and the landscapes beyond the resort.' },
  { link: menuLink('experiences/curate-your-stay'), image: '/images/vije-cooking-class.webp', description: 'Discover ways to spend time at Vije, from Balinese cooking to a day exploring Ubud.' },
].filter((item) => item.link));
</script>

<template>
  <section v-if="wellness.length" id="wellness" aria-labelledby="wellness-title" class="border-y border-luxury-sand/60 bg-luxury-ivory py-14 text-luxury-charcoal lg:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-6 px-6 md:grid-cols-2 md:gap-10 lg:px-12">
      <img src="/images/vije-yoga.webp" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
      <div class="space-y-4">
        <h2 id="wellness-title" class="font-serif text-4xl font-light lg:text-5xl">{{ t('Wellness') }}</h2>
        <p class="text-sm leading-relaxed text-luxury-charcoal/80 md:text-base">{{ t('Make time for quiet and movement in Ubud. Explore spa treatments and yoga at Vije.') }}</p>
        <div class="flex flex-wrap gap-3">
          <Link v-for="link in wellness" :key="link.id" :href="link.url" class="inline-flex min-h-11 items-center border border-luxury-forest px-4 text-xs font-semibold uppercase tracking-widest hover:bg-luxury-sand/40">{{ link.title }}</Link>
        </div>
      </div>
    </div>
  </section>

  <section v-if="experiences.length" id="experiences" aria-labelledby="experiences-title" class="bg-luxury-offwhite py-14 text-luxury-charcoal lg:py-20">
    <div class="mx-auto max-w-6xl px-6 lg:px-12">
      <h2 id="experiences-title" class="mb-6 font-serif text-4xl font-light lg:text-5xl">{{ t('Experiences') }}</h2>
      <div class="grid gap-6 md:grid-cols-2">
        <article v-for="item in experiences" :key="item.link.id" class="flex flex-col border border-luxury-sand bg-white">
          <img :src="item.image" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
          <div class="flex flex-1 flex-col gap-3 p-5">
            <h3 class="font-serif text-2xl">{{ item.link.title }}</h3>
            <p class="flex-1 text-sm leading-relaxed text-luxury-charcoal/80">{{ t(item.description) }}</p>
            <Link :href="item.link.url" :aria-label="`${t('Discover')}: ${item.link.title}`" class="inline-flex min-h-11 items-center self-start border-b border-luxury-gold text-xs font-semibold uppercase tracking-widest hover:text-luxury-bronze">{{ t('Discover') }}</Link>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>