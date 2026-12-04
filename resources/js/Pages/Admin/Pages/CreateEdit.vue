<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, UploadCloud } from 'lucide-vue-next';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';

const props = defineProps({
  page: {
    type: Object,
    default: null,
  },
});

const isEditing = !!props.page;

const form = useForm({
  title: props.page?.title || '',
  slug: props.page?.slug || '',
  meta_description: props.page?.meta_description || '',
  hero_title: props.page?.sections?.[0]?.content?.title || 'Where Luxury Meets Serenity',
  hero_subtitle: props.page?.sections?.[0]?.content?.subtitle || 'An intimate sanctuary designed for slow living and timeless elegance.',
  hero_image_url: props.page?.sections?.[0]?.content?.image_url || '',
  hero_image_file: null,
  hero_video_url: props.page?.sections?.[0]?.content?.video_url || '',
  testimonial_quote: props.page?.sections?.[1]?.content?.quote || 'Vije Boutique Resort is the epitome of quiet luxury.',
  testimonial_author: props.page?.sections?.[1]?.content?.author || 'Elena Rostova — Zurich, Switzerland',
});

const heroPreviewUrl = ref(props.page?.sections?.[0]?.content?.image_url || '');
const isDragging = ref(false);
const fileError = ref('');

const handleFile = (file) => {
  fileError.value = '';
  if (!file) return;
  const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];
  if (!allowed.includes(file.type)) {
    fileError.value = 'Format gambar harus JPG, PNG, WebP, atau AVIF.';
    return;
  }
  if (file.size > 4 * 1024 * 1024) {
    fileError.value = 'Ukuran gambar maksimal 4MB.';
    return;
  }
  form.hero_image_file = file;
  heroPreviewUrl.value = URL.createObjectURL(file);
};

const onFileChange = (e) => {
  const file = e.target.files?.[0];
  if (file) handleFile(file);
};

const onDrop = (e) => {
  isDragging.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) handleFile(file);
};

const heroVideoPreview = computed(() => getVideoEmbedUrl(form.hero_video_url));

const submit = () => {
  if (isEditing) {
    form.transform((data) => ({ ...data, _method: 'PUT' })).post(route('admin.pages.update', props.page.id), {
      forceFormData: true,
    });
  } else {
    form.post(route('admin.pages.store'), {
      forceFormData: true,
    });
  }
};
</script>

<template>
  <AdminLayout>
    <Head :title="isEditing ? 'Edit Halaman & Hero CMS — Vije Admin' : 'Tambah Halaman CMS — Vije Admin'" />

    <div class="max-w-4xl mx-auto space-y-6 text-left">
      <div class="flex items-center justify-between bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Quiet Luxury CMS</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">
            {{ isEditing ? `Edit Halaman: ${page.title}` : 'Tambah Halaman Baru' }}
          </h1>
        </div>
        <Link :href="route('admin.pages.index')" class="px-4 py-2 bg-[#2B3023] text-[#FAF8F5] rounded-xl text-xs uppercase tracking-wider flex items-center gap-2">
          <ArrowLeft class="w-4 h-4" />
          <span>Kembali</span>
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Informasi Halaman &amp; SEO</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Judul Halaman</label>
              <input v-model="form.title" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Slug URL</label>
              <input v-model="form.slug" type="text" required placeholder="home / our-heritage" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Meta Description (SEO)</label>
              <textarea v-model="form.meta_description" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Hero Section (Gambar / Video YouTube &amp; Google Drive)</h2>
          <div class="space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Headline</label>
              <input v-model="form.hero_title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Subtitle</label>
              <textarea v-model="form.hero_subtitle" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Hero Image (Drag &amp; Drop atau Pilih File)</label>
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
                <img v-if="heroPreviewUrl" :src="heroPreviewUrl" alt="Hero Preview" class="max-h-44 rounded-lg object-cover mb-3 border border-[#E6DEC9]" />
                <UploadCloud v-else class="w-8 h-8 text-[#C5A059] mb-2" />
                <p class="text-xs text-[#2B3023]/70">
                  Drag &amp; drop gambar Hero di sini, atau <span class="text-[#C5A059] font-medium underline">pilih file</span> (JPG, PNG, WebP, AVIF • Maks 4MB)
                </p>
              </div>
              <p v-if="fileError" class="text-xs text-rose-600 mt-1.5">{{ fileError }}</p>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Video URL (YouTube / Google Drive)</label>
              <input v-model="form.hero_video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-[#D9CEB2] text-sm" />
              <div v-if="heroVideoPreview" class="mt-3 rounded-xl overflow-hidden border border-[#E6DEC9] aspect-video bg-black">
                <iframe :src="heroVideoPreview" class="w-full h-full" allowfullscreen></iframe>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Guest Testimonial Section</h2>
          <div class="space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kutipan Testimoni</label>
              <textarea v-model="form.testimonial_quote" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Tamu &amp; Asal</label>
              <input v-model="form.testimonial_author" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3">
          <Link :href="route('admin.pages.index')" class="px-5 py-2.5 text-xs uppercase tracking-wider border border-[#D9CEB2] rounded-xl">Batal</Link>
          <button type="submit" :disabled="form.processing" class="px-7 py-2.5 text-xs uppercase tracking-wider bg-[#1C2826] text-[#FAF8F5] rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826]">
            {{ form.processing ? 'Menyimpan...' : 'Simpan Halaman' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

