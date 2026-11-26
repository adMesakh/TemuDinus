# TemuDinus

Sistem Informasi Pelaporan Barang Hilang di Lingkungan UDINUS berbasis web.
Proyek Perangkat Lunak (A12.76706) · Kelompok 4 · Sistem Informasi, Universitas Dian Nuswantoro.

Dibangun sesuai **RTM 1** (proposal), **RTM 2** (perancangan sistem), dan desain UI/UX di Figma.
Cakupan mengikuti **7 use case** yang disepakati tim.

## Fitur per use case

| Kode | Use case | Aktor | Halaman |
| --- | --- | --- | --- |
| UC-01 | Daftar Akun | User | `/daftar` |
| UC-02 | Login (alternatif 6a: email/kata sandi salah; akun dikunci sementara setelah 5x gagal) | User, Admin | `/masuk` |
| UC-03 | Membuat Laporan Barang Hilang (maks. 3 foto JPG/PNG ≤ 5 MB) | User | `/laporan/buat` |
| UC-04 | Melihat Riwayat Laporan Barang Hilang | User, Admin | `/beranda`, `/riwayat-saya` |
| UC-05 | Filter Riwayat Laporan (kata kunci, kategori, rentang tanggal, urutan) | User, Admin | `/beranda?q=…` |
| UC-06 | Melihat Detail Laporan Barang Hilang | User, Admin | `/laporan/{id}` |
| UC-07 | Mengelola Laporan Barang Hilang: hapus + alasan (log moderasi), alternatif 3a ubah data | Admin | `/admin` |

Kebutuhan non-fungsional:

- **NFR-02 (keamanan):** kata sandi di-hash bcrypt, dan middleware `peran` membatasi akses. Selain peran yang diizinkan, akses ditolak dengan 403.
- **NFR-04 (responsif):** tampilan desktop 1440 px dan mobile 390 px, dengan navigasi bawah di ponsel.
- **NFR-01 (kinerja):** indeks gabungan `(status, jenis, created_at)` dan indeks FULLTEXT di MySQL.

## Teknologi

Laravel 11 (PHP 8.2+), Blade, Tailwind CSS 3, Vite, MySQL 8. Arsitektur monolitik berlapis dengan pola MVC (RTM 2, A.1).

## Struktur basis data

Tujuh tabel sesuai kamus data RTM 2 (Lampiran 3):

- `users`, `kategori`, `lokasi`, `laporan`, `foto_laporan`, `log_moderasi` dipakai oleh fitur.
- `tanggapan` sudah dibuat agar skema konsisten dengan class diagram, tetapi fiturnya di luar cakupan 7 use case.

Penghapusan oleh admin memakai soft delete (`status = 'dihapus'`) dan dicatat di `log_moderasi`.

## Cara menjalankan (Laragon / XAMPP)

Prasyarat: PHP 8.2+, Composer, Node.js 18+, MySQL.

```bash
git clone https://github.com/adMesakh/temudinus.git
cd temudinus
composer install
npm install && npm run build
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Buat database `temudinus` di MySQL (lewat phpMyAdmin atau `CREATE DATABASE temudinus;`), lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`. Setelah itu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000.

### Akun demo

Semua akun demo memakai kata sandi `password`.

| Peran | Email |
| --- | --- |
| Admin (Petugas Keamanan) | admin@dinus.ac.id |
| Mahasiswa | a12.2026.07553@mhs.dinus.ac.id |
| Mahasiswa | a11.2023.14012@mhs.dinus.ac.id |

Seeder juga mengisi 8 kategori, 10 lokasi kampus, dan 8 contoh laporan beserta fotonya.

## Pengujian

Pengujian fungsional berbasis black-box, satu berkas per kelompok use case di `tests/Feature`. Tes memakai SQLite in-memory, jadi tidak perlu MySQL.

```bash
php vendor/bin/phpunit
```

## Struktur kode utama

```
app/Http/Controllers/AuthController.php                 UC-01, UC-02
app/Http/Controllers/LaporanController.php              UC-03 s.d. UC-06
app/Http/Controllers/Admin/KelolaLaporanController.php  UC-07
app/Http/Middleware/CekPeran.php                        Hak akses berdasarkan peran
app/Http/Requests/LaporanRequest.php                    Validasi form laporan
app/Models/                                             User, Laporan, Kategori, Lokasi, FotoLaporan, Tanggapan, LogModerasi
database/migrations/                                    Skema sesuai RTM 2
resources/views/                                        Blade (layout, auth, laporan, admin, errors)
resources/css/app.css, tailwind.config.js               Token warna & tipografi dari Figma
```
