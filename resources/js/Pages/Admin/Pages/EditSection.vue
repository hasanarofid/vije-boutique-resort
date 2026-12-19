<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Plus, Trash2, UploadCloud, Save } from 'lucide-vue-next';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';

const props = defineProps({
  section: {
    type: Object,
    required: true,
  },
});

const key = props.section.key;
const raw = props.section.content || {};
const offerPages = {
  'romantic-escape': 'Romantic Escape',
  'extended-stay': 'Extended Stay',
  'early-bird': 'Early Bird',
  'seasonal-offers': 'Seasonal Offers',
};
const offerFiles = ref([]);
const maxOfferPhotoBytes = 300 * 1024;
const hasOversizeOfferPhoto = computed(() => offerFiles.value.some((file) => file && file.size > maxOfferPhotoBytes));

// Build initial content per section type
const buildInitialContent = () => {
  if (key === 'exclusive_offers') {
    return { description: raw.description || '', items: raw.items || [] };
  }

  if (key === 'hero') {
    const slides = Array.isArray(raw.slides) && raw.slides.length
      ? raw.slides.map((s) => ({
          label: s.label || '',
          eyebrow: s.eyebrow || 'UBUD, BALI — INDONESIA',
          title: s.title || '',
          subtitle: s.subtitle || '',
          image_url: s.image_url || '',
          video_url: s.video_url || '',
          primary_cta_text: s.primary_cta_text || 'Explore Residences',
          primary_cta_link: s.primary_cta_link || '#villas',
          secondary_cta_text: s.secondary_cta_text || 'Book Your Stay',
          secondary_cta_link: s.secondary_cta_link || '#booking',
        }))
      : [{
          label: 'Jungle Sanctuary',
          eyebrow: 'UBUD, BALI — INDONESIA',
          title: 'Where Luxury Meets Serenity',
          subtitle: 'An intimate sanctuary designed for slow living and timeless elegance.',
          image_url: '/images/hero/hero-1-jungle-sanctuary.jpg',
          video_url: '',
          primary_cta_text: 'Explore Residences',
          primary_cta_link: '#villas',
          secondary_cta_text: 'Book Your Stay',
          secondary_cta_link: '#booking',
        }];
    return { slides };
  }

  if (key === 'editorial') {
    return {
      eyebrow: raw.eyebrow || 'Sanctuary of Calm',
      title: raw.title || '',
      description: raw.description || '',
    };
  }

  if (key === 'features') {
    return {
      items: Array.isArray(raw.items) && raw.items.length
        ? raw.items.map((i) => ({ value: i.value || '', label: i.label || '' }))
        : [{ value: '6', label: 'Sanctuary Residences' }],
    };
  }

  if (key === 'testimonials') {
    return {
      eyebrow: raw.eyebrow || 'Guest Reflections',
      title: raw.title || 'Moments Remembered',
      items: Array.isArray(raw.items) && raw.items.length
        ? raw.items.map((i) => ({ quote: i.quote || '', author: i.author || '', location: i.location || '' }))
        : [{ quote: '', author: '', location: '' }],
    };
  }

  if (key === 'location') {
    return {
      eyebrow: raw.eyebrow || 'Location & Arrival',
      title: raw.title || 'Jalan Suweta, Ubud',
      description: raw.description || '',
      address: raw.address || '',
      phone: raw.phone || '',
      email: raw.email || '',
    };
  }

  return { ...raw };
};

const heroPreviews = ref(
  key === 'hero'
    ? (buildInitialContent().slides || []).map((s) => s.image_url || '')
    : []
);
const heroFiles = ref([]);

const form = useForm({
  title: props.section.title || '',
  is_active: props.section.is_active ?? true,
  order: props.section.order ?? 1,
  content: buildInitialContent(),
  hero_files: [],
  offer_files: [],
});

const addOffer = () => form.content.items.push({ title: '', description: '', slug: '', image_url: '', is_active: false });
const removeOffer = (idx) => {
  form.content.items.splice(idx, 1);
  offerFiles.value.splice(idx, 1);
};

const addHeroSlide = () => {
  form.content.slides.push({
    label: `Slide ${form.content.slides.length + 1}`,
    eyebrow: 'UBUD, BALI — INDONESIA',
    title: '',
    subtitle: '',
    image_url: '',
    video_url: '',
    primary_cta_text: 'Explore Residences',
    primary_cta_link: '#villas',
    secondary_cta_text: 'Book Your Stay',
    secondary_cta_link: '#booking',
  });
  heroPreviews.value.push('');
};

const removeHeroSlide = (idx) => {
  if (form.content.slides.length > 1) {
    form.content.slides.splice(idx, 1);
    heroPreviews.value.splice(idx, 1);
    heroFiles.value.splice(idx, 1);
  }
};

const onHeroFileChange = (e, idx) => {
  const file = e.target.files?.[0];
  if (!file || !file.type.startsWith('image/')) return;
  heroFiles.value[idx] = file;
  heroPreviews.value[idx] = URL.createObjectURL(file);
};

const onHeroDrop = (e, idx) => {
  const file = e.dataTransfer?.files?.[0];
  if (!file || !file.type.startsWith('image/')) return;
  heroFiles.value[idx] = file;
  heroPreviews.value[idx] = URL.createObjectURL(file);
};

const addFeature = () => form.content.items.push({ value: '', label: '' });
const removeFeature = (idx) => {
  if (form.content.items.length > 1) form.content.items.splice(idx, 1);
};

const addTestimonial = () => form.content.items.push({ quote: '', author: '', location: '' });
const removeTestimonial = (idx) => {
  if (form.content.items.length > 1) form.content.items.splice(idx, 1);
};

const submit = () => {
  if (key === 'exclusive_offers' && hasOversizeOfferPhoto.value) return;
  form.hero_files = heroFiles.value;
  form.offer_files = offerFiles.value;
  form.transform((data) => ({ ...data, _method: 'PUT' })).post(
    route('admin.pages.sections.update', props.section.id),
    { forceFormData: true }
  );
};
</script>

<template>
  <AdminLayout>
    <Head :title="`Edit Section: ${section.title} — Vije Admin`" />

    <div class="max-w-4xl mx-auto space-y-6 text-left">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Section Editor · {{ section.key }}</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">Edit: {{ section.title }}</h1>
        </div>
        <Link :href="route('admin.pages.index')" class="px-4 py-2 bg-[#2B3023] hover:bg-[#3A4030] text-[#FAF8F5] rounded-xl text-xs uppercase tracking-wider flex items-center gap-2 self-start sm:self-auto">
          <ArrowLeft class="w-4 h-4" />
          <span>Kembali ke Daftar</span>
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <!-- Pengaturan Umum Section -->
        <div class="bg-white rounded-2xl p-6 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Pengaturan Section</h2>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Section</label>
              <input v-model="form.title" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Urutan Tampil</label>
              <input v-model.number="form.order" type="number" min="0" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="flex items-center gap-3 pb-2">
              <input id="is_active" v-model="form.is_active" type="checkbox" class="rounded border-[#D9CEB2] text-[#C5A059] focus:ring-[#C5A059]" />
              <label for="is_active" class="text-sm text-[#1C2826] font-medium cursor-pointer">Tampilkan di Halaman Depan</label>
            </div>
          </div>
        </div>

        <!-- 1. HERO SLIDER EDITOR -->
        <div v-if="key === 'hero'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-6">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E6DEC9] pb-3">
            <div>
              <h2 class="font-serif text-lg text-[#1C2826]">Hero Slides (Kempinski-Style Slider)</h2>
              <p class="text-xs text-[#2B3023]/60">Tambahkan beberapa slide untuk slider fullscreen di bagian paling atas website.</p>
            </div>
            <button type="button" @click="addHeroSlide" class="px-3.5 py-2 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] rounded-xl text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
              <Plus class="w-3.5 h-3.5" />
              <span>Tambah Slide</span>
            </button>
          </div>

          <div v-for="(slide, idx) in form.content.slides" :key="idx" class="p-5 bg-[#FAF8F5] rounded-2xl border border-[#D9CEB2]/70 space-y-4 relative">
            <div class="flex justify-between items-center">
              <span class="text-xs font-mono uppercase tracking-wider text-[#C5A059] font-semibold">Slide #{{ idx + 1 }}</span>
              <button v-if="form.content.slides.length > 1" type="button" @click="removeHeroSlide(idx)" class="text-red-500 hover:text-red-700 p-1">
                <Trash2 class="w-4 h-4" />
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Label Tab Slider (Ala Kempinski)</label>
                <input v-model="slide.label" type="text" placeholder="e.g., Jungle Sanctuary" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Eyebrow / Lokasi</label>
                <input v-model="slide.eyebrow" type="text" placeholder="UBUD, BALI — INDONESIA" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Headline</label>
                <input v-model="slide.title" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Subtitle</label>
                <textarea v-model="slide.subtitle" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white"></textarea>
              </div>
            </div>

            <div>
              <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Image (Upload / Drag &amp; Drop)</label>
              <div
                @dragover.prevent
                @drop.prevent="onHeroDrop($event, idx)"
                class="border-2 border-dashed border-[#D9CEB2] rounded-xl p-4 text-center bg-white hover:border-[#C5A059] transition-colors"
              >
                <input :id="`hero-file-${idx}`" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onHeroFileChange($event, idx)" />
                <label :for="`hero-file-${idx}`" class="cursor-pointer block space-y-2">
                  <img v-if="heroPreviews[idx]" :src="heroPreviews[idx]" class="w-full h-44 object-cover rounded-xl border border-[#E6DEC9]" />
                  <div class="flex flex-col items-center gap-1 py-2">
                    <UploadCloud class="w-6 h-6 text-[#C5A059]" />
                    <span class="text-xs text-[#2B3023]/70">Drag &amp; drop gambar baru atau <span class="text-[#C5A059] underline">pilih file</span></span>
                  </div>
                </label>
              </div>
              <input v-model="slide.image_url" type="text" placeholder="/images/hero/..." class="mt-2 w-full rounded-xl border-[#D9CEB2] text-xs font-mono bg-white" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Teks Tombol Utama</label>
                <input v-model="slide.primary_cta_text" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Link Tombol Utama</label>
                <input v-model="slide.primary_cta_link" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Teks Tombol Kedua</label>
                <input v-model="slide.secondary_cta_text" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Link Tombol Kedua</label>
                <input v-model="slide.secondary_cta_link" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
            </div>

            <div>
              <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Video URL (Opsional)</label>
              <input v-model="slide.video_url" type="url" placeholder="https://youtube.com/watch?v=... atau https://vimeo.com/..." class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              <div v-if="getVideoEmbedUrl(slide.video_url)" class="mt-2 aspect-video rounded-xl overflow-hidden border border-[#E6DEC9]">
                <iframe :src="getVideoEmbedUrl(slide.video_url)" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. EDITORIAL INTRODUCTION EDITOR -->
        <div v-else-if="key === 'editorial'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Editorial Introduction</h2>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Eyebrow Label</label>
            <input v-model="form.content.eyebrow" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Headline</label>
            <input v-model="form.content.title" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Deskripsi Narasi</label>
            <textarea v-model="form.content.description" rows="4" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
          </div>
        </div>

        <div v-else-if="key === 'exclusive_offers'" class="space-y-5 rounded-2xl border border-[#E6DEC9] bg-white p-6 md:p-8">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E6DEC9] pb-3">
            <div>
              <h2 class="font-serif text-xl text-[#1C2826]">Penawaran homepage</h2>
              <p class="text-sm text-[#2B3023]">Maksimal tiga penawaran. Isi hanya promo yang sudah dikonfirmasi; tarif dan ketersediaan tetap di Alaric.</p>
            </div>
            <button type="button" :disabled="form.content.items.length >= 3" class="rounded-lg bg-[#C5A059] px-4 py-2 text-sm font-semibold disabled:opacity-50" @click="addOffer">Tambah penawaran</button>
          </div>
          <label class="block text-sm">
            Pengantar section
            <textarea v-model="form.content.description" maxlength="300" rows="2" class="mt-1 block w-full rounded-xl border-[#D9CEB2]"></textarea>
          </label>
          <p v-if="!form.content.items.length" class="text-sm text-[#2B3023]">Belum ada penawaran. Section tidak tampil di website saat kosong.</p>
          <fieldset v-for="(item, idx) in form.content.items" :key="idx" class="space-y-3 rounded-xl border border-[#D9CEB2] bg-[#FAF8F5] p-4">
            <legend class="px-2 font-semibold">Penawaran {{ idx + 1 }}</legend>
            <label class="block text-sm">Judul
              <input v-model="item.title" required maxlength="100" class="mt-1 block w-full rounded-xl border-[#D9CEB2]" />
            </label>
            <label class="block text-sm">Deskripsi singkat
              <textarea v-model="item.description" required maxlength="220" rows="2" class="mt-1 block w-full rounded-xl border-[#D9CEB2]"></textarea>
            </label>
            <label class="block text-sm">Halaman detail
              <select v-model="item.slug" required class="mt-1 block w-full rounded-xl border-[#D9CEB2]">
                <option value="" disabled>Pilih halaman</option>
                <option v-for="(label, slug) in offerPages" :key="slug" :value="slug">{{ label }}</option>
              </select>
            </label>
            <img v-if="item.image_url" :src="item.image_url" alt="Foto penawaran saat ini" class="aspect-[3/2] w-40 rounded object-cover" />
            <label class="block text-sm">Foto (maks. 300 KB per file)
              <input :key="item" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"
                :aria-invalid="offerFiles[idx]?.size > maxOfferPhotoBytes" :aria-describedby="offerFiles[idx]?.size > maxOfferPhotoBytes ? `offer-photo-error-${idx}` : undefined"
                @change="offerFiles[idx] = $event.target.files?.[0] || null" />
            </label>
            <p v-if="offerFiles[idx]?.size > maxOfferPhotoBytes" :id="`offer-photo-error-${idx}`" role="alert" class="text-sm text-red-700">Foto lebih dari 300 KB. Kompres atau pilih foto lain sebelum menyimpan.</p>
            <div class="flex flex-wrap items-center justify-between gap-3">
              <label class="inline-flex items-center gap-2 text-sm"><input v-model="item.is_active" type="checkbox" /> Publikasikan kartu</label>
              <button type="button" class="text-sm font-semibold text-red-700" @click="removeOffer(idx)">Hapus kartu</button>
            </div>
          </fieldset>
          <ul v-if="form.hasErrors" role="alert" class="list-disc space-y-1 pl-5 text-sm text-red-700">
            <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
          </ul>
        </div>

        <!-- 3. FEATURES / HIGHLIGHTS EDITOR -->
        <div v-else-if="key === 'features'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
          <div class="flex justify-between items-center border-b border-[#E6DEC9] pb-2">
            <h2 class="font-serif text-lg text-[#1C2826]">Resort Highlights (Angka Statistik)</h2>
            <button type="button" @click="addFeature" class="px-3 py-1.5 bg-[#C5A059] text-[#1C2826] rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-1">
              <Plus class="w-3.5 h-3.5" />
              <span>Tambah Item</span>
            </button>
          </div>

          <div v-for="(item, idx) in form.content.items" :key="idx" class="p-4 bg-[#FAF8F5] rounded-xl border border-[#D9CEB2]/70 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
              <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Angka / Nilai</label>
              <input v-model="item.value" type="text" placeholder="e.g., 6 atau 24/7" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
            </div>
            <div class="sm:col-span-7">
              <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Label</label>
              <input v-model="item.label" type="text" placeholder="e.g., Sanctuary Residences" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
            </div>
            <div class="sm:col-span-1 text-right">
              <button v-if="form.content.items.length > 1" type="button" @click="removeFeature(idx)" class="text-red-500 hover:text-red-700 p-2">
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>

        <!-- 4. TESTIMONIALS EDITOR -->
        <div v-else-if="key === 'testimonials'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
          <div class="flex justify-between items-center border-b border-[#E6DEC9] pb-2">
            <h2 class="font-serif text-lg text-[#1C2826]">Guest Testimonials</h2>
            <button type="button" @click="addTestimonial" class="px-3 py-1.5 bg-[#C5A059] text-[#1C2826] rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-1">
              <Plus class="w-3.5 h-3.5" />
              <span>Tambah Testimoni</span>
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Eyebrow</label>
              <input v-model="form.content.eyebrow" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Judul Section</label>
              <input v-model="form.content.title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
          </div>

          <div v-for="(testi, idx) in form.content.items" :key="idx" class="p-4 bg-[#FAF8F5] rounded-xl border border-[#D9CEB2]/70 space-y-3 relative">
            <div class="flex justify-between items-center">
              <span class="text-xs font-mono text-[#C5A059] uppercase">Testimoni #{{ idx + 1 }}</span>
              <button v-if="form.content.items.length > 1" type="button" @click="removeTestimonial(idx)" class="text-red-500 hover:text-red-700">
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
            <div>
              <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Kutipan / Ulasan Tamu</label>
              <textarea v-model="testi.quote" rows="2" required class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Tamu</label>
                <input v-model="testi.author" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
              <div>
                <label class="block text-[11px] uppercase tracking-wider text-[#2B3023]/70 mb-1">Asal Kota / Negara</label>
                <input v-model="testi.location" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              </div>
            </div>
          </div>
        </div>

        <!-- 5. LOCATION & CONTACT EDITOR -->
        <div v-else-if="key === 'location'" class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Location &amp; Contact Banner</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Eyebrow</label>
              <input v-model="form.content.eyebrow" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Judul Lokasi</label>
              <input v-model="form.content.title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Deskripsi</label>
              <textarea v-model="form.content.description" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Alamat Lengkap</label>
              <input v-model="form.content.address" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Telepon / WhatsApp</label>
              <input v-model="form.content.phone" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Email Reservasi</label>
              <input v-model="form.content.email" type="email" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3">
          <Link :href="route('admin.pages.index')" class="px-5 py-3 border border-[#D9CEB2] rounded-xl text-xs uppercase tracking-wider text-[#2B3023] hover:bg-[#FAF8F5]">
            Batal
          </Link>
          <button
            type="submit"
            :disabled="form.processing || (key === 'exclusive_offers' && hasOversizeOfferPhoto)"
            class="px-7 py-3 bg-[#1C2826] hover:bg-[#2B3023] text-[#FAF8F5] rounded-xl text-xs font-semibold uppercase tracking-wider flex items-center gap-2 disabled:opacity-60"
          >
            <Save class="w-4 h-4 text-[#C5A059]" />
            <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Section' }}</span>
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
