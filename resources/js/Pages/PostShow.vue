<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useAlaricBooking } from '@/composables/useAlaricBooking';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';
import CookieConsentBanner from '@/Components/Hotel/CookieConsentBanner.vue';

const props = defineProps({
  post: {
    type: Object,
    required: true,
  },
});

const { getBookingHref, trackBookNow } = useAlaricBooking();
const ogTitle = props.post.meta_title || `${props.post.title} — Vije Boutique Resort`;
const ogDescription = props.post.meta_description || props.post.title;
const ogImage = props.post.featured_image || '';
const videoEmbedUrl = computed(() => getVideoEmbedUrl(props.post.video_url));
</script>

<template>
  <Head :title="ogTitle">
    <meta name="description" :content="ogDescription" />
    <meta property="og:type" content="article" />
    <meta property="og:title" :content="ogTitle" />
    <meta property="og:description" :content="ogDescription" />
    <meta v-if="ogImage" property="og:image" :content="ogImage" />
  </Head>

  <div class="min-h-screen bg-[#FAF8F5] text-[#1C2826] flex flex-col font-sans">
    <header class="sticky top-0 z-40 bg-[#FAF8F5]/95 backdrop-blur-md border-b border-[#E6DEC9]">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <Link href="/" class="font-serif text-2xl tracking-[0.18em] uppercase text-[#1C2826]">VIJE</Link>
        <a
          :href="getBookingHref()"
          target="_blank"
          rel="noopener noreferrer"
          @click="trackBookNow(`/overview/news-stories/${post.slug}`, post.title)"
          class="px-6 py-2.5 bg-[#1C2826] text-[#FAF8F5] text-xs tracking-[0.18em] uppercase hover:bg-[#C5A059] hover:text-[#1C2826] transition-all duration-500"
        >
          Book Now
        </a>
      </div>
    </header>

    <main class="flex-1 max-w-4xl mx-auto px-6 py-16 md:py-24 w-full">
      <p class="text-xs tracking-[0.25em] uppercase text-[#C5A059] mb-3">
        {{ post.category?.name || 'News & Stories' }}
      </p>
      <h1 class="font-serif text-3xl md:text-5xl font-light text-[#1C2826] mb-6 leading-tight">
        {{ post.title }}
      </h1>
      <div v-if="videoEmbedUrl" class="w-full aspect-video rounded-2xl overflow-hidden mb-10 border border-[#E6DEC9] bg-black">
        <iframe :src="videoEmbedUrl" class="w-full h-full" allowfullscreen allow="autoplay; encrypted-media"></iframe>
      </div>
      <img
        v-else-if="post.featured_image"
        :src="post.featured_image"
        :alt="post.title"
        class="w-full max-h-[460px] object-cover rounded-2xl mb-10 border border-[#E6DEC9]"
      />
      <article class="prose max-w-none text-[#222222]/85 leading-loose" v-html="post.content"></article>
    </main>
    <CookieConsentBanner />
  </div>
</template>

