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

1. [Bab 1: Daftar Akun Login & Hak Akses (RBAC)](#bab-1-daftar-akun-login--hak-akses-rbac)
2. [Bab 2: Website Publik, 43 Halaman & Integrasi Alaric](#bab-2-website-publik-43-halaman--integrasi-alaric)
3. [Bab 3: Panduan Operasional Panel Admin & CMS](#bab-3-panduan-operasional-panel-admin--cms)
   - 3.1 Overview & Reservations
   - 3.2 Rooms & Villas (Halaman Khusus + Drag & Drop Foto)
   - 3.3 Artikel & Stories (Editor ala Blogger + Video YouTube/Drive)
   - 3.4 Website & Hero CMS (Dynamic Multi-Hero & Testimoni)
   - 3.5 Alaric & Finance
   - 3.6 User & Roles (Tambah User & Content Creator)
   - 3.7 SEO, GEO & System (Khusus Super Admin)
4. [Bab 4: Tracking Marketing (GTM, DataLayer & UTM Pass-Through)](#bab-4-tracking-marketing-gtm-datalayer--utm-pass-through)
5. [Bab 5: Penanganan Masalah & FAQ Operasional](#bab-5-penanganan-masalah--faq-operasional)

---

## BAB 1: DAFTAR AKUN LOGIN & HAK AKSES (RBAC)

Untuk mengakses panel kontrol (_Admin & Marketing CMS_), buka peramban (_browser_) dan arahkan ke:

- **URL Login Admin:** `https://www.vijeboutiqueresort.com/admin` atau `https://vije.synbarra.com/admin`

### 1.1 Tabel Matriks Kredensial Akun Default (Seeded Accounts)

| Peran (Role)          | Nama Pengguna               | Email Login            | Password Default | Target Halaman Akses | Hak Akses Utama                                                       |
| :-------------------- | :-------------------------- | :--------------------- | :--------------- | :------------------- | :-------------------------------------------------------------------- |
| **Super Admin**       | Super Administrator Vije    | `superadmin@vije.com`  | `password`       | `/admin/dashboard`   | Akses Penuh, Manajemen Akun, & Konfigurasi SEO/GEO/API/Footer.        |
| **Admin (GM)**        | General Manager Admin       | `admin@vije.com`       | `password`       | `/admin/dashboard`   | Pengelolaan Operasional, Kamar, Reservasi, Artikel, & Website CMS.    |
| **Reservation Staff** | Reservation Frontdesk Staff | `reservation@vije.com` | `password`       | `/admin/bookings`    | Frontdesk Booking, Check-In / Check-Out, & Data Tamu.                 |
| **Finance Officer**   | Finance & Accounting Lead   | `finance@vije.com`     | `password`       | `/admin/finance`     | Monitoring Alaric & Integrasi Sistem Keuangan.                        |
| **Content Creator**   | Content Creator Vije        | `content@vije.com`     | `password`       | `/admin/posts`       | **Khusus** Manajemen Artikel & Stories (News & Stories CMS).          |

![Halaman Login](images/Screenshot%202026-12-04%20at%2014-39-33%20Masuk%20Akun%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

---

## BAB 2: WEBSITE PUBLIK, 43 HALAMAN & INTEGRASI ALARIC

Sesuai **PRD V2**, seluruh pemesanan kamar dan pembayaran ditangani oleh **Alaric Booking Engine** dengan *UTM & Click-ID pass-through* (`utm_*`, `gclid`, `fbclid`).

- **Navigasi Utama:** *Overview, Exclusive Offers, Suites & Villas, Restaurant, Wellness, Experiences, News & Stories,* dan tombol *Book Your Stay*.
- **Footer 3 Kolom:**
  - *Kolom 1:* What's New?, Our Heritage, Getting Here, Contact Us.
  - *Kolom 2:* Price Match Promise, Modify or cancel your booking (Alaric), Careers.
  - *Kolom 3:* Email Subscription & Social Media Links (dinamis dari Admin Settings).

![Homepage & Footer](images/Screenshot%202026-12-04%20at%2014-45-27%20Vije%20Boutique%20Resort%20Luxury%20Resort%20&%20Direct%20Booking%20System%20-%20Laravel.png)

---

## BAB 3: PANDUAN OPERASIONAL PANEL ADMIN & CMS

### 3.1 Overview (`/admin/dashboard`) & Reservations (`/admin/bookings`)
Menampilkan ringkasan operasional resort dan daftar reservasi tamu.

![Dashboard Overview](images/Screenshot%202026-12-04%20at%2014-40-40%20Resort%20Management%20Dashboard%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

![Manajemen Reservasi Tamu](images/Screenshot%202026-12-04%20at%2014-42-08%20Manajemen%20Reservasi%20Tamu%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

### 3.2 Rooms & Villas (`/admin/rooms`)
1. Klik **+ Tambah Kamar Baru** untuk membuka halaman form (`/admin/rooms/create`) atau ikon **Edit** pada kartu kamar.
2. Unggah foto kamar dengan **Drag & Drop** atau pilih file (`JPG, PNG, WebP, AVIF`, maks 4MB).

![Rooms & Villas](images/Screenshot%202026-12-04%20at%2014-41-45%20Manajemen%20Kamar%20&%20Villa%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

![Tambah Kamar](images/Screenshot%202026-12-04%20at%2014-41-52%20Tambah%20Kamar%20_%20Villa%20%E2%80%94%20Vije%20Admin%20-%20Laravel.png)

![Edit Kamar](images/Screenshot%202026-12-04%20at%2014-42-01%20Edit%20Kamar%20_%20Villa%20%E2%80%94%20Vije%20Admin%20-%20Laravel.png)

### 3.3 Artikel & Stories (`/admin/posts`)
1. Klik **Tulis Artikel** (`/admin/posts/create`).
2. Gunakan **WYSIWYG Rich Text Editor ala Blogger** (Bold, Italic, Underline, H2/H3, List, Quote, Link, Image).
3. Unggah **Gambar Utama** (*Drag & Drop* — otomatis menjadi `og:image` saat link artikel dibagikan) atau masukkan **Link Video YouTube / Google Drive** (otomatis tampil *live preview* dan menghemat resource server).
4. Artikel yang berstatus **Published** otomatis tayang di `/overview/news-stories/{slug}`.

![Artikel & Stories](images/Screenshot%202026-12-04%20at%2014-42-14%20Artikel%20&%20Stories%20%E2%80%94%20Vije%20Boutique%20Resort%20-%20Laravel.png)

![Editor Artikel](images/Screenshot%202026-12-04%20at%2014-42-22%20Tulis%20Artikel%20Baru%20%E2%80%94%20Vije%20Admin%20-%20Laravel.png)

### 3.4 Website & Hero CMS (`/admin/pages`)
1. Klik **Tambah Halaman** atau **Edit** pada halaman `Home`.
2. Gunakan **Dynamic Repeater Form** untuk menambah/menghapus lebih dari satu **Hero Slide** (Headline, Subtitle, Drag & Drop Gambar, atau Video YouTube/Drive) dan **Guest Testimonial**.

![Website & Hero CMS](images/Screenshot%202026-12-04%20at%2014-42-34%20Website%20&%20Hero%20CMS%20%E2%80%94%20Vije%20Admin%20-%20Laravel.png)

![Tambah Halaman CMS](images/Screenshot%202026-12-04%20at%2014-42-40%20Tambah%20Halaman%20CMS%20%E2%80%94%20Vije%20Admin%20-%20Laravel.png)

### 3.5 Alaric & Finance (`/admin/finance`)
Menampilkan status koneksi **Alaric Booking Engine** dan kesiapan sinkronisasi **Finance API / Webhook** klien.

> **Area Screenshot Alaric & Finance:**
> `<!-- [TEMPEL SCREENSHOT ALARIC & FINANCE DI SINI] -->`

### 3.6 User & Roles (`/admin/users`)
Klik **+ Tambah User** untuk membuat akun staf baru (termasuk role **Content Creator** yang hanya melihat menu *Artikel & Stories*) atau ubah role langsung pada tabel.

![User & Roles](images/Screenshot%202026-12-04%20at%2014-42-45%20Manajemen%20Staf%20&%20Peran%20(RBAC)%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

![Tambah User Modal](images/Screenshot%202026-12-04%20at%2014-42-52%20Manajemen%20Staf%20&%20Peran%20(RBAC)%20-%20Vije%20Boutique%20Resort%20-%20Laravel.png)

### 3.7 SEO, GEO & System (`/admin/settings` — Khusus Super Admin)
Terbagi dalam 4 tab:
1. **SEO & GEO:** Meta Title, Meta Description, Drag & Drop OG Image, Koordinat Geo, Alamat Schema.org, & GEO/AI Search Summary.
2. **Meta Ads & Pixel:** Grafik Funnel Event Tracking, Meta Pixel ID, Ad Account ID, CAPI Token, GTM Container ID, & GA4 ID.
3. **Alaric & Finance API:** URL Alaric Booking/Modify & konfigurasi Finance API klien.
4. **Footer & Social Media:** Judul Email Subscription & link Instagram, Facebook, YouTube, WhatsApp.

> **Area Screenshot SEO, GEO & System Settings:**
> `<!-- [TEMPEL SCREENSHOT SEO GEO & SYSTEM SETTINGS DI SINI] -->`

---

## BAB 4: TRACKING MARKETING (GTM, DATALAYER & UTM PASS-THROUGH)

- **GTM:** Diaktifkan otomatis di seluruh 43 halaman ketika `GTM_CONTAINER_ID` diisi.
- **DataLayer Events:** `click_book_now`, `view_room`, `view_offer`, `submit_newsletter`.

---

## BAB 5: PENANGANAN MASALAH & FAQ OPERASIONAL

- **Dukungan Teknis:** Hubungi **Hasan Arofid** via [synbarra.com](https://synbarra.com) atau WhatsApp `+62 881-4959-247`.


---

## Lampiran Pembaruan UI/UX: Navigasi Burger Menu (Desember 2026)

Sesuai arahan manajemen Vije Boutique Resort (mengadopsi standar Kempinski), seluruh menu utama (*Overview, Exclusive Offers, Suites & Villas, Restaurant, Wellness, Experiences, News & Stories*) kini ditempatkan di dalam **Burger Menu Drawer** (*slide-over* di sisi **kiri** layar) baik untuk tampilan **Desktop** maupun **Mobile**.

- **Header Atas:** Menampilkan ikon **Burger Menu (☰)** di **kiri**, Logo *Vije Boutique Resort* di tengah/kiri, serta tombol **Book Your Stay** di **kanan** agar tidak saling beradu.
- **Drawer Navigasi:** Saat ikon burger diklik, panel navigasi akan terbuka penuh dari sisi kiri dengan latar belakang *Warm Ivory* (`#FAF8F5`) dan dapat ditutup kembali melalui tombol **✕** atau dengan mengklik area luar panel.
