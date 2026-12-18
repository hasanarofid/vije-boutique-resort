<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({ villas: { type: Array, default: () => [] } });
const page = usePage();
const { currentLocale, t } = useLocale();
const groups = [
  [['SJV', 'suite-jungle-view'], ['SGV', 'suite-garden-view']],
  [['PVJ', 'pool-villa-jungle-view'], ['PVG', 'pool-villa-garden-view']],
  [['1BFJV', 'one-bedroom-family-jungle-view'], ['2BRFJV', 'two-bedrooms-royal-family-jungle-view']],
];

const featured = computed(() => {
  const menus = (page.props.navigationMenus || []).flatMap((menu) => menu.children || []);
  return groups.flatMap((group, index) => {
    for (const [code, slug] of group) {
      const room = props.villas.find((item) => item.room_code === code || item.slug === slug);
      const link = menus.find((item) => item.url?.replace(/\/$/, '') === `/${currentLocale.value}/suites-villas/${slug}`);
      if (room && link) return [{ room, link, label: index === 0 ? 'View Suite' : 'View Villa' }];
    }
    return [];
  });
});
</script>

<template>
  <section id="villas" aria-labelledby="featured-stays-title" class="bg-luxury-offwhite py-14 text-luxury-charcoal lg:py-20">
    <div class="mx-auto max-w-6xl px-6 lg:px-12">
      <h2 id="featured-stays-title" class="mb-6 font-serif text-4xl font-light lg:text-5xl">{{ t('Suites & Villas') }}</h2>
      <div v-if="featured.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="{ room, link, label } in featured" :key="room.id" class="flex flex-col border border-luxury-sand bg-white">
          <img v-if="room.image_url" :src="room.image_url" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
          <div class="flex flex-1 flex-col gap-3 p-5">
            <h3 class="font-serif text-2xl">{{ link.title }}</h3>
            <p v-if="room.description" class="line-clamp-2 flex-1 text-sm leading-relaxed text-luxury-charcoal/80">{{ room.description }}</p>
            <Link :href="link.url" :aria-label="`${t(label)}: ${link.title}`" class="inline-flex min-h-11 items-center self-start border-b border-luxury-gold text-xs font-semibold uppercase tracking-widest hover:text-luxury-bronze">{{ t(label) }}</Link>
          </div>
        </article>
      </div>
      <a href="#booking" class="mt-5 inline-flex min-h-11 items-center border-b border-luxury-gold text-xs font-semibold uppercase tracking-widest hover:text-luxury-bronze">{{ t('Check Availability') }}</a>
    </div>
  </section>
</template>