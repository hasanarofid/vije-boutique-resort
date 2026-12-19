<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';
import { useOptimizedImages } from '@/composables/useOptimizedImages';

const props = defineProps({ rooms: { type: Array, default: () => [] } });
const form = useForm({});
const page = usePage();
const { imageSource } = useOptimizedImages();
const groups = computed(() => [
  { title: 'Tampil di situs', rooms: props.rooms.filter((room) => room.is_available).sort((a, b) => (a.featured_position ?? 4) - (b.featured_position ?? 4) || a.sort_order - b.sort_order) },
  { title: 'Tidak aktif', rooms: props.rooms.filter((room) => !room.is_available) },
]);

function deleteRoom(room) {
  if (confirm(`Hapus ${room.name}? Tindakan ini tidak dapat dibatalkan.`)) {
    form.delete(route('admin.rooms.destroy', room.id), { preserveScroll: true });
  }
}
</script>

<template>
  <AdminLayout>
    <Head title="Manajemen Kamar & Villa — Vije Admin" />

    <div class="space-y-8">
      <header class="flex flex-wrap items-center justify-between gap-4 border border-luxury-sand bg-luxury-forest p-6 text-luxury-offwhite">
        <div>
          <h1 class="font-serif text-3xl">Manajemen Kamar & Villa</h1>
          <p class="mt-1 text-sm text-luxury-offwhite/80">Kelola tipe kamar, foto, dan publikasi. Tarif dan ketersediaan aktual diperiksa di Alaric.</p>
        </div>
        <Link :href="route('admin.rooms.create')" class="inline-flex min-h-11 items-center gap-2 bg-luxury-gold px-4 text-xs font-semibold uppercase tracking-wider text-luxury-charcoal hover:bg-luxury-sand">
          <Plus class="h-4 w-4" aria-hidden="true" /> Tambah tipe kamar
        </Link>
      </header>

      <p v-if="page.props.flash?.error" role="alert" class="border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ page.props.flash.error }}</p>
      <p v-if="page.props.flash?.success" role="status" class="border border-luxury-sand bg-luxury-offwhite p-4 text-sm text-luxury-forest">{{ page.props.flash.success }}</p>

      <section v-for="group in groups" :key="group.title" class="space-y-4">
        <h2 class="font-serif text-2xl text-luxury-forest">{{ group.title }} ({{ group.rooms.length }})</h2>
        <p v-if="!group.rooms.length" class="text-sm text-luxury-charcoal/70">Tidak ada tipe kamar dalam kelompok ini.</p>
        <div v-else class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
          <article v-for="room in group.rooms" :key="room.id" class="flex flex-col border border-luxury-sand bg-white text-luxury-charcoal">
            <img v-if="room.image_url && (room.wp_post_id || room.is_available)" :src="imageSource(room.image_url, 640)" alt="" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover" />
            <div v-else class="grid aspect-[3/2] place-items-center bg-luxury-offwhite text-sm">Tidak ada foto publik</div>
            <div class="flex flex-1 flex-col gap-3 p-5">
              <p class="text-xs font-semibold uppercase tracking-wider text-luxury-forest">{{ room.category }}<template v-if="room.is_available && room.featured_position"> · Pilihan awal {{ room.featured_position }}</template></p>
              <h3 class="font-serif text-2xl">{{ room.name }}</h3>
              <p v-if="room.description" class="line-clamp-2 text-sm leading-relaxed">{{ room.description }}</p>
              <p class="text-xs">{{ room.size_sqm }} · {{ room.capacity }} · {{ room.total_units }} unit</p>
              <p class="text-xs">Kode {{ room.room_code || '—' }} · Alaric {{ room.alaric_room_id || '—' }}<template v-if="room.wp_post_id"> · WP #{{ room.wp_post_id }}</template></p>
              <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-luxury-sand pt-2">
                <a v-if="room.is_available" :href="`/en${room.path}`" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-xs font-semibold underline underline-offset-4">Lihat halaman</a>
                <div class="ml-auto flex gap-2">
                  <Link :href="route('admin.rooms.edit', room.id)" :aria-label="`Edit ${room.name}`" class="grid h-11 w-11 place-items-center border border-luxury-sand hover:bg-luxury-offwhite">
                    <Edit class="h-4 w-4" aria-hidden="true" />
                  </Link>
                  <button type="button" :disabled="form.processing" :aria-label="`Hapus ${room.name}`" class="grid h-11 w-11 place-items-center border border-luxury-sand text-rose-700 hover:bg-rose-50 disabled:opacity-50" @click="deleteRoom(room)">
                    <Trash2 class="h-4 w-4" aria-hidden="true" />
                  </button>
                </div>
              </div>
            </div>
          </article>
        </div>
      </section>
    </div>
  </AdminLayout>
</template>