<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') · TemuDinus</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="grid min-h-screen lg:grid-cols-[39%_1fr]">
        {{-- Panel kiri biru (layar D-01) --}}
        <aside class="relative hidden flex-col overflow-hidden bg-brand px-14 py-14 text-white lg:flex">
            <div class="inline-flex w-fit rounded-xl bg-white px-3 py-2"><x-logo /></div>
            <div class="my-auto">
                <h1 class="text-[32px] font-extrabold leading-tight">Barang hilang di kampus? Temukan lebih cepat bersama warga UDINUS.</h1>
                <p class="mt-4 max-w-md text-[15px] text-blue-100">Satu tempat untuk melaporkan dan mencari barang hilang, tanpa harus menggulir grup WhatsApp dan Instagram.</p>
                <div class="mt-10 flex gap-5">
                    @foreach ([['ktm.jpg', 'Kartu & Dokumen', 'Kartu Tanda Mahasiswa', 'Kantin Gedung D', '-rotate-3'], ['earphone.jpg', 'Elektronik', 'Earphone TWS putih', 'Perpustakaan, lantai 2', 'rotate-3 mt-2']] as [$img, $k, $n, $l, $rot])
                        <div class="w-[190px] overflow-hidden rounded-xl bg-white text-ink shadow-pop {{ $rot }}">
                            <div class="relative"><img src="{{ asset('img/' . $img) }}" alt="" class="h-[110px] w-full object-cover"><x-lencana-hilang class="absolute left-2 top-2 bg-white" /></div>
                            <div class="p-3">
                                <p class="text-micro font-bold uppercase tracking-wider text-ink-muted">{{ $k }}</p>
                                <p class="mt-1 text-sm font-semibold">{{ $n }}</p>
                                <p class="mt-1 flex items-center gap-1 text-xs text-ink-secondary"><x-ikon nama="lokasi" :ukuran="12" />{{ $l }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <p class="text-xs text-blue-100">Proyek Perangkat Lunak · Kelompok 4 · Sistem Informasi UDINUS</p>
        </aside>

        <main class="flex flex-col px-5 py-8 sm:px-10">
            <div class="lg:hidden"><x-logo /></div>
            <div class="mx-auto my-auto w-full max-w-[440px] py-10">@yield('konten')</div>
            <p class="text-center text-xs text-ink-muted">© {{ date('Y') }} TemuDinus · Bantuan · Kebijakan privasi · Hubungi Pos Satpam</p>
        </main>
    </div>
</body>
</html>
