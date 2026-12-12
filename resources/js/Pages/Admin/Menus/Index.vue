<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps({
  mainMenus: Array,
});

const form = useForm({
  parent_id: props.mainMenus?.[0]?.id || '',
  title: '',
  url: '',
});

const submitSubMenu = () => {
  form.post(route('admin.menus.sub.store'), {
    preserveScroll: true,
    onSuccess: () => form.reset('title', 'url'),
  });
};

const toggleSubMenu = (sub) => {
  router.patch(route('admin.menus.sub.update', sub.id), {
    title: sub.title,
    url: sub.url,
    is_active: !sub.is_active,
  }, { preserveScroll: true });
};

const deleteSubMenu = (id) => {
  if (confirm('Hapus sub-menu ini?')) {
    router.delete(route('admin.menus.sub.destroy', id), { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Menu & Navigasi Management" />

  <AdminLayout>
    <div class="space-y-6">
      <div>
        <h1 class="font-serif text-2xl text-[#1C2826]">Menu & Navigasi Management</h1>
        <p class="text-sm text-[#1C2826]/70 mt-1">
          6 Main Menu utama bersifat tetap sesuai flowchart. Anda dapat menambah, mengaktifkan, atau menghapus Sub-Menu di bawahnya.
        </p>
      </div>

      <!-- Add Sub-Menu Form -->
      <form @submit.prevent="submitSubMenu" class="bg-white border border-[#E6DEC9] rounded-2xl p-6 shadow-sm">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-[#1C2826] mb-4">Tambah Sub-Menu Baru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Main Menu Induk</label>
            <select
              v-model="form.parent_id"
              class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
              required
            >
              <option v-for="m in mainMenus" :key="m.id" :value="m.id">{{ m.title }}</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Judul Sub-Menu</label>
            <input
              v-model="form.title"
              type="text"
              placeholder="Contoh: Honeymoon Package"
              class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
              required
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">URL / Path Tujuan</label>
            <input
              v-model="form.url"
              type="text"
              placeholder="/offers/honeymoon"
              class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
              required
            />
          </div>
          <div>
            <button
              type="submit"
              :disabled="form.processing"
              class="w-full py-2.5 px-4 bg-[#1C2826] hover:bg-[#2B3023] text-white text-xs uppercase tracking-wider font-semibold rounded-xl transition-all"
            >
              + Tambah Sub-Menu
            </button>
          </div>
        </div>
      </form>

      <!-- Fixed 6 Main Menus & Dynamic Sub-Menus -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div
          v-for="menu in mainMenus"
          :key="menu.id"
          class="bg-white border border-[#E6DEC9] rounded-2xl shadow-sm overflow-hidden"
        >
          <div class="px-5 py-4 bg-[#FAF8F5] border-b border-[#E6DEC9] flex items-center justify-between">
            <div>
              <span class="text-[10px] uppercase tracking-widest text-[#C5A059] font-mono">Main Menu (Tetap)</span>
              <h3 class="font-serif text-lg text-[#1C2826]">{{ menu.title }}</h3>
            </div>
            <span class="text-xs text-[#1C2826]/60">{{ menu.children?.length || 0 }} Sub-Menu</span>
          </div>

          <div class="divide-y divide-[#E6DEC9]/60">
            <div
              v-for="sub in menu.children"
              :key="sub.id"
              class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-[#FAF8F5]/50"
            >
              <div class="min-w-0">
                <p class="text-sm font-medium text-[#1C2826] truncate">
                  {{ sub.title }}
                  <span v-if="sub.is_layout_locked" class="ml-1 text-[10px] text-amber-700" title="Tata Letak Dikunci">🔒</span>
                </p>
                <p class="text-xs font-mono text-[#1C2826]/50 truncate">{{ sub.url }}</p>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <Link
                  :href="route('admin.menus.sub.edit', sub.id)"
                  class="px-2.5 py-1 rounded-lg text-[11px] font-medium bg-[#FAF8F5] border border-[#E6DEC9] text-[#1C2826] hover:border-[#C5A059]"
                >
                  Edit Halaman
                </Link>
                <button
                  @click="toggleSubMenu(sub)"
                  class="px-2.5 py-1 rounded-full text-[11px] font-medium border"
                  :class="sub.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-500 border-gray-200'"
                >
                  {{ sub.is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
                <button
                  @click="deleteSubMenu(sub.id)"
                  class="text-xs text-red-600 hover:underline"
                >
                  Hapus
                </button>
              </div>
            </div>
            <div v-if="!menu.children?.length" class="px-5 py-4 text-xs text-[#1C2826]/50 text-center">
              Belum ada sub-menu.
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
