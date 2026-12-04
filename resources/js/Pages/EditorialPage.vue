<script setup>
import { onMounted, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useAlaricBooking, pushDataLayer } from '@/composables/useAlaricBooking';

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
});

const { getBookingHref, getModifyHref, trackBookNow } = useAlaricBooking();

const bookingHref = computed(() =>
    getBookingHref(props.pageData.room_code ? { room_code: props.pageData.room_code } : {})
);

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
        <!-- Quiet Luxury Top Navigation -->
        <header class="sticky top-0 z-40 bg-[#FAF8F5]/95 backdrop-blur-md border-b border-[#E6DEC9]">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <Link href="/" class="font-serif text-2xl tracking-[0.18em] uppercase text-[#1C2826]">
                    VIJE
                </Link>

                <nav class="hidden lg:flex items-center gap-8 text-xs tracking-[0.16em] uppercase text-[#2B3023]">
                    <Link href="/overview/our-heritage" class="hover:text-[#C5A059] transition-colors duration-300">Overview</Link>
                    <Link href="/overview/news-stories" class="hover:text-[#C5A059] transition-colors duration-300">News &amp; Stories</Link>
                    <Link href="/offers/romantic-escape" class="hover:text-[#C5A059] transition-colors duration-300">Exclusive Offers</Link>
                    <Link href="/suites-villas/suite-garden-view" class="hover:text-[#C5A059] transition-colors duration-300">Suites &amp; Villas</Link>
                    <Link href="/restaurant/menu" class="hover:text-[#C5A059] transition-colors duration-300">Restaurant</Link>
                    <Link href="/wellness/spa" class="hover:text-[#C5A059] transition-colors duration-300">Wellness</Link>
                    <Link href="/experiences/curate-your-stay" class="hover:text-[#C5A059] transition-colors duration-300">Experiences</Link>
                </nav>

                <a
                    :href="bookingHref"
                    target="_blank"
                    rel="noopener noreferrer"
                    @click="handleBookClick"
                    class="px-6 py-2.5 bg-[#1C2826] text-[#FAF8F5] text-xs tracking-[0.18em] uppercase hover:bg-[#C5A059] hover:text-[#1C2826] transition-all duration-500"
                >
                    Book Now
                </a>
            </div>
        </header>

        <!-- Editorial Hero & Storytelling -->
        <main class="flex-1">
            <section class="max-w-5xl mx-auto px-6 py-20 md:py-28 text-center">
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
                        :href="bookingHref"
                        target="_blank"
                        rel="noopener noreferrer"
                        @click="handleBookClick"
                        class="px-8 py-3.5 bg-[#1C2826] text-[#FAF8F5] text-xs tracking-[0.2em] uppercase hover:bg-[#C5A059] hover:text-[#1C2826] transition-all duration-500"
                    >
                        {{ pageData.cta_label || 'Reserve Your Stay' }}
                    </a>
                    <Link
                        href="/"
                        class="px-8 py-3.5 border border-[#1C2826]/30 text-[#1C2826] text-xs tracking-[0.2em] uppercase hover:border-[#C5A059] hover:text-[#C5A059] transition-all duration-500"
                    >
                        Return Home
                    </Link>
                </div>
            </section>

            <!-- Published Articles Grid (News & Stories) -->
            <section v-if="posts && posts.length > 0" class="max-w-6xl mx-auto px-6 pb-20">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <Link
                        v-for="post in posts"
                        :key="post.id"
                        :href="`/overview/news-stories/${post.slug}`"
                        class="group bg-white rounded-2xl overflow-hidden border border-[#E6DEC9] hover:border-[#C5A059] transition-all duration-500 flex flex-col"
                    >
                        <img
                            v-if="post.featured_image"
                            :src="post.featured_image"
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
                                Read Story →
                            </span>
                        </div>
                    </Link>
                </div>
            </section>
        </main>

        <!-- Quiet Luxury Footer (PRD V2) -->
        <footer class="bg-[#1C2826] text-[#FAF8F5]/80 py-14 px-6">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 text-xs tracking-[0.12em]">
                <div>
                    <p class="font-serif text-xl tracking-[0.2em] text-[#FAF8F5] mb-3">VIJE BOUTIQUE RESORT</p>
                    <p class="text-[#FAF8F5]/60 leading-relaxed normal-case tracking-normal">
                        Ubud, Bali — A quiet luxury sanctuary where Balinese heritage meets timeless stillness.
                    </p>
                </div>
                <div class="flex flex-col gap-2.5 uppercase">
                    <Link href="/overview/news-stories" class="hover:text-[#C5A059] transition-colors">What's New?</Link>
                    <Link href="/overview/our-heritage" class="hover:text-[#C5A059] transition-colors">Our Heritage</Link>
                    <Link href="/getting-here" class="hover:text-[#C5A059] transition-colors">Getting Here</Link>
                    <Link href="/contact-us" class="hover:text-[#C5A059] transition-colors">Contact Us</Link>
                </div>
                <div class="flex flex-col gap-2.5 uppercase">
                    <Link href="/price-match-promise" class="hover:text-[#C5A059] transition-colors">Price Match Promise</Link>
                    <Link href="/careers" class="hover:text-[#C5A059] transition-colors">Careers</Link>
                    <a
                        :href="modifyHref"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-[#C5A059] hover:underline"
                    >
                        Modify or cancel your booking
                    </a>
                </div>
            </div>
        </footer>
    </div>
</template>

