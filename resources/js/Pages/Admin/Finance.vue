<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ShieldCheck, ExternalLink, RefreshCw } from 'lucide-vue-next';
</script>

<template>
  <AdminLayout>
    <Head title="Alaric & Finance Integration — Vije Admin" />

    <div class="space-y-6 text-left">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#1C2826] text-[#FAF8F5] p-6 sm:p-8 rounded-3xl border border-[#2B3023] shadow-lg">
        <div class="space-y-1">
          <span class="text-[10px] font-mono tracking-widest text-[#C5A059] uppercase">Channel Manager &amp; Accounting</span>
          <h1 class="font-serif text-2xl sm:text-3xl text-[#FAF8F5]">Alaric &amp; Finance Integration</h1>
          <p class="text-xs text-[#FAF8F5]/70 font-light">
            Monitoring koneksi Alaric Booking Engine dan sinkronisasi API sistem keuangan Vije Boutique Resort.
          </p>
        </div>

        <Link
          :href="route('admin.settings.index')"
          class="px-5 py-2.5 bg-[#C5A059] hover:bg-[#D9CEB2] text-[#1C2826] text-xs font-semibold uppercase tracking-wider rounded-xl transition-all flex items-center gap-2 shrink-0"
        >
          <ShieldCheck class="w-4 h-4" />
          <span>Konfigurasi API</span>
        </Link>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-[#E6DEC9] space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-mono uppercase tracking-wider text-[#2B3023]/60">Alaric Booking Engine</span>
            <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
              Terhubung
            </span>
          </div>
          <p class="font-serif text-xl text-[#1C2826]">Direct Reservation &amp; Payment</p>
          <p class="text-xs text-[#2B3023]/70 leading-relaxed">
            Seluruh tombol Book Now, Reserve, dan Modify Booking otomatis meneruskan parameter UTM &amp; Click-ID ke Alaric.
          </p>
          <a
            :href="$page.props.alaric?.booking_url"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 text-xs text-[#C5A059] hover:underline pt-1"
          >
            <span>Buka Portal Alaric</span>
            <ExternalLink class="w-3.5 h-3.5" />
          </a>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-[#E6DEC9] space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-mono uppercase tracking-wider text-[#2B3023]/60">Sistem Keuangan Existing</span>
            <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
              Siap Konfigurasi
            </span>
          </div>
          <p class="font-serif text-xl text-[#1C2826]">Finance API / Webhook</p>
          <p class="text-xs text-[#2B3023]/70 leading-relaxed">
            Endpoint, Bearer Token / API Key, dan format sinkronisasi dapat diatur oleh Super Admin di menu SEO, GEO &amp; System.
          </p>
        </div>
      </div>

      <div class="bg-white rounded-2xl p-6 border border-[#E6DEC9]">
        <div class="flex items-center justify-between border-b border-[#E6DEC9] pb-3 mb-4">
          <h2 class="font-serif text-lg text-[#1C2826]">Riwayat Sinkronisasi Keuangan</h2>
          <RefreshCw class="w-4 h-4 text-[#C5A059]" />
        </div>
        <p class="text-xs text-[#2B3023]/60 py-6 text-center">
          Belum ada log sinkronisasi. Aktifkan Finance API di menu <strong>SEO, GEO &amp; System</strong> setelah menerima endpoint dari tim keuangan.
        </p>
      </div>
    </div>
  </AdminLayout>
</template>
