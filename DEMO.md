# Skenario Demo Aplikasi Perpustakaan (UAS)

Pastikan dua server berjalan sebelum memulai demo:
- Terminal 1: `php artisan serve --port=8000`
- Terminal 2: `php artisan serve --port=8011`

## Urutan Langkah Demo

1. **Login**
   - Buka `http://127.0.0.1:8000/login`.
   - Login sebagai admin (`admin@pens.ac.id` / `password`).
   - Pastikan redirect langsung ke halaman Dashboard (`/`) dan nama **Bambang Sutrisno (Admin)** tampil di navbar.

2. **Tampilkan Dashboard**
   - Tunjukkan 3 kartu statistik: **Total Buku** (20), **Total Anggota** (15), dan **Peminjaman Aktif** (sesuai data seeder).
   - Jelaskan bahwa data diambil melalui `Http::get()` ke `GET /api/stats` pada server port `8011`.

3. **Tambah Kategori**
   - Buka menu **Kategori** -> klik **Tambah Kategori**.
   - Isi nama kategori baru (misalnya `Biografi`) dan deskripsi, lalu simpan.

4. **Tambah Buku**
   - Buka menu **Buku** -> klik **Tambah Buku**.
   - Isi data buku baru, pilih kategori yang baru dibuat, dan simpan.
   - Tunjukkan bahwa pagination di halaman `/books` tampil rapi.

5. **Tambah Anggota**
   - Buka menu **Anggota** -> klik **Tambah Anggota**.
   - Isi data mahasiswa baru (nama, NIM, email, nomor telepon, alamat, status `aktif`) lalu simpan.

6. **Buat Peminjaman**
   - Buka menu **Peminjaman** -> klik **Tambah Peminjaman**.
   - Pilih anggota yang baru dibuat dan minimal 1 buku, tentukan tanggal pinjam & tanggal kembali, lalu simpan.

7. **Lihat Daftar Peminjaman Aktif**
   - Tunjukkan transaksi peminjaman yang baru dibuat muncul di daftar peminjaman dengan status `Dipinjam`.

8. **Proses Pengembalian**
   - Klik tombol **Kembalikan** pada transaksi peminjaman tersebut.
   - Pastikan status berubah menjadi `Dikembalikan` dan `tanggal_dikembalikan` terisi tanggal hari ini.

9. **Tampilkan Laporan**
   - Buka menu **Laporan** (`/loans/report`).
   - Tunjukkan tabel laporan transaksi yang diambil langsung dari `GET /api/loans` beserta navigasi halamannya.

10. **Demo API di Postman**
    - Tunjukkan request `GET /api/books`, `POST /api/books` (201 & 422), `GET /api/members`, `GET /api/loans`, `PUT /api/loans/{id}/kembalikan`, dan `GET /api/stats` dengan header `Accept: application/json`.
