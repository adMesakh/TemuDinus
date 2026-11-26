@extends('layouts.auth')
@section('judul', 'Daftar Akun')
@section('konten')
    <a href="{{ route('login') }}" class="tombol-teks mb-6"><x-ikon nama="kiri" />Kembali ke halaman masuk</a>
    <h1 class="text-[28px] font-extrabold">Buat akun TemuDinus</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Daftar dengan email kampus untuk membuat dan memantau laporan.</p>

    <form method="POST" action="{{ route('daftar') }}" class="mt-6 space-y-4" novalidate>
        @csrf
        <x-isian nama="nama" label="Nama lengkap" wajib autocomplete="name" placeholder="Nama sesuai KTM" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-isian nama="nim_nip" label="NIM / NIP" wajib placeholder="A12.2026.07553" required />
            <x-isian nama="no_whatsapp" label="No. WhatsApp" tipe="tel" placeholder="081234567890" bantuan="Opsional, tampil di laporanmu." />
        </div>
        <x-isian nama="email" label="Email kampus" tipe="email" wajib autocomplete="email" placeholder="nim@mhs.dinus.ac.id" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-isian nama="password" label="Kata sandi" tipe="password" wajib autocomplete="new-password" bantuan="Min. 8 karakter, huruf & angka." required />
            <x-isian nama="password_confirmation" label="Ulangi kata sandi" tipe="password" wajib autocomplete="new-password" required />
        </div>
        <button class="tombol-utama w-full py-3" data-kirim="Mendaftarkan…">Daftar</button>
    </form>
    <p class="mt-6 text-center text-sm text-ink-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-brand hover:underline">Masuk</a></p>
@endsection
