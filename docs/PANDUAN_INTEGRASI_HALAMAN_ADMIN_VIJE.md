# Vije Boutique Resort — Panduan singkat integrasi halaman dan panel admin

**Status 24 Desember 2026:** berdasarkan kode proyek, bukan pemeriksaan situs live. Layout beranda dan kamar sudah disetujui. Foto dan teks masih menunggu persetujuan Bu Ayu dan CR.

## 1. Bagian mana yang bisa diubah dari panel?

Masuk ke [panel admin](https://vije.synbarra.com/admin). Pilih menu sesuai tabel. Setelah menyimpan, periksa halaman publik di desktop dan ponsel. Untuk materi yang belum final, gunakan situs uji atau simpan sebagai Draft jika tersedia.

| Bagian | Menu admin dan cara pakai | Batas saat ini |
|---|---|---|
| Beranda | **Custom Halaman Depan → Website & Hero CMS** (`/admin/pages`). Pilih **Hero Slider** untuk foto utama, teks, dan tombol. Pilih **Editorial** untuk pengantar resort. | Hero Slider beranda berbeda dari foto besar di detail kamar. |
| Our Heritage & Discover Ubud | **Custom Halaman Depan → Menu & Navigasi** (`/admin/menus`). Edit submenu di bawah **Overview**. Tambahkan blok foto, teks, atau video. Pertahankan URL dan klik **Simpan Perubahan**. | Blok tampil berurutan. Belum ada layout khusus satu foto besar dan tiga kartu kecil. Judul dan subjudul bisa diedit; deskripsi pembuka bawaan masih dari kode. |
| Explore Bali | **Menu & Navigasi → Experiences → Explore Bali**. Edit judul, subjudul, dan blok halaman detail. | Judul kartu beranda mengikuti menu aktif. Foto dan deskripsi kartu beranda masih dari kode. Mengganti foto di detail tidak mengganti foto kartu. |
| News & Stories | **Artikel & Stories** (`/admin/posts`). Isi judul, kategori, isi, dan foto utama. Pilih **Draft (Konsep)** sebelum menyimpan. Setelah disetujui, pilih **Published (Tayang)**. | Form artikel baru memilih Published secara default. Hanya artikel Published muncul di daftar dan detail publik. Foto maksimal 2 MB. |
| Kamar | **Resort & Booking → Rooms & Villas** (`/admin/rooms`). Edit tipe kamar, cek kode kamar, isi deskripsi, luas, kapasitas, tipe tempat tidur, harga per malam, dan **Foto Kamar / Villa**. Klik **Perbarui Kamar**. | Foto utama maksimal 4 MB. **Galeri tersimpan** hanya untuk melihat. Belum ada editor galeri atau fasilitas. Harga dan fasilitas tampil di beranda, belum di detail. |
| Exclusive Offers | **Custom Halaman Depan → Exclusive Offers** (`/admin/exclusive-offers`). Isi judul, deskripsi singkat, tujuan, dan foto. Aktifkan section, centang **Publikasikan kartu**, lalu **Simpan Section**. | Maksimal 3 kartu, 300 KB per foto. Kartu beranda dan detail promo terpisah. Menonaktifkan kartu tidak menutup halaman detail. |

**Jika blok tidak berubah:** buka **Kunci Tata Letak** sebelum mengedit. Saat kunci tetap aktif, server mempertahankan seluruh blok lama, termasuk teks dan foto. Simpan perubahan, periksa hasil, lalu kunci kembali.

## 2. Foto baru yang sudah diterapkan di proyek

- **Explore Bali:** kartu beranda memakai `/images/vije-explore-bali.webp` dari backup WordPress Vije. Belum ada pengaturan foto kartu ini di panel.
- **Kamar:** tiga foto galeri diganti langsung dengan foto lebih baru. URL tetap: `/images/rooms/pool-villa-jungle-view-2.jpg`, `/images/rooms/suite-jungle-view-2.jpg`, dan `/images/rooms/suite-jungle-view-3.jpg`. Tidak perlu unggah ulang jika galeri memakai URL tersebut.
- **Cek setelah deploy:** jika kamar memakai foto unggahan `/storage/rooms/`, penggantian aset `/images/rooms/` tidak mengubah foto itu. Beranda mengambil foto pertama galeri jika tersedia, sedangkan detail memakai foto utama. Cek keduanya setelah mengganti foto utama.

## 3. Role dan batas akses

| Role | Menu saat ini | Pembagian kerja yang disarankan |
|---|---|---|
| `super_admin` | Menu admin, User & Roles; pengaturan sistem khusus role ini | Konfigurasi sistem dan pengelolaan hak akses. |
| `admin` | Menu admin termasuk User & Roles | Kelola halaman, kamar, promo, dan cek materi sebelum tayang. |
| `content_manager` | Hanya Artikel & Stories jika tanpa role admin | Siapkan artikel, foto, dan terjemahan. Gunakan Draft saat review. |
| `reservation_staff` | Menu operasional dan CMS, tanpa User & Roles | Cek data kamar, syarat promo, dan tujuan reservasi Alaric. |
| `finance` | Menu operasional dan CMS, tanpa User & Roles | Verifikasi tarif, pajak, biaya layanan, dan aturan pembayaran. |

**Peringatan keamanan:** menu tersembunyi bukan pembatas akses. Saat ini kelima role memakai pemeriksaan akses server yang sama untuk kamar, konten, dan pengelolaan akun. Rute perubahan role juga belum dibatasi khusus admin. Sebelum memberikan akses staf, batasi izin di server untuk tiap tindakan, terutama perubahan role. Pastikan staf tidak bisa mengubah akun atau memberi diri sendiri hak `super_admin`. Uji akses baca dan simpan dengan akun tiap role; tindakan terlarang harus ditolak meski menu tidak terlihat.

## 4. Integrasi berikutnya — belum tersedia

1. **Kamar:** gunakan satu urutan foto untuk beranda dan slider detail. Tambahkan unggah, urutkan, hapus foto, dan edit fasilitas di panel. Tampilkan harga mulai per malam dan fasilitas di detail. Cek kode kamar saat membuka Alaric.
2. **Heritage & Ubud:** gunakan blok yang sudah ada untuk foto utama dan pengantar. Tambahkan kartu foto, judul, dan teks yang bisa diurutkan untuk **Our Values** dan **Things to Do in Ubud**. Bu Ayu dan CR menyetujui materi sebelum tayang.
3. **Explore Bali:** tambahkan foto dan deskripsi singkat khusus kartu beranda di editor submenu. Pertahankan foto detail terpisah.
4. **News & Stories:** gunakan data artikel yang sama untuk layout blog. Tambahkan pilihan artikel unggulan, ringkasan, dan tanggal terbit. Jangan tampilkan Draft.
5. **Exclusive Offers:** gunakan satu data untuk kartu dan detail. Pisahkan status aktif dari pilihan tampil di beranda. Tim reservasi dan finance perlu mengonfirmasi masa berlaku, minimum malam, manfaat, tarif, pajak, pembatalan, dan tautan Alaric. Jangan menganggap angka promo bawaan sebagai ketentuan final.

**Referensi teknis:** [rute dan role](../routes/web.php) · [menu admin](../resources/js/Layouts/AdminLayout.vue) · [beranda](../app/Http/Controllers/HomeController.php) · [halaman detail](../app/Http/Controllers/EditorialPageController.php) · [kartu Explore Bali](../resources/js/Components/Hotel/ExperienceShowcase.vue) · [optimasi foto](OPTIMASI_GAMBAR.md).