<script setup>
import { ref, computed, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Check, ArrowRight, ChevronLeft, ChevronRight, Maximize2, Users, BedDouble } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const props = defineProps({
  villas: {
    type: Array,
    default: () => [],
  },
});

const page = usePage();
const { currentLocale, t } = useLocale();
const { imageSource, imageSrcset } = useOptimizedImages();

const activeIndex = ref(0);
const activePhotoIndex = ref(0);

const roomsList = computed(() => {
  const menus = (page.props.navigationMenus || []).flatMap((menu) => menu.children || []);
  return props.villas.map((room) => {
    const url = room.path ? `/${currentLocale.value}${room.path}` : null;
    const menu = url ? menus.find((item) => item.url?.replace(/\/$/, '') === url) : null;
    let gallery = [];
    if (Array.isArray(room.gallery) && room.gallery.length) {
      gallery = room.gallery;
    } else if (typeof room.gallery === 'string') {
      try {
        const parsed = JSON.parse(room.gallery);
        if (Array.isArray(parsed)) gallery = parsed;
      } catch {
        gallery = [];
      }
    }
    if (!gallery.length && room.image_url) {
      gallery = [room.image_url];
    }
    return {
      ...room,
      displayTitle: menu?.title || room.name,
      detailUrl: url,
      gallery,
    };
  });
});

const activeVilla = computed(() => roomsList.value[activeIndex.value] || roomsList.value[0] || null);
const activePhoto = computed(() => {
  if (!activeVilla.value) return '/images/rooms/suite-garden-view.jpg';
  return activeVilla.value.gallery[activePhotoIndex.value] || activeVilla.value.image_url || '/images/rooms/suite-garden-view.jpg';
});

watch(activeIndex, () => {
  activePhotoIndex.value = 0;
});

const goToRoom = (idx) => {
  const total = roomsList.value.length;
  if (!total) return;
  activeIndex.value = ((idx % total) + total) % total;
};

const prevRoom = () => goToRoom(activeIndex.value - 1);
const nextRoom = () => goToRoom(activeIndex.value + 1);
</script>

<template>
  <section v-if="roomsList.length" id="villas" class="py-20 lg:py-28 bg-luxury-offwhite font-sans text-luxury-charcoal scroll-mt-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-medium block mb-3">
          {{ t('SANCTUARIES OF TIMELINESS') }}
        </span>
        <h2 class="font-serif text-4xl lg:text-5xl font-light tracking-wide text-luxury-charcoal mb-5">
          {{ t('Suites & Private Villas') }}
        </h2>
        <div class="w-16 h-[1px] bg-luxury-gold/50 mx-auto mb-5"></div>
        <p class="text-luxury-charcoal/70 text-sm lg:text-base leading-relaxed font-light">
          {{ t('Villas Subtitle') }}
        </p>
      </div>

      <!-- Room Type Selector Tabs + Slider Controls -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-y border-luxury-sand/60 py-4 mb-12">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0">
          <button
            v-for="(room, idx) in roomsList"
            :key="room.id"
            type="button"
            @click="goToRoom(idx)"
            class="px-3.5 py-2 text-xs tracking-wider uppercase whitespace-nowrap transition-all duration-300 border"
            :class="idx === activeIndex
              ? 'bg-[#1C2826] text-[#FAF8F5] border-[#1C2826] font-semibold'
              : 'bg-white/70 text-luxury-charcoal/75 border-luxury-sand/70 hover:border-luxury-gold hover:text-luxury-charcoal'"
          >
            <span class="font-mono text-[10px] text-luxury-gold mr-1.5">0{{ idx + 1 }}</span>
            <span>{{ room.displayTitle }}</span>
          </button>
        </div>

        <div v-if="roomsList.length > 1" class="flex items-center justify-end gap-3 shrink-0">
          <span class="text-xs font-mono tracking-widest text-luxury-charcoal/60">
            0{{ activeIndex + 1 }} / 0{{ roomsList.length }}
          </span>
          <button
            type="button"
            @click="prevRoom"
            :aria-label="t('Previous room')"
            class="w-10 h-10 border border-luxury-sand bg-white hover:border-luxury-gold hover:text-luxury-gold flex items-center justify-center transition-colors"
          >
            <ChevronLeft class="w-4 h-4" />
          </button>
          <button
            type="button"
            @click="nextRoom"
            :aria-label="t('Next room')"
            class="w-10 h-10 border border-luxury-sand bg-white hover:border-luxury-gold hover:text-luxury-gold flex items-center justify-center transition-colors"
          >
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>

      <!-- Large Editorial Showcase (7/5 Columns) -->
      <div v-if="activeVilla" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Large Photo + Gallery Strip (7 Columns) -->
        <div class="lg:col-span-7 space-y-3">
          <div class="relative group overflow-hidden shadow-xl bg-luxury-sand/30">
            <div class="aspect-[16/10] overflow-hidden">
              <img
                :src="imageSource(activePhoto, 1200)"
                :srcset="imageSrcset(activePhoto)"
                sizes="(min-width: 1024px) 58vw, 100vw"
                :alt="activeVilla.displayTitle"
                class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700 ease-out"
              />
            </div>
            <div class="absolute top-5 left-5 bg-luxury-charcoal/90 backdrop-blur-sm text-luxury-ivory px-4 py-1.5 text-[10px] uppercase tracking-[0.25em] font-medium">
              {{ activeVilla.badge || activeVilla.category || 'Signature Residence' }}
            </div>
          </div>

          <!-- Mini Gallery Thumbnails for Active Room -->
          <div v-if="activeVilla.gallery.length > 1" class="grid grid-cols-4 gap-3">
            <button
              v-for="(imgUrl, pIdx) in activeVilla.gallery.slice(0, 4)"
              :key="`thumb-${pIdx}`"
              type="button"
              @click="activePhotoIndex = pIdx"
              class="aspect-[16/10] overflow-hidden border-2 transition-all duration-300"
              :class="pIdx === activePhotoIndex ? 'border-luxury-gold opacity-100' : 'border-transparent opacity-65 hover:opacity-100'"
            >
              <img :src="imageSource(imgUrl, 400)" alt="" loading="lazy" class="w-full h-full object-cover" />
            </button>
          </div>
        </div>

        <!-- Editorial Details (5 Columns) -->
        <div class="lg:col-span-5 flex flex-col justify-center space-y-6 lg:pl-4">
          <div class="space-y-2">
            <span class="text-xs uppercase tracking-[0.25em] text-luxury-gold font-medium">
              {{ activeVilla.category || t('Sanctuary') }}
            </span>
            <h3 class="font-serif text-3xl lg:text-4xl font-light text-luxury-charcoal tracking-wide">
              {{ activeVilla.displayTitle }}
            </h3>
          </div>

          <p class="text-luxury-charcoal/75 text-sm leading-relaxed font-light">
            {{ activeVilla.description }}
          </p>

          <!-- Key Specs Bar -->
          <div class="grid grid-cols-3 gap-4 py-4 border-y border-luxury-sand/50 text-xs text-luxury-charcoal/80">
            <div class="flex items-center space-x-2">
              <Maximize2 class="w-4 h-4 text-luxury-gold shrink-0" />
              <span>{{ activeVilla.size_sqm || activeVilla.size || '-' }}</span>
            </div>
            <div class="flex items-center space-x-2">
              <Users class="w-4 h-4 text-luxury-gold shrink-0" />
              <span>{{ activeVilla.capacity || '-' }}</span>
            </div>
            <div class="flex items-center space-x-2">
              <BedDouble class="w-4 h-4 text-luxury-gold shrink-0" />
              <span>{{ activeVilla.bed_type || activeVilla.bed || '-' }}</span>
            </div>
          </div>

          <!-- Amenities List -->
          <div v-if="activeVilla.amenities?.length" class="grid grid-cols-2 gap-2 text-xs text-luxury-charcoal/75">
            <div v-for="amenity in activeVilla.amenities.slice(0, 6)" :key="amenity" class="flex items-center space-x-2">
              <Check class="w-3.5 h-3.5 text-luxury-gold shrink-0" />
              <span>{{ amenity }}</span>
            </div>
          </div>

          <!-- Price & CTA -->
          <div class="pt-3 flex flex-wrap items-center justify-between gap-4">
            <div>
              <span class="text-[10px] uppercase tracking-widest text-luxury-charcoal/60 block">{{ t('Starting From') }}</span>
              <span class="font-serif text-2xl text-luxury-charcoal font-medium">
                IDR {{ Number(activeVilla.price_per_night || activeVilla.price || 0).toLocaleString('id-ID') }}
              </span>
              <span class="text-xs text-luxury-charcoal/60"> / {{ t('night') }}</span>
            </div>

            <div class="flex items-center gap-3">
              <Link
                v-if="activeVilla.detailUrl"
                :href="activeVilla.detailUrl"
                class="px-5 py-3 border border-luxury-charcoal/30 hover:border-luxury-gold text-luxury-charcoal text-xs uppercase tracking-[0.18em] font-medium transition-colors"
              >
                {{ t('View room') }}
              </Link>
              <a
                href="#booking"
                class="inline-flex items-center space-x-2 px-6 py-3 bg-luxury-charcoal hover:bg-luxury-gold text-white hover:text-luxury-charcoal transition-all duration-300 text-xs uppercase tracking-[0.2em] font-medium group"
              >
                <span>{{ t('Reserve') }}</span>
                <ArrowRight class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" />
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
