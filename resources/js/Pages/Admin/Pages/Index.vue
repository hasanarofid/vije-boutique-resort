<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Search, ExternalLink, Plus, Edit, Layers, Image, MessageSquareQuote, Sparkles, MapPin, FileText } from 'lucide-vue-next';

const props = defineProps({
  homePage: {
    type: Object,
    default: null,
  },
  homeSections: {
    type: Array,
    default: () => [],
  },
  pages: {
    type: Array,
    default: () => [],
  },
});

const searchQuery = ref('');

const filteredSections = computed(() => {
  if (!searchQuery.value) return props.homeSections;
  const q = searchQuery.value.toLowerCase();
  return props.homeSections.filter(
    (s) => s.title?.toLowerCase().includes(q) || s.key?.toLowerCase().includes(q)
  );
});

const sectionMeta = (section) => {
  switch (section.key) {
    case 'hero':
      return {
        icon: Image,
        badge: 'Hero Slider',
        summary: `${section.content?.slides?.length || 0} slide aktif`,
      };
    case 'editorial':
      return {
        icon: FileText,
        badge: 'Editorial',
        summary: section.content?.title || 'Narasi pembuka resort',
      };
    case 'features':
      return {
        icon: Sparkles,
        badge: 'Highlights',
        summary: `${section.content?.items?.length || 0} highlight resort`,
      };
    case 'testimonials':
      return {
        icon: MessageSquareQuote,
        badge: 'Testimoni',
        summary: `${section.content?.items?.length || 0} ulasan tamu`,
      };
    case 'location':
      return {
        icon: MapPin,
        badge: 'Lokasi & Kontak',
        summary: section.content?.address || 'Jalan Suweta, Ubud, Bali',
      };
    default:
      return {
        icon: Layers,
        badge: section.key,
        summary: 'Custom section',
      };
  }
};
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
            Kelola setiap section halaman depan secara terpisah (Hero Slider, Editorial, Highlights, Testimoni, dan Lokasi).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <a
            href="/en"
            target="_blank"
            class="px-4 py-2.5 bg-[#2B3023] hover:bg-[#3A4030] text-[#FAF8F5] text-xs font-medium uppercase tracking-wider rounded-xl transition-all flex items-center gap-2"
          >
            <ExternalLink class="w-4 h-4 text-[#C5A059]" />
            <span>Lihat Halaman Depan</span>
          </a>
          <Link
            :href="route('admin.pages.create')"
            class="px-5 py-2.5 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] text-xs font-semibold uppercase tracking-wider rounded-xl transition-all flex items-center gap-2"
          >
            <Plus class="w-4 h-4" />
            <span>Tambah Halaman</span>
          </Link>
        </div>
      </div>

      <!-- List Section Halaman Depan (Terpisah per Section) -->
      <div class="bg-white rounded-2xl border border-[#E6DEC9] overflow-hidden shadow-sm">
        <div class="p-4 sm:p-5 border-b border-[#E6DEC9] bg-[#FAF8F5]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h2 class="font-serif text-lg text-[#1C2826]">Section Halaman Depan (Home)</h2>
            <p class="text-xs text-[#2B3023]/60">Pilih section yang ingin diubah — setiap bagian memiliki editor khusus.</p>
          </div>
          <div class="relative w-full sm:w-72">
            <Search class="w-4 h-4 text-[#2B3023]/40 absolute left-3.5 top-2.5" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari section (hero, testimoni...)"
              class="w-full pl-10 pr-4 py-2 rounded-xl border-[#D9CEB2] text-xs bg-white focus:border-[#C5A059] focus:ring-[#C5A059]"
            />
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E6DEC9] bg-[#FAF8F5] text-[10px] font-mono uppercase tracking-wider text-[#2B3023]/60">
                <th class="py-3.5 px-5">Urutan</th>
                <th class="py-3.5 px-5">Nama Section</th>
                <th class="py-3.5 px-5">Tipe</th>
                <th class="py-3.5 px-5">Ringkasan Konten</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC9]/60 text-sm">
              <tr v-if="filteredSections.length === 0">
                <td colspan="6" class="py-10 text-center text-xs text-[#2B3023]/60">
                  Belum ada section halaman depan terdaftar.
                </td>
              </tr>
              <tr v-for="section in filteredSections" :key="section.id" class="hover:bg-[#FAF8F5]/70 transition-colors">
                <td class="py-4 px-5 text-xs font-mono text-[#2B3023]/60">#{{ section.order }}</td>
                <td class="py-4 px-5">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-[#E6DEC9] flex items-center justify-center shrink-0">
                      <component :is="sectionMeta(section).icon" class="w-4 h-4 text-[#C5A059]" />
                    </div>
                    <div>
                      <div class="font-medium text-[#1C2826]">{{ section.title }}</div>
                      <div class="text-[11px] font-mono text-[#2B3023]/50">{{ section.key }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-5">
                  <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider bg-[#FAF8F5] text-[#1C2826] border border-[#D9CEB2]">
                    {{ sectionMeta(section).badge }}
                  </span>
                </td>
                <td class="py-4 px-5 text-xs text-[#2B3023]/75 max-w-xs truncate">
                  {{ sectionMeta(section).summary }}
                </td>
                <td class="py-4 px-5">
                  <span
                    class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider border"
                    :class="section.is_active ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-stone-100 text-stone-600 border-stone-200'"
                  >
                    {{ section.is_active ? 'Aktif' : 'Disembunyikan' }}
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <Link
                    :href="route('admin.pages.sections.edit', section.id)"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#1C2826] hover:bg-[#2B3023] text-[#FAF8F5] text-xs font-medium transition-colors"
                  >
                    <Edit class="w-3.5 h-3.5 text-[#C5A059]" />
                    <span>Edit Section</span>
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pengaturan Halaman & SEO -->
      <div class="bg-white rounded-2xl border border-[#E6DEC9] overflow-hidden shadow-sm">
        <div class="p-4 sm:p-5 border-b border-[#E6DEC9] bg-[#FAF8F5]/60">
          <h2 class="font-serif text-lg text-[#1C2826]">Pengaturan SEO &amp; Halaman Utama</h2>
          <p class="text-xs text-[#2B3023]/60">Edit judul, slug URL, dan meta description halaman.</p>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E6DEC9] bg-[#FAF8F5] text-[10px] font-mono uppercase tracking-wider text-[#2B3023]/60">
                <th class="py-3.5 px-5">Judul Halaman</th>
                <th class="py-3.5 px-5">Slug</th>
                <th class="py-3.5 px-5">Sections</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC9]/60 text-sm">
              <tr v-for="page in pages" :key="page.id" class="hover:bg-[#FAF8F5]/70 transition-colors">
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
                      <span>Edit SEO</span>
                    </Link>
                    <a :href="page.slug === 'home' ? '/en' : `/en/${page.slug}`" target="_blank" class="inline-flex items-center gap-1 text-xs text-[#C5A059] hover:underline">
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
