# BUKU PANDUAN PENGGUNAAN SISTEM (MANUAL BOOK)

## **Vije Boutique Resort — Quiet Luxury Website & Marketing CMS (PRD V2)**

---

> **Dokumen Resmi:** Manual Book Operasional & Panduan Pengguna Sistem  
> **Target Aplikasi:** Website & Marketing CMS Vije Boutique Resort ([vije.synbarra.com](https://vije.synbarra.com))  
> **Versi Aplikasi:** 2.0 (Quiet Luxury & Alaric Integration)  
> **Penyusun:** Hasan Arofid — Full-Stack & Hospitality Web Specialist ([synbarra.com](https://synbarra.com))  
> **Tanggal Rilis:** Desember 2026

---

## DAFTAR ISI

1. [Bab 1: Daftar Akun Login & Kredensial Akses Staf](#bab-1-daftar-akun-login--kredensial-akses-staf)
2. [Bab 2: Alur Pengunjung Publik & Integrasi Alaric Booking Engine](#bab-2-alur-pengunjung-publik--integrasi-alaric-booking-engine)
3. [Bab 3: Panduan Operasional Marketing CMS & Dashboard Admin](#bab-3-panduan-operasional-marketing-cms--dashboard-admin)
4. [Bab 4: Tracking Marketing (GTM, DataLayer & UTM Pass-Through)](#bab-4-tracking-marketing-gtm-datalayer--utm-pass-through)
5. [Bab 5: Penanganan Masalah & FAQ Operasional](#bab-5-penanganan-masalah--faq-operasional)

---

## BAB 1: DAFTAR AKUN LOGIN & KREDENSIAL AKSES STAF

Untuk mengakses panel kontrol (_Admin & Marketing CMS_), buka peramban (_browser_) dan arahkan ke URL berikut:

- **URL Login Admin:** `https://www.vijeboutiqueresort.com/admin` atau `https://vije.synbarra.com/admin`

### 1.1 Tabel Matriks Kredensial Akun Default (Seeded Accounts)

| Peran (Role)          | Nama Pengguna               | Email Login            | Password Default | Target Halaman Akses | Hak Akses Utama                                                       |
| :-------------------- | :-------------------------- | :--------------------- | :--------------- | :------------------- | :-------------------------------------------------------------------- |
| **Super Admin**       | Super Administrator Vije    | `superadmin@vije.com`  | `password`       | `/admin/dashboard`   | Akses Penuh (Full System Access), Manajemen Akun & Konfigurasi Utama. |
| **Admin (GM)**        | General Manager Admin       | `admin@vije.com`       | `password`       | `/admin/dashboard`   | Pengelolaan Operasional & Konten Website.                             |
| **Reservation Staff** | Reservation Frontdesk Staff | `reservation@vije.com` | `password`       | `/admin/bookings`    | Frontdesk Booking, Check-In / Check-Out, & Data Tamu.                 |
| **Finance Officer**   | Finance & Accounting Lead   | `finance@vije.com`     | `password`       | `/admin/dashboard`   | Laporan Keuangan & Rekonsiliasi.                                      |
| **Content Creator**   | Content Creator Vije        | `content@vije.com`     | `password`       | `/admin/posts`       | Khusus Manajemen Artikel & Stories (News & Stories CMS).              |

> ⚠️ **CATATAN KEAMANAN PENTING:**  
> Demi keamanan sistem produksi, seluruh password default (`password`) **WAJIB diubah** oleh masing-masing staf saat pertama kali melakukan login melalui menu **Profile Settings**.

---

## BAB 2: ALUR PENGUNJUNG PUBLIK & INTEGRASI ALARIC BOOKING ENGINE

Sesuai **PRD V2**, seluruh pemesanan kamar dan pemrosesan pembayaran ditangani langsung oleh **Alaric Booking Engine** agar konektivitas dan inventaris tetap terpusat.

### 2.1 Struktur 43 Halaman Website (Clean URLs)
Website terdiri dari **43 halaman** berstandar *Quiet Luxury*:
- **Homepage** (`/`)
- **Overview** (`/overview/our-heritage`, `/overview/facilities`, `/overview/discover-ubud`, `/overview/news-stories`)
- **Exclusive Offers** (`/offers/romantic-escape`, `/offers/extended-stay`, `/offers/early-bird`, `/offers/seasonal-offers`)
- **Suites & Villas** (6 tipe kamar/villa di `/suites-villas/...`)
- **Restaurant** (`/restaurant/menu`, `/restaurant/private-dinner-experience`, `/restaurant/reservation`)
- **Wellness** (`/wellness/spa`, `/wellness/yoga`, `/wellness/energy-healing`, `/wellness/balinese-purification`)
- **Experiences** (4 kategori utama + 13 sub-halaman aktivitas di `/experiences/...`)
- **Footer Pages** (`/getting-here`, `/contact-us`, `/price-match-promise`, `/careers`)

### 2.2 Integrasi Tombol Book Now & Modify Booking
1. Seluruh tombol **Book Now**, **Reserve**, dan **Modify or cancel your booking** otomatis mengarah ke URL Alaric yang dikonfigurasi di `.env` (`ALARIC_BOOKING_URL` dan `ALARIC_MODIFY_URL`).
2. Parameter kampanye iklan (`utm_source`, `utm_medium`, `utm_campaign`, `utm_content`, `utm_term`, `gclid`, `fbclid`) otomatis diteruskan ke URL Alaric.

---

## BAB 3: PANDUAN OPERASIONAL MARKETING CMS & DASHBOARD ADMIN

1. Login ke `/admin` menggunakan akun staf.
2. Dari sidebar kiri, Anda dapat mengelola konten resort serta membuka website publik melalui tombol **Live Resort Website** (otomatis terbuka di tab baru).
3. Untuk mengunggah gambar baru, gunakan format **WebP/AVIF** atau JPG terkompresi agar skor *Core Web Vitals* tetap optimal.

---

## BAB 4: TRACKING MARKETING (GTM, DATALAYER & UTM PASS-THROUGH)

- **Google Tag Manager (GTM):** Masukkan `GTM_CONTAINER_ID` pada `.env` server. Script `<head>` dan `<noscript>` akan aktif otomatis di seluruh 43 halaman.
- **DataLayer Events:** Website menembakkan event `click_book_now`, `view_room`, dan `view_offer` ke `window.dataLayer` untuk kebutuhan GA4 & Meta Pixel.

---

## BAB 5: PENANGANAN MASALAH & FAQ OPERASIONAL

- **Tombol Book Now belum mengarah ke URL Alaric yang benar:** Pastikan `ALARIC_BOOKING_URL` dan `ALARIC_MODIFY_URL` di `.env` sudah diisi lalu jalankan `php artisan config:cache`.
- **Dukungan Teknis:** Hubungi **Hasan Arofid** via [synbarra.com](https://synbarra.com) atau WhatsApp `+62 881-4959-247`.
