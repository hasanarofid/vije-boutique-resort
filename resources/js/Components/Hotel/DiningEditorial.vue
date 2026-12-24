<script setup>
import { Utensils, Coffee, Wine, Clock } from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';

const { t } = useLocale();

const diningVenues = [
  {
    id: 1,
    name: 'Vije Restaurant & Pendopo',
    tagline: 'Authentic Balinese & International Cuisine',
    desc: 'Set beside our heritage wooden Pendopo overlooking lush Ubud greenery, celebrating seasonal local harvests, Balinese spices, and comforting international classics.',
    hours: '07:00 AM – 10:30 PM',
    image: '/images/gallery/vije-pendopo-dining.jpg',
    icon: Utensils
  },
  {
    id: 2,
    name: 'Poolside Lounge & Private Dining',
    tagline: 'Artisan Refreshments & Intimate Evenings',
    desc: 'Enjoy handcrafted tropical refreshments, afternoon tea rituals, and romantic candlelit dinners beside the jungle-facing infinity pool.',
    hours: '10:00 AM – 10:30 PM',
    image: '/images/gallery/vije-pool-bar.jpg',
    icon: Wine
  }
];
</script>

<template>
  <section id="dining" class="py-24 bg-luxury-offwhite font-sans text-luxury-charcoal">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-20">
        <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-medium block mb-3">
          {{ t('EPICUREAN EXCELLENCE') }}
        </span>
        <h2 class="font-serif text-4xl lg:text-5xl font-light tracking-wide text-luxury-charcoal mb-6">
          {{ t('Culinary Experiences') }}
        </h2>
        <div class="w-16 h-[1px] bg-luxury-gold/50 mx-auto mb-6"></div>
        <p class="text-luxury-charcoal/70 text-sm lg:text-base leading-relaxed font-light">
          {{ t('Dining Subtitle') }}
        </p>
      </div>

      <!-- Dining Cards Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div 
          v-for="venue in diningVenues" 
          :key="venue.id"
          class="bg-white border border-luxury-sand/40 overflow-hidden shadow-sm group hover:shadow-md transition-all duration-500 flex flex-col"
        >
          <div class="aspect-[16/10] overflow-hidden bg-luxury-sand/30 relative">
            <img 
              :src="venue.image" 
              :alt="venue.name" 
              class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700 ease-out"
              loading="lazy"
            />
            <div class="absolute inset-0 bg-black/20"></div>
          </div>

          <div class="p-8 lg:p-10 flex-1 flex flex-col justify-between space-y-6">
            <div>
              <span class="text-[10px] uppercase tracking-[0.25em] text-luxury-gold font-semibold block mb-1">
                {{ t(venue.tagline) }}
              </span>
              <h3 class="font-serif text-3xl font-light text-luxury-charcoal mb-4">
                {{ venue.name }}
              </h3>
              <p class="text-luxury-charcoal/70 text-xs lg:text-sm leading-relaxed font-light">
                {{ t(venue.desc) }}
              </p>
            </div>

            <div class="pt-4 border-t border-luxury-sand/40 flex items-center justify-between text-xs text-luxury-charcoal/80">
              <div class="flex items-center space-x-2">
                <Clock class="w-4 h-4 text-luxury-gold" />
                <span>{{ venue.hours }}</span>
              </div>
              <a 
                href="#booking"
                class="text-[10px] uppercase tracking-[0.2em] font-semibold text-luxury-charcoal hover:text-luxury-gold transition-colors border-b border-luxury-gold pb-0.5"
              >
                Reserve Table
              </a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>
</template>
