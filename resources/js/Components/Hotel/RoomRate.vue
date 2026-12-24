<script setup>
import { useLocale } from '@/composables/useLocale';

defineProps({ price: [String, Number] });
const { t } = useLocale();
</script>

<template>
  <div v-if="Number(price) > 0">
    <span class="block text-[10px] uppercase tracking-widest text-luxury-charcoal/60">{{ t('Starting From') }}</span>
    <span class="font-serif text-2xl font-medium text-luxury-charcoal">IDR {{ Number(price).toLocaleString('id-ID') }}</span>
    <span class="text-xs text-luxury-charcoal/60"> / {{ t('night') }}</span>
  </div>
</template>