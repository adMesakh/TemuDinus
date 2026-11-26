<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** UC-07 Mengelola Laporan Barang Hilang (Admin). */
class KelolaLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Laporan $laporan;

    protected function setUp(): void
    {
        parent::setUp();
        Kategori::create(['nama_kategori' => 'Dompet']);
        Kategori::create(['nama_kategori' => 'Tas']);
        Lokasi::create(['nama_lokasi' => 'Gedung H']);
        $this->admin = User::factory()->admin()->create();
        $this->laporan = Laporan::create([
            'id_user' => User::factory()->create()->id_user, 'id_kategori' => 1, 'id_lokasi' => 1, 'jenis' => 'hilang',
            'nama_barang' => 'Dompet cokelat', 'deskripsi' => 'Dompet kulit cokelat lipat dua.',
            'waktu_kejadian' => now()->subDay(), 'status' => 'aktif',
        ]);
    }

    public function test_mahasiswa_ditolak_403(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden()->assertSee('Akses ditolak');
    }

    public function test_admin_melihat_daftar_laporan(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('Kelola laporan')->assertSee('Dompet cokelat');
    }

    public function test_admin_menghapus_laporan_dan_mencatat_alasan(): void
    {
        $this->actingAs($this->admin)->delete(route('admin.laporan.destroy', $this->laporan), [
            'alasan' => 'duplikat', 'catatan' => 'Sama dengan laporan #3',
        ])->assertRedirect(route('admin.laporan.index'))->assertSessionHas('sukses', 'Laporan berhasil dihapus.');

        $this->assertSame('dihapus', $this->laporan->fresh()->status);
        $this->assertDatabaseHas('log_moderasi', [
            'id_laporan' => $this->laporan->id_laporan, 'id_admin' => $this->admin->id_user, 'alasan' => 'duplikat',
        ]);
        $this->get('/admin/log-moderasi')->assertSee('Laporan duplikat');
    }

    public function test_hapus_tanpa_alasan_ditolak(): void
    {
        $this->actingAs($this->admin)->delete(route('admin.laporan.destroy', $this->laporan))
            ->assertSessionHasErrors('alasan');
        $this->assertSame('aktif', $this->laporan->fresh()->status);
    }

    public function test_alternatif_3a_admin_memperbarui_laporan(): void
    {
        $this->actingAs($this->admin)->get(route('admin.laporan.edit', $this->laporan))->assertOk();

        $this->put(route('admin.laporan.update', $this->laporan), [
            'nama_barang' => 'Dompet kulit cokelat', 'id_kategori' => 1, 'deskripsi' => 'Dompet kulit, ada gantungan huruf M.',
            'id_lokasi' => 1, 'tanggal' => now()->toDateString(), 'jam' => '10:00', 'status' => 'selesai',
        ])->assertRedirect(route('admin.laporan.index'));

        $l = $this->laporan->fresh();
        $this->assertSame('Dompet kulit cokelat', $l->nama_barang);
        $this->assertSame('selesai', $l->status);
    }

    public function test_perbarui_dengan_data_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin)->put(route('admin.laporan.update', $this->laporan), ['nama_barang' => ''])
            ->assertSessionHasErrors(['nama_barang', 'id_kategori', 'deskripsi', 'tanggal', 'status']);
    }
}
