@extends('layouts.app')
@section('judul', 'Laporan Terbit')
@section('konten')
<div class="wadah grid min-h-[60vh] place-items-center py-10">
    <div class="kartu w-full max-w-lg p-6 text-center md:p-8">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sukses-subtle text-sukses"><x-ikon nama="centang" :ukuran="30" /></span>
        <h1 class="mt-4 text-2xl font-extrabold">Laporan berhasil dibuat</h1>
        <p class="mt-1 text-sm text-ink-muted">Laporanmu sudah tampil di beranda dengan status aktif dan bisa dicari warga kampus.</p>
        <div class="mt-6 flex items-center gap-3 rounded-xl border border-line p-3 text-left">
            <x-foto-laporan :laporan="$laporan" kelas="h-16 w-16 rounded-lg" />
            <div class="min-w-0">
                <div class="flex gap-1.5"><x-lencana-hilang /><x-lencana-status status="aktif" /></div>
                <p class="mt-1 truncate font-semibold">{{ $laporan->nama_barang }}</p>
                <p class="truncate text-xs text-ink-muted">{{ $laporan->kategori->nama_kategori }} · {{ $laporan->lokasiLengkap() }}</p>
            </div>
        </div>
        <div class="mt-6 grid gap-2 sm:grid-cols-2">
            <a href="{{ route('laporan.show', $laporan) }}" class="tombol-utama">Lihat laporan</a>
            <a href="{{ route('riwayat') }}" class="tombol-garis">Ke Riwayat Saya</a>
        </div>
        <a href="{{ route('beranda') }}" class="tombol-teks mt-4">Kembali ke beranda</a>
    </div>
</div>
@endsection
