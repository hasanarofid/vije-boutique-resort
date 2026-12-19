<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, UploadCloud } from 'lucide-vue-next';

const props = defineProps({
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
  if (file.size > 4 * 1024 * 1024) {
    fileError.value = 'Ukuran gambar maksimal 4MB.';
    return;
  }
  form.image_file = file;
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

const submit = () => {
  if (isEditing) {
    form.transform((data) => ({ ...data, _method: 'PUT' })).post(route('admin.rooms.update', props.room.id), {
      forceFormData: true,
    });
  } else {
    form.post(route('admin.rooms.store'), {
      forceFormData: true,
    });
  }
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
                Pilih atau seret foto JPG, PNG, atau WebP (maks. 4 MB). Foto disimpan sebagai WebP.
              </p>
            </div>
            <p v-if="fileError || form.errors.image_file" class="text-xs text-rose-600 mt-1.5">
              {{ fileError || form.errors.image_file }}
            </p>
            <div v-if="room?.gallery?.length" class="mt-4">
              <p class="mb-2 text-xs uppercase tracking-wider text-luxury-charcoal">Galeri tersimpan</p>
              <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <img v-for="(image, index) in room.gallery" :key="image" :src="image" :alt="`${room.name} — ${index + 1}`" loading="lazy" class="aspect-[3/2] w-full object-cover" />
              </div>
            </div>
          </div>

          <div class="md:col-span-2">
            <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Deskripsi Editorial</label>
            <textarea v-model="form.description" rows="4" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
          </div>
        </div>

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

