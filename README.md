# Aplikasi Pengolahan Nilai LJK (CodeIgniter 4)

Aplikasi web untuk mengolah nilai hasil Lembar Jawaban Komputer (LJK) dengan fitur import/export Excel dan sistem autentikasi 3 role.

## Fitur Utama
- **Sistem Login**: Admin (Akademik), Guru Mapel, dan Siswa.
- **Data Siswa**: Manajemen data siswa (CRUD).
- **Import Nilai**: Upload file Excel hasil LJK menggunakan PhpSpreadsheet.
- **Export Laporan**: Generate laporan nilai per kelas & mapel ke format Excel.
- **Dashboard Analisis**: Menampilkan ranking 5 besar dan rata-rata nilai per kelas.
- **Security**: CSRF Protection, Password Hashing (Bcrypt), dan Session Auth.

## Persyaratan Sistem
- PHP >= 8.1
- MySQL / MariaDB
- Composer
- Ekstensi PHP: `intl`, `mbstring`, `mysqli`

## Cara Instalasi

1. **Clone atau Extract** project ini ke direktori server Anda (misal: `htdocs/korektor`).
2. **Install Dependensi** melalui terminal di folder project:
   ```bash
   composer install
   ```
3. **Konfigurasi Database**:
   - Buat database baru di phpMyAdmin bernama `korektor_db` (jika belum ada).
   - Import file `database.sql` yang tersedia di root folder (ini akan membuat tabel `users`, `siswa`, `nilai`, `jadwal`, `instansi`).
4. **Konfigurasi Environment**:
   - Buka file `.env` di root folder.
   - Sesuaikan `app.baseURL` jika perlu (default: `http://localhost/korektor/public/`).
   - Sesuaikan kredensial database (`database.default.username`, `database.default.password`). Default XAMPP biasanya user `root` password kosong.
5. **Jalankan Aplikasi**:
   - Buka di browser: `http://localhost/korektor/public/`
   - Atau gunakan spark: `php spark serve`

## Akun Default
- **Admin**: `admin` / `password123`
- **Guru**: `guru` / `password123`
- **Siswa**: Buat akun role `siswa` lewat menu **Manajemen User** (atau insert ke tabel `users`), lalu login memakai `username` dan `password` yang dibuat.

## Format Import Excel
File Excel untuk import harus memiliki struktur kolom sebagai berikut:
1. Kolom A: `no_ujian`
2. Kolom B: `benar`
3. Kolom C: `salah`
4. Kolom D: `nilai_akhir`
*Baris pertama adalah header.*

## Troubleshooting

### Error `DatabaseException #1146 Table 'korektor_db.users' doesn't exist`
Artinya database `korektor_db` ada, tapi tabelnya belum dibuat. Solusi:
- Import `database.sql` ke database `korektor_db` lewat phpMyAdmin.
- Pastikan aplikasi mengarah ke database yang benar di `.env`:
  - `database.default.database = korektor_db`
  - `database.default.username = root`
  - `database.default.password =` (kosong, jika default XAMPP)

---
Dibuat dengan ❤️ menggunakan CodeIgniter 4 dan AdminLTE.
