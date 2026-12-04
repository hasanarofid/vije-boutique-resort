# REVISI PENAWARAN PENGEMBANGAN WEBSITE

**Vije Boutique Resort — Quiet Luxury Redesign & Marketing CMS (Integrasi Alaric)**

- **Kepada:** Manajemen Vije Boutique Resort
- **Dari:** Hasan Arofid (Full-Stack Developer & Hospitality Web Specialist)
- **Referensi:** Penyesuaian Paket 1 (Redesign Visual Saja) + Marketing CMS & Alaric Integration
- **Link Demo / Staging:** `https://vije.synbarra.com`

---

Halo Bapak/Ibu Tim Manajemen Vije Boutique Resort,

Terima kasih atas kabar dan kepercayaannya. Kami sangat memahami dan mendukung keputusan manajemen untuk tetap menggunakan **Alaric** sebagai _booking engine_ dan _channel manager_ guna menjaga stabilitas konektivitas dan pembayaran.

Sesuai dengan permintaan Bapak/Ibu, berikut kami sampaikan **Penawaran Revisi** berdasarkan **Paket 1 (Redesign Visual Saja)** yang telah disesuaikan sepenuhnya dengan kebutuhan tim marketing, SEO, tracking, serta struktur halaman pada _flowchart_ terlampir.

---

## 1. Ringkasan Ruang Lingkup Pekerjaan (Scope of Work)

### A. Yang Kami Kerjakan:

1. **Redesign Front-End Menyeluruh (Quiet Luxury, Mobile-First & Cepat):**
    - Tampilan visual berkelas _luxury boutique resort_ (inspirasi Aman Resorts & Kempinski) dengan navigasi **Burger Menu** yang minimalis, fokus pada fotografi, tipografi elegan, dan _whitespace_ yang lega.
    - Optimasi kecepatan muat halaman (_Core Web Vitals_) dan responsivitas sempurna di perangkat mobile.
2. **Struktur Halaman & Navigasi Sesuai Flowchart (Total: 43 Halaman):**
    - **Homepage** (1 halaman)
    - **Overview** (4 halaman: Our Heritage, Facilities, Discover Ubud, News & Stories)
    - **Exclusive Offers** (4 halaman: Romantic Escape, Extended Stay, Early Bird, Seasonal Offers)
    - **Suites & Villas** (6 halaman: Suite Garden View, Suite Jungle View, Pool Villa Garden View, Pool Villa Jungle View, One Bedroom Family Jungle View, Two Bedrooms Royal Family Jungle View)
    - **Restaurant** (3 halaman: Menu, Private Dinner Experience, Reservation)
    - **Wellness** (4 halaman: Spa, Yoga, Energy Healing, Balinese Purification)
    - **Experiences** (17 halaman: 4 kategori utama — _Celebrations, Explore Bali, Complimentary Experiences, Curate Your Stay_ — beserta 13 sub-halaman detail aktivitasnya)
    - **Footer Pages** (4 halaman: Getting Here, Contact Us, Price Match Promise, Careers)
    - _Catatan: Link footer "What's New?" terhubung ke News & Stories, "Our Heritage" ke Overview, dan "Modify or cancel your booking" ke Alaric._
3. **Integrasi Tombol Booking ke Alaric:**
    - Seluruh tombol **Book Now** dan **Reserve** di semua halaman terhubung langsung ke _booking engine_ Alaric.
4. **SEO Hospitality & Optimasi Gambar:**
    - Struktur HTML semantik, _Schema.org_ (`Hotel`/`Resort`), _meta tags_ dinamis, XML Sitemap, serta konversi/optimasi gambar (WebP/AVIF & _lazy loading_).
5. **Kesiapan Tracking & Clean URL:**
    - URL halaman yang bersih (_clean URL_) dan struktur HTML yang siap untuk pemasangan Google Tag Manager (GTM), GA4, maupun Meta Pixel oleh tim _expert tracking_ Vije Boutique Resort. _(Setup GTM tidak perlu dilakukan dari pihak kami)._
6. **Back-End / Marketing CMS yang Mudah Digunakan:**
    - Tim marketing dapat mengubah teks halaman, mengelola _Exclusive Offers_, mengganti/mengunggah foto, serta menulis & menerbitkan artikel **News & Stories** secara mandiri tanpa bantuan developer.
7. **Koneksi ke Sistem Keuangan Existing:**
    - Penyesuaian integrasi/endpoint dari sisi website ke sistem keuangan yang sudah ada.
8. **Pelatihan Tim Marketing:**
    - Sesi _training_ penggunaan Back-End/CMS (online/offline sesuai kesepakatan) beserta buku panduan (_Manual Book_).

### B. Yang Tidak Termasuk (Sesuai Permintaan):

- Pembuatan _booking engine_ baru, integrasi _payment gateway_ (Midtrans/Xendit), dan _engine_ e-voucher WhatsApp.
- _Admin console_ manajemen kamar, tarif, dan kuota.
- Modul _audit logging_ dan laporan keuangan internal.

---

## 2. Apa yang Kami Butuhkan dari Tim Keuangan & Tim Marketing

Untuk mempercepat proses integrasi dan pengembangan, berikut beberapa hal yang kami butuhkan:

1. **Dari Tim Keuangan / Accounting (Sistem VHP — Visual Hotel Program):**
    - Berdasarkan diskusi telepon dengan tim *accounting* Vije mengenai penggunaan **VHP (PT Supranusa Sindata)**, integrasi ke sistem kami dapat dilakukan dengan menyesuaikan versi VHP yang digunakan:
      - **Jika VHP Cloud / Web API (VHP-e / REST API):** Website dapat terhubung langsung menggunakan *REST API + API Key* untuk mengirim/menarik data.
      - **Jika VHP Desktop / On-Premise:** Karena berjalan lokal di server/PC kantor tanpa *public API*, website tidak dapat menembak langsung ke PC lokal. Solusinya adalah memanfaatkan koneksi *2-way interface* **Alaric → VHP** yang sudah ada, atau menggunakan mekanisme *export/import* CSV/Excel (*bridge*) untuk data non-kamar.
    - Mohon konfirmasi dari tim IT/Accounting apakah VHP saat ini sudah memiliki **Public REST API / VHP-e** (beserta dokumentasi & API Key), atau apakah alur keuangan cukup melalui **Alaric → VHP**.
2. **Dari Tim Marketing / Manajemen:**
    - URL tujuan _booking engine_ Alaric (termasuk format parameter UTM jika ada ketentuan khusus dari Alaric).
    - ID Container **Google Tag Manager (GTM-XXXXXXX)**.
    - Aset materi (foto resolusi tinggi, teks copywriting, logo, dan daftar menu restoran).

---

## 3. Estimasi Waktu Pengerjaan, Jadwal Fleksibel & Garansi

### A. Tahapan Pengerjaan (3–4 Minggu Development)

- **Minggu 1:** Setup arsitektur, desain UI/UX konsep _Quiet Luxury_ (Homepage & halaman utama), serta review awal di `https://vije.synbarra.com`.
- **Minggu 2:** Implementasi seluruh 43 halaman sesuai _flowchart_, integrasi tombol Alaric + UTM _pass-through_, dan optimasi mobile-first.
- **Minggu 3:** Pengembangan Marketing CMS (_Pages, Offers, Gallery, News & Stories_), pemasangan GTM, SEO Hospitality, dan koneksi sistem keuangan.
- **Minggu 4:** Quality Assurance (QA), pengujian kecepatan & tracking, _User Acceptance Test (UAT)_, pelatihan tim marketing, dan serah terima tahap awal (_staging ready_).

### B. Jadwal Fleksibel & Masa Garansi (Sesuai Permintaan)

- **Jadwal Penyerahan Konten Fleksibel:** Kami menyediakan fleksibilitas penuh bagi tim Vije Boutique Resort untuk menyerahkan teks (_copywriting_), foto, dan video final pada **Januari atau Februari**. Selama menunggu materi final, pengembangan struktur, CMS, dan desain tetap berjalan menggunakan _placeholder_ yang rapi di `https://vije.synbarra.com`.
- **Perhitungan Masa Garansi & Pemeliharaan:** Masa garansi dan _maintenance_ (perbaikan _bug_, optimasi performa, dan dukungan teknis SEO) **dihitung sejak tanggal peluncuran konten final (_Go-Live_ resmi)**, bukan sejak tanggal serah terima pertama.

---

## 4. Nilai Investasi

Berdasarkan **Paket 1 (Redesign Visual Saja)** dengan penyesuaian penambahan **Marketing CMS (43 halaman)**, **GTM & UTM Pass-Through**, **Koneksi Sistem Keuangan**, **Pelatihan Tim**, serta **Paket SEO Hospitality & Maintenance**:

| Komponen                                        | Keterangan                                                                                                                                                                                                    |    Biaya (IDR)    |
| :---------------------------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | :---------------: |
| **Paket 1 (Base): Redesign Visual & Front-End** | Redesign _Quiet Luxury_ (Burger Menu), Mobile-First, 43 Halaman sesuai Flowchart, Optimasi Gambar                                                                                                             |   Rp 8.500.000    |
| **Scope Tambahan & Maintenance 1 Tahun**        | Marketing CMS (Pages, Offers, Gallery, News & Stories), Integrasi Alaric + UTM Pass-Through, Koneksi VHP (sesuai ketersediaan API), SEO Hospitality, Pelatihan Tim, & Garansi/Maintenance **1 Tahun (12 Bulan)** sejak _Go-Live_ Konten Final |   Rp 3.500.000    |
| **TOTAL INVESTASI**                             | _(Harga final penyesuaian setelah diskusi bersama manajemen Vije Boutique Resort)_                                                                                                                            | **Rp 12.000.000** |

> **Catatan Domain & Hosting:**
>
> - Biaya pengembangan di atas belum termasuk sewa **Domain & Cloud Hosting** apabila disediakan oleh pihak kami, yaitu sebesar **Rp 2.500.000 / tahun** (perlu diperpanjang setiap tahunnya).
> - Setelah 1 tahun (tahun ke-2 dan seterusnya), **hanya ada biaya perpanjangan domain & hosting tersebut** (tanpa biaya pengembangan ulang).
> - **Apabila pihak Vije Boutique Resort sudah memiliki domain dan hosting sendiri, biaya ini dapat diabaikan (Rp 0).**
> - Selama tahap demo/staging, website dapat diakses **gratis** melalui `https://vije.synbarra.com`.

---

## 5. Skema Termin Pembayaran

Mengingat pengembangan direncanakan mulai pada **pertengahan Desember 2026** dan peluncuran konten final pada **Januari/Februari 2027**, berikut skema termin pembayaran yang kami ajukan:

| Termin                                 | Persentase |  Nominal (IDR)   | Tahapan & Keterangan                                                                                                                                                            |
| :------------------------------------- | :--------: | :--------------: | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Termin 1 (DP Awal)**                 |  **40%**   | **Rp 4.800.000** | Dibayarkan saat persetujuan penawaran (_Kick-off_ pertengahan Desember 2026), sekaligus untuk persiapan infrastruktur dan environment _staging_ (`https://vije.synbarra.com`). |
| **Termin 2 (Staging Ready)**           |  **43%**   | **Rp 5.200.000** | Dibayarkan setelah seluruh 43 halaman, Marketing CMS, integrasi Alaric, & koneksi VHP (jika tersedia API) selesai di _staging_ & siap uji coba (_UAT_).                         |
| **Termin 3 (Pelunasan Akhir)** | **17%** | **Rp 2.000.000** | Dibayarkan maksimal **14–30 hari setelah _Go-Live_ Konten Final** (sebagai masa uji coba _live_), sementara Garansi & _Maintenance_ **1 Tahun (12 Bulan)** tetap berjalan penuh sesuai kontrak/SLA. |

---

Demikian penawaran revisi ini kami sampaikan. Apabila ada poin yang perlu didiskusikan lebih lanjut, kami siap untuk melakukan _meeting_ singkat bersama tim manajemen dan tim keuangan Bapak/Ibu.

Hormat kami,  
**Hasan Arofid**  
Web & Hospitality System Developer  
WhatsApp: +62 881-4959-247 | Website: https://synbarra.com
