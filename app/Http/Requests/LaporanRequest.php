<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi form Buat Laporan (UC-03). Aturan dasar dipakai ulang saat admin memperbarui laporan (UC-07). */
class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public static function aturanDasar(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'min:3', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'detail_lokasi' => ['nullable', 'string', 'max:150'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'jam' => ['nullable', 'date_format:H:i'],
        ];
    }

    public static function pesan(): array
    {
        return [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.min' => 'Nama barang minimal 3 karakter.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',
            'id_kategori.required' => 'Pilih kategori barang.',
            'id_kategori.exists' => 'Kategori tidak dikenal.',
            'deskripsi.required' => 'Deskripsi & ciri-ciri wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter agar barang mudah dikenali.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'id_lokasi.required' => 'Pilih gedung atau area kejadian.',
            'id_lokasi.exists' => 'Lokasi tidak dikenal.',
            'detail_lokasi.max' => 'Detail lokasi maksimal 150 karakter.',
            'tanggal.required' => 'Tanggal kejadian wajib diisi.',
            'tanggal.date_format' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'jam.date_format' => 'Format jam tidak valid, contoh 09.30.',
            'foto.max' => 'Maksimal 3 foto per laporan.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.*.max' => 'Ukuran foto maksimal 5 MB.',
            'pernyataan.accepted' => 'Centang pernyataan bahwa informasi yang kamu berikan benar.',
        ];
    }

    public function rules(): array
    {
        return self::aturanDasar() + [
            'foto' => ['nullable', 'array', 'max:3'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'pernyataan' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return self::pesan();
    }
}
