# Optimasi gambar Vije

Upload foto JPG, PNG, atau WebP statis diproses di server dengan PHP GD dan disimpan sebagai WebP. Foto SEO/Open Graph tetap dalam format yang diunggah agar JPG/PNG dapat dipakai untuk pratinjau sosial. Video, dokumen, dan bukti pembayaran tidak dikonversi.

## Aset yang sudah ada

Jalankan dari root Laravel. Perintah tanpa `--apply` hanya menghitung dan melaporkan hasil:

```bash
php artisan images:optimize assets
php artisan images:optimize assets --apply
npm run build
```

Varian dihasilkan berdampingan dengan aset asli. Commit varian bersama `resources/images-webp.json`; jangan commit `public/build`. Hero dan kartu kamar memakai `srcset`; slide hero kedua dan seterusnya baru dimuat saat pertama dipilih.

## File CMS di produksi

Setelah kode dan aset terpasang, jalankan sebagai akun yang dapat menulis ke `storage/` dan membaca file upload:

```bash
cd /var/www/vije-boutique-resort
php artisan images:optimize uploads
php artisan images:optimize uploads --apply
```

Perintah membuat varian lokal untuk foto lama di folder hero, kamar, promo, menu editorial, dan artikel. URL yang sudah tersimpan di database tidak ditulis ulang; frontend mencocokkan URL lama dengan manifest `storage/app/images-webp.json`. Tidak perlu mem-build ulang frontend setelah menjalankan perintah `uploads`. Gunakan hanya untuk media situs, bukan seluruh arsip WordPress. URL luar dan gambar yang sudah WebP tidak diubah.

**Rollback:** pindahkan `storage/app/images-webp.json` ke nama lain untuk mengembalikan gambar CMS lama. Untuk aset repo, rollback manifest dan build frontend dari release sebelumnya. Jangan hapus file asli saat verifikasi. Verifikasi URL WebP berstatus HTTP 200, `Content-Type: image/webp`, foto lama masih bisa dibuka, dan PHP-FPM dapat membaca manifest serta varian.