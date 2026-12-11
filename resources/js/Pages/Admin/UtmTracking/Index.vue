<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  logs: Object,
  summary: Array,
  totalClicks: Number,
  filters: Object,
});
</script>

<template>
  <Head title="UTM Tracking & Booking Clicks" />

  <AdminLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="font-serif text-2xl text-[#1C2826]">UTM Tracking & Booking Clicks</h1>
          <p class="text-sm text-[#1C2826]/70 mt-1">
            Pantau sumber pengunjung (UTM, gclid, fbclid) saat klik tombol Book Your Stay menuju Alaric.
          </p>
        </div>
        <div class="px-4 py-2 bg-[#FAF8F5] border border-[#E6DEC9] rounded-xl text-sm font-medium text-[#1C2826]">
          Total Klik: <span class="font-bold text-[#C5A059]">{{ totalClicks }}</span>
        </div>
      </div>

      <!-- Summary Cards -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div
          v-for="item in summary"
          :key="item.source_label"
          class="bg-white border border-[#E6DEC9] rounded-2xl p-4 shadow-sm"
        >
          <p class="text-xs uppercase tracking-wider text-[#1C2826]/60 truncate">{{ item.source_label }}</p>
          <p class="text-2xl font-serif text-[#1C2826] mt-1">{{ item.total }}</p>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white border border-[#E6DEC9] rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-[#E6DEC9] text-sm">
            <thead class="bg-[#FAF8F5]">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Waktu</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">UTM Source / Medium</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Campaign</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Halaman / Kamar</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#1C2826]/70">Tanggal Menginap</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DEC9]/60">
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-[#FAF8F5]/60">
                <td class="px-4 py-3 whitespace-nowrap text-xs text-[#1C2826]/70">
                  {{ new Date(log.created_at).toLocaleString('id-ID') }}
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FAF8F5] border border-[#E6DEC9] text-[#1C2826]">
                    {{ log.utm_source || 'Direct / Organic' }}
                  </span>
                  <span v-if="log.utm_medium" class="ml-1.5 text-xs text-[#1C2826]/60">/ {{ log.utm_medium }}</span>
                </td>
                <td class="px-4 py-3 text-xs text-[#1C2826]">
                  {{ log.utm_campaign || '-' }}
                  <span v-if="log.gclid" class="block text-[10px] text-emerald-700">gclid</span>
                  <span v-if="log.fbclid" class="block text-[10px] text-blue-700">fbclid</span>
                </td>
                <td class="px-4 py-3 text-xs text-[#1C2826]">
                  <span class="font-medium">{{ log.source_page || '-' }}</span>
                  <span v-if="log.room_name" class="block text-[#1C2826]/60">{{ log.room_name }}</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-xs text-[#1C2826]/70">
                  <span v-if="log.check_in && log.check_out">
                    {{ log.check_in }} → {{ log.check_out }} ({{ log.guests_count || 2 }} tamu)
                  </span>
                  <span v-else>-</span>
                </td>
              </tr>
              <tr v-if="!logs.data.length">
                <td colspan="5" class="px-4 py-8 text-center text-sm text-[#1C2826]/50">
                  Belum ada data klik booking yang tercatat.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="logs.links?.length > 3" class="px-4 py-3 border-t border-[#E6DEC9] flex flex-wrap gap-1 justify-end bg-[#FAF8F5]">
          <Link
            v-for="link in logs.links"
            :key="link.label"
            :href="link.url || '#'"
            v-html="link.label"
            class="px-3 py-1 rounded-lg text-xs border"
            :class="link.active ? 'bg-[#1C2826] text-white border-[#1C2826]' : 'bg-white text-[#1C2826] border-[#E6DEC9]'"
          />
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
