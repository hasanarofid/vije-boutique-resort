<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';
import RichTextEditor from '@/Components/Admin/RichTextEditor.vue';
import { ArrowLeft, Bold, Italic, Underline, List, ListOrdered, Quote, Link2, Image as ImageIcon } from 'lucide-vue-next';

const props = defineProps({
  post: {
    type: Object,
    default: null,
  },
  categories: {
    type: Array,
    default: () => [],
  },
  languages: {
    type: Array,
    default: () => [
      { code: 'en', name: 'English', native_name: 'English' },
      { code: 'fr', name: 'French', native_name: 'Français' },
      { code: 'zh', name: 'Chinese', native_name: '中文' },
    ],
  },
});

const activeLang = ref('en');
const initialTranslations = {};
(props.languages || []).forEach((l) => {
  if (l.code !== 'en') {
    const existing = props.post?.translations?.[l.code] || {};
    initialTranslations[l.code] = {
      title: existing.title || '',
      content: existing.content || '',
    };
  }
});

const isEditing = !!props.post;
const editorRef = ref(null);
const previewUrl = ref(props.post?.featured_image || '');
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
  form.featured_image = file;
  previewUrl.value = URL.createObjectURL(file);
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

const form = useForm({
  title: props.post?.title || '',
  category_id: props.post?.category_id || '',
  status: props.post?.status || 'published',
  content: props.post?.content || '',
  meta_title: props.post?.meta_title || '',
  meta_description: props.post?.meta_description || '',
  featured_image: null,
  video_url: props.post?.video_url || '',
  translations: initialTranslations,
});

const videoEmbedUrl = computed(() => getVideoEmbedUrl(form.video_url));

onMounted(() => {
  if (editorRef.value) {
    editorRef.value.innerHTML = form.content || '<p>Tulis cerita atau artikel resort di sini...</p>';
  }
});

const syncContent = () => {
  if (editorRef.value) {
    form.content = editorRef.value.innerHTML;
  }
};

const execCmd = (command, value = null) => {
  document.execCommand(command, false, value);
  syncContent();
};

const insertLink = () => {
  const url = prompt('Masukkan URL link:');
  if (url) execCmd('createLink', url);
};

const insertImageUrl = () => {
  const url = prompt('Masukkan URL gambar:');
  if (url) execCmd('insertImage', url);
};

const submit = () => {
  syncContent();
  if (isEditing) {
    form.transform((data) => ({ ...data, _method: 'PUT' })).post(route('admin.posts.update', props.post.id), {
      forceFormData: true,
    });
  } else {
    form.post(route('admin.posts.store'), {
      forceFormData: true,
    });
  }
};
</script>

<template>
  <AdminLayout>
    <Head :title="isEditing ? 'Edit Artikel — Vije Admin' : 'Tulis Artikel Baru — Vije Admin'" />

    <div class="max-w-5xl mx-auto space-y-6 text-left">
      <div class="flex items-center justify-between bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">News &amp; Stories Editor</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">
            {{ isEditing ? 'Edit Artikel' : 'Tulis Artikel Baru' }}
          </h1>
        </div>
        <Link
          :href="route('admin.posts.index')"
          class="px-4 py-2 bg-[#2B3023] text-[#FAF8F5] rounded-xl text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-[#3A4030]"
        >
          <ArrowLeft class="w-4 h-4" />
          <span>Kembali</span>
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-5">
          <!-- Language Tabs (EN Default + Auto/Manual Translations) -->
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E6DEC9] pb-3">
            <div class="flex flex-wrap gap-2">
              <button
                v-for="lang in languages"
                :key="lang.code"
                type="button"
                @click="activeLang = lang.code"
                class="px-3.5 py-1.5 rounded-xl text-xs font-medium border transition-colors"
                :class="activeLang === lang.code
                  ? 'bg-[#1C2826] text-[#C5A059] border-[#1C2826]'
                  : 'bg-[#FAF8F5] text-[#1C2826]/70 border-[#E6DEC9] hover:border-[#C5A059]'"
              >
                {{ lang.code.toUpperCase() }} — {{ lang.native_name }}
              </button>
            </div>
            <span v-if="activeLang !== 'en'" class="text-[11px] text-[#1C2826]/60 italic">
              Kosongkan jika ingin auto-translate otomatis dari EN saat disimpan.
            </span>
          </div>

          <div v-if="activeLang === 'en'">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Judul Artikel (EN Default)</label>
            <input v-model="form.title" type="text" required placeholder="Contoh: Morning Serenity in Ubud" class="w-full rounded-xl border-[#D9CEB2] text-base font-serif focus:border-[#C5A059] focus:ring-[#C5A059]" />
          </div>
          <div v-else>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Judul Artikel ({{ activeLang.toUpperCase() }})</label>
            <input v-model="form.translations[activeLang].title" type="text" placeholder="Kosongkan untuk auto-translate..." class="w-full rounded-xl border-[#D9CEB2] text-base font-serif focus:border-[#C5A059] focus:ring-[#C5A059]" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Kategori</label>
              <select v-model="form.category_id" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]">
                <option value="">-- Pilih Kategori --</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Status Publikasi</label>
              <select v-model="form.status" class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]">
                <option value="published">Published (Tayang)</option>
                <option value="draft">Draft (Konsep)</option>
              </select>
            </div>
          </div>

          <!-- Drag & Drop Gambar Utama (OG / SEO Share Image) -->
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Gambar Utama Artikel (Otomatis jadi OG Image saat Share Link)</label>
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
              <img v-if="previewUrl" :src="previewUrl" alt="Featured Preview" class="max-h-44 rounded-lg object-cover mb-3 border border-[#E6DEC9]" />
              <p class="text-xs text-[#2B3023]/70">
                Drag &amp; drop gambar di sini, atau <span class="text-[#C5A059] font-medium underline">pilih file</span> (JPG, PNG, WebP, AVIF • Maks 4MB)
              </p>
            </div>
            <p v-if="fileError || form.errors.featured_image" class="text-xs text-rose-600 mt-1.5">
              {{ fileError || form.errors.featured_image }}
            </p>
          </div>

          <!-- Video URL (YouTube / Google Drive) + Auto Preview -->
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Link Video YouTube / Google Drive (Opsional — Hemat Resource Server)</label>
            <input
              v-model="form.video_url"
              type="url"
              placeholder="https://www.youtube.com/watch?v=... atau https://drive.google.com/file/d/.../view"
              class="w-full rounded-xl border-[#D9CEB2] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
            />
            <div v-if="videoEmbedUrl" class="mt-3 rounded-xl overflow-hidden border border-[#E6DEC9] aspect-video bg-black">
              <iframe :src="videoEmbedUrl" class="w-full h-full" allowfullscreen allow="autoplay; encrypted-media"></iframe>
            </div>
          </div>

          <!-- Blogger-style Free WYSIWYG Rich Text Editor -->
          <div v-show="activeLang === 'en'">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Konten Artikel (EN Default)</label>
            <div class="border border-[#D9CEB2] rounded-xl overflow-hidden bg-white">
              <div class="flex flex-wrap items-center gap-1 p-2 bg-[#FAF8F5] border-b border-[#E6DEC9]">
                <button type="button" @click="execCmd('bold')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Bold"><Bold class="w-4 h-4" /></button>
                <button type="button" @click="execCmd('italic')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Italic"><Italic class="w-4 h-4" /></button>
                <button type="button" @click="execCmd('underline')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Underline"><Underline class="w-4 h-4" /></button>
                <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
                <button type="button" @click="execCmd('formatBlock', 'H2')" class="px-2.5 py-1 text-xs font-serif font-bold rounded-lg hover:bg-[#E6DEC9]/60">H2</button>
                <button type="button" @click="execCmd('formatBlock', 'H3')" class="px-2.5 py-1 text-xs font-serif font-bold rounded-lg hover:bg-[#E6DEC9]/60">H3</button>
                <button type="button" @click="execCmd('formatBlock', 'P')" class="px-2.5 py-1 text-xs rounded-lg hover:bg-[#E6DEC9]/60">P</button>
                <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
                <button type="button" @click="execCmd('insertUnorderedList')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Bullet List"><List class="w-4 h-4" /></button>
                <button type="button" @click="execCmd('insertOrderedList')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Numbered List"><ListOrdered class="w-4 h-4" /></button>
                <button type="button" @click="execCmd('formatBlock', 'BLOCKQUOTE')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Quote"><Quote class="w-4 h-4" /></button>
                <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
                <button type="button" @click="insertLink" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Insert Link"><Link2 class="w-4 h-4" /></button>
                <button type="button" @click="insertImageUrl" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Insert Image URL"><ImageIcon class="w-4 h-4" /></button>
              </div>
              <div
                ref="editorRef"
                contenteditable="true"
                @input="syncContent"
                class="min-h-[320px] p-5 text-sm leading-relaxed text-[#222222] focus:outline-none prose max-w-none"
              ></div>
            </div>
          </div>

          <!-- Translation Rich Text Editor for Non-EN Languages -->
          <div v-if="activeLang !== 'en' && form.translations[activeLang]">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">
              Konten Artikel ({{ activeLang.toUpperCase() }})
            </label>
            <RichTextEditor v-model="form.translations[activeLang].content" min-height="320px" />
          </div>
        </div>

        <!-- SEO Artikel -->
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Optimasi SEO Artikel</h2>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">SEO Meta Title</label>
            <input v-model="form.meta_title" type="text" placeholder="Judul untuk Google Search (opsional)" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">SEO Meta Description</label>
            <textarea v-model="form.meta_description" rows="2" placeholder="Ringkasan singkat 150-160 karakter untuk hasil pencarian Google" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
          </div>
        </div>

        <div class="flex justify-end">
          <button
            type="submit"
            :disabled="form.processing"
            class="px-8 py-3 bg-[#1C2826] text-[#FAF8F5] text-xs uppercase tracking-[0.2em] rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826] transition-all"
          >
            {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Perbarui Artikel' : 'Terbitkan Artikel') }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
