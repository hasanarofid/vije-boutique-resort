<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const props = defineProps({ villas: { type: Array, default: () => [] } });
const page = usePage();
const { currentLocale, t } = useLocale();
const { imageSource, imageSrcset } = useOptimizedImages();
const track = ref(null);
const previous = ref(false);
const next = ref(true);

const featured = computed(() => {
  const menus = (page.props.navigationMenus || []).flatMap((menu) => menu.children || []);
  return props.villas.map((room) => {
    const url = `/${currentLocale.value}${room.path}`;
    const menu = menus.find((item) => item.url?.replace(/\/$/, '') === url);
    return { room, url, title: menu?.title || room.name };
  });
});

function updateControls() {
  if (!track.value) return;
  const { scrollLeft, clientWidth, scrollWidth } = track.value;
  previous.value = scrollLeft > 2;
  next.value = scrollLeft + clientWidth < scrollWidth - 2;
}

onMounted(() => {
  updateControls();
  window.addEventListener('resize', updateControls);
});
onUnmounted(() => window.removeEventListener('resize', updateControls));

function move(direction) {
  const [first, second] = track.value.children;
  if (!second) return;
  track.value.scrollBy({
    left: direction * (second.offsetLeft - first.offsetLeft),
    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
  });
}
</script>

<template>
  <section v-if="featured.length" id="villas" aria-labelledby="featured-stays-title" class="scroll-mt-24 bg-luxury-offwhite py-14 text-luxury-charcoal lg:py-20">
    <div class="mx-auto max-w-6xl px-6 lg:px-12">
      <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <h2 id="featured-stays-title" class="font-serif text-4xl font-light lg:text-5xl">{{ t('Suites & Villas') }}</h2>
        <div v-if="featured.length > 1" class="flex gap-2" :class="{ 'sm:hidden': featured.length <= 2, 'lg:hidden': featured.length <= 3 }">
          <button type="button" :aria-disabled="!previous" aria-controls="room-type-slider" :aria-label="t('Previous room')" class="grid h-11 w-11 place-items-center border border-luxury-sand hover:border-luxury-bronze aria-disabled:opacity-40" @click="previous && move(-1)">
            <ChevronLeft class="h-5 w-5" aria-hidden="true" />
          </button>
          <button type="button" :aria-disabled="!next" aria-controls="room-type-slider" :aria-label="t('Next room')" class="grid h-11 w-11 place-items-center border border-luxury-sand hover:border-luxury-bronze aria-disabled:opacity-40" @click="next && move(1)">
            <ChevronRight class="h-5 w-5" aria-hidden="true" />
          </button>
        </div>
      </div>
      <ul id="room-type-slider" ref="track" class="relative flex snap-x snap-mandatory gap-6 overflow-x-auto pb-3" @scroll.passive="updateControls">
        <li v-for="{ room, url, title } in featured" :key="room.id" class="flex min-w-0 shrink-0 snap-start border border-luxury-sand bg-white sm:basis-[calc((100%-1.5rem)/2)] lg:basis-[calc((100%-3rem)/3)]" :class="featured.length === 1 ? 'basis-full' : 'basis-[88%]'">
          <Link :href="url" class="group flex w-full flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-3px]">
          <img v-if="room.image_url" :src="imageSource(room.image_url, 640)" :srcset="imageSrcset(room.image_url)" sizes="(min-width: 1152px) 336px, (min-width: 1024px) 30vw, (min-width: 640px) 45vw, 88vw" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
          <div class="flex flex-1 flex-col gap-3 p-5">
            <h3 class="font-serif text-2xl">{{ title }}</h3>
            <p v-if="room.description" class="line-clamp-2 flex-1 text-sm leading-relaxed text-luxury-charcoal/80">{{ room.description }}</p>
            <span class="mt-auto self-start border-b border-luxury-gold pb-1 text-xs font-semibold uppercase tracking-widest group-hover:text-luxury-bronze">{{ t('View room') }}</span>
          </div>
          </Link>
        </li>
      </ul>
    </div>
  </section>
</template>