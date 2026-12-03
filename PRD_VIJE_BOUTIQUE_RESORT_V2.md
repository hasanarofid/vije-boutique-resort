# Product Requirements Document (PRD) — Vije Boutique Resort (Revisi Scope: Quiet Luxury Website & Marketing CMS)

- **Nama Proyek:** Vije Boutique Resort — Luxury Website Redesign & Marketing CMS
- **Domain Target Produksi:** `https://www.vijeboutiqueresort.com`
- **Link Demo / Staging:** `https://vije.synbarra.com`
- **Repository Git:** `https://github.com/hasanarofid/vije-boutique-resort.git`
- **Booking Engine Eksternal:** Alaric Booking Engine (Existing)

---

## 1. Latar Belakang & Tujuan Proyek

Vije Boutique Resort membutuhkan perombakan menyeluruh pada tampilan depan (*front-end*) website agar mencerminkan standar **Quiet Luxury Boutique Resort** (terinspirasi dari Aman Resorts & Kempinski Hotels), dengan performa cepat, *mobile-first*, dan siap untuk *digital marketing tracking*.

Berdasarkan keputusan manajemen untuk tetap menggunakan **Alaric** sebagai *booking engine* dan *channel manager* utama (termasuk pemrosesan pembayaran), proyek ini **berfokus pada**:
1. **Redesign Visual & UX** berstandar *Quiet Luxury*.
2. **Struktur Halaman & Navigasi** sesuai *Main Menu Flowchart* dan *Footer Layout* yang telah disepakati.
3. **Integrasi Seamless ke Alaric** (tombol *Book Now* / *Reserve* + *UTM/referrer tracking pass-through*).
4. **Marketing CMS** yang mudah digunakan oleh tim marketing tanpa bantuan developer (mengelola halaman, penawaran, foto, dan artikel *News & Stories*).
5. **Kesiapan Tracking & SEO Hospitality** (Google Tag Manager di seluruh halaman, Clean URL, Schema.org, dan optimasi gambar WebP/AVIF).
6. **Koneksi ke Sistem Keuangan Existing** (sesuai spesifikasi API/webhook/export yang dibutuhkan).

---

## 2. Ruang Lingkup (Scope of Work)

### A. Yang Termasuk dalam Scope (In-Scope)
1. **Front-End Redesign (Quiet Luxury, Mobile-First, Fast):**
   - Desain editorial minimalis dengan hierarki: *Photography > Typography > Whitespace > Storytelling > CTA*.
   - Palet warna natural (*Warm Ivory `#FAF8F5`, Cream `#F4EFE6`, Deep Forest Green `#1C2826`, Muted Gold `#C5A059`*).
   - Tipografi *Cormorant Garamond / Playfair Display* (Heading) & *Plus Jakarta Sans / Inter* (Body).
   - Animasi halus (*400ms–1000ms fade-up, image reveal, smooth hover*).
2. **Struktur Halaman & Navigasi (Sesuai Flowchart):**
   - **Total: 43 Halaman** (rincian lengkap pada Bagian 3).
3. **Integrasi Alaric Booking Engine:**
   - Seluruh tombol **Book Now**, **Reserve**, dan **Modify or cancel your booking** diarahkan ke URL Alaric Booking Engine.
   - Meneruskan parameter *tracking* (`utm_source`, `utm_medium`, `utm_campaign`, `utm_content`, `gclid`, `fbclid`, dll.) dari website utama ke halaman Alaric agar atribusi sumber pengunjung tetap terbaca.
4. **SEO Hospitality & Optimasi Performa:**
   - *Clean URL* (SEO-friendly slug, tanpa parameter berantakan).
   - *Structured Data* (`Hotel` / `Resort` / `LocalBusiness` Schema.org JSON-LD).
   - Optimasi gambar otomatis (WebP/AVIF, *lazy loading*, *responsive srcset*, optimasi LCP).
   - Meta Title, Meta Description, Open Graph, dan XML Sitemap otomatis.
5. **Analytics & Tracking Readiness:**
   - Pemasangan **Google Tag Manager (GTM)** container di seluruh halaman (head & body noscript).
   - *DataLayer events* dasar (misal: `click_book_now`, `view_room`, `view_offer`, `submit_newsletter`, `submit_contact`) siap digunakan oleh spesialis marketing untuk GA4 & Meta Pixel.
6. **Marketing CMS (Back-End Sederhana & Intuitif):**
   - Manajemen Halaman Statis & Konten Section.
   - Manajemen **Exclusive Offers** (tambah/edit/nonaktifkan promo).
   - Manajemen **Galeri & Foto** (upload, crop/compress, atur urutan).
   - Manajemen **News & Stories / Blog** (rich text editor, kategori, jadwal publish, SEO meta).
   - Manajemen **Email Subscription** (daftar subscriber & export CSV).
7. **Koneksi Sistem Keuangan Existing:**
   - Menyediakan *endpoint* / *webhook* / *export* data sesuai kebutuhan integrasi sistem keuangan klien (lihat Bagian 5).
8. **Pelatihan Tim Marketing:**
   - Sesi *training* penggunaan CMS + dokumentasi panduan (*Manual Book*).

### B. Yang Tidak Termasuk dalam Scope (Out-of-Scope)
- Pembuatan *Booking Engine* baru.
- Integrasi *Payment Gateway* (Midtrans / Xendit).
- Engine *E-Voucher* WhatsApp otomatis.
- *Admin Console* manajemen kamar, tarif, dan kuota (dikelola di sistem existing/Alaric).
- Modul *Audit Logging* dan *Laporan Keuangan* internal.

---

## 3. Arsitektur Informasi & Daftar Halaman (Total: 43 Halaman)

Berdasarkan *Main Menu Flowchart* dan *Footer Layout* yang dilampirkan:

| Kategori Menu | Daftar Halaman | Jumlah |
| :--- | :--- | :---: |
| **Homepage** | Landing Page Utama | 1 |
| **Overview** | Our Heritage, Facilities, Discover Ubud, News & Stories (Index + Detail) | 4 |
| **Exclusive Offers** | Romantic Escape, Extended Stay, Early Bird, Seasonal Offers | 4 |
| **Suites & Villas** | Suite Garden View, Suite Jungle View, Pool Villa Garden View, Pool Villa Jungle View, One Bedroom Family Jungle View, Two Bedrooms Royal Family Jungle View | 6 |
| **Restaurant** | Menu, Private Dinner Experience, Reservation (Link/Info) | 3 |
| **Wellness** | Spa, Yoga, Energy Healing, Balinese Purification | 4 |
| **Experiences (Kategori)** | Celebrations, Explore Bali, Complimentary Experiences, Curate Your Stay | 4 |
| **Experiences (Sub-Halaman)** | *Celebrations:* Birthday Party, Gender Reveal Party, Elopement Wedding (3)<br>*Explore Bali:* Culinary, Adventure, Destination Bucket List (3)<br>*Complimentary:* Sacred Offering Ritual, Healing Jamu Elixir, Balinese Mixology, Balinese Herbal Scrub, Morning Serenity Yoga, Balinese Dance, Balinese Flute (7) | 13 |
| **Footer Dedicated Pages** | Getting Here, Contact Us, Price Match Promise, Careers | 4 |
| **TOTAL HALAMAN** | | **43 Halaman** |

*(Catatan: Item footer "What's New?" mengarah ke News & Stories, "Our Heritage" mengarah ke Overview > Our Heritage, dan "Modify or cancel your booking" mengarah ke Alaric Booking Engine).*

---

## 4. Arsitektur Teknis & Stack

- **Front-End:** Vue 3 (Inertia.js) / Next.js, TypeScript, Tailwind CSS.
- **Back-End & CMS:** Laravel (PHP 8.2+) dengan CMS Panel yang ringan dan user-friendly untuk tim marketing.
- **Database:** MySQL / MariaDB (memanfaatkan struktur tabel CMS seperti `pages`, `sections`, `posts`, `categories`, `settings`, `users`).
- **Deployment & CI/CD:** GitHub Actions ke Shared Hosting / Server (`vije.synbarra.com` untuk demo/staging).

---

## 5. Kebutuhan dari Tim Keuangan Klien (Untuk Koneksi Sistem Keuangan)

Agar website dapat terhubung dengan sistem keuangan yang sudah ada, berikut informasi teknis yang kami butuhkan dari tim keuangan/IT klien:
1. **Dokumentasi API / Endpoint Sistem Keuangan** (jika berbasis REST API / Webhook), termasuk metode autentikasi (API Key / Bearer Token / Basic Auth).
2. **Skema Data yang Dibutuhkan** (misalnya: data transaksi/inquiry apa saja yang perlu dikirim dari website, atau apakah sistem keuangan hanya perlu menarik data dari Alaric).
3. **Format & Frekuensi Sinkronisasi** (Real-time via Webhook, terjadwal via Cron/API, atau Export CSV/Excel).
4. **Akses Sandbox / Staging** untuk pengujian koneksi sebelum *go-live*.
