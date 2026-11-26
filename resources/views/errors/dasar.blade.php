<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judulGalat }} · TemuDinus</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center px-5">
    <div class="max-w-md text-center">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full {{ $kode === '403' ? 'bg-bahaya-subtle text-bahaya' : 'bg-netral-subtle text-ink-muted' }}"><x-ikon :nama="$ikon" :ukuran="28" /></span>
        <p class="mt-5 text-sm font-bold text-ink-muted">Kode {{ $kode }}</p>
        <h1 class="mt-1 text-2xl font-extrabold">{{ $judulGalat }}</h1>
        <p class="mt-2 text-[15px] text-ink-muted">{{ $isi }}</p>
        <div class="mt-6 flex justify-center gap-2">
            <a href="{{ url('/') }}" class="tombol-utama"><x-ikon nama="beranda" />Ke beranda</a>
            <a href="javascript:history.back()" class="tombol-garis">Kembali</a>
        </div>
    </div>
</body>
</html>
