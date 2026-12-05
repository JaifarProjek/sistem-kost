# SIM-KOST — Sistem Informasi Manajemen Kost

## Deskripsi Aplikasi
**SIM-KOST** adalah aplikasi web berbasis Laravel yang dirancang untuk mempermudah pengelolaan operasional rumah kost secara terpusat. Aplikasi ini menggantikan pencatatan manual dengan sistem terintegrasi untuk memantau ketersediaan kamar, pencatatan penghuni aktif, penerbitan tagihan bulanan, unggah bukti pembayaran oleh penghuni, serta verifikasi pelunasan oleh pemilik/admin kost.

## Fitur Utama
- **Autentikasi & Pembatasan Hak Akses (`RoleMiddleware`):** Login dan registrasi mandiri untuk penghuni dengan pemisahan hak akses antara **Admin** (pengelola kost) dan **User** (penghuni kost).
- **Dashboard Ringkasan:** Menampilkan statistik jumlah kamar, kamar tersedia, penghuni aktif, tagihan belum lunas, serta notifikasi pembayaran yang menunggu verifikasi pada halaman Admin; serta informasi kamar dan pengingat tagihan pada halaman Penghuni.
- **Manajemen Data Kamar (CRUD):** Tambah, ubah, dan hapus data kamar beserta validasi agar kamar yang berstatus `terisi` tidak dapat dihapus.
- **Manajemen Data Penghuni (CRUD):** Penempatan akun penghuni ke kamar tersedia yang otomatis mengubah status kamar menjadi `terisi`, serta mengembalikannya menjadi `tersedia` ketika penghuni keluar.
- **Manajemen Tagihan & Pembayaran (CRUD):** Pembuatan tagihan bulanan oleh Admin (`belum_lunas`), unggah bukti transfer oleh Penghuni (`menunggu_verifikasi`), dan verifikasi pelunasan oleh Admin (`lunas`).

## Teknologi yang Digunakan
- **Backend:** PHP 8.5, Laravel 13
- **Database:** MySQL (`db_sistem_kost`)
- **Frontend:** Blade Template, Bootstrap 5.3 (CDN), Bootstrap Icons
- **Environment Lokal:** Laragon

## Cara Menjalankan Aplikasi
1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone [https://github.com/JaifarProjek/sistem-kost.git](https://github.com/JaifarProjek/sistem-kost.git)
   cd sistem-kost
   ```

2. **Install dependensi Composer:**
   ```bash
   composer install
   ```

3. **Konfigurasi file `.env`:**
   Salin file `.env.example` menjadi `.env`, buat database kosong di MySQL dengan nama `db_sistem_kost`, lalu sesuaikan pengaturan berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_sistem_kost
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate application key dan jalankan migrasi beserta seeder:**
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

5. **Buka aplikasi di browser:**
   Akses melalui Virtual Host Laragon di `http://sistem-kost.test` atau jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`.

### Akun Demo (Hasil Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@kost.test` | `password123` |
| **Penghuni** | `budi@kost.test` | `password123` |

## Anggota Kelompok
1. **Jaifar** — Inisialisasi proyek, migrasi & seeder `users` dan `kamar`, sistem autentikasi (`AuthController`), proteksi hak akses (`RoleMiddleware`), *Master Layout* Bootstrap 5, Dashboard Admin & Penghuni, serta modul CRUD Kamar (`KamarController`).
2. **Diky** — Migrasi & model Eloquent `penghuni` dan `pembayaran`, modul CRUD Penghuni (`PenghuniController`), serta modul Tagihan, Unggah Bukti Bayar, dan Verifikasi Pembayaran (`PembayaranController`).
