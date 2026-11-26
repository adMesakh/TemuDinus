@extends('layouts.app')
@section('judul', 'Riwayat Saya')
@section('konten')
<div class="wadah py-6 md:py-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-extrabold">Riwayat laporan saya</h1>
            <p class="mt-1 text-[15px] text-ink-muted">Semua laporan barang hilang yang pernah kamu buat.</p>
        </div>
        <a href="{{ route('laporan.create') }}" class="tombol-utama md:hidden"><x-ikon nama="tambah" />Buat Laporan</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        @foreach ([['dokumen', 'bg-brand-subtle text-brand', $ringkasan['total'], 'Total laporan'], ['aktivitas', 'bg-amber-100 text-amber-700', $ringkasan['aktif'], 'Masih aktif'], ['cek', 'bg-sukses-subtle text-sukses', $ringkasan['selesai'], 'Selesai']] as [$i, $w, $n, $t])
            <div class="kartu flex items-center gap-4 p-5">
                <span class="grid h-11 w-11 place-items-center rounded-lg {{ $w }}"><x-ikon :nama="$i" :ukuran="20" /></span>
                <div><p class="text-2xl font-extrabold leading-none">{{ $n }}</p><p class="mt-1 text-[13px] text-ink-muted">{{ $t }}</p></div>
            </div>
        @endforeach
    </div>

    <div class="kartu mt-6 overflow-hidden">
        <nav class="flex gap-1 overflow-x-auto border-b border-line px-4" aria-label="Saring status">
            @foreach ([null => 'Semua (' . $ringkasan['total'] . ')', 'aktif' => 'Aktif (' . $ringkasan['aktif'] . ')', 'selesai' => 'Selesai (' . $ringkasan['selesai'] . ')', 'dihapus' => 'Dihapus admin (' . $ringkasan['dihapus'] . ')'] as $s => $t)
                <a href="{{ route('riwayat', array_filter(['status' => $s])) }}" @class(['whitespace-nowrap border-b-2 px-2 py-3.5 text-sm font-medium',
                    'border-brand text-brand font-semibold' => $status === ($s ?: null), 'border-transparent text-ink-muted hover:text-ink' => $status !== ($s ?: null)])>{{ $t }}</a>
            @endforeach
        </nav>

        @if ($laporan->isEmpty())
            <div class="flex flex-col items-center px-6 py-14 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-netral-subtle text-ink-muted"><x-ikon nama="kotak-kosong" :ukuran="26" /></span>
                <h3 class="mt-4 font-bold">Data tidak ditemukan</h3>
                <p class="mt-1 text-sm text-ink-muted">Belum ada laporan pada daftar ini.</p>
                <a href="{{ route('laporan.create') }}" class="tombol-utama mt-5"><x-ikon nama="tambah" />Buat Laporan</a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="hidden bg-canvas text-left text-micro font-bold uppercase tracking-wider text-ink-muted md:table-header-group">
                    <tr><th class="px-5 py-3">Barang</th><th class="px-3 py-3">Tanggal kejadian</th><th class="px-3 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($laporan as $l)
                        <tr class="flex flex-wrap items-center gap-x-3 gap-y-2 px-4 py-4 md:table-row md:p-0">
                            <td class="w-full md:w-auto md:px-5 md:py-4">
                                <div class="flex items-center gap-3">
                                    <x-foto-laporan :laporan="$l" kelas="h-11 w-11 rounded-lg" />
                                    <div class="min-w-0">
                                        <p @class(['truncate font-semibold', 'text-ink-muted' => $l->status !== 'aktif'])>{{ $l->nama_barang }}</p>
                                        <p class="flex items-center gap-1 truncate text-xs text-ink-muted"><x-ikon nama="lokasi" :ukuran="12" />{{ $l->lokasiLengkap() }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-ink-secondary md:px-3 md:py-4">{{ $l->waktu_kejadian->translatedFormat('j M Y') }}</td>
                            <td class="md:px-3 md:py-4">
                                <x-lencana-status :status="$l->status" />
                                @if ($l->status === 'dihapus' && $l->logModerasi)<p class="mt-1 text-xs text-ink-muted">{{ $l->logModerasi->labelAlasan() }}</p>@endif
                            </td>
                            <td class="ml-auto md:px-5 md:py-4 md:text-right">
                                @if ($l->status !== 'dihapus')<a href="{{ route('laporan.show', $l) }}" class="tombol-teks">Lihat<x-ikon nama="kanan" :ukuran="14" /></a>@else<span class="text-xs text-ink-muted">Tidak tersedia</span>@endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($laporan->hasPages())<div class="border-t border-line px-5 py-3">{{ $laporan->links() }}</div>@endif
        @endif
    </div>
</div>
@endsection
