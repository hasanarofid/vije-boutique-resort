<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, FolderPlus, Trash2, Edit, Search } from 'lucide-vue-next';

const props = defineProps({
  posts: {
    type: Array,
    required: true,
  },
  categories: {
    type: Array,
    required: true,
  },
});

const isCategoryModalOpen = ref(false);
const searchQuery = ref('');

const filteredPosts = computed(() => {
  if (!searchQuery.value) return props.posts;
  const q = searchQuery.value.toLowerCase();
  return props.posts.filter(
    (p) =>
      p.title?.toLowerCase().includes(q) ||
      p.category?.name?.toLowerCase().includes(q)
  );
});

const categoryForm = useForm({
  name: '',
});

const submitCategory = () => {
  categoryForm.post(route('admin.categories.store'), {
    onSuccess: () => {
      categoryForm.reset();
      isCategoryModalOpen.value = false;
    },
  });
};

const deleteCategory = (id) => {
  if (confirm('Hapus kategori ini?')) {
    router.delete(route('admin.categories.destroy', id));
  }
};

const deletePost = (id) => {
  if (confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
    router.delete(route('admin.posts.destroy', id));
  }
};
</script>

<template>
  <AdminLayout>
    <Head title="Artikel & Stories — Vije Boutique Resort" />

    <div class="space-y-6 text-left">
      <!-- Quiet Luxury Header Banner -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#1C2826] text-[#FAF8F5] p-6 sm:p-8 rounded-3xl border border-[#2B3023] shadow-lg">
        <div class="space-y-1">
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">News &amp; Stories CMS</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">Artikel &amp; Kategori</h1>
          <p class="text-xs text-[#FAF8F5]/70 font-light">Kelola publikasi berita, cerita resort, dan artikel SEO Vije Boutique Resort.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
          <button
            @click="isCategoryModalOpen = true"
            class="px-4 py-2.5 bg-[#2B3023] hover:bg-[#3A4030] text-[#FAF8F5] text-xs font-medium uppercase tracking-wider rounded-xl border border-[#C5A059]/30 transition-all flex items-center gap-2"
          >
            <FolderPlus class="w-4 h-4 text-[#C5A059]" />
            <span>Kategori Baru</span>
          </button>

          <Link
            :href="route('admin.posts.create')"
            class="px-5 py-2.5 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] text-xs font-semibold uppercase tracking-wider rounded-xl transition-all flex items-center gap-2"
          >
            <Plus class="w-4 h-4" />
            <span>Tulis Artikel</span>
          </Link>
        </div>
      </div>

      <!-- Search & Posts Table -->
      <div class="bg-white rounded-2xl border border-[#E6DEC9] overflow-hidden shadow-sm">
        <div class="p-4 border-b border-[#E6DEC9] flex items-center justify-between gap-4 bg-[#FAF8F5]/50">
          <div class="relative w-full max-w-sm">
            <Search class="w-4 h-4 text-[#2B3023]/40 absolute left-3.5 top-3" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari judul artikel atau kategori..."
              class="w-full pl-10 pr-4 py-2 rounded-xl border-[#D9CEB2] text-xs bg-white focus:border-[#C5A059] focus:ring-[#C5A059]"
            />
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E6DEC9] bg-[#FAF8F5] text-[10px] font-mono uppercase tracking-wider text-[#2B3023]/60">
                <th class="py-3.5 px-5">Judul Artikel</th>
                <th class="py-3.5 px-5">Kategori</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5">Tanggal</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC9]/60 text-sm">
              <tr v-if="filteredPosts.length === 0">
                <td colspan="5" class="py-10 text-center text-xs text-[#2B3023]/60">
                  Belum ada artikel. Klik <strong>Tulis Artikel</strong> untuk membuat yang pertama.
                </td>
              </tr>
              <tr v-for="post in filteredPosts" :key="post.id" class="hover:bg-[#FAF8F5]/70 transition-colors">
                <td class="py-4 px-5 font-medium text-[#1C2826]">{{ post.title }}</td>
                <td class="py-4 px-5 text-xs text-[#2B3023]/70">{{ post.category?.name || 'Uncategorized' }}</td>
                <td class="py-4 px-5">
                  <span
                    :class="[
                      'px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-medium',
                      post.status === 'published' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200'
                    ]"
                  >
                    {{ post.status || 'draft' }}
                  </span>
                </td>
                <td class="py-4 px-5 text-xs text-[#2B3023]/60">
                  {{ new Date(post.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                </td>
                <td class="py-4 px-5 text-right">
                  <div class="inline-flex items-center gap-2">
                    <Link :href="route('admin.posts.edit', post.id)" class="p-2 text-[#1C2826] hover:bg-[#F4EFE6] rounded-lg" title="Edit">
                      <Edit class="w-4 h-4 text-[#C5A059]" />
                    </Link>
                    <button @click="deletePost(post.id)" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg" title="Hapus">
                      <Trash2 class="w-4 h-4" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Categories Card -->
      <div class="bg-white rounded-2xl p-6 border border-[#E6DEC9] shadow-sm">
        <h3 class="text-xs font-mono uppercase tracking-widest text-[#2B3023]/70 mb-4">Daftar Kategori</h3>
        <div class="flex flex-wrap gap-2.5">
          <div
            v-for="cat in categories"
            :key="cat.id"
            class="inline-flex items-center gap-2 px-3.5 py-2 bg-[#FAF8F5] border border-[#E6DEC9] rounded-xl text-xs text-[#1C2826]"
          >
            <span>{{ cat.name }}</span>
            <button @click="deleteCategory(cat.id)" class="text-rose-500 hover:text-rose-700" title="Hapus Kategori">
              <Trash2 class="w-3.5 h-3.5" />
            </button>
          </div>
          <p v-if="categories.length === 0" class="text-xs text-[#2B3023]/50">Belum ada kategori.</p>
        </div>
      </div>

      <!-- Modal Tambah Kategori -->
      <div v-if="isCategoryModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-[#FAF8F5] rounded-2xl max-w-md w-full p-6 border border-[#E6DEC9] space-y-4">
          <h3 class="font-serif text-xl text-[#1C2826]">Tambah Kategori Baru</h3>
          <form @submit.prevent="submitCategory" class="space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Nama Kategori</label>
              <input v-model="categoryForm.name" type="text" required placeholder="Contoh: Wellness, Culinary, Ubud Stories" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="flex justify-end gap-2">
              <button type="button" @click="isCategoryModalOpen = false" class="px-4 py-2 text-xs uppercase tracking-wider border border-[#D9CEB2] rounded-xl">Batal</button>
              <button type="submit" :disabled="categoryForm.processing" class="px-5 py-2 text-xs uppercase tracking-wider bg-[#1C2826] text-[#FAF8F5] rounded-xl">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
