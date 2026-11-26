{{-- Field laporan yang dipakai bersama oleh form Buat Laporan (UC-03) dan Ubah Laporan admin (UC-07). --}}
@php $l = $laporan ?? null; @endphp
<section>
    <h2 class="flex items-center gap-2.5 font-bold"><span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-xs text-white">{{ $nomor[0] }}</span>Informasi barang</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <x-isian nama="nama_barang" label="Nama barang" wajib maxlength="100" placeholder="mis. Dompet kulit cokelat" :nilai="$l?->nama_barang" />
        <x-pilihan nama="id_kategori" label="Kategori" wajib kosong="Pilih kategori" :opsi="$kategori->pluck('nama_kategori', 'id_kategori')" :nilai="$l?->id_kategori" />
        <div class="sm:col-span-2">
            <label for="deskripsi" class="label">Deskripsi &amp; ciri-ciri <span class="text-bahaya">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" placeholder="Warna, merek, isi, atau tanda khusus yang membantu orang mengenali barang ini."
                @class(['isian', 'isian-galat' => $errors->has('deskripsi')])>{{ old('deskripsi', $l?->deskripsi) }}</textarea>
            @error('deskripsi')<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $message }}</p>@else<p class="bantuan">Tip: tulis ciri umum saja. Simpan ciri rahasia (mis. isi dompet) untuk verifikasi saat serah terima.</p>@enderror
        </div>
    </div>
</section>

<section>
    <h2 class="flex items-center gap-2.5 font-bold"><span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-xs text-white">{{ $nomor[1] }}</span>Waktu &amp; lokasi kejadian</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <x-pilihan nama="id_lokasi" label="Gedung / area" wajib kosong="Pilih gedung atau area" :opsi="$lokasi->pluck('nama_lokasi', 'id_lokasi')" :nilai="$l?->id_lokasi" />
        <x-isian nama="detail_lokasi" label="Detail lokasi" maxlength="150" placeholder="mis. Lantai 3, sekitar ruang H.3.2" :nilai="$l?->detail_lokasi" />
        <x-isian nama="tanggal" label="Tanggal kejadian" tipe="date" wajib :max="now()->toDateString()" :nilai="$l?->waktu_kejadian?->toDateString()" />
        <x-isian nama="jam" label="Perkiraan jam" tipe="time" :nilai="$l?->waktu_kejadian?->format('H:i')" bantuan="Opsional." />
    </div>
</section>
