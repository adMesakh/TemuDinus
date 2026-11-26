@extends('layouts.app')
@section('judul', 'Riwayat Laporan')
@section('konten')
@php
    $katTerpilih = collect($filter['kategori'] ?? [])->map(fn ($v) => (int) $v)->all();
    $namaKat = $kategori->whereIn('id_kategori', $katTerpilih)->pluck('nama_kategori');
    $labelKat = $namaKat->isEmpty() ? 'Semua' : ($namaKat->count() > 1 ? $namaKat->count() . ' dipilih' : $namaKat->first());
    $dari = $filter['dari'] ?? null; $sampai = $filter['sampai'] ?? null;
    $labelTgl = $dari || $sampai
        ? ($dari ? \Illuminate\Support\Carbon::parse($dari)->translatedFormat('j M') : '…') . ' – ' . ($sampai ? \Illuminate\Support\Carbon::parse($sampai)->translatedFormat('j M Y') : 'sekarang')
        : 'Semua waktu';
    $urut = $filter['urut'] ?? 'terbaru';
@endphp

{{-- Hero + pencarian --}}
<section class="bg-brand text-white">
    <div class="wadah py-10 md:py-12">
        <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-brand">Pusat informasi barang hilang UDINUS</span>
        <h1 class="mt-3 text-[28px] font-extrabold leading-tight md:text-4xl">Kehilangan barang di kampus?</h1>
        <p class="mt-3 max-w-3xl text-[15px] text-blue-100 md:text-base">Cari laporan barang hilang di lingkungan UDINUS berdasarkan nama, kategori, atau tanggal kejadian.</p>
        <form method="GET" action="{{ route('beranda') }}" class="mt-6 flex max-w-[720px] items-center gap-2 rounded-xl bg-white p-2 shadow-pop" role="search">
            @foreach ($katTerpilih as $k)<input type="hidden" name="kategori[]" value="{{ $k }}">@endforeach
            @if ($dari)<input type="hidden" name="dari" value="{{ $dari }}">@endif
            @if ($sampai)<input type="hidden" name="sampai" value="{{ $sampai }}">@endif
            <input type="hidden" name="urut" value="{{ $urut }}">
            <x-ikon nama="cari" :ukuran="20" class="ml-2 text-ink-muted" />
            <label for="q" class="sr-only">Kata kunci</label>
            <input id="q" name="q" value="{{ $filter['q'] ?? '' }}" maxlength="100" placeholder="Cari nama barang, mis. dompet, KTM, kunci motor…"
                class="min-w-0 flex-1 border-0 px-1 py-2 text-[15px] text-ink placeholder:text-slate-400 focus:ring-0">
            <button class="tombol-utama">Cari</button>
        </form>
    </div>
</section>

<section class="wadah py-8">
    {{-- Baris filter (UC-05) --}}
    <form method="GET" action="{{ route('beranda') }}" class="flex flex-wrap items-center justify-between gap-3" id="form-filter">
        @if (! empty($filter['q']))<input type="hidden" name="q" value="{{ $filter['q'] }}">@endif
        <div class="flex items-center gap-1 rounded-xl bg-netral-subtle p-1 text-sm">
            <span class="rounded-lg bg-white px-3.5 py-2 font-semibold shadow-raised">Laporan aktif <span class="ml-1 rounded-full bg-brand-subtle px-2 py-0.5 text-xs text-brand">{{ $laporan->total() }}</span></span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="relative" data-menu>
                <button type="button" data-menu-tombol aria-expanded="false" class="chip-filter {{ $namaKat->isNotEmpty() ? 'border-brand' : '' }}">
                    <x-ikon nama="tag" />Kategori: <strong class="font-semibold text-ink">{{ $labelKat }}</strong><x-ikon nama="bawah" />
                </button>
                <div data-menu-isi class="absolute right-0 z-20 mt-2 hidden w-64 rounded-xl border border-line bg-white p-2 shadow-pop">
                    <p class="px-2 pb-1 pt-1 text-xs font-semibold text-ink-muted">Pilih satu atau lebih kategori</p>
                    @foreach ($kategori as $k)
                        <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-2 text-sm hover:bg-canvas">
                            <input type="checkbox" name="kategori[]" value="{{ $k->id_kategori }}" @checked(in_array($k->id_kategori, $katTerpilih)) class="rounded border-line text-brand focus:ring-brand">
                            {{ $k->nama_kategori }}
                        </label>
                    @endforeach
                    <div class="mt-1 flex justify-between border-t border-line px-1 pt-2">
                        <a href="{{ route('beranda', array_filter(['q' => $filter['q'] ?? null, 'dari' => $dari, 'sampai' => $sampai, 'urut' => $urut])) }}" class="tombol-teks px-1 text-ink-muted">Reset</a>
                        <button class="tombol-utama px-3 py-1.5">Terapkan</button>
                    </div>
                </div>
            </div>

            <div class="relative" data-menu>
                <button type="button" data-menu-tombol aria-expanded="false" class="chip-filter {{ ($dari || $sampai) ? 'border-brand' : '' }} {{ $filterErrors->has('sampai') || $filterErrors->has('dari') ? '!border-bahaya' : '' }}">
                    <x-ikon nama="kalender" />Tanggal: <strong class="font-semibold text-ink">{{ $labelTgl }}</strong><x-ikon nama="bawah" />
                </button>
                <div data-menu-isi class="absolute right-0 z-20 mt-2 hidden w-72 rounded-xl border border-line bg-white p-4 shadow-pop">
                    <p class="text-xs font-semibold text-ink-muted">Tanggal kejadian</p>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <div><label for="dari" class="text-xs text-ink-muted">Dari</label><input id="dari" type="date" name="dari" value="{{ request('dari') }}" max="{{ now()->toDateString() }}" class="isian px-2 py-2 text-[13px]"></div>
                        <div><label for="sampai" class="text-xs text-ink-muted">Sampai</label><input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" max="{{ now()->toDateString() }}" @class(['isian px-2 py-2 text-[13px]', 'isian-galat' => $filterErrors->has('sampai')])></div>
                    </div>
                    @if ($filterErrors->has('sampai') || $filterErrors->has('dari'))
                        <p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $filterErrors->first('sampai') ?: $filterErrors->first('dari') }}</p>
                    @endif
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ([7 => '7 hari terakhir', 30 => '30 hari terakhir'] as $h => $t)
                            <a href="{{ route('beranda', array_filter(['q' => $filter['q'] ?? null, 'kategori' => $katTerpilih, 'urut' => $urut, 'dari' => now()->subDays($h)->toDateString(), 'sampai' => now()->toDateString()])) }}" class="rounded-full border border-line px-2.5 py-1 text-xs font-medium text-ink-secondary hover:border-brand hover:text-brand">{{ $t }}</a>
                        @endforeach
                    </div>
                    <div class="mt-3 flex justify-between border-t border-line pt-3">
                        <a href="{{ route('beranda', array_filter(['q' => $filter['q'] ?? null, 'kategori' => $katTerpilih, 'urut' => $urut])) }}" class="tombol-teks text-ink-muted">Reset</a>
                        <button class="tombol-utama px-3 py-1.5">Terapkan</button>
                    </div>
                </div>
            </div>

            <label class="chip-filter relative pr-1">
                <x-ikon nama="urut" />Urutkan:
                <select name="urut" onchange="this.form.submit()" class="border-0 bg-transparent py-0 pl-0 pr-7 text-sm font-semibold text-ink focus:ring-0">
                    <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($urut === 'terlama')>Terlama</option>
                </select>
            </label>
        </div>
    </form>

    @if ($filterErrors->any())
        <div class="mt-4 flex items-start gap-2 rounded-lg border border-red-200 bg-bahaya-subtle/50 px-4 py-3 text-sm text-bahaya" role="alert">
            <x-ikon nama="peringatan" class="mt-0.5" /><span>{{ $filterErrors->first() }} Filter tersebut diabaikan.</span>
        </div>
    @endif

    <div class="mt-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold">{{ $adaFilter ? 'Hasil pencarian' : 'Laporan terbaru' }}</h2>
            <p class="text-[13px] text-ink-muted">
                @if ($adaFilter)
                    {{ $laporan->total() }} laporan ditemukan
                    @if (! empty($filter['q'])) untuk “<strong class="text-ink">{{ $filter['q'] }}</strong>”@endif
                @else
                    Menampilkan {{ $laporan->total() }} laporan barang hilang yang masih aktif
                @endif
            </p>
        </div>
        @if ($adaFilter)
            <div class="flex flex-wrap items-center gap-2">
                @if (! empty($filter['q']))<span class="lencana bg-brand-subtle text-brand">“{{ $filter['q'] }}”</span>@endif
                @foreach ($namaKat as $n)<span class="lencana bg-brand-subtle text-brand">{{ $n }}</span>@endforeach
                @if ($dari || $sampai)<span class="lencana bg-brand-subtle text-brand">{{ $labelTgl }}</span>@endif
                <a href="{{ route('beranda') }}" class="tombol-teks ml-1"><x-ikon nama="silang" :ukuran="14" />Hapus filter</a>
            </div>
        @endif
    </div>

    @if ($laporan->isEmpty())
        {{-- Alternatif: data tidak ditemukan (layar D-03b) --}}
        <div class="kartu mt-5 flex flex-col items-center px-6 py-14 text-center">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-netral-subtle text-ink-muted"><x-ikon nama="kotak-kosong" :ukuran="26" /></span>
            <h3 class="mt-4 text-lg font-bold">Data tidak ditemukan</h3>
            <p class="mt-1 max-w-md text-sm text-ink-muted">Belum ada laporan yang cocok dengan kata kunci atau filter ini. Coba kata kunci lain, ubah filter, atau buat laporan baru.</p>
            <div class="mt-5 flex flex-wrap justify-center gap-2">
                @if ($adaFilter)<a href="{{ route('beranda') }}" class="tombol-garis">Hapus filter</a>@endif
                @unless (auth()->user()->isAdmin())<a href="{{ route('laporan.create') }}" class="tombol-utama"><x-ikon nama="tambah" />Buat Laporan</a>@endunless
            </div>
        </div>
    @else
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($laporan as $l)<x-kartu-laporan :laporan="$l" />@endforeach
        </div>
        @if ($laporan->hasPages())
            <div class="mt-8">{{ $laporan->onEachSide(1)->links() }}</div>
        @endif
    @endif
</section>
@endsection
