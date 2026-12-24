<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, UploadCloud } from 'lucide-vue-next';

const props = defineProps({
  uploadLimits: { type: Object, required: true },
  featuredPosition: { type: Number, default: null },
  room: {
    type: Object,
    default: null,
  },
});

const isEditing = !!props.room;
const previewUrl = ref(props.room?.image_url || '');
const isDragging = ref(false);
const fileError = ref('');
const maxMB = props.uploadLimits.file / 1024 ** 2;
const gallery = ref([...new Set(props.room?.gallery ?? [])]
  .filter((url) => url && url !== props.room?.image_url)
  .map((url) => ({ url })));
const amenities = ref((props.room?.amenities ?? []).join('\n'));
const releasePreview = (url) => {
  if (url?.startsWith('blob:')) URL.revokeObjectURL(url);
};
onBeforeUnmount(() => {
  releasePreview(previewUrl.value);
  gallery.value.forEach(({ url }) => releasePreview(url));
});

const form = useForm({
  name: props.room?.name || '',
  room_code: props.room?.room_code || '',
  category: props.room?.category || 'POOL VILLA',
  view_type: props.room?.view_type || '',
  badge: props.room?.badge || '',
  description: props.room?.description || '',
  price_per_night: props.room?.price_per_night || '',
  size_sqm: props.room?.size_sqm || '',
  capacity: props.room?.capacity || '2 Adults',
  max_adults: props.room?.max_adults ?? 2,
  max_children: props.room?.max_children ?? 0,
  bed_type: props.room?.bed_type || 'Double Bed',
  image_url: props.room?.image_url || '',
  image_file: null,
  total_units: props.room?.total_units || 1,
  sort_order: props.room?.sort_order ?? 0,
  is_available: props.room?.is_available ?? true,
});

const handleFile = (file) => {
  fileError.value = '';
  if (!file) return;
  const allowed = ['image/jpeg', 'image/png', 'image/webp'];
  if (!allowed.includes(file.type)) {
    fileError.value = 'Format gambar harus JPG, PNG, atau WebP.';
    return;
  }
  if (file.size > props.uploadLimits.file) {
    fileError.value = `Ukuran gambar maksimal ${maxMB} MB.`;
    return;
  }
  form.image_file = file;
  releasePreview(previewUrl.value);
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

const addPhotos = (event) => {
  const files = Array.from(event.target.files);
  event.target.value = '';
  fileError.value = '';
  if (gallery.value.length + files.length > 20 || files.some((file) =>
    !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > props.uploadLimits.file)) {
    fileError.value = `Maksimal 20 foto tambahan, JPG, PNG, atau WebP hingga ${maxMB} MB per foto.`;
    return;
  }
  gallery.value.push(...files.map((file) => ({ file, url: URL.createObjectURL(file) })));
};

const movePhoto = (index, direction) => {
  const [photo] = gallery.value.splice(index, 1);
  gallery.value.splice(index + direction, 0, photo);
};

const removePhoto = (index) => {
  releasePreview(gallery.value.splice(index, 1)[0].url);
};

const submit = () => {
  const files = [];
  const order = gallery.value.map(({ file, url }) => file ? `upload:${files.push(file) - 1}` : url);
  const pending = form.image_file ? [...files, form.image_file] : files;
  const bytes = pending.reduce((total, file) => total + file.size, 0);
  if (pending.length > props.uploadLimits.count || (props.uploadLimits.total && bytes + 65536 > props.uploadLimits.total)) {
    fileError.value = 'Unggahan melebihi batas server. Simpan foto dalam beberapa tahap.';
    return;
  }
  const items = amenities.value.split('\n').map((item) => item.trim()).filter(Boolean);
  form.transform((data) => ({
    ...data,
    ...(isEditing ? { _method: 'PUT' } : {}),
    gallery_order: order.length ? order : null,
    gallery_files: files,
    amenities: items.length ? items : null,
  })).post(isEditing ? route('admin.rooms.update', props.room.id) : route('admin.rooms.store'), {
    forceFormData: true,
  });
};
</script>

<template>
  <AdminLayout>
    <Head :title="isEditing ? 'Edit Kamar / Villa — Vije Admin' : 'Tambah Kamar / Villa — Vije Admin'" />

    <div class="max-w-4xl mx-auto space-y-6 text-left">
      <div class="flex flex-wrap items-center justify-between gap-4 border border-luxury-sand bg-luxury-forest p-6 text-luxury-offwhite">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Accommodations Inventory</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">
            {{ isEditing ? 'Edit Kamar / Villa' : 'Tambah Kamar / Villa Baru' }}
          </h1>
        </div>
        <Link
          :href="route('admin.rooms.index')"
          class="px-4 py-2 bg-[#2B3023] text-[#FAF8F5] rounded-xl text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-[#3A4030]"
        >
          <ArrowLeft class="w-4 h-4" />
          <span>Kembali</span>
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-5 border border-luxury-sand bg-white p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div class="md:col-span-2">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Kamar / Villa</label>
            <input v-model="form.name" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            <p v-if="form.errors.name" class="text-xs text-rose-600 mt-1">{{ form.errors.name }}</p>
          </div>
          <div>
            <label for="room_code" class="mb-1 block text-xs uppercase tracking-wider text-luxury-charcoal">Kode kamar internal</label>
            <input id="room_code" v-model="form.room_code" type="text" maxlength="50" placeholder="SGV / SJV / PVG / PVJ" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            <p v-if="room?.wp_post_id" class="mt-1 text-xs">Sumber WordPress #{{ room.wp_post_id }}</p>
            <p v-if="form.errors.room_code" class="mt-1 text-xs text-rose-700">{{ form.errors.room_code }}</p>
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">View</label>
            <input v-model="form.view_type" type="text" placeholder="Jungle View / Garden View" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kategori</label>
            <input v-model="form.category" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Badge</label>
            <input v-model="form.badge" type="text" placeholder="Signature / Jungle View" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Harga / Malam (IDR)</label>
            <input v-model="form.price_per_night" type="number" required min="0" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Luas (m²)</label>
            <input v-model="form.size_sqm" type="text" required placeholder="120" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kapasitas</label>
            <input v-model="form.capacity" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Tipe Kasur</label>
            <input v-model="form.bed_type" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Maks. Dewasa</label>
            <input v-model="form.max_adults" type="number" min="1" max="20" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Maks. Anak</label>
            <input v-model="form.max_children" type="number" min="0" max="20" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Total Unit</label>
            <input v-model="form.total_units" type="number" required min="1" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
          </div>
          <div>
            <label for="sort_order" class="mb-1 block text-xs uppercase tracking-wider text-luxury-charcoal">Urutan tampil</label>
            <input id="sort_order" v-model="form.sort_order" type="number" min="0" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            <p class="mt-1 text-xs">{{ featuredPosition ? `Tipe ini diprioritaskan di posisi ${featuredPosition}.` : 'Mengatur posisi setelah tiga tipe pilihan awal.' }}</p>
          </div>
          <div class="flex items-center gap-2 pt-6">
            <input id="is_available" v-model="form.is_available" type="checkbox" class="rounded border-[#D9CEB2] text-[#1C2826]" />
            <label for="is_available" class="text-sm text-luxury-charcoal">Tampilkan di situs. Ini bukan status ketersediaan harian.</label>
          </div>

          <!-- Drag & Drop Foto Kamar -->
          <div class="md:col-span-2">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1.5">Foto Kamar / Villa</label>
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
                aria-label="Pilih foto utama kamar"
                accept="image/jpeg,image/png,image/webp"
                @change="onFileChange"
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
              />
              <img v-if="previewUrl" :src="previewUrl" alt="Room Preview" class="max-h-48 rounded-lg object-cover mb-3 border border-[#E6DEC9]" />
              <UploadCloud v-else class="w-8 h-8 text-[#C5A059] mb-2" />
              <p class="text-xs text-[#2B3023]/70">
                Pilih atau seret foto JPG, PNG, atau WebP (maks. {{ maxMB }} MB). Foto disimpan sebagai WebP.
              </p>
            </div>
            <div class="mt-4 space-y-3">
              <label class="block text-sm">Foto tambahan (maks. 20). Foto utama selalu tampil pertama.
                <input type="file" multiple accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full" @change="addPhotos" />
              </label>
              <p v-if="fileError" role="alert" class="text-xs text-rose-600">{{ fileError }}</p>
              <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div v-for="(photo, index) in gallery" :key="photo.url">
                  <img :src="photo.url" :alt="`Foto tambahan ${index + 1}`" loading="lazy" class="aspect-[3/2] w-full object-cover" />
                  <div class="mt-2 flex justify-between text-xs">
                    <button type="button" :disabled="index === 0" class="disabled:opacity-30" :aria-label="`Majukan foto ${index + 1}`" @click="movePhoto(index, -1)">←</button>
                    <button type="button" class="text-rose-700" @click="removePhoto(index)">Hapus</button>
                    <button type="button" :disabled="index === gallery.length - 1" class="disabled:opacity-30" :aria-label="`Mundurkan foto ${index + 1}`" @click="movePhoto(index, 1)">→</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <label class="md:col-span-2 text-sm">Fasilitas (satu per baris, maksimal 40)
            <textarea v-model="amenities" rows="5" class="mt-1 block w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
          </label>
          <div class="md:col-span-2">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Deskripsi Editorial</label>
            <textarea v-model="form.description" rows="4" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
          </div>
        </div>

        <ul v-if="form.hasErrors" role="alert" class="text-sm text-rose-700">
          <li v-for="(message, field) in form.errors" :key="field">{{ message }}</li>
        </ul>
        <div class="flex justify-end gap-3 pt-2">
          <Link :href="route('admin.rooms.index')" class="px-5 py-2.5 text-xs uppercase tracking-wider border border-[#D9CEB2] rounded-xl">Batal</Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="px-7 py-2.5 text-xs uppercase tracking-wider bg-[#1C2826] text-[#FAF8F5] rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826] transition-colors"
          >
            {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Perbarui Kamar' : 'Simpan Kamar') }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

