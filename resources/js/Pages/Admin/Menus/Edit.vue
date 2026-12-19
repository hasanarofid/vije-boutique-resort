<script setup>
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { getVideoEmbedUrl } from '@/utils/videoEmbed';
import RichTextEditor from '@/Components/Admin/RichTextEditor.vue';
import {
  ArrowLeft,
  Lock,
  Unlock,
  Eye,
  EyeOff,
  Type,
  Image as ImageIcon,
  Video,
  ArrowUp,
  ArrowDown,
  Trash2,
  Save,
} from 'lucide-vue-next';

const props = defineProps({
  menu: Object,
});

const showPreview = ref(false);

const form = useForm({
  title: props.menu.title || '',
  subtitle: props.menu.subtitle || '',
  url: props.menu.url || '',
  is_active: props.menu.is_active ?? true,
  is_layout_locked: props.menu.is_layout_locked ?? false,
  blocks: Array.isArray(props.menu.blocks) ? JSON.parse(JSON.stringify(props.menu.blocks)) : [],
});

const uploadingBlockIdx = ref(null);
const imageErrors = ref({});

const uploadImageForBlock = async (idx, event) => {
  const file = event.target?.files?.[0];
  if (!file) return;

  uploadingBlockIdx.value = idx;
  delete imageErrors.value[form.blocks[idx].id];
  const block = form.blocks[idx];
  const fd = new FormData();
  fd.append('image', file);

  try {
    const res = await window.axios.post(route('admin.menus.upload-image'), fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    if (res.data?.url) {
      block.url = res.data.url;
    }
  } catch (error) {
    imageErrors.value[block.id] = error.response?.data?.errors?.image?.[0] || 'Gambar gagal diunggah. Coba lagi.';
  } finally {
    uploadingBlockIdx.value = null;
    event.target.value = '';
  }
};

const addBlock = (type) => {
  if (form.is_layout_locked) return;
  const id = 'blk_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
  if (type === 'text') {
    form.blocks.push({ id, type: 'text', heading: 'New Section Heading', body: '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>' });
  } else if (type === 'image') {
    form.blocks.push({ id, type: 'image', url: '', caption: '' });
  } else if (type === 'video') {
    form.blocks.push({ id, type: 'video', url: '', caption: '' });
  }
};

const moveBlock = (index, direction) => {
  if (form.is_layout_locked) return;
  const target = index + direction;
  if (target < 0 || target >= form.blocks.length) return;
  const items = [...form.blocks];
  const [moved] = items.splice(index, 1);
  items.splice(target, 0, moved);
  form.blocks = items;
};

const removeBlock = (index) => {
  if (form.is_layout_locked) return;
  form.blocks.splice(index, 1);
};

const toggleLock = () => {
  form.is_layout_locked = !form.is_layout_locked;
};

const savePage = () => {
  form.patch(route('admin.menus.sub.update', props.menu.id), {
    preserveScroll: true,
  });
};
</script>

<template>
  <Head :title="`Edit Halaman: ${menu.title}`" />

  <AdminLayout>
    <div class="space-y-6">
      <!-- Top Bar -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <Link
            :href="route('admin.menus.index')"
            class="p-2 rounded-xl bg-white border border-[#E6DEC9] text-[#1C2826] hover:bg-[#F4EFE6] transition-colors"
          >
            <ArrowLeft class="w-4 h-4" />
          </Link>
          <div>
            <span class="text-[10px] uppercase tracking-widest text-[#C5A059] font-mono">
              {{ menu.parent?.title || 'Main Menu' }} / Page Builder
            </span>
            <h1 class="font-serif text-2xl text-[#1C2826]">{{ form.title || menu.title }}</h1>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <button
            type="button"
            @click="toggleLock"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium border transition-colors"
            :class="form.is_layout_locked
              ? 'bg-amber-50 border-amber-300 text-amber-800'
              : 'bg-white border-[#E6DEC9] text-[#1C2826] hover:bg-[#F4EFE6]'"
          >
            <Lock v-if="form.is_layout_locked" class="w-3.5 h-3.5" />
            <Unlock v-else class="w-3.5 h-3.5" />
            <span>{{ form.is_layout_locked ? 'Tata Letak Dikunci' : 'Kunci Tata Letak' }}</span>
          </button>

          <button
            type="button"
            @click="showPreview = !showPreview"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium bg-white border border-[#E6DEC9] text-[#1C2826] hover:bg-[#F4EFE6] transition-colors"
          >
            <EyeOff v-if="showPreview" class="w-3.5 h-3.5" />
            <Eye v-else class="w-3.5 h-3.5" />
            <span>{{ showPreview ? 'Mode Editor' : 'Preview Halaman' }}</span>
          </button>

          <button
            type="button"
            @click="savePage"
            :disabled="form.processing"
            class="inline-flex items-center gap-2 px-5 py-2 rounded-xl text-xs uppercase tracking-wider font-semibold bg-[#1C2826] hover:bg-[#2B3023] text-white transition-colors"
          >
            <Save class="w-3.5 h-3.5 text-[#C5A059]" />
            <span>Simpan Perubahan</span>
          </button>
        </div>
      </div>

      <!-- Lock Notice -->
      <div
        v-if="form.is_layout_locked"
        class="px-4 py-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center gap-2"
      >
        <Lock class="w-4 h-4 shrink-0" />
        <span>Tata letak halaman ini sedang <strong>dikunci</strong>. Anda tidak dapat menambah, memindahkan, atau menghapus blok sampai kunci dibuka.</span>
      </div>

      <!-- LIVE PREVIEW MODE -->
      <div v-if="showPreview" class="bg-[#FAF8F5] border border-[#E6DEC9] rounded-2xl p-8 md:p-14 space-y-10 shadow-sm">
        <div class="max-w-3xl mx-auto text-center space-y-4">
          <p class="text-xs tracking-[0.25em] uppercase text-[#C5A059]">{{ menu.parent?.title }}</p>
          <h2 class="font-serif text-3xl md:text-5xl font-light text-[#1C2826]">{{ form.title }}</h2>
          <p v-if="form.subtitle" class="text-sm md:text-base text-[#1C2826]/70 font-light">{{ form.subtitle }}</p>
          <div class="w-16 h-[1px] bg-[#C5A059] mx-auto"></div>
        </div>

        <div class="max-w-4xl mx-auto space-y-8">
          <template v-for="blk in form.blocks" :key="blk.id">
            <div v-if="blk.type === 'text'" class="bg-white border border-[#E6DEC9] p-8 space-y-3">
              <h3 v-if="blk.heading" class="font-serif text-2xl text-[#1C2826]">{{ blk.heading }}</h3>
              <div class="prose max-w-none text-sm text-[#1C2826]/80 leading-relaxed" v-html="blk.body"></div>
            </div>

            <figure v-else-if="blk.type === 'image'" class="space-y-2">
              <img v-if="blk.url" :src="blk.url" :alt="blk.caption || form.title" class="w-full max-h-[460px] object-cover border border-[#E6DEC9]" />
              <figcaption v-if="blk.caption" class="text-xs text-center text-[#1C2826]/60 italic">{{ blk.caption }}</figcaption>
            </figure>

            <div v-else-if="blk.type === 'video'" class="space-y-2">
              <div v-if="getVideoEmbedUrl(blk.url)" class="aspect-video w-full overflow-hidden border border-[#E6DEC9] bg-black">
                <iframe :src="getVideoEmbedUrl(blk.url)" class="w-full h-full" allowfullscreen></iframe>
              </div>
              <video v-else-if="blk.url" :src="blk.url" controls class="w-full max-h-[460px] border border-[#E6DEC9]"></video>
              <p v-if="blk.caption" class="text-xs text-center text-[#1C2826]/60 italic">{{ blk.caption }}</p>
            </div>
          </template>
        </div>
      </div>

      <!-- WORDPRESS-LIKE BLOCK EDITOR MODE -->
      <div v-else class="space-y-6">
        <!-- Page Metadata -->
        <div class="bg-white border border-[#E6DEC9] rounded-2xl p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Judul Halaman</label>
            <input v-model="form.title" type="text" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">URL / Path</label>
            <input v-model="form.url" type="text" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm font-mono" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Subjudul Singkat</label>
            <input v-model="form.subtitle" type="text" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm" />
          </div>
        </div>

        <!-- Add Block Toolbar -->
        <div class="bg-white border border-[#E6DEC9] rounded-2xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
          <span class="text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Tambah Blok Konten:</span>
          <div class="flex flex-wrap gap-2">
            <button
              type="button"
              :disabled="form.is_layout_locked"
              @click="addBlock('text')"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-[#FAF8F5] border border-[#E6DEC9] hover:border-[#C5A059] disabled:opacity-40"
            >
              <Type class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>+ Blok Teks</span>
            </button>
            <button
              type="button"
              :disabled="form.is_layout_locked"
              @click="addBlock('image')"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-[#FAF8F5] border border-[#E6DEC9] hover:border-[#C5A059] disabled:opacity-40"
            >
              <ImageIcon class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>+ Blok Gambar</span>
            </button>
            <button
              type="button"
              :disabled="form.is_layout_locked"
              @click="addBlock('video')"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-[#FAF8F5] border border-[#E6DEC9] hover:border-[#C5A059] disabled:opacity-40"
            >
              <Video class="w-3.5 h-3.5 text-[#C5A059]" />
              <span>+ Blok Video Link</span>
            </button>
          </div>
        </div>

        <!-- Blocks List -->
        <div class="space-y-4">
          <div
            v-for="(blk, idx) in form.blocks"
            :key="blk.id"
            class="bg-white border border-[#E6DEC9] rounded-2xl p-5 shadow-sm space-y-3"
          >
            <div class="flex items-center justify-between border-b border-[#E6DEC9]/60 pb-2.5">
              <span class="text-[11px] uppercase tracking-widest font-mono font-semibold text-[#C5A059]">
                Blok #{{ idx + 1 }} — {{ blk.type }}
              </span>
              <div class="flex items-center gap-1.5">
                <button
                  type="button"
                  :disabled="form.is_layout_locked || idx === 0"
                  @click="moveBlock(idx, -1)"
                  class="p-1.5 rounded-lg border border-[#E6DEC9] hover:bg-[#FAF8F5] disabled:opacity-30"
                  title="Naikkan"
                >
                  <ArrowUp class="w-3.5 h-3.5" />
                </button>
                <button
                  type="button"
                  :disabled="form.is_layout_locked || idx === form.blocks.length - 1"
                  @click="moveBlock(idx, 1)"
                  class="p-1.5 rounded-lg border border-[#E6DEC9] hover:bg-[#FAF8F5] disabled:opacity-30"
                  title="Turunkan"
                >
                  <ArrowDown class="w-3.5 h-3.5" />
                </button>
                <button
                  type="button"
                  :disabled="form.is_layout_locked"
                  @click="removeBlock(idx)"
                  class="p-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 disabled:opacity-30"
                  title="Hapus Blok"
                >
                  <Trash2 class="w-3.5 h-3.5" />
                </button>
              </div>
            </div>

            <!-- Text Block Inputs -->
            <div v-if="blk.type === 'text'" class="space-y-3">
              <input v-model="blk.heading" type="text" placeholder="Judul Seksi" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm font-medium" />
              <RichTextEditor v-model="blk.body" min-height="180px" />
            </div>

            <!-- Image Block Inputs (File Upload Only) -->
            <div v-else-if="blk.type === 'image'" class="space-y-3">
              <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                <img
                  v-if="blk.url"
                  :src="blk.url"
                  :alt="blk.caption || 'Preview'"
                  class="w-36 h-24 object-cover rounded-xl border border-[#E6DEC9] shrink-0"
                />
                <label class="flex-1 w-full cursor-pointer border-2 border-dashed border-[#D9CEB2] hover:border-[#C5A059] rounded-xl p-4 text-center bg-[#FAF8F5] transition-colors">
                  <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                    @change="uploadImageForBlock(idx, $event)"
                  />
                  <span class="text-xs font-medium text-[#1C2826]">
                    {{ uploadingBlockIdx === idx ? 'Mengoptimalkan gambar...' : 'Pilih JPG, PNG, atau WebP (maks. 5 MB). Gambar disimpan sebagai WebP.' }}
                  </span>
                </label>
              </div>
              <p v-if="imageErrors[blk.id]" role="alert" class="text-sm text-rose-700">{{ imageErrors[blk.id] }}</p>
              <input v-model="blk.caption" type="text" placeholder="Keterangan Gambar (Opsional)" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm" />
            </div>

            <!-- Video Block Inputs -->
            <div v-else-if="blk.type === 'video'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
              <input v-model="blk.url" type="text" placeholder="Link YouTube / Google Drive / MP4" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm font-mono" />
              <input v-model="blk.caption" type="text" placeholder="Keterangan Video (Opsional)" class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm" />
            </div>
          </div>

          <div v-if="!form.blocks.length" class="bg-white border border-dashed border-[#E6DEC9] rounded-2xl p-8 text-center text-sm text-[#1C2826]/50">
            Belum ada blok konten. Klik tombol di atas untuk menambahkan Teks, Gambar, atau Video Link.
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
