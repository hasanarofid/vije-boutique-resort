<script setup>
import { onMounted, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useAlaricBooking, pushDataLayer } from '@/composables/useAlaricBooking';
import { useLocale } from '@/composables/useLocale';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';
import LuxuryNavbar from '@/Components/Hotel/LuxuryNavbar.vue';
import LuxuryFooter from '@/Components/Hotel/LuxuryFooter.vue';
import CookieConsentBanner from '@/Components/Hotel/CookieConsentBanner.vue';
import BookingBar from '@/Components/Hotel/BookingBar.vue';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const props = defineProps({
    pageData: {
        type: Object,
        required: true,
    },
    currentPath: {
        type: String,
        required: true,
    },
    posts: {
        type: Array,
        default: () => [],
    },
    room: { type: Object, default: null },
});

const { getBookingHref, getModifyHref, trackBookNow } = useAlaricBooking();
const { currentLocale, t } = useLocale();
const { imageSource, imageSrcset } = useOptimizedImages();

const bookingHref = computed(() => getBookingHref());
const gallery = computed(() => [...new Set(props.room?.gallery ?? [])].filter((url) => url && url !== props.room?.image_url));

const modifyHref = computed(() => getModifyHref());

onMounted(() => {
    if (props.pageData.event === 'view_room') {
        pushDataLayer('view_room', {
            room_name: props.pageData.title,
            room_code: props.pageData.room_code || undefined,
            page_path: props.currentPath,
        });
    } else if (props.pageData.event === 'view_offer') {
        pushDataLayer('view_offer', {
            offer_name: props.pageData.title,
            page_path: props.currentPath,
        });
    }
});

const handleBookClick = () => {
    trackBookNow(props.currentPath, props.pageData.title);
};
</script>

<template>
    <Head :title="`${pageData.title} — Vije Boutique Resort`" />

    <div class="min-h-screen bg-[#FAF8F5] text-[#1C2826] flex flex-col font-sans">
        <!-- Unified Front-Page Header -->
        <LuxuryNavbar :solid="true" :booking-href="room ? '#booking' : `/${currentLocale}#booking`" />

        <!-- Editorial Hero & Storytelling -->
        <main class="flex-1 pt-20">
            <section class="mx-auto max-w-5xl px-6 text-center" :class="room ? 'py-10 md:py-16' : 'py-20 md:py-28'">
                <p class="text-xs tracking-[0.25em] uppercase text-[#C5A059] mb-4">
                    {{ pageData.category }}
                </p>
                <h1 class="font-serif text-4xl md:text-6xl font-light tracking-wide text-[#1C2826] mb-6">
                    {{ pageData.title }}
                </h1>
                <p class="text-base md:text-lg text-[#2B3023]/80 max-w-2xl mx-auto leading-relaxed mb-10">
                    {{ pageData.subtitle }}
                </p>

                <div class="w-16 h-px bg-[#C5A059] mx-auto mb-10"></div>

                <p class="text-sm md:text-base text-[#222222]/80 max-w-2xl mx-auto leading-loose mb-12">
                    {{ pageData.description }}
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a
                        :href="room ? '#booking' : bookingHref"
                        :target="room ? undefined : '_blank'"
                        :rel="room ? undefined : 'noopener noreferrer'"
                        @click="!room && handleBookClick()"
                        class="px-8 py-3.5 bg-[#1C2826] text-[#FAF8F5] text-xs tracking-[0.2em] uppercase hover:bg-[#C5A059] hover:text-[#1C2826] transition-all duration-500"
                    >
                        {{ room ? t('Check Availability') : (pageData.cta_label || 'Reserve Your Stay') }}
                    </a>
                    <Link
                        :href="`/${currentLocale}${room ? '#villas' : ''}`"
                        class="px-8 py-3.5 border border-[#1C2826]/30 text-[#1C2826] text-xs tracking-[0.2em] uppercase hover:border-[#C5A059] hover:text-[#C5A059] transition-all duration-500"
                    >
                        {{ t(room ? 'Suites & Villas' : 'Return Home') }}
                    </Link>
                </div>
            </section>

            <div v-if="room" class="space-y-10 pb-14 md:space-y-14">
                <div v-if="room.image_url" class="mx-auto max-w-6xl px-6">
                    <img :src="imageSource(room.image_url)" :srcset="imageSrcset(room.image_url)" sizes="(min-width: 1152px) 1104px, 100vw" :alt="pageData.title" fetchpriority="high" class="aspect-[3/2] w-full object-cover md:aspect-[2/1]" />
                </div>
                <BookingBar :key="currentPath" :room-name="pageData.title" :room-id="room.alaric_room_id || ''" :max-adults="room.max_adults || 4" :source-page="currentPath" />
                <div v-if="gallery.length" class="mx-auto grid max-w-6xl grid-cols-2 gap-4 px-6 md:grid-cols-3">
                    <img v-for="(image, index) in gallery" :key="image" :src="imageSource(image, 960)" :srcset="imageSrcset(image)" sizes="(min-width: 1152px) 357px, (min-width: 768px) 33vw, 50vw" :alt="`${pageData.title} — ${index + 2}`" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
                </div>
            </div>

            <!-- Dynamic WordPress-like Content Blocks -->
            <section v-if="pageData.blocks && pageData.blocks.length > 0" class="max-w-4xl mx-auto px-6 pb-20 space-y-10">
                <template v-for="blk in pageData.blocks" :key="blk.id">
                    <div v-if="blk.type === 'text'" class="bg-white border border-[#E6DEC9] p-8 md:p-10 space-y-3">
                        <h2 v-if="blk.heading" class="font-serif text-2xl md:text-3xl text-[#1C2826] font-light">{{ blk.heading }}</h2>
                        <div class="prose max-w-none text-sm md:text-base text-[#1C2826]/80 leading-relaxed" v-html="blk.body"></div>
                    </div>

                    <figure v-else-if="blk.type === 'image'" class="space-y-2.5">
                        <img v-if="blk.url" :src="imageSource(blk.url)" :alt="blk.caption || pageData.title" loading="lazy" decoding="async" class="w-full max-h-[520px] object-cover border border-[#E6DEC9]" />
                        <figcaption v-if="blk.caption" class="text-xs text-center text-[#1C2826]/60 italic">{{ blk.caption }}</figcaption>
                    </figure>

                    <div v-else-if="blk.type === 'video'" class="space-y-2.5">
                        <div v-if="getVideoEmbedUrl(blk.url)" class="aspect-video w-full overflow-hidden border border-[#E6DEC9] bg-black">
                            <iframe :src="getVideoEmbedUrl(blk.url)" class="w-full h-full" allowfullscreen allow="autoplay; encrypted-media"></iframe>
                        </div>
                        <video v-else-if="blk.url" :src="blk.url" controls class="w-full max-h-[520px] border border-[#E6DEC9]"></video>
                        <p v-if="blk.caption" class="text-xs text-center text-[#1C2826]/60 italic">{{ blk.caption }}</p>
                    </div>
                </template>
            </section>

            <!-- Published Articles Grid (News & Stories) -->
            <section v-if="posts && posts.length > 0" class="max-w-6xl mx-auto px-6 pb-20">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <Link
                        v-for="post in posts"
                        :key="post.id"
                        :href="`/${currentLocale}/overview/news-stories/${post.slug}`"
                        class="group bg-white rounded-2xl overflow-hidden border border-[#E6DEC9] hover:border-[#C5A059] transition-all duration-500 flex flex-col"
                    >
                        <img
                            v-if="post.featured_image || post.image_url"
                            :src="imageSource(post.featured_image || post.image_url)"
                            :alt="post.title"
                            class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-700"
                        />
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <p class="text-[10px] tracking-[0.2em] uppercase text-[#C5A059] mb-2">
                                    {{ post.category?.name || 'Journal' }}
                                </p>
                                <h2 class="font-serif text-xl text-[#1C2826] group-hover:text-[#C5A059] transition-colors">
                                    {{ post.title }}
                                </h2>
                            </div>
                            <span class="text-xs uppercase tracking-widest text-[#1C2826]/60 group-hover:text-[#1C2826]">
                                {{ t('Read Story') }} →
                            </span>
                        </div>
                    </Link>
                </div>
            </section>
        </main>

        <LuxuryFooter />
        <CookieConsentBanner />
    </div>
</template>

