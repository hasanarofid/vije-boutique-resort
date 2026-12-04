<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Plus, Trash2, UploadCloud } from 'lucide-vue-next';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';

const props = defineProps({
  page: {
    type: Object,
    default: null,
  },
});

const isEditing = !!props.page;

const existingHeroes = props.page?.sections?.filter(s => s.type === 'hero').map(s => ({
  title: s.content?.title || '',
  subtitle: s.content?.subtitle || '',
  image_url: s.content?.image_url || '',
  image_file: null,
  preview_url: s.content?.image_url || '',
  video_url: s.content?.video_url || '',
})) || [];

const existingTestimonials = props.page?.sections?.filter(s => s.type === 'testimonial').map(s => ({
  quote: s.content?.quote || '',
  author: s.content?.author || '',
})) || [];

const form = useForm({
  title: props.page?.title || '',
  slug: props.page?.slug || '',
  meta_description: props.page?.meta_description || '',
  heroes: existingHeroes.length ? existingHeroes : [
    { title: 'Where Luxury Meets Serenity', subtitle: 'An intimate sanctuary designed for slow living and timeless elegance.', image_url: '', image_file: null, preview_url: '', video_url: '' },
  ],
  testimonials: existingTestimonials.length ? existingTestimonials : [
    { quote: 'Vije Boutique Resort is the epitome of quiet luxury.', author: 'Elena Rostova — Zurich, Switzerland' },
  ],
});

const addHero = () => {
  form.heroes.push({ title: '', subtitle: '', image_url: '', image_file: null, preview_url: '', video_url: '' });
};

const removeHero = (idx) => {
  if (form.heroes.length > 1) form.heroes.splice(idx, 1);
};

const addTestimonial = () => {
  form.testimonials.push({ quote: '', author: '' });
};

const removeTestimonial = (idx) => {
  if (form.testimonials.length > 1) form.testimonials.splice(idx, 1);
};

const onHeroFileChange = (e, idx) => {
  const file = e.target.files?.[0];
  if (!file || !file.type.startsWith('image/')) return;
  form.heroes[idx].image_file = file;
  form.heroes[idx].preview_url = URL.createObjectURL(file);
};

const onHeroDrop = (e, idx) => {
  const file = e.dataTransfer?.files?.[0];
  if (!file || !file.type.startsWith('image/')) return;
  form.heroes[idx].image_file = file;
  form.heroes[idx].preview_url = URL.createObjectURL(file);
};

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
    <Head :title="isEditing ? 'Edit Halaman & Dynamic CMS — Vije Admin' : 'Tambah Halaman CMS — Vije Admin'" />

    <div class="max-w-4xl mx-auto space-y-6 text-left">
      <div class="flex items-center justify-between bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Quiet Luxury Dynamic CMS</span>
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
        <!-- Info Halaman -->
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

        <!-- Dynamic Hero Slides -->
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
          <div class="flex items-center justify-between border-b border-[#E6DEC9] pb-3">
            <h2 class="font-serif text-lg text-[#1C2826]">Hero Slides (Bisa Lebih Dari Satu)</h2>
            <button type="button" @click="addHero" class="px-3.5 py-2 bg-[#C5A059] text-[#1C2826] rounded-xl text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
              <Plus class="w-3.5 h-3.5" />
              <span>Tambah Slide</span>
            </button>
          </div>

          <div v-for="(hero, idx) in form.heroes" :key="idx" class="p-5 rounded-xl bg-[#FAF8F5] border border-[#E6DEC9] space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-xs font-mono uppercase tracking-wider text-[#C5A059]">Hero Slide #{{ idx + 1 }}</span>
              <button v-if="form.heroes.length > 1" type="button" @click="removeHero(idx)" class="text-rose-600 hover:text-rose-800 text-xs flex items-center gap-1">
                <Trash2 class="w-3.5 h-3.5" />
                <span>Hapus</span>
              </button>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Headline</label>
              <input v-model="hero.title" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Subtitle</label>
              <textarea v-model="hero.subtitle" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white"></textarea>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Hero Image (Drag &amp; Drop atau Pilih File)</label>
              <div
                @dragover.prevent
                @drop.prevent="onHeroDrop($event, idx)"
                class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D9CEB2] hover:border-[#C5A059] p-5 bg-white cursor-pointer"
              >
                <input type="file" accept="image/jpeg,image/png,image/webp,image/avif" @change="onHeroFileChange($event, idx)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
                <img v-if="hero.preview_url" :src="hero.preview_url" alt="Hero Preview" class="max-h-36 rounded-lg object-cover mb-2 border border-[#E6DEC9]" />
                <UploadCloud v-else class="w-7 h-7 text-[#C5A059] mb-1.5" />
                <p class="text-xs text-[#2B3023]/70">Drag &amp; drop gambar, atau <span class="text-[#C5A059] underline">pilih file</span></p>
              </div>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Hero Video URL (YouTube / Google Drive)</label>
              <input v-model="hero.video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
              <div v-if="getVideoEmbedUrl(hero.video_url)" class="mt-3 rounded-xl overflow-hidden border border-[#E6DEC9] aspect-video bg-black">
                <iframe :src="getVideoEmbedUrl(hero.video_url)" class="w-full h-full" allowfullscreen></iframe>
              </div>
            </div>
          </div>
        </div>

        <!-- Dynamic Testimonials -->
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
          <div class="flex items-center justify-between border-b border-[#E6DEC9] pb-3">
            <h2 class="font-serif text-lg text-[#1C2826]">Guest Testimonials (Bisa Lebih Dari Satu)</h2>
            <button type="button" @click="addTestimonial" class="px-3.5 py-2 bg-[#C5A059] text-[#1C2826] rounded-xl text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
              <Plus class="w-3.5 h-3.5" />
              <span>Tambah Testimoni</span>
            </button>
          </div>

          <div v-for="(item, idx) in form.testimonials" :key="idx" class="p-5 rounded-xl bg-[#FAF8F5] border border-[#E6DEC9] space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-xs font-mono uppercase tracking-wider text-[#C5A059]">Testimoni #{{ idx + 1 }}</span>
              <button v-if="form.testimonials.length > 1" type="button" @click="removeTestimonial(idx)" class="text-rose-600 hover:text-rose-800 text-xs flex items-center gap-1">
                <Trash2 class="w-3.5 h-3.5" />
                <span>Hapus</span>
              </button>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kutipan Testimoni</label>
              <textarea v-model="item.quote" rows="2" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white"></textarea>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Tamu &amp; Asal</label>
              <input v-model="item.author" type="text" class="w-full rounded-xl border-[#D9CEB2] text-sm bg-white" />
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
