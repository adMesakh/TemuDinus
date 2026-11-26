<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** UC-01 Daftar Akun dan UC-02 Login. */
class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_dan_daftar_tampil(): void
    {
        $this->get('/masuk')->assertOk()->assertSee('Masuk ke TemuDinus');
        $this->get('/daftar')->assertOk()->assertSee('Buat akun TemuDinus');
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/beranda')->assertRedirect('/masuk');
    }

    public function test_daftar_akun_berhasil_lalu_masuk_ke_beranda(): void
    {
        $this->post('/daftar', [
            'nama' => 'Mesakh', 'nim_nip' => 'A12.2026.07553', 'email' => 'A12.2026.07553@mhs.dinus.ac.id',
            'no_whatsapp' => '081234567890', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/beranda')->assertSessionHas('sukses', 'Akun berhasil dibuat. Selamat datang di TemuDinus!');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'a12.2026.07553@mhs.dinus.ac.id', 'peran' => 'mahasiswa']);
    }

    public function test_daftar_menolak_email_non_kampus_dan_data_ganda(): void
    {
        User::factory()->create(['nim_nip' => 'A12.2026.00001']);

        $this->from('/daftar')->post('/daftar', [
            'nama' => 'Tamu', 'nim_nip' => 'A12.2026.00001', 'email' => 'tamu@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'beda12345',
        ])->assertRedirect('/daftar')->assertSessionHasErrors(['nim_nip', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_login_mahasiswa_ke_beranda_dan_admin_ke_dashboard(): void
    {
        $m = User::factory()->create();
        $this->post('/masuk', ['email' => $m->email, 'password' => 'password'])->assertRedirect('/beranda');
        $this->post('/keluar');

        $a = User::factory()->admin()->create();
        $this->post('/masuk', ['email' => $a->email, 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_alternatif_6a_email_atau_kata_sandi_salah(): void
    {
        $m = User::factory()->create();

        $this->from('/masuk')->post('/masuk', ['email' => $m->email, 'password' => 'salah'])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        $this->assertGuest();

        $this->get('/masuk')->assertSee('Email atau kata sandi salah.');
    }

    public function test_akun_dikunci_sementara_setelah_lima_kali_gagal(): void
    {
        $m = User::factory()->create();
        foreach (range(1, 5) as $_) {
            $this->post('/masuk', ['email' => $m->email, 'password' => 'salah']);
        }

        $this->from('/masuk')->post('/masuk', ['email' => $m->email, 'password' => 'password'])
            ->assertSessionHas('terkunci');
        $this->assertGuest();
    }
}
