<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    settings: {
        type: Object,
        required: true,
    },
});

const activeTab = ref('seo');

const tabs = [
    { id: 'seo', label: 'SEO & GEO' },
    { id: 'meta', label: 'Meta Ads & Pixel' },
    { id: 'api', label: 'Alaric & Finance API' },
    { id: 'footer', label: 'Footer & Social Media' },
];

const pixelFunnelStats = [
    { label: 'PageView', value: 100, count: '12,480' },
    { label: 'ViewContent (Rooms/Offers)', value: 64, count: '7,980' },
    { label: 'Click Book Now (Alaric)', value: 28, count: '3,490' },
    { label: 'InitiateCheckout', value: 14, count: '1,745' },
];

const form = useForm({
    seo_meta_title: props.settings.seo_meta_title || '',
    seo_meta_description: props.settings.seo_meta_description || '',
    seo_og_image: props.settings.seo_og_image || '',
    seo_og_image_file: null,
    geo_latitude: props.settings.geo_latitude || '',
    geo_longitude: props.settings.geo_longitude || '',
    geo_address: props.settings.geo_address || '',
    geo_phone: props.settings.geo_phone || '',
    geo_ai_summary: props.settings.geo_ai_summary || '',
    alaric_booking_url: props.settings.alaric_booking_url || '',
    alaric_modify_url: props.settings.alaric_modify_url || '',
    gtm_container_id: props.settings.gtm_container_id || '',
    meta_pixel_id: props.settings.meta_pixel_id || '',
    meta_capi_token: props.settings.meta_capi_token || '',
    meta_ad_account_id: props.settings.meta_ad_account_id || '',
    ga4_measurement_id: props.settings.ga4_measurement_id || '',
    finance_api_enabled: props.settings.finance_api_enabled || '0',
    finance_api_base_url: props.settings.finance_api_base_url || '',
    finance_api_auth_type: props.settings.finance_api_auth_type || 'bearer',
    finance_api_token: props.settings.finance_api_token || '',
    footer_newsletter_title: props.settings.footer_newsletter_title || '',
    footer_instagram: props.settings.footer_instagram || '',
    footer_facebook: props.settings.footer_facebook || '',
    footer_youtube: props.settings.footer_youtube || '',
    footer_whatsapp: props.settings.footer_whatsapp || '',
});

const previewUrl = ref(props.settings.seo_og_image || '');
const isDragging = ref(false);

const handleFileSelect = (file) => {
    if (!file || !file.type.startsWith('image/')) return;
    form.seo_og_image_file = file;
    previewUrl.value = URL.createObjectURL(file);
};

const onFileChange = (e) => {
    const file = e.target.files?.[0];
    if (file) handleFileSelect(file);
};

const onDrop = (e) => {
    isDragging.value = false;
    const file = e.dataTransfer?.files?.[0];
    if (file) handleFileSelect(file);
};

const submit = () => {
    form.post(route('admin.settings.update'), {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="SEO, GEO & System Settings — Vije Admin" />

    <AdminLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="bg-[#1C2826] text-[#FAF8F5] rounded-2xl p-8 border border-[#2B3023]">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] tracking-[0.2em] uppercase bg-[#C5A059]/20 text-[#C5A059] mb-3">
                    Super Admin Only
                </span>
                <h1 class="font-serif text-3xl font-light tracking-wide">Konfigurasi SEO, GEO, Meta Ads &amp; API</h1>
                <p class="text-sm text-[#FAF8F5]/70 mt-2">
                    Kelola metadata SEO, koordinat GEO &amp; AI Search, Meta Pixel &amp; Ads tracking, serta integrasi Alaric &amp; sistem keuangan.
                </p>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex flex-wrap gap-2 border-b border-[#E6DEC9] pb-3">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    type="button"
                    @click="activeTab = tab.id"
                    :class="[
                        'px-5 py-2.5 rounded-xl text-xs uppercase tracking-[0.15em] transition-all duration-200',
                        activeTab === tab.id
                            ? 'bg-[#1C2826] text-[#C5A059] font-medium shadow-sm'
                            : 'bg-white text-[#2B3023]/70 border border-[#E6DEC9] hover:border-[#C5A059]'
                    ]"
                >
                    {{ tab.label }}
                </button>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- TAB 1: SEO & GEO -->
                <div v-show="activeTab === 'seo'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                    <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                        SEO &amp; GEO (Local &amp; AI Search)
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Global Meta Title</label>
                            <input v-model="form.seo_meta_title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Global Meta Description</label>
                            <textarea v-model="form.seo_meta_description" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Default Open Graph Image</label>
                            <div
                                @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="onDrop"
                                :class="[
                                    'relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed p-6 transition-colors cursor-pointer',
                                    isDragging ? 'border-[#C5A059] bg-[#FAF8F5]' : 'border-[#D9CEB2] hover:border-[#C5A059]'
                                ]"
                            >
                                <input
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,image/avif"
                                    @change="onFileChange"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                />
                                <img
                                    v-if="previewUrl"
                                    :src="previewUrl"
                                    alt="OG Preview"
                                    class="max-h-40 rounded-lg object-cover mb-3 border border-[#E6DEC9]"
                                />
                                <p class="text-xs text-[#2B3023]/70">
                                    Drag &amp; drop gambar di sini, atau <span class="text-[#C5A059] font-medium underline">pilih file</span> (JPG, PNG, WebP, AVIF • Maks 4MB)
                                </p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Geo Latitude</label>
                            <input v-model="form.geo_latitude" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Geo Longitude</label>
                            <input v-model="form.geo_longitude" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Alamat Lengkap (Schema.org)</label>
                            <input v-model="form.geo_address" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Telepon / WhatsApp Resort</label>
                            <input v-model="form.geo_phone" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">GEO / AI Search Summary (Untuk ChatGPT, Perplexity, Google AI)</label>
                            <textarea v-model="form.geo_ai_summary" rows="3" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"></textarea>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: META ADS & PIXEL -->
                <div v-show="activeTab === 'meta'" class="space-y-6">
                    <!-- Grafik Event Funnel -->
                    <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
                        <div class="flex items-center justify-between border-b border-[#E6DEC9] pb-3">
                            <h2 class="font-serif text-xl text-[#1C2826]">Grafik Funnel Event Tracking (GTM &amp; Meta Pixel)</h2>
                            <span class="text-[11px] uppercase tracking-wider text-[#C5A059]">Estimasi Atribusi</span>
                        </div>
                        <div class="space-y-4 pt-2">
                            <div v-for="stat in pixelFunnelStats" :key="stat.label" class="space-y-1.5">
                                <div class="flex justify-between text-xs text-[#2B3023]">
                                    <span class="font-medium">{{ stat.label }}</span>
                                    <span class="font-mono text-[#1C2826]">{{ stat.count }} ({{ stat.value }}%)</span>
                                </div>
                                <div class="w-full h-3 bg-[#F4EFE6] rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-gradient-to-r from-[#1C2826] to-[#C5A059] rounded-full transition-all duration-700"
                                        :style="{ width: `${stat.value}%` }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Meta Ads & Pixel -->
                    <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                        <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                            Konfigurasi Meta Pixel, Meta Ads &amp; GTM
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Meta Pixel ID</label>
                                <input v-model="form.meta_pixel_id" type="text" placeholder="123456789012345" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Meta Ad Account ID</label>
                                <input v-model="form.meta_ad_account_id" type="text" placeholder="act_123456789" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Meta Conversions API (CAPI) Access Token</label>
                                <input v-model="form.meta_capi_token" type="password" autocomplete="new-password" placeholder="EAA..." class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">GTM Container ID</label>
                                <input v-model="form.gtm_container_id" type="text" placeholder="GTM-XXXXXXX" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">GA4 Measurement ID</label>
                                <input v-model="form.ga4_measurement_id" type="text" placeholder="G-XXXXXXXXXX" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: ALARIC & FINANCE API -->
                <div v-show="activeTab === 'api'" class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                        <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                            Alaric Booking Engine
                        </h2>
                        <div class="grid grid-cols-1 gap-5">
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Alaric Booking URL</label>
                                <input v-model="form.alaric_booking_url" type="url" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Alaric Modify / Cancel URL</label>
                                <input v-model="form.alaric_modify_url" type="url" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                        <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                            Koneksi Sistem Keuangan Existing
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Status Integrasi</label>
                                <select v-model="form.finance_api_enabled" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]">
                                    <option value="0">Nonaktif</option>
                                    <option value="1">Aktif</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Metode Autentikasi</label>
                                <select v-model="form.finance_api_auth_type" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]">
                                    <option value="bearer">Bearer Token</option>
                                    <option value="api_key">X-API-Key</option>
                                    <option value="basic">Basic Auth</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Finance API Base URL</label>
                                <input v-model="form.finance_api_base_url" type="text" placeholder="https://finance.client-system.com/api" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">API Token / Key</label>
                                <input v-model="form.finance_api_token" type="password" autocomplete="new-password" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: FOOTER & SOCIAL MEDIA -->
                <div v-show="activeTab === 'footer'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                    <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                        Dynamic Footer &amp; Social Media Links
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Judul Email Subscription (Column 3)</label>
                            <input v-model="form.footer_newsletter_title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Instagram URL</label>
                            <input v-model="form.footer_instagram" type="url" placeholder="https://instagram.com/..." class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Facebook URL</label>
                            <input v-model="form.footer_facebook" type="url" placeholder="https://facebook.com/..." class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">YouTube URL</label>
                            <input v-model="form.footer_youtube" type="url" placeholder="https://youtube.com/..." class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">WhatsApp URL</label>
                            <input v-model="form.footer_whatsapp" type="url" placeholder="https://wa.me/62..." class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-8 py-3 bg-[#1C2826] text-[#FAF8F5] text-xs tracking-[0.2em] uppercase rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826] transition-all duration-300 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Konfigurasi' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
