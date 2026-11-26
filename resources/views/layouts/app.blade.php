@php $u = auth()->user(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') · TemuDinus</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col pb-16 md:pb-0">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Lewati ke konten</a>

    {{-- Navbar desktop --}}
    <header class="sticky top-0 z-30 border-b border-line bg-white">
        <div class="wadah flex h-[64px] items-center gap-6 md:h-[72px]">
            <x-logo />
            <nav class="hidden items-center gap-1 md:flex" aria-label="Menu utama">
                @php
                    $menu = $u->isAdmin()
                        ? [['admin.laporan.index', 'Kelola Laporan', 'admin.laporan.*'], ['beranda', 'Riwayat Laporan', 'beranda'], ['admin.log', 'Log Moderasi', 'admin.log']]
                        : [['beranda', 'Beranda', 'beranda'], ['riwayat', 'Riwayat Saya', 'riwayat']];
                @endphp
                @foreach ($menu as [$r, $t, $pola])
                    <a href="{{ route($r) }}" @class(['rounded-lg px-3.5 py-2 text-[15px] font-medium transition',
                        'bg-brand-subtle text-brand font-semibold' => request()->routeIs($pola),
                        'text-ink-secondary hover:bg-netral-subtle hover:text-ink' => ! request()->routeIs($pola)])
                        @if (request()->routeIs($pola)) aria-current="page" @endif>{{ $t }}</a>
                @endforeach
            </nav>
            <div class="ml-auto flex items-center gap-3">
                @unless ($u->isAdmin())
                    <a href="{{ route('laporan.create') }}" class="tombol-utama hidden md:inline-flex"><x-ikon nama="tambah" />Buat Laporan</a>
                @endunless
                <div class="relative" data-menu>
                    <button type="button" data-menu-tombol aria-expanded="false" aria-haspopup="true" class="flex items-center gap-2.5 rounded-lg p-1 pr-2 hover:bg-netral-subtle">
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-subtle text-[13px] font-bold text-brand">{{ $u->inisial() }}</span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-semibold">{{ $u->nama }}</span>
                            <span class="block text-micro text-ink-muted">{{ $u->isAdmin() ? 'Admin' : 'Mahasiswa' }}</span>
                        </span>
                        <x-ikon nama="bawah" class="hidden text-ink-muted sm:block" />
                    </button>
                    <div data-menu-isi class="absolute right-0 mt-2 hidden w-60 overflow-hidden rounded-xl border border-line bg-white py-1 shadow-pop">
                        <div class="border-b border-line px-4 py-3">
                            <p class="text-sm font-semibold">{{ $u->nama }}</p>
                            <p class="truncate text-xs text-ink-muted">{{ $u->email }}</p>
                            <p class="mt-1 text-xs text-ink-muted">{{ $u->labelPeran() }} · {{ $u->nim_nip }}</p>
                        </div>
                        <form method="POST" action="{{ route('keluar') }}">
                            @csrf
                            <button class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-bahaya hover:bg-bahaya-subtle/50"><x-ikon nama="keluar" />Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Notifikasi --}}
    @if (session('sukses'))
        <div data-toast role="status" class="fixed bottom-20 left-1/2 z-50 flex w-[calc(100%-2rem)] max-w-md -translate-x-1/2 items-center gap-3 rounded-xl bg-ink px-4 py-3 text-sm text-white shadow-pop md:bottom-6">
            <span class="grid h-6 w-6 place-items-center rounded-full bg-sukses"><x-ikon nama="centang" :ukuran="14" /></span>
            <span class="flex-1">{{ session('sukses') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-white/70 hover:text-white" aria-label="Tutup"><x-ikon nama="silang" /></button>
        </div>
    @endif

    <main id="konten" class="flex-1">@yield('konten')</main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-line bg-white">
        <div class="wadah py-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <x-logo />
                    <p class="mt-3 text-[13px] text-ink-muted">Pusat informasi barang hilang di lingkungan UDINUS.</p>
                </div>
                <div class="flex gap-6 text-[13px] font-medium text-ink-secondary">
                    <span>Cara kerja</span><span>Kebijakan privasi</span><span>Bantuan</span>
                </div>
            </div>
            <div class="mt-6 flex flex-col justify-between gap-3 border-t border-line pt-6 text-xs text-ink-muted md:flex-row">
                <p>© {{ date('Y') }} TemuDinus · Kelompok 4 Proyek Perangkat Lunak · Universitas Dian Nuswantoro</p>
                <p class="flex items-center gap-1.5"><x-ikon nama="info" :ukuran="14" />Serah terima barang dilakukan langsung antarpengguna atau melalui Pos Satpam kampus.</p>
            </div>
        </div>
    </footer>

    {{-- Navigasi bawah (mobile, NFR-04) --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 grid border-t border-line bg-white md:hidden {{ $u->isAdmin() ? 'grid-cols-3' : 'grid-cols-3' }}" aria-label="Menu bawah">
        @php
            $bawah = $u->isAdmin()
                ? [['admin.laporan.index', 'Kelola', 'dasbor', 'admin.laporan.*'], ['beranda', 'Riwayat', 'daftar', 'beranda'], ['admin.log', 'Log', 'riwayat', 'admin.log']]
                : [['beranda', 'Beranda', 'beranda', 'beranda'], ['laporan.create', 'Buat', 'tambah', 'laporan.create'], ['riwayat', 'Riwayat', 'riwayat', 'riwayat']];
        @endphp
        @foreach ($bawah as [$r, $t, $i, $pola])
            <a href="{{ route($r) }}" @class(['flex flex-col items-center gap-0.5 py-2 text-[11px] font-semibold',
                'text-brand' => request()->routeIs($pola), 'text-ink-muted' => ! request()->routeIs($pola)])>
                @if ($i === 'tambah')
                    <span class="-mt-5 grid h-11 w-11 place-items-center rounded-full bg-brand text-white shadow-pop"><x-ikon nama="tambah" :ukuran="20" /></span>
                @else
                    <x-ikon :nama="$i" :ukuran="20" />
                @endif
                {{ $t }}
            </a>
        @endforeach
    </nav>
    @stack('dialog')
</body>
</html>
