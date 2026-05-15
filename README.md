# Eduplex School Management System

Eduplex adalah sistem manajemen sekolah modern yang dirancang untuk memudahkan interaksi antara guru, siswa, orang tua, dan admin. Sistem ini mencakup berbagai modul mulai dari akademik, keuangan, hingga manajemen asrama.

## Fitur Utama

- **Dashboard Dinamis:** Menampilkan jadwal harian, kursus yang diikuti, dan tugas terbaru langsung dari database.
- **Manajemen Akademik:** Pengelolaan tahun ajaran, kelas, mata pelajaran, dan jadwal pelajaran.
- **Learning Management System (LMS):** Guru dapat mengunggah materi dan tugas, serta siswa dapat melihat progres nilai mereka.
- **Keamanan:** Dilengkapi dengan sistem autentikasi menggunakan Laravel Sanctum untuk API dan middleware untuk perlindungan route di web.
- **Manajemen SDM:** Pengelolaan data guru, staf, presensi pegawai, dan penggajian (payroll).
- **Keuangan:** Pengelolaan biaya SPP (tuition fees), invoice, dan riwayat pembayaran.
- **Layanan Pendukung:** Rekam medis (UKS), manajemen asrama (dormitory), dan catatan Tahfidz.

## Teknologi yang Digunakan

- **Backend:** Laravel 11
- **Database:** MySQL
- **Styling:** Tailwind CSS & Vanilla CSS
- **Environment:** Laravel Sail (Docker)
- **API Auth:** Laravel Sanctum

## Alur Sistem (Workflow)

1. **Autentikasi:** Pengguna harus login terlebih dahulu untuk mengakses dashboard. Tersedia peran Admin, Guru, Siswa, dan Orang Tua.
2. **Akademik:** Admin mengatur tahun ajaran dan kelas. Guru menetapkan jadwal dan memberikan materi/tugas.
3. **Siswa:** Siswa dapat melihat jadwal harian mereka, mengunduh materi, dan memantau tugas yang harus dikerjakan di dashboard.
4. **Guru:** Guru menginput nilai dan kehadiran siswa.
5. **Keuangan:** Admin keuangan mengelola invoice dan memvalidasi pembayaran dari orang tua.

## Cara Menjalankan Project

Pastikan Anda sudah menginstal Docker di komputer Anda.

1. **Clone Repository:**
   ```bash
   git clone <repository-url>
   cd tugas-week-5
   ```

2. **Instal Dependensi:**
   ```bash
   composer install
   npm install
   ```

3. **Jalankan Laravel Sail:**
   ```bash
   ./vendor/bin/sail up -d
   ```

4. **Setup Database & Seeder:**
   Jalankan perintah berikut untuk menyegarkan database dan mengisi data dummy (10+ record untuk setiap entitas utama):
   ```bash
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

5. **Akses Aplikasi:**
   Buka `http://localhost` di browser Anda.
   - **Login Admin:** `admin@example.com` / `password`
   - **Login Siswa:** `taylor@example.com` / `password`

## Dokumentasi API

Sistem ini mendukung API dengan autentikasi Sanctum. Endpoint utama meliputi:
- `POST /api/login`: Mendapatkan token akses.
- `GET /api/user`: Mendapatkan data pengguna yang sedang login.
- `GET /api/student/dashboard`: Mendapatkan ringkasan dashboard siswa.

---
Dikembangkan untuk Tugas Week 5 - Eduplex System.
