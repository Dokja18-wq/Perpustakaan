# App Perpustakaan Digital Kampus

Aplikasi manajemen perpustakaan berbasis Laravel 12 yang mencakup manajemen Buku, Kategori, Anggota, Peminjaman, Autentikasi berbasis Session & Role, REST API, serta Dashboard & Laporan yang mengonsumsi API internal.

## Prasyarat
- PHP >= 8.2
- Composer
- MySQL / MariaDB

## Instalasi & Setup

1. **Clone repository**
   ```bash
   git clone <url-repository> app-perpustakaan
   cd app-perpustakaan
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Setup file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di `.env`, dan pastikan variabel berikut sudah terisi:
   ```env
   INTERNAL_API_URL=http://127.0.0.1:8011
   APP_FAKER_LOCALE=id_ID
   ```

4. **Migrasi & Seeding Database**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Seeder akan mengisi data awal:
   - 3 User (`admin@pens.ac.id`, `petugas1@pens.ac.id`, `petugas2@pens.ac.id` — password: `password`)
   - 5 Kategori
   - 20 Buku (data bergaya Indonesia)
   - 15 Anggota (email `@pens.ac.id`)
   - 10 Transaksi Peminjaman

## Menjalankan Aplikasi (Dua Server)

Karena `php artisan serve` memproses satu request per waktu, jalankan **dua instance server** di terminal terpisah agar Dashboard dan Laporan dapat memanggil API internal tanpa deadlock:

- **Terminal 1 (Server Utama untuk Browser):**
  ```bash
  php artisan serve --port=8000
  ```
- **Terminal 2 (Server Khusus API Internal):**
  ```bash
  php artisan serve --port=8011
  ```

Buka aplikasi di browser: `http://127.0.0.1:8000`

## Dokumentasi Tambahan
- [API.md](API.md) — Dokumentasi lengkap 11 endpoint REST API.
- [DEMO.md](DEMO.md) — Skenario demo aplikasi untuk UAS.
