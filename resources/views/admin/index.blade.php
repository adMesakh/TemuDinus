@extends('layouts.app')
@section('judul', 'Kelola Laporan')
@section('konten')
<div class="wadah py-6 md:py-8">
    <p class="text-xs font-semibold uppercase tracking-wider text-brand">Dashboard admin</p>
    <h1 class="mt-1 text-[28px] font-extrabold">Kelola laporan</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Tinjau laporan barang hilang, perbarui data, atau hapus laporan yang tidak valid.</p>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([['aktivitas', 'bg-brand-subtle text-brand', $statistik['aktif'], 'Laporan aktif'], ['dokumen', 'bg-amber-100 text-amber-700', $statistik['baru'], 'Baru 7 hari terakhir'], ['cek', 'bg-sukses-subtle text-sukses', $statistik['selesai'], 'Selesai'], ['sampah', 'bg-bahaya-subtle text-bahaya', $statistik['dihapus'], 'Dihapus admin']] as [$i, $w, $n, $t])
            <div class="kartu flex items-center gap-4 p-5">
                <span class="grid h-11 w-11 place-items-center rounded-lg {{ $w }}"><x-ikon :nama="$i" :ukuran="20" /></span>
                <div><p class="text-2xl font-extrabold leading-none">{{ $n }}</p><p class="mt-1 text-[13px] text-ink-muted">{{ $t }}</p></div>
            </div>
        @endforeach
    </div>

    <div class="kartu mt-6 overflow-hidden">
        <form method="GET" class="flex flex-wrap items-center gap-3 border-b border-line p-4">
            <div class="relative min-w-[220px] flex-1">
                <x-ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted" />
                <label for="q" class="sr-only">Cari</label>
                <input id="q" name="q" value="{{ $q }}" placeholder="Cari barang, deskripsi, nama atau NIM pelapor…" class="isian pl-9">
            </div>
            <label class="sr-only" for="f-kategori">Kategori</label>
            <select id="f-kategori" name="kategori" class="isian w-auto pr-9">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach
            </select>
            <label class="sr-only" for="f-status">Status</label>
            <select id="f-status" name="status" class="isian w-auto pr-9">
                <option value="">Aktif &amp; selesai</option>
                @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai', 'dihapus' => 'Dihapus'] as $v => $t)<option value="{{ $v }}" @selected($status === $v)>{{ $t }}</option>@endforeach
            </select>
            <button class="tombol-utama"><x-ikon nama="saring" />Terapkan</button>
            @if ($q || $status || request('kategori'))<a href="{{ route('admin.laporan.index') }}" class="tombol-teks">Reset</a>@endif
        </form>

        @if ($laporan->isEmpty())
            <div class="flex flex-col items-center px-6 py-14 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-netral-subtle text-ink-muted"><x-ikon nama="kotak-kosong" :ukuran="26" /></span>
                <h3 class="mt-4 font-bold">Data tidak ditemukan</h3>
                <p class="mt-1 text-sm text-ink-muted">Tidak ada laporan yang cocok dengan pencarian ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-sm">
                    <thead class="bg-canvas text-left text-micro font-bold uppercase tracking-wider text-ink-muted">
                        <tr><th class="px-5 py-3">Barang</th><th class="px-3 py-3">Pelapor</th><th class="px-3 py-3">Kejadian</th><th class="px-3 py-3">Diposting</th><th class="px-3 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($laporan as $l)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <x-foto-laporan :laporan="$l" kelas="h-11 w-11 rounded-lg" />
                                        <div class="min-w-0">
                                            <a href="{{ route('laporan.show', $l) }}" class="font-semibold hover:text-brand">{{ $l->nama_barang }}</a>
                                            <p class="text-xs text-ink-muted">#{{ $l->id_laporan }} · {{ $l->kategori->nama_kategori }} · {{ $l->lokasi->nama_lokasi }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5"><p class="font-medium">{{ $l->pelapor->nama }}</p><p class="text-xs text-ink-muted">{{ $l->pelapor->nim_nip }}</p></td>
                                <td class="px-3 py-3.5 text-ink-secondary">{{ $l->waktu_kejadian->translatedFormat('j M Y') }}</td>
                                <td class="px-3 py-3.5 text-ink-secondary">{{ $l->created_at->translatedFormat('j M Y, H.i') }}</td>
                                <td class="px-3 py-3.5"><x-lencana-status :status="$l->status" /></td>
                                <td class="px-5 py-3.5">
                                    <div class="flex justify-end gap-2">
                                        @if ($l->status !== 'dihapus')
                                            <a href="{{ route('admin.laporan.edit', $l) }}" class="tombol-garis px-3 py-2" title="Ubah data laporan"><x-ikon nama="pensil" :ukuran="14" /><span class="sr-only md:not-sr-only">Ubah</span></a>
                                            <button type="button" class="tombol-garis px-3 py-2 text-bahaya hover:bg-bahaya-subtle/50" data-buka-dialog="dialog-hapus"
                                                data-aksi="{{ route('admin.laporan.destroy', $l) }}" data-nama="{{ $l->nama_barang }}"><x-ikon nama="sampah" :ukuran="14" /><span class="sr-only md:not-sr-only">Hapus laporan</span></button>
                                        @else
                                            <a href="{{ route('laporan.show', $l) }}" class="tombol-teks">Lihat</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($laporan->hasPages())<div class="border-t border-line px-5 py-3">{{ $laporan->links() }}</div>@endif
        @endif
    </div>
</div>
@push('dialog')@include('admin._dialog-hapus')@endpush
@endsection
