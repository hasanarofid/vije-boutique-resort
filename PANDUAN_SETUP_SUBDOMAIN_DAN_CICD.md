# Panduan Setup Subdomain (`vije.synbarra.com`) & CI/CD GitHub

Dokumen ini berisi panduan langkah demi langkah untuk:
1. Menghubungkan subdomain demo **`vije.synbarra.com`** ke server hosting.
2. Menghubungkan proyek ke repository GitHub baru: **`https://github.com/hasanarofid/vije-boutique-resort.git`**.
3. Mengatur **CI/CD otomatis** menggunakan **GitHub Actions** agar setiap kali ada `git push` ke branch `main`, kode dan hasil build (`public/build`) otomatis ter-deploy ke server.

---

## Bagian 1: Setup Subdomain `vije.synbarra.com`

### 1.1. Pengaturan DNS (Cloudflare / DNS Manager `synbarra.com`)
1. Login ke dashboard DNS tempat domain `synbarra.com` dikelola (misalnya Cloudflare atau cPanel Zone Editor).
2. Tambahkan record baru:
   - **Type:** `A` (atau `CNAME` jika diarahkan ke domain utama server)
   - **Name:** `vije`
   - **IPv4 Address / Target:** Masukkan **IP Address Server Hosting** Anda.
   - **TTL:** Auto / 300.
   - *(Jika pakai Cloudflare, aktifkan Proxy / awan oranye atau matikan sementara saat generate SSL).*

### 1.2. Pembuatan Subdomain di Hosting (cPanel / CyberPanel / aaPanel)
1. Login ke panel hosting Anda.
2. Masuk ke menu **Domains / Subdomains**.
3. Buat subdomain baru:
   - **Subdomain:** `vije.synbarra.com`
   - **Document Root:** Arahkan ke folder `public` dari proyek Laravel Anda, misalnya:
     `/home/username/vije.synbarra.com/public`
4. Aktifkan **SSL/TLS (Let's Encrypt / AutoSSL)** untuk `vije.synbarra.com` agar dapat diakses melalui `https://vije.synbarra.com`.

---

## Bagian 2: Setup Repository GitHub Baru

Jika proyek lokal saat ini masih terhubung ke remote lama, arahkan ke repository baru:

```bash
# 1. Cek remote saat ini
git remote -v

# 2. Ganti URL remote origin ke repo baru
git remote set-url origin https://github.com/hasanarofid/vije-boutique-resort.git
# (Atau jika menggunakan SSH: git@github.com:hasanarofid/vije-boutique-resort.git)

# 3. Pastikan branch utama bernama main
git branch -M main

# 4. Push pertama kali ke repo baru
git push -u origin main
```

---

## Bagian 3: Setup CI/CD Otomatis (GitHub Actions ke Server Hosting)

Dengan GitHub Actions, Anda tidak perlu lagi upload `public/build` secara manual via FTP. Setiap kali Anda `git push origin main`, GitHub akan otomatis menjalankan `npm run build` dan mengirim file ke server via **FTP/SFTP** atau **SSH**.

### 3.1. Tambahkan Secrets di GitHub Repository
Buka repository **`https://github.com/hasanarofid/vije-boutique-resort`** di GitHub:
1. Masuk ke **Settings** > **Secrets and variables** > **Actions**.
2. Klik **New repository secret** dan tambahkan variabel berikut:
   - `FTP_SERVER` : Hostname atau IP server hosting (misal: `ftp.synbarra.com` atau IP server).
   - `FTP_USERNAME` : Username akun FTP/SFTP yang mengarah ke folder `/home/username/vije.synbarra.com`.
   - `FTP_PASSWORD` : Password akun FTP/SFTP.

### 3.2. Buat File Workflow GitHub Actions
Buat file baru di dalam proyek pada path:
`.github/workflows/deploy.yml`

Isi dengan konfigurasi berikut:

```yaml
name: Deploy Vije Boutique Resort to Staging

on:
  push:
    branches:
      - main

jobs:
  build-and-deploy:
    runs-on: ubuntu-latest

    steps:
      - name: Checkout repository
        uses: actions/checkout@v4

      - name: Setup Node.js
        uses: actions/setup-node@v4
        with:
          node-version: '20'
          cache: 'npm'

      - name: Install NPM dependencies & Build Assets
        run: |
          npm ci
          npm run build

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          tools: composer:v2

      - name: Install Composer dependencies
        run: composer install --no-dev --optimize-autoloader --no-interaction

      - name: Deploy via FTP/FTPS
        uses: SamKirkland/FTP-Deploy-Action@v4.3.5
        with:
          server: ${{ secrets.FTP_SERVER }}
          username: ${{ secrets.FTP_USERNAME }}
          password: ${{ secrets.FTP_PASSWORD }}
          server-dir: ./
          exclude: |
            **/.git*
            **/.git*/**
            **/node_modules/**
            **/.env
            **/storage/*.key
```

### 3.3. Catatan Penting Saat Deploy Pertama Kali
1. **File `.env` di Server:** Karena `.env` di-exclude dari GitHub Actions demi keamanan, buat file `.env` secara manual di server hosting (copy dari `.env.example`), lalu isi konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL=https://vije.synbarra.com`.
2. **Generate App Key & Storage Link:** Jalankan perintah berikut satu kali melalui Terminal/SSH di hosting:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --force
   ```
3. **Verifikasi:** Setelah setup selesai, lakukan `git push origin main`. Pantau prosesnya di tab **Actions** pada repository GitHub Anda. Jika hijau (berhasil), buka `https://vije.synbarra.com`.
