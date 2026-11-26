@extends('layouts.auth')
@section('judul', 'Masuk')
@section('konten')
    <h1 class="text-[28px] font-extrabold">Masuk ke TemuDinus</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Gunakan akun kampus UDINUS untuk melanjutkan.</p>

    @if (session('sukses'))
        <div class="mt-6 flex items-start gap-2.5 rounded-lg bg-sukses-subtle px-4 py-3 text-sm text-sukses" role="status"><x-ikon nama="cek" class="mt-0.5" />{{ session('sukses') }}</div>
    @endif

    @if (session('terkunci'))
        {{-- Layar D-01d: akun dikunci sementara --}}
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="alert">
            <p class="flex items-center gap-2 font-semibold"><x-ikon nama="gembok" />Akun dikunci sementara</p>
            <p class="mt-1">Terlalu banyak percobaan masuk yang gagal. Coba lagi dalam <strong><span data-hitung-mundur="{{ session('terkunci') }}">{{ session('terkunci') }}</span> detik</strong>.</p>
        </div>
    @elseif ($errors->has('email') && session()->has('sisa_percobaan'))
        {{-- Layar D-01c / Alternatif 6a: masuk gagal --}}
        <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-red-200 bg-bahaya-subtle/60 p-4 text-sm text-bahaya" role="alert">
            <x-ikon nama="peringatan" class="mt-0.5" />
            <div>
                <p class="font-semibold">{{ $errors->first('email') }}</p>
                <p class="mt-0.5 text-red-800">Periksa kembali lalu coba lagi. Sisa percobaan: {{ session('sisa_percobaan') }}.</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('masuk') }}" class="mt-6 space-y-4" novalidate>
        @csrf
        @php $gagalLogin = session()->has('sisa_percobaan'); @endphp
        <div>
            <label for="email" class="label">Email kampus</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autofocus required
                placeholder="nim@mhs.dinus.ac.id" @class(['isian', 'isian-galat' => $errors->has('email') || $errors->has('password')])>
            @if ($errors->has('email') && ! $gagalLogin)<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $errors->first('email') }}</p>@endif
        </div>
        <div>
            <label for="password" class="label">Kata sandi</label>
            <div class="relative">
                <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="••••••••"
                    @class(['isian pr-28', 'isian-galat' => $errors->has('password') || $gagalLogin])>
                <button type="button" data-lihat-sandi="password" class="absolute inset-y-0 right-3 text-xs font-semibold text-brand">Lihat</button>
            </div>
            @error('password')<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-ink-secondary">
            <input type="checkbox" name="ingat" class="rounded border-line text-brand focus:ring-brand"> Ingat saya
        </label>
        <button class="tombol-utama w-full py-3" data-kirim="Memeriksa…" @disabled(session('terkunci'))>Masuk</button>
    </form>

    <div class="mt-5 flex items-start gap-2.5 rounded-lg bg-canvas p-3.5 text-xs text-ink-secondary">
        <x-ikon nama="perisai" class="mt-0.5 text-brand" />
        Hanya akun email kampus (@mhs.dinus.ac.id atau @dinus.ac.id) yang dapat mendaftar dan membuat laporan.
    </div>
    <p class="mt-6 text-center text-sm text-ink-muted">Belum punya akun? <a href="{{ route('daftar') }}" class="font-bold text-brand hover:underline">Daftar sekarang</a></p>
    <p class="mt-3 text-center text-xs text-ink-muted">Petugas keamanan? Masuk dengan akun admin untuk mengelola laporan.</p>
@endsection
