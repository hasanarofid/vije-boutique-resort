<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';

defineProps({
  languages: Array,
});

const form = useForm({
  code: '',
  name: '',
  native_name: '',
});

const submit = () => {
  form.post(route('admin.languages.store'), {
    onSuccess: () => form.reset(),
  });
};

const toggleLanguage = (id) => {
  router.patch(route('admin.languages.toggle', id), {}, { preserveScroll: true });
};

const setDefault = (id) => {
  router.patch(route('admin.languages.default', id), {}, { preserveScroll: true });
};

const removeLanguage = (id) => {
  if (confirm('Hapus bahasa ini?')) {
    router.delete(route('admin.languages.destroy', id), { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Languages & Locale Settings" />

  <AdminLayout>
    <div class="space-y-6">
      <div>
        <h1 class="font-serif text-2xl text-[#1C2826]">Languages & Multi-Language Settings</h1>
        <p class="text-sm text-[#1C2826]/70 mt-1">
          Kelola bahasa yang tampil di dropdown header website (menggunakan Laravel Localization + Auto-Translate).
        </p>
      </div>

      <!-- Add Language Form -->
      <form @submit.prevent="submit" class="bg-white border border-[#E6DEC9] rounded-2xl p-6 shadow-sm">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-[#1C2826] mb-4">Tambah Bahasa Baru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Kode ISO (misal: id, ja, de)</label>
            <input
              v-model="form.code"
              type="text"
              placeholder="id"
              class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
              required
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Nama Bahasa (English)</label>
            <input
              v-model="form.name"
              type="text"
              placeholder="Indonesian"
              class="w-full rounded-xl border-[#E6DEC9] bg-[#FAF8F5] text-sm focus:border-[#C5A059] focus:ring-[#C5A059]"
              required
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#1C2826]/70 mb-1">Nama Asli (Native)</label>
            <input
              v-model="form.native_name"
              type="text"
              placeholder="Bahasa Indonesia"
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
              + Tambah Bahasa
            </button>
          </div>
        </div>
      </form>

      <!-- Languages Table -->
      <div class="bg-white border border-[#E6DEC9] rounded-2xl shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-[#E6DEC9] text-sm">
          <thead class="bg-[#FAF8F5]">
            <tr>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Kode</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Bahasa</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Status</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Default</th>
              <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#E6DEC9]/60">
            <tr v-for="lang in languages" :key="lang.id" class="hover:bg-[#FAF8F5]/60">
              <td class="px-5 py-3.5 font-mono text-xs uppercase font-semibold text-[#1C2826]">
                {{ lang.code }}
              </td>
              <td class="px-5 py-3.5">
                <span class="font-medium text-[#1C2826]">{{ lang.native_name }}</span>
                <span class="text-xs text-[#1C2826]/60 ml-1.5">({{ lang.name }})</span>
              </td>
              <td class="px-5 py-3.5">
                <button
                  @click="toggleLanguage(lang.id)"
                  class="px-2.5 py-1 rounded-full text-xs font-medium border transition-colors"
                  :class="lang.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-500 border-gray-200'"
                >
                  {{ lang.is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
              </td>
              <td class="px-5 py-3.5">
                <span
                  v-if="lang.is_default"
                  class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#C5A059]/20 text-[#1C2826] border border-[#C5A059]/40"
                >
                  Default
                </span>
                <button
                  v-else
                  @click="setDefault(lang.id)"
                  class="text-xs text-[#C5A059] hover:underline font-medium"
                >
                  Jadikan Default
                </button>
              </td>
              <td class="px-5 py-3.5 text-right">
                <button
                  v-if="!lang.is_default"
                  @click="removeLanguage(lang.id)"
                  class="text-xs text-red-600 hover:underline"
                >
                  Hapus
                </button>
                <span v-else class="text-xs text-[#1C2826]/40">-</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>
