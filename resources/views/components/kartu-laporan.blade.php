@props(['laporan'])
<a href="{{ route('laporan.show', $laporan) }}" class="group kartu flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-pop focus:outline-none focus-visible:ring-2 focus-visible:ring-brand">
    <div class="relative">
        <x-foto-laporan :laporan="$laporan" kelas="h-[147px] w-full" />
        <x-lencana-hilang class="absolute left-3 top-3 bg-white/95 shadow-sm" />
    </div>
    <div class="flex flex-1 flex-col gap-1.5 p-4">
        <p class="text-micro font-bold uppercase tracking-wider text-ink-muted">{{ $laporan->kategori->nama_kategori }}</p>
        <h3 class="line-clamp-1 font-semibold text-ink group-hover:text-brand">{{ $laporan->nama_barang }}</h3>
        <p class="flex items-center gap-1.5 text-[13px] text-ink-secondary"><x-ikon nama="lokasi" :ukuran="14" class="text-ink-muted" /><span class="line-clamp-1">{{ $laporan->lokasiLengkap() }}</span></p>
        <p class="flex items-center gap-1.5 text-[13px] text-ink-secondary"><x-ikon nama="kalender" :ukuran="14" class="text-ink-muted" />{{ $laporan->waktu_kejadian->translatedFormat('j M Y, H.i') }}</p>
    </div>
</a>
