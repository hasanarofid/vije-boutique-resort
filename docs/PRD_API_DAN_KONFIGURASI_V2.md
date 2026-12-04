# PRD Konfigurasi API, Token & Environment — Vije Boutique Resort (V2)

Dokumen ini berisi daftar lengkap **API, Token, Key, dan Konfigurasi Environment (`.env`)** yang diperlukan agar sistem **Vije Boutique Resort (PRD V2: Quiet Luxury Website & Marketing CMS)** dapat terhubung penuh dengan layanan eksternal.

---

## 1. Ringkasan Token, Key & Link Portal API

| No | Layanan | Variabel `.env` | Link Portal / Ambil Key | Status |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Alaric Booking Engine** | `ALARIC_BOOKING_URL`, `ALARIC_MODIFY_URL`, `ALARIC_PROPERTY_ID` | Portal / Support Alaric (dari Manajemen) | Wajib (V2) |
| 2 | **Google Tag Manager (GTM)** | `GTM_CONTAINER_ID` (`GTM-XXXXXXX`) | [tagmanager.google.com](https://tagmanager.google.com/) | Wajib (V2) |
| 3 | **Google Analytics 4 (GA4)** | Dikelola di dalam GTM Container | [analytics.google.com](https://analytics.google.com/) | Opsional (via GTM) |
| 4 | **Meta Pixel / Conversions API** | Dikelola di dalam GTM Container | [business.facebook.com/events_manager](https://business.facebook.com/events_manager) | Opsional (via GTM) |
| 5 | **SMTP / Transactional Email** | `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` | [hpanel.hostinger.com](https://hpanel.hostinger.com/) / [app.brevo.com](https://app.brevo.com/) | Wajib (V2) |
| 6 | **Sistem Keuangan Existing** | `FINANCE_API_BASE_URL`, `FINANCE_API_TOKEN`, `FINANCE_WEBHOOK_SECRET` | Dari Tim Keuangan / IT Klien | Menunggu Klien |
| 7 | **Midtrans Payment Gateway** *(Opsional/Future)* | `MIDTRANS_MERCHANT_ID`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SERVER_KEY` | [dashboard.midtrans.com](https://dashboard.midtrans.com/) / [Sandbox](https://dashboard.sandbox.midtrans.com/) | Out-of-Scope V2 (Siap jika diaktifkan) |
| 8 | **Xendit Payment Gateway** *(Alternatif)* | `XENDIT_SECRET_KEY`, `XENDIT_WEBHOOK_TOKEN` | [dashboard.xendit.co](https://dashboard.xendit.co/) | Opsional |
| 9 | **Storage S3 / Cloudflare R2** *(Opsional)* | `FILESYSTEM_DISK`, `AWS_*` | [dash.cloudflare.com](https://dash.cloudflare.com/) / [console.aws.amazon.com](https://console.aws.amazon.com/) | Opsional (Default: `public` local) |

---

## 2. Detail Konfigurasi Per Layanan

### A. Alaric Booking Engine (Wajib)
Digunakan untuk mengarahkan seluruh tombol **Book Now**, **Reserve**, dan **Modify or cancel your booking** ke halaman reservasi Alaric, lengkap dengan *UTM & Click-ID pass-through* (`utm_source`, `utm_medium`, `utm_campaign`, `utm_content`, `utm_term`, `gclid`, `fbclid`).

```env
ALARIC_BOOKING_URL="https://book.alaric.example.com/vije-boutique-resort"
ALARIC_MODIFY_URL="https://book.alaric.example.com/vije-boutique-resort/modify"
ALARIC_PROPERTY_ID=""
```

**Yang perlu diminta ke Alaric / Manajemen:**
1. URL resmi *Direct Booking Engine* Alaric untuk Vije Boutique Resort.
2. URL halaman *Modify / Cancel Booking* (jika terpisah).
3. Konfirmasi apakah Alaric menerima parameter query `checkin`, `checkout`, `adults`, `room_code`, serta `utm_*`, `gclid`, `fbclid`.

---

### B. Google Tag Manager (GTM) & DataLayer (Wajib)
Digunakan untuk *marketing tracking* (GA4, Meta Pixel, Google Ads Conversion) di seluruh 43 halaman.

```env
GTM_CONTAINER_ID="GTM-XXXXXXX"
```

**Yang perlu disiapkan Tim Marketing:**
1. Buat Container GTM baru (Web) untuk `vijeboutiqueresort.com`.
2. Kirimkan **Container ID** (`GTM-XXXXXXX`).
3. Website sudah otomatis menembakkan *DataLayer Events* berikut ke `window.dataLayer`:
   - `click_book_now` (saat tombol Book Now / Reserve diklik, membawa `source_page`, `room_name`, `utm_source`)
   - `view_room` (saat halaman Suites & Villas dibuka)
   - `view_offer` (saat halaman Exclusive Offers dibuka)
   - `submit_newsletter` (saat form newsletter dikirim)
   - `submit_contact` (saat form Contact Us dikirim)

---

### C. SMTP / Transactional Email (Wajib)
Digunakan untuk notifikasi form **Contact Us**, konfirmasi **Email Subscription / Newsletter**, dan reset password admin CMS.

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=concierge@vijeboutiqueresort.com
MAIL_PASSWORD="your-smtp-password"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="concierge@vijeboutiqueresort.com"
MAIL_FROM_NAME="Vije Boutique Resort"
```

---

### D. Koneksi Sistem Keuangan Existing (Menunggu Tim Keuangan Klien)
Sesuai Bagian 5 pada `PRD_VIJE_BOUTIQUE_RESORT_V2.md`, berikut konfigurasi yang disiapkan di `.env` jika sistem keuangan klien menyediakan REST API atau Webhook:

```env
FINANCE_API_ENABLED=false
FINANCE_API_BASE_URL=""
FINANCE_API_AUTH_TYPE="bearer" # bearer | api_key | basic
FINANCE_API_TOKEN=""
FINANCE_WEBHOOK_SECRET=""
```

**Checklist yang perlu diisi Tim Keuangan/IT Klien:**
1. **Endpoint URL** (Sandbox & Production).
2. **Metode Autentikasi** (`Bearer Token`, `X-API-Key`, atau `Basic Auth`).
3. **Skema Payload JSON** yang diharapkan sistem keuangan.
4. **Frekuensi Sinkronisasi** (Real-time Webhook / Cron / Export CSV).

---

## 3. Catatan Keamanan
- **JANGAN PERNAH** melakukan commit file `.env` ke Git repository.
- Gunakan `.env.example` sebagai template, dan simpan token asli hanya di server produksi (`vije.synbarra.com` / `vijeboutiqueresort.com`) serta `.env` lokal.

