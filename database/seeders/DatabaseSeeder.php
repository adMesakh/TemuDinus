<?php

namespace Database\Seeders;

use App\Models\FotoLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Dompet', 'Elektronik', 'Kartu & Dokumen', 'Kunci', 'Tas', 'Buku & Alat Tulis', 'Aksesoris', 'Lainnya'] as $k) {
            Kategori::create(['nama_kategori' => $k]);
        }

        foreach ([
            ['Gedung D', 'Fakultas Ilmu Komputer'], ['Gedung E', null], ['Gedung G', null], ['Gedung H', 'Gedung utama FIK'],
            ['Perpustakaan', 'Gedung Perpustakaan Pusat'], ['Kantin', null], ['Parkiran', 'Parkiran motor & mobil'],
            ['Masjid', null], ['Lapangan', 'Lapangan basket & futsal'], ['Lainnya', 'Area lain di dalam kampus'],
        ] as [$nama, $ket]) {
            Lokasi::create(['nama_lokasi' => $nama, 'keterangan' => $ket]);
        }

        // Akun demo (kata sandi semua: password)
        User::create(['nama' => 'Petugas Keamanan', 'nim_nip' => '0686.11.2001.001', 'email' => 'admin@dinus.ac.id',
            'password' => 'password', 'no_whatsapp' => '081200000001', 'peran' => 'admin']);
        $mesakh = User::create(['nama' => 'Mesakh', 'nim_nip' => 'A12.2026.07553', 'email' => 'a12.2026.07553@mhs.dinus.ac.id',
            'password' => 'password', 'no_whatsapp' => '081234567890']);
        $rizky = User::create(['nama' => 'Rizky Aditya', 'nim_nip' => 'A11.2023.14012', 'email' => 'a11.2023.14012@mhs.dinus.ac.id',
            'password' => 'password', 'no_whatsapp' => '081298765432']);
        $sinta = User::create(['nama' => 'Sinta Amelia', 'nim_nip' => 'A12.2024.07821', 'email' => 'a12.2024.07821@mhs.dinus.ac.id',
            'password' => 'password']);

        $kat = Kategori::pluck('id_kategori', 'nama_kategori');
        $lok = Lokasi::pluck('id_lokasi', 'nama_lokasi');

        // Data contoh mengikuti kartu laporan di desain Figma (D-02 Beranda).
        $data = [
            [$sinta, 'Kartu Tanda Mahasiswa', 'Kartu & Dokumen', 'Kantin', 'Meja dekat kasir', 0, '12:15', 'ktm.jpg',
                'KTM dengan tali lanyard biru bertuliskan UDINUS. Kemungkinan tertinggal saat makan siang di kantin.'],
            [$rizky, 'Dompet cokelat lipat', 'Dompet', 'Gedung H', 'Lantai 3, ruang H.3.4', 0, '10:30', 'dompet-lipat.jpg',
                'Dompet lipat dua warna cokelat, berisi beberapa kartu. Terakhir dibawa saat kuliah pagi di ruang H.3.4.'],
            [$mesakh, 'Dompet kulit cokelat', 'Dompet', 'Gedung H', 'Lantai 3, sekitar ruang H.3.2', 1, '09:50', 'dompet-kulit.jpg',
                'Dompet kulit warna cokelat tua, model lipat dua, ada gantungan kecil berbentuk huruf M. Berisi KTM dan beberapa kartu.'],
            [$sinta, 'Earphone TWS putih', 'Elektronik', 'Perpustakaan', 'Lantai 2, area meja baca', 1, '15:00', 'earphone.jpg',
                'Earphone TWS warna putih dengan casing bulat. Ada stiker kecil di bagian bawah casing.'],
            [$rizky, 'Kunci motor + gantungan', 'Kunci', 'Parkiran', 'Parkiran Gedung E', 2, '08:40', 'kunci-motor.jpg',
                'Kunci motor Honda dengan gantungan tali warna-warni. Hilang di sekitar parkiran Gedung E.'],
            [$mesakh, 'Tas ransel abu-abu', 'Tas', 'Gedung G', 'Ruang G.2.1', 3, '16:20', 'tas-ransel.jpg',
                'Tas ransel abu-abu merek lokal, berisi buku catatan dan botol minum hijau.'],
            [$sinta, 'Buku catatan Basis Data', 'Buku & Alat Tulis', 'Gedung H', 'Ruang H.4.3', 4, '14:10', 'buku-catatan.jpg',
                'Buku spiral sampul biru tua berisi catatan mata kuliah Basis Data. Ada nama di halaman pertama.'],
            [$rizky, 'Jam tangan hitam', 'Aksesoris', 'Lapangan', 'Lapangan basket', 5, '17:30', 'jam-tangan.jpg',
                'Jam tangan analog tali kulit hitam. Dilepas saat bermain basket sore hari.'],
        ];

        Storage::disk('public')->makeDirectory('laporan');
        foreach ($data as [$user, $nama, $k, $l, $detail, $hari, $jam, $foto, $desk]) {
            $waktu = now()->subDays($hari)->setTimeFromTimeString($jam);
            $laporan = Laporan::create([
                'id_user' => $user->id_user, 'id_kategori' => $kat[$k], 'id_lokasi' => $lok[$l],
                'jenis' => 'hilang', 'nama_barang' => $nama, 'deskripsi' => $desk, 'detail_lokasi' => $detail,
                'waktu_kejadian' => $waktu, 'status' => 'aktif',
            ]);
            $laporan->forceFill(['created_at' => $waktu->copy()->addMinutes(11), 'updated_at' => $waktu->copy()->addMinutes(11)])->save();

            $path = 'laporan/contoh-' . $foto;
            Storage::disk('public')->put($path, file_get_contents(__DIR__ . '/foto/' . $foto));
            FotoLaporan::create(['id_laporan' => $laporan->id_laporan, 'path_file' => $path, 'urutan' => 1]);
        }
    }
}
