<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { BedDouble, Plus, Edit, Trash2, CheckCircle, XCircle, Sparkles } from 'lucide-vue-next';

const props = defineProps({
  rooms: Array
});

const isModalOpen = ref(false);
const editingRoom = ref(null);

const form = useForm({
  name: '',
  category: 'SUITE',
  badge: 'Signature Residence',
  description: '',
  price_per_night: 3500000,
  size_sqm: '180 m²',
  capacity: '2 Guests',
  bed_type: 'King Bed',
  image_url: '',
  total_units: 3,
  is_available: true,
});

const openCreateModal = () => {
  editingRoom.value = null;
  form.reset();
  isModalOpen.value = true;
};

const openEditModal = (room) => {
  editingRoom.value = room;
  form.name = room.name;
  form.category = room.category;
  form.badge = room.badge;
  form.description = room.description;
  form.price_per_night = room.price_per_night;
  form.size_sqm = room.size_sqm;
  form.capacity = room.capacity;
  form.bed_type = room.bed_type;
  form.image_url = room.image_url;
  form.total_units = room.total_units;
  form.is_available = room.is_available;
  isModalOpen.value = true;
};

const submitForm = () => {
  if (editingRoom.value) {
    form.patch(route('admin.rooms.update', editingRoom.value.id), {
      onSuccess: () => isModalOpen.value = false
    });
  } else {
    form.post(route('admin.rooms.store'), {
      onSuccess: () => isModalOpen.value = false
    });
  }
};

const deleteRoom = (room) => {
  if (confirm(`Apakah Anda yakin ingin menghapus kamar ${room.name}?`)) {
    form.delete(route('admin.rooms.destroy', room.id));
  }
};
</script>

<template>
  <AdminLayout>
    <Head title="Manajemen Kamar & Villa - Vije Boutique Resort" />

    <div class="space-y-6 text-left">
      <!-- Header Banner -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div class="space-y-1">
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Accommodations Inventory</span>
          <h2 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">Manajemen Kamar & Villa</h2>
          <p class="text-xs text-[#FAF8F5]/70 font-light">Kelola tipe kamar, deskripsi editorial, harga per malam, dan ketersediaan unit.</p>
        </div>

        <Link
          :href="route('admin.rooms.create')"
          class="px-4 py-3 bg-[#C5A059] hover:bg-[#b08d4b] text-[#1C2826] text-xs font-medium uppercase tracking-wider rounded-xl transition-all shadow flex items-center gap-2 cursor-pointer shrink-0"
        >
          <Plus class="w-4 h-4" />
          <span>Tambah Kamar Baru</span>
        </Link>
      </div>

      <!-- Rooms Grid Showcase -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="r in rooms" 
          :key="r.id"
          class="bg-[#FDFBF7] border border-[#E6DEC9] rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between hover:border-[#C5A059] transition-all"
        >
          <div>
            <div class="relative h-48 bg-[#1C2826]/10 overflow-hidden">
              <img :src="r.image_url || 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80'" :alt="r.name" class="w-full h-full object-cover" />
              <div class="absolute top-3 left-3 bg-[#1C2826]/80 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-mono text-[#C5A059] uppercase tracking-wider border border-[#C5A059]/30">
                {{ r.category }}
              </div>
            </div>

            <div class="p-6 space-y-3">
              <div>
                <span class="text-[10px] font-mono text-[#C5A059] uppercase tracking-widest block">{{ r.badge }}</span>
                <h3 class="font-serif text-xl text-[#1C2826] font-medium leading-snug">{{ r.name }}</h3>
              </div>

              <p class="text-xs text-[#1C2826]/70 line-clamp-2 font-light leading-relaxed">{{ r.description }}</p>

              <div class="pt-3 border-t border-[#E6DEC9] grid grid-cols-2 gap-2 text-xs font-mono text-[#1C2826]/80">
                <div>Luas: {{ r.size_sqm }}</div>
                <div>Kapasitas: {{ r.capacity }}</div>
                <div>Kasur: {{ r.bed_type }}</div>
                <div>Unit: {{ r.total_units }} Unit</div>
              </div>
            </div>
          </div>

          <div class="p-6 pt-0 border-t border-[#E6DEC9] mt-4 flex items-center justify-between">
            <div>
              <span class="text-[10px] font-mono text-[#1C2826]/60 block uppercase">Harga / Malam</span>
              <span class="font-serif text-lg font-semibold text-[#1C2826]">Rp {{ Number(r.price_per_night).toLocaleString('id-ID') }}</span>
            </div>

            <div class="flex items-center gap-2">
              <Link :href="route('admin.rooms.edit', r.id)" class="p-2 text-[#1C2826] hover:bg-[#F4EFE6] rounded-lg transition-colors cursor-pointer" title="Edit">
                <Edit class="w-4 h-4 text-[#C5A059]" />
              </Link>
              <button @click="deleteRoom(r)" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus">
                <Trash2 class="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Create / Edit Room Modal -->
      <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 overflow-y-auto">
        <div class="bg-[#FAF8F5] rounded-2xl max-w-2xl w-full p-6 border border-[#E6DEC9] space-y-5 my-8">
          <div class="flex items-center justify-between border-b border-[#E6DEC9] pb-3">
            <h3 class="font-serif text-xl text-[#1C2826]">
              {{ editingRoom ? 'Edit Kamar / Villa' : 'Tambah Kamar / Villa Baru' }}
            </h3>
            <button type="button" @click="isModalOpen = false" class="text-xs uppercase tracking-wider text-[#2B3023]/60 hover:text-[#1C2826]">Tutup</button>
          </div>

          <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Kamar / Villa</label>
              <input v-model="form.name" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kategori</label>
              <input v-model="form.category" type="text" placeholder="Pool Villa / Suite" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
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
              <input v-model="form.size_sqm" type="number" min="1" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Kapasitas (Tamu)</label>
              <input v-model="form.capacity" type="text" placeholder="2 Guests" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Tipe Kasur</label>
              <input v-model="form.bed_type" type="text" placeholder="King Bed" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Total Unit</label>
              <input v-model="form.total_units" type="number" min="1" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Image URL</label>
              <input v-model="form.image_url" type="text" placeholder="https://..." class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Deskripsi Editorial</label>
              <textarea v-model="form.description" rows="3" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2 pt-2">
              <button type="button" @click="isModalOpen = false" class="px-4 py-2 text-xs uppercase tracking-wider border border-[#D9CEB2] rounded-xl">Batal</button>
              <button type="submit" :disabled="form.processing" class="px-6 py-2.5 text-xs uppercase tracking-wider bg-[#1C2826] text-[#FAF8F5] rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826] transition-colors">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Kamar' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
