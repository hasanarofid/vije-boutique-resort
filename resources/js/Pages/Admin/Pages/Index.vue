<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Search, ExternalLink, Plus, Edit } from 'lucide-vue-next';

const props = defineProps({
  pages: {
    type: Array,
    default: () => [],
  },
});

const searchQuery = ref('');

const filteredPages = computed(() => {
  if (!searchQuery.value) return props.pages;
  const q = searchQuery.value.toLowerCase();
  return props.pages.filter(
    (p) => p.title?.toLowerCase().includes(q) || p.slug?.toLowerCase().includes(q)
  );
});
</script>

<template>
  <AdminLayout>
    <Head title="Website & Hero CMS — Vije Admin" />

    <div class="space-y-6 text-left">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#1C2826] text-[#FAF8F5] p-6 sm:p-8 rounded-3xl border border-[#2B3023] shadow-lg">
        <div class="space-y-1">
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Quiet Luxury CMS</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">Website &amp; Hero CMS</h1>
          <p class="text-xs text-[#FAF8F5]/70 font-light">
            Kelola halaman dinamis, Hero section (gambar/video), testimoni, dan struktur 43 halaman Vije Boutique Resort.
          </p>
        </div>

        <Link
          :href="route('admin.pages.create')"
          class="px-5 py-2.5 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] text-xs font-semibold uppercase tracking-wider rounded-xl transition-all flex items-center gap-2 shrink-0"
        >
          <Plus class="w-4 h-4" />
          <span>Tambah Halaman</span>
        </Link>
      </div>

      <div class="bg-white rounded-2xl border border-[#E6DEC9] overflow-hidden shadow-sm">
        <div class="p-4 border-b border-[#E6DEC9] bg-[#FAF8F5]/50">
          <div class="relative w-full max-w-sm">
            <Search class="w-4 h-4 text-[#2B3023]/40 absolute left-3.5 top-3" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari halaman atau slug..."
              class="w-full pl-10 pr-4 py-2 rounded-xl border-[#D9CEB2] text-xs bg-white focus:border-[#C5A059] focus:ring-[#C5A059]"
            />
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E6DEC9] bg-[#FAF8F5] text-[10px] font-mono uppercase tracking-wider text-[#2B3023]/60">
                <th class="py-3.5 px-5">Judul Halaman</th>
                <th class="py-3.5 px-5">Slug</th>
                <th class="py-3.5 px-5">Sections</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Preview</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC9]/60 text-sm">
              <tr v-if="filteredPages.length === 0">
                <td colspan="5" class="py-10 text-center text-xs text-[#2B3023]/60">
                  Belum ada halaman terdaftar.
                </td>
              </tr>
              <tr v-for="page in filteredPages" :key="page.id" class="hover:bg-[#FAF8F5]/70 transition-colors">
                <td class="py-4 px-5 font-medium text-[#1C2826]">{{ page.title }}</td>
                <td class="py-4 px-5 text-xs font-mono text-[#2B3023]/70">/{{ page.slug }}</td>
                <td class="py-4 px-5 text-xs text-[#2B3023]/70">{{ page.sections_count || 0 }} bagian</td>
                <td class="py-4 px-5">
                  <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                    Aktif
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <div class="inline-flex items-center gap-3">
                    <Link :href="route('admin.pages.edit', page.id)" class="inline-flex items-center gap-1 text-xs text-[#1C2826] hover:text-[#C5A059]">
                      <Edit class="w-3.5 h-3.5 text-[#C5A059]" />
                      <span>Edit</span>
                    </Link>
                    <a :href="page.slug === 'home' ? '/' : `/${page.slug}`" target="_blank" class="inline-flex items-center gap-1 text-xs text-[#C5A059] hover:underline">
                      <span>Lihat</span>
                      <ExternalLink class="w-3.5 h-3.5" />
                    </a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
