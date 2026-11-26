@extends('layouts.app')
@section('judul', $laporan->nama_barang)
@section('konten')
@php $u = auth()->user(); $pelapor = $laporan->pelapor; $milikSaya = $pelapor->id_user === $u->id_user; @endphp
<div class="wadah py-6 md:py-8">
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('beranda') }}" class="tombol-teks"><x-ikon nama="kiri" />Kembali</a>

    @if ($laporan->status === 'dihapus')
        <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-red-200 bg-bahaya-subtle/60 p-4 text-sm text-bahaya" role="alert">
            <x-ikon nama="sampah" class="mt-0.5" />
            <div>
                <p class="font-semibold">Laporan ini sudah dihapus dan tidak tampil untuk pengguna.</p>
                @if ($laporan->logModerasi)
                    <p class="mt-0.5 text-red-800">Alasan: {{ $laporan->logModerasi->labelAlasan() }}@if ($laporan->logModerasi->catatan) · {{ $laporan->logModerasi->catatan }}@endif · oleh {{ $laporan->logModerasi->admin->nama }}, {{ $laporan->logModerasi->created_at->translatedFormat('j M Y H.i') }}</p>
                @endif
            </div>
        </div>
    @endif

    <div class="mt-4 grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="space-y-5">
            {{-- Galeri foto --}}
            <div data-galeri>
                <div class="relative overflow-hidden rounded-xl border border-line bg-white">
                    @if ($laporan->foto->isNotEmpty())
                        <img data-galeri-utama src="{{ $laporan->foto->first()->url() }}" alt="Foto {{ $laporan->nama_barang }}" class="aspect-[16/9] w-full object-cover">
                        <span data-galeri-label class="absolute left-4 top-4 rounded-full bg-white/90 px-2.5 py-1 text-xs font-medium">Foto 1 dari {{ $laporan->foto->count() }}</span>
                    @else
                        <div class="grid aspect-[16/9] place-items-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                            <div class="text-center"><x-ikon nama="gambar" :ukuran="40" class="mx-auto" /><p class="mt-2 text-sm">Pelapor tidak menyertakan foto</p></div>
                        </div>
                    @endif
                </div>
                @if ($laporan->foto->count() > 1)
                    <div class="mt-3 flex gap-3">
                        @foreach ($laporan->foto as $i => $f)
                            <button type="button" data-galeri-thumb data-src="{{ $f->url() }}" class="overflow-hidden rounded-lg border border-line ring-brand {{ $i === 0 ? 'ring-2' : '' }}" aria-label="Lihat foto {{ $i + 1 }}">
                                <img src="{{ $f->url() }}" alt="" class="h-16 w-20 object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="kartu p-5 md:p-6">
                <h2 class="font-bold">Deskripsi &amp; ciri-ciri</h2>
                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-ink-secondary">{{ $laporan->deskripsi }}</p>
            </div>
        </div>

        <aside class="space-y-5">
            <div class="kartu p-5 md:p-6">
                <div class="flex flex-wrap gap-2"><x-lencana-hilang /><x-lencana-status :status="$laporan->status" /></div>
                <h1 class="mt-3 text-2xl font-extrabold leading-tight md:text-[28px]">{{ $laporan->nama_barang }}</h1>
                <dl class="mt-5 space-y-4">
                    @foreach ([
                        ['tag', 'Kategori', $laporan->kategori->nama_kategori],
                        ['lokasi', 'Lokasi hilang', $laporan->lokasiLengkap()],
                        ['kalender', 'Waktu hilang', $laporan->waktu_kejadian->translatedFormat('l, j M Y · H.i') . ' WIB'],
                        ['jam', 'Diposting', $laporan->created_at->translatedFormat('j M Y · H.i') . ' WIB'],
                    ] as [$i, $t, $v])
                        <div class="flex gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-subtle text-brand"><x-ikon :nama="$i" /></span>
                            <div><dt class="text-xs text-ink-muted">{{ $t }}</dt><dd class="text-sm font-semibold">{{ $v }}</dd></div>
                        </div>
                    @endforeach
                </dl>
                @if ($u->isAdmin() && $laporan->status !== 'dihapus')
                    <div class="mt-5 grid grid-cols-2 gap-2 border-t border-line pt-5">
                        <a href="{{ route('admin.laporan.edit', $laporan) }}" class="tombol-garis"><x-ikon nama="pensil" />Ubah</a>
                        <button type="button" class="tombol-garis text-bahaya" data-buka-dialog="dialog-hapus" data-aksi="{{ route('admin.laporan.destroy', $laporan) }}" data-nama="{{ $laporan->nama_barang }}"><x-ikon nama="sampah" />Hapus</button>
                    </div>
                @endif
            </div>

            <div class="kartu p-5 md:p-6">
                <p class="text-xs text-ink-muted">Dilaporkan oleh</p>
                <div class="mt-3 flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-sukses-subtle text-sm font-bold text-sukses">{{ $pelapor->inisial() }}</span>
                    <div>
                        <p class="font-bold">{{ $pelapor->nama }} @if ($milikSaya)<span class="lencana ml-1 bg-brand-subtle text-brand">Kamu</span>@endif</p>
                        <p class="text-xs text-ink-muted">{{ $pelapor->isAdmin() ? 'Admin' : 'Mahasiswa' }} · {{ \Illuminate\Support\Str::mask($pelapor->nim_nip, 'x', -3) }}</p>
                    </div>
                </div>
                @if ($milikSaya)
                    <a href="{{ route('riwayat') }}" class="tombol-garis mt-4 w-full">Lihat di Riwayat Saya</a>
                @elseif ($pelapor->waInternasional() && $laporan->status === 'aktif')
                    <a href="https://wa.me/{{ $pelapor->waInternasional() }}?text={{ rawurlencode('Halo, saya melihat laporan "' . $laporan->nama_barang . '" di TemuDinus.') }}" target="_blank" rel="noopener" class="tombol-utama mt-4 w-full"><x-ikon nama="pesan" />Hubungi via WhatsApp</a>
                @else
                    <p class="mt-4 rounded-lg bg-canvas p-3 text-xs text-ink-muted">Pelapor tidak mencantumkan nomor WhatsApp. Bila menemukan barang ini, serahkan ke Pos Satpam kampus.</p>
                @endif
                <div class="mt-4 flex items-start gap-2 rounded-lg bg-canvas p-3 text-xs text-ink-secondary">
                    <x-ikon nama="perisai" :ukuran="14" class="mt-0.5 text-brand" />
                    Untuk serah terima, minta pemilik menyebutkan ciri yang tidak tertulis di laporan, dan bertemulah di area ramai kampus atau Pos Satpam.
                </div>
            </div>
        </aside>
    </div>
</div>
@if ($u->isAdmin())
    @push('dialog')@include('admin._dialog-hapus')@endpush
@endif
@endsection
