<script setup>
import { computed, ref } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const props = defineProps({
  photos: { type: Array, required: true },
  title: { type: String, required: true },
});
const { t } = useLocale();
const { imageSource, imageSrcset } = useOptimizedImages();
const index = ref(0);
const selected = computed(() => props.photos[index.value]);
const strip = ref(null);
let startX = null;

const select = (next) => {
  const count = props.photos.length;
  if (count < 2) return;
  index.value = (next + count) % count;
  const button = strip.value?.children[index.value];
  if (button) strip.value.scrollLeft = button.offsetLeft - (strip.value.clientWidth - button.clientWidth) / 2;
};

const swipe = (event) => {
  if (startX === null) return;
  const distance = event.changedTouches[0].clientX - startX;
  startX = null;
  if (Math.abs(distance) >= 45) select(index.value + (distance < 0 ? 1 : -1));
};
</script>

<template>
  <section v-if="selected" :aria-label="title" class="mx-auto max-w-6xl px-6"
    @keydown.left.prevent="select(index - 1)" @keydown.right.prevent="select(index + 1)">
    <div class="relative touch-pan-y" @touchstart.passive="startX = $event.touches.length === 1 ? $event.touches[0].clientX : null"
      @touchend.passive="swipe" @touchcancel="startX = null">
      <img :src="imageSource(selected)" :srcset="imageSrcset(selected)" sizes="(min-width: 1152px) 1104px, 100vw"
        :alt="`${title} — ${index + 1}`" :fetchpriority="index === 0 ? 'high' : 'auto'"
        class="aspect-[3/2] w-full object-cover md:aspect-[2/1]" />
      <template v-if="photos.length > 1">
        <button type="button" :aria-label="t('Previous photo')" @click="select(index - 1)"
          class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-luxury-charcoal/80 text-white hover:bg-luxury-charcoal">
          <ChevronLeft aria-hidden="true" />
        </button>
        <button type="button" :aria-label="t('Next photo')" @click="select(index + 1)"
          class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center bg-luxury-charcoal/80 text-white hover:bg-luxury-charcoal">
          <ChevronRight aria-hidden="true" />
        </button>
        <span aria-live="polite" aria-atomic="true" class="absolute bottom-3 right-3 bg-luxury-charcoal/80 px-3 py-1 text-sm text-white">
          {{ index + 1 }} / {{ photos.length }}
        </span>
      </template>
    </div>
    <div v-if="photos.length > 1" ref="strip" class="relative mt-3 flex gap-3 overflow-x-auto">
      <button v-for="(photo, i) in photos" :key="photo" type="button" :aria-label="`${title} — ${i + 1}`"
        :aria-pressed="index === i" @click="select(i)" class="w-20 shrink-0 border-2 md:w-32"
        :class="index === i ? 'border-luxury-gold' : 'border-transparent opacity-70 hover:opacity-100'">
        <img :src="imageSource(photo, 400)" alt="" loading="lazy" class="aspect-[3/2] w-full object-cover" />
      </button>
    </div>
  </section>
</template>