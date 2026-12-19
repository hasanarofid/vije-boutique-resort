<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useAlaricBooking } from '@/composables/useAlaricBooking';
import { useOptimizedImages } from '@/composables/useOptimizedImages';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';
import LuxuryNavbar from '@/Components/Hotel/LuxuryNavbar.vue';
import CookieConsentBanner from '@/Components/Hotel/CookieConsentBanner.vue';

const props = defineProps({
  post: {
    type: Object,
    required: true,
  },
});

const { getBookingHref, trackBookNow } = useAlaricBooking();
const { imageSource } = useOptimizedImages();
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
    <LuxuryNavbar :solid="true" />

    <main class="flex-1 max-w-4xl mx-auto px-6 pt-28 pb-20 w-full">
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
        v-else-if="post.featured_image || post.image_url"
        :src="imageSource(post.featured_image || post.image_url)"
        :alt="post.title"
        class="w-full max-h-[460px] object-cover rounded-2xl mb-10 border border-[#E6DEC9]"
      />
      <article class="prose max-w-none text-[#222222]/85 leading-loose" v-html="post.content"></article>
    </main>
    <CookieConsentBanner />
  </div>
</template>

