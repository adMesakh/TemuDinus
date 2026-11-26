<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Batas percobaan login sebelum akun dikunci sementara (layar D-01d). */
    private const MAKS_PERCOBAAN = 5;

    public function formMasuk(): View
    {
        return view('auth.masuk');
    }

    // UC-02 Login
    public function masuk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email kampus wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $kunci = Str::lower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            return back()->withInput($request->only('email'))
                ->with('terkunci', RateLimiter::availableIn($kunci));
        }

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            RateLimiter::hit($kunci, 60);
            $sisa = RateLimiter::remaining($kunci, self::MAKS_PERCOBAAN);

            // Alternatif 6a: email atau kata sandi salah
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->with('sisa_percobaan', $sisa);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        // Menampilkan beranda sesuai peran aktor
        return $request->user()->isAdmin()
            ? redirect()->intended(route('admin.laporan.index'))
            : redirect()->intended(route('beranda'));
    }

    public function formDaftar(): View
    {
        return view('auth.daftar');
    }

    // UC-01 Daftar Akun
    public function daftar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim_nip' => ['required', 'string', 'max:20', 'unique:users,nim_nip'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email', 'regex:/@(mhs\.)?dinus\.ac\.id$/i'],
            'no_whatsapp' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nim_nip.required' => 'NIM/NIP wajib diisi.',
            'nim_nip.unique' => 'NIM/NIP ini sudah terdaftar.',
            'email.required' => 'Email kampus wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'email.regex' => 'Gunakan email kampus (@mhs.dinus.ac.id atau @dinus.ac.id).',
            'no_whatsapp.regex' => 'Nomor WhatsApp tidak valid, contoh: 081234567890.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus memuat huruf.',
            'password.numbers' => 'Kata sandi harus memuat angka.',
        ]);

        $data['email'] = Str::lower($data['email']);
        $user = User::create($data + ['peran' => 'mahasiswa']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('sukses', 'Akun berhasil dibuat. Selamat datang di TemuDinus!');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Kamu sudah keluar.');
    }
}
