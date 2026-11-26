@extends('layouts.app')
@section('judul', 'Buat Laporan')
@section('konten')
<div class="wadah py-6 md:py-8">
    <a href="{{ route('beranda') }}" class="tombol-teks"><x-ikon nama="kiri" />Kembali ke beranda</a>
    <h1 class="mt-4 text-[28px] font-extrabold">Buat laporan barang hilang</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Isi informasi selengkap mungkin agar laporanmu mudah dikenali warga kampus.</p>

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_380px]">
        <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" class="kartu space-y-8 p-5 md:p-7" novalidate>
            @if ($errors->any())
                {{-- Layar D-06b: validasi gagal --}}
                <div class="flex items-start gap-2.5 rounded-xl border border-red-200 bg-bahaya-subtle/60 p-4 text-sm text-bahaya" role="alert">
                    <x-ikon nama="peringatan" class="mt-0.5" />
                    <div><p class="font-semibold">Laporan belum bisa diterbitkan</p><p class="mt-0.5 text-red-800">Periksa {{ $errors->count() }} isian yang ditandai merah di bawah.</p></div>
                </div>
            @endif

            @include('laporan._form-fields', ['nomor' => [1, 2]])

            <section data-unggah>
                <h2 class="flex items-center gap-2.5 font-bold"><span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-xs text-white">3</span>Foto barang <span class="font-normal text-ink-muted">(opsional, maks. 3)</span></h2>
                <input type="file" name="foto[]" multiple accept="image/jpeg,image/png" data-maks="3" class="sr-only" tabindex="-1" aria-hidden="true">
                <div class="mt-4 flex flex-wrap gap-3">
                    <div data-unggah-daftar class="flex gap-3 empty:hidden"></div>
                    <button type="button" data-unggah-zona class="flex min-h-[86px] flex-1 flex-col items-center justify-center rounded-lg border-2 border-dashed border-line bg-canvas px-4 py-4 text-center transition hover:border-brand">
                        <x-ikon nama="unggah" :ukuran="20" class="text-brand" />
                        <span class="mt-1.5 text-sm font-semibold text-brand">Klik atau seret foto ke sini</span>
                        <span class="text-xs text-ink-muted">JPG/PNG, maks. 5 MB per foto</span>
                    </button>
                </div>
                <p data-unggah-galat class="galat empty:hidden" aria-live="polite"></p>
                @foreach ($errors->get('foto*') as $pesan)<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $pesan[0] }}</p>@endforeach
                @if ($errors->any())<p class="bantuan">Foto perlu dipilih ulang setelah validasi gagal.</p>@endif
            </section>

            <div class="border-t border-line pt-5">
                <label class="flex items-start gap-2.5 text-sm text-ink-secondary">
                    <input type="checkbox" name="pernyataan" value="1" @checked(old('pernyataan')) class="mt-0.5 rounded border-line text-brand focus:ring-brand">
                    Saya menyatakan informasi yang saya berikan benar dan dapat dipertanggungjawabkan.
                </label>
                @error('pernyataan')<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $message }}</p>@enderror
                <div class="mt-5 flex justify-end gap-2">
                    <a href="{{ route('beranda') }}" class="tombol-garis">Batal</a>
                    <button class="tombol-utama" data-kirim="Menerbitkan…">Terbitkan laporan</button>
                </div>
            </div>
            @csrf
        </form>

        <aside class="kartu p-5 md:p-6">
            <h2 class="flex items-center gap-2 font-bold"><x-ikon nama="lampu" class="text-amber-600" />Tips laporan mudah dikenali</h2>
            <ul class="mt-3 space-y-3 text-[13px] text-ink-secondary">
                @foreach (['Gunakan nama barang yang umum dicari, mis. "dompet", "KTM", "earphone".', 'Pilih gedung dan tulis detail ruangan agar orang tahu harus mencari di mana.', 'Unggah foto yang jelas. Tutupi data pribadi seperti nama di KTM.', 'Cantumkan nomor WhatsApp di akunmu agar penemu bisa menghubungimu.'] as $tip)
                    <li class="flex gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand"></span>{{ $tip }}</li>
                @endforeach
            </ul>
        </aside>
    </div>
</div>
@endsection
