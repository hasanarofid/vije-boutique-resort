<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Edit } from 'lucide-vue-next';

const props = defineProps({
  page: {
    type: Object,
    default: null,
  },
});

const isEditing = !!props.page;

const form = useForm({
  title: props.page?.title || '',
  slug: props.page?.slug || '',
  meta_description: props.page?.meta_description || '',
  is_active: props.page?.is_active ?? true,
});

const submit = () => {
  if (isEditing) {
    form.put(route('admin.pages.update', props.page.id));
  } else {
    form.post(route('admin.pages.store'));
  }
};
</script>

<template>
  <AdminLayout>
    <Head :title="isEditing ? 'Edit Halaman & SEO — Vije Admin' : 'Tambah Halaman CMS — Vije Admin'" />

    <div class="max-w-4xl mx-auto space-y-6 text-left">
      <div class="flex items-center justify-between bg-[#1C2826] text-[#FAF8F5] p-6 rounded-3xl border border-[#2B3023]">
        <div>
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Quiet Luxury Dynamic CMS</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">
            {{ isEditing ? `Edit SEO Halaman: ${page.title}` : 'Tambah Halaman Baru' }}
          </h1>
        </div>
        <Link :href="route('admin.pages.index')" class="px-4 py-2 bg-[#2B3023] text-[#FAF8F5] rounded-xl text-xs uppercase tracking-wider flex items-center gap-2">
          <ArrowLeft class="w-4 h-4" />
          <span>Kembali</span>
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white rounded-2xl p-6 md:p-8 border border-[#E6DEC9] space-y-4">
          <h2 class="font-serif text-lg text-[#1C2826] border-b border-[#E6DEC9] pb-2">Informasi Halaman &amp; SEO</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Judul Halaman</label>
              <input v-model="form.title" type="text" required class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Slug URL</label>
              <input v-model="form.slug" type="text" required placeholder="home / our-heritage" class="w-full rounded-xl border-[#D9CEB2] text-sm" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs uppercase tracking-wider text-[#2B3023]/70 mb-1">Meta Description (SEO)</label>
              <textarea v-model="form.meta_description" rows="3" class="w-full rounded-xl border-[#D9CEB2] text-sm"></textarea>
            </div>
            <div v-if="isEditing" class="md:col-span-2 flex items-center gap-2.5 pt-1">
              <input id="page_active" v-model="form.is_active" type="checkbox" class="rounded border-[#D9CEB2] text-[#C5A059] focus:ring-[#C5A059]" />
              <label for="page_active" class="text-sm text-[#1C2826]">Halaman Aktif</label>
            </div>
          </div>
        </div>

        <div v-if="isEditing && page.sections?.length" class="bg-white rounded-2xl p-6 border border-[#E6DEC9] space-y-3">
          <h3 class="font-serif text-base text-[#1C2826]">Sections pada Halaman Ini</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <Link
              v-for="sec in page.sections"
              :key="sec.id"
              :href="route('admin.pages.sections.edit', sec.id)"
              class="flex items-center justify-between p-3.5 rounded-xl bg-[#FAF8F5] border border-[#E6DEC9] hover:border-[#C5A059] transition-colors"
            >
              <div>
                <div class="text-sm font-medium text-[#1C2826]">{{ sec.title }}</div>
                <div class="text-[11px] font-mono text-[#2B3023]/55">{{ sec.key }}</div>
              </div>
              <span class="inline-flex items-center gap-1 text-xs text-[#C5A059] font-medium">
                <Edit class="w-3.5 h-3.5" />
                <span>Edit</span>
              </span>
            </Link>
          </div>
        </div>

        <div class="flex justify-end gap-3">
          <Link :href="route('admin.pages.index')" class="px-5 py-2.5 text-xs uppercase tracking-wider border border-[#D9CEB2] rounded-xl">Batal</Link>
          <button type="submit" :disabled="form.processing" class="px-7 py-2.5 text-xs uppercase tracking-wider bg-[#1C2826] text-[#FAF8F5] rounded-xl hover:bg-[#C5A059] hover:text-[#1C2826]">
            {{ form.processing ? 'Menyimpan...' : 'Simpan Halaman' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
