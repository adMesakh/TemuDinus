@extends('layouts.app')
@section('judul', 'Ubah Laporan')
@section('konten')
<div class="wadah py-6 md:py-8">
    <a href="{{ route('admin.laporan.index') }}" class="tombol-teks"><x-ikon nama="kiri" />Kembali ke kelola laporan</a>
    <h1 class="mt-4 text-[28px] font-extrabold">Ubah data laporan</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Laporan #{{ $laporan->id_laporan }} oleh {{ $laporan->pelapor->nama }} ({{ $laporan->pelapor->nim_nip }}).</p>

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_380px]">
        <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}" class="kartu space-y-8 p-5 md:p-7" novalidate>
            @if ($errors->any())
                <div class="flex items-start gap-2.5 rounded-xl border border-red-200 bg-bahaya-subtle/60 p-4 text-sm text-bahaya" role="alert">
                    <x-ikon nama="peringatan" class="mt-0.5" /><p class="font-semibold">Perubahan belum disimpan. Periksa isian yang ditandai merah.</p>
                </div>
            @endif
            @include('laporan._form-fields', ['nomor' => [1, 2]])
            <section>
                <h2 class="flex items-center gap-2.5 font-bold"><span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-xs text-white">3</span>Status laporan</h2>
                <x-pilihan class="mt-4 sm:w-1/2" nama="status" label="Status" wajib :opsi="['aktif' => 'Aktif (masih dicari)', 'selesai' => 'Selesai (barang sudah kembali)']" :nilai="$laporan->status" />
            </section>
            <div class="flex justify-end gap-2 border-t border-line pt-5">
                <a href="{{ route('admin.laporan.index') }}" class="tombol-garis">Batal</a>
                <button class="tombol-utama" data-kirim="Menyimpan…">Simpan perubahan</button>
            </div>
            @csrf @method('PUT')
        </form>
        <aside class="kartu overflow-hidden">
            <x-foto-laporan :laporan="$laporan" kelas="h-48 w-full" />
            <div class="p-5 text-sm text-ink-secondary">
                <p class="font-semibold text-ink">Pratinjau laporan saat ini</p>
                <p class="mt-1">Diposting {{ $laporan->created_at->translatedFormat('j M Y, H.i') }} · terakhir diubah {{ $laporan->updated_at->diffForHumans() }}.</p>
                <a href="{{ route('laporan.show', $laporan) }}" class="tombol-teks mt-3">Lihat halaman detail<x-ikon nama="kanan" :ukuran="14" /></a>
            </div>
        </aside>
    </div>
</div>
@endsection
