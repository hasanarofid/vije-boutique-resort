<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    settings: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    seo_meta_title: props.settings.seo_meta_title || '',
    seo_meta_description: props.settings.seo_meta_description || '',
    seo_og_image: props.settings.seo_og_image || '',
    geo_latitude: props.settings.geo_latitude || '',
    geo_longitude: props.settings.geo_longitude || '',
    geo_address: props.settings.geo_address || '',
    geo_phone: props.settings.geo_phone || '',
    geo_ai_summary: props.settings.geo_ai_summary || '',
    alaric_booking_url: props.settings.alaric_booking_url || '',
    alaric_modify_url: props.settings.alaric_modify_url || '',
    gtm_container_id: props.settings.gtm_container_id || '',
    finance_api_enabled: props.settings.finance_api_enabled || '0',
    finance_api_base_url: props.settings.finance_api_base_url || '',
    finance_api_auth_type: props.settings.finance_api_auth_type || 'bearer',
    finance_api_token: props.settings.finance_api_token || '',
});

const submit = () => {
    form.post(route('admin.settings.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="SEO, GEO & System Settings — Vije Admin" />

    <AdminLayout>
        <div class="max-w-5xl mx-auto space-y-8">
            <div class="bg-[#1C2826] text-[#FAF8F5] rounded-2xl p-8 border border-[#2B3023]">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] tracking-[0.2em] uppercase bg-[#C5A059]/20 text-[#C5A059] mb-3">
                    Super Admin Only
                </span>
                <h1 class="font-serif text-3xl font-light tracking-wide">Konfigurasi SEO, GEO &amp; Integrasi API</h1>
                <p class="text-sm text-[#FAF8F5]/70 mt-2">
                    Kelola metadata SEO, koordinat GEO &amp; AI Search summary, URL Alaric Booking Engine, GTM Container ID, serta koneksi API sistem keuangan.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-8">
                <!-- 1. SEO & GEO -->
                <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                    <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                        1. SEO &amp; GEO (Local &amp; AI Search)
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
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Default Open Graph Image URL</label>
                            <input v-model="form.seo_og_image" type="text" placeholder="https://vije.synbarra.com/images/og-cover.jpg" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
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

                <!-- 2. Alaric & GTM -->
                <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                    <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                        2. Alaric Booking Engine &amp; Google Tag Manager
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Alaric Booking URL</label>
                            <input v-model="form.alaric_booking_url" type="url" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Alaric Modify / Cancel URL</label>
                            <input v-model="form.alaric_modify_url" type="url" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">GTM Container ID</label>
                            <input v-model="form.gtm_container_id" type="text" placeholder="GTM-XXXXXXX" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]" />
                        </div>
                    </div>
                </div>

                <!-- 3. Finance API -->
                <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
                    <h2 class="font-serif text-xl text-[#1C2826] border-b border-[#E6DEC9] pb-3">
                        3. Koneksi Sistem Keuangan Existing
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

