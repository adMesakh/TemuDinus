<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** UC-03 Membuat Laporan, UC-04 Riwayat, UC-05 Filter, UC-06 Detail. */
class LaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['Dompet', 'Elektronik', 'Kunci'] as $k) {
            Kategori::create(['nama_kategori' => $k]);
        }
        foreach (['Gedung H', 'Perpustakaan'] as $l) {
            Lokasi::create(['nama_lokasi' => $l]);
        }
        $this->user = User::factory()->create();
    }

    private function laporan(array $data = []): Laporan
    {
        return Laporan::create($data + [
            'id_user' => $this->user->id_user, 'id_kategori' => 1, 'id_lokasi' => 1, 'jenis' => 'hilang',
            'nama_barang' => 'Dompet cokelat', 'deskripsi' => 'Dompet kulit cokelat lipat dua.',
            'waktu_kejadian' => now()->subDay(), 'status' => 'aktif',
        ]);
    }

    public function test_uc03_membuat_laporan_dengan_foto(): void
    {
        Storage::fake('public');

        $res = $this->actingAs($this->user)->post('/laporan', [
            'nama_barang' => 'Earphone TWS putih', 'id_kategori' => 2, 'deskripsi' => 'Casing bulat putih, ada stiker.',
            'id_lokasi' => 2, 'detail_lokasi' => 'Lantai 2', 'tanggal' => now()->toDateString(), 'jam' => '09:30',
            'foto' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')],
            'pernyataan' => '1',
        ]);

        $laporan = Laporan::firstOrFail();
        $res->assertRedirect(route('laporan.terbit', $laporan))->assertSessionHas('sukses', 'Laporan berhasil dibuat.');
        $this->assertSame('aktif', $laporan->status);
        $this->assertSame('hilang', $laporan->jenis);
        $this->assertCount(2, $laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto[0]->path_file);

        $this->get(route('laporan.terbit', $laporan))->assertOk()->assertSee('Laporan berhasil dibuat');
        $this->get('/beranda')->assertSee('Earphone TWS putih');
    }

    public function test_uc03_validasi_gagal_dan_maksimal_tiga_foto(): void
    {
        $this->actingAs($this->user)->from('/laporan/buat')->post('/laporan', [
            'nama_barang' => '', 'tanggal' => now()->addDay()->toDateString(),
            'foto' => array_fill(0, 4, UploadedFile::fake()->image('x.jpg')),
        ])->assertRedirect('/laporan/buat')
            ->assertSessionHasErrors(['nama_barang', 'id_kategori', 'deskripsi', 'id_lokasi', 'tanggal', 'foto', 'pernyataan']);

        $this->assertDatabaseCount('laporan', 0);
    }

    public function test_uc03_admin_tidak_dapat_membuat_laporan(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/laporan/buat')->assertForbidden();
    }

    public function test_uc04_riwayat_hanya_menampilkan_laporan_aktif(): void
    {
        $this->laporan(['nama_barang' => 'Kunci motor']);
        $this->laporan(['nama_barang' => 'Laporan spam', 'status' => 'dihapus']);

        $this->actingAs($this->user)->get('/beranda')->assertOk()
            ->assertSee('Kunci motor')->assertDontSee('Laporan spam');
    }

    public function test_uc04_admin_juga_dapat_melihat_riwayat(): void
    {
        $this->laporan(['nama_barang' => 'Kunci motor']);
        $this->actingAs(User::factory()->admin()->create())->get('/beranda')->assertOk()->assertSee('Kunci motor');
    }

    public function test_uc05_filter_kata_kunci_kategori_dan_tanggal(): void
    {
        $this->laporan(['nama_barang' => 'Dompet cokelat', 'id_kategori' => 1, 'waktu_kejadian' => now()->subDays(2)]);
        $this->laporan(['nama_barang' => 'Earphone putih', 'id_kategori' => 2, 'deskripsi' => 'Earphone TWS.', 'waktu_kejadian' => now()->subDays(20)]);

        $this->actingAs($this->user);
        $this->get('/beranda?q=dompet')->assertSee('Dompet cokelat')->assertDontSee('Earphone putih');
        $this->get('/beranda?kategori[]=2')->assertSee('Earphone putih')->assertDontSee('Dompet cokelat');
        $this->get('/beranda?dari=' . now()->subDays(7)->toDateString())->assertSee('Dompet cokelat')->assertDontSee('Earphone putih');
    }

    public function test_uc05_alternatif_data_tidak_ditemukan(): void
    {
        $this->laporan();
        $this->actingAs($this->user)->get('/beranda?q=laptop')->assertOk()->assertSee('Data tidak ditemukan');
    }

    public function test_uc05_rentang_tanggal_tidak_valid_ditolak(): void
    {
        $this->laporan();
        $this->actingAs($this->user)->get('/beranda?dari=2026-11-20&sampai=2026-11-01')
            ->assertOk()->assertSee('Tanggal akhir tidak boleh sebelum tanggal awal.');
    }

    public function test_uc06_melihat_detail_laporan(): void
    {
        $l = $this->laporan(['nama_barang' => 'Jam tangan hitam', 'detail_lokasi' => 'Lantai 3']);
        $lain = User::factory()->create();

        $this->actingAs($lain)->get(route('laporan.show', $l))->assertOk()
            ->assertSee('Jam tangan hitam')->assertSee('Gedung H, Lantai 3')->assertSee($this->user->nama)
            ->assertSee('Hubungi via WhatsApp');
    }

    public function test_uc06_laporan_dihapus_tidak_tersedia_404(): void
    {
        $l = $this->laporan(['status' => 'dihapus']);
        $this->actingAs($this->user)->get(route('laporan.show', $l))->assertNotFound()->assertSee('Laporan tidak tersedia');
    }

    public function test_riwayat_saya_hanya_berisi_laporan_sendiri(): void
    {
        $this->laporan(['nama_barang' => 'Milik saya']);
        $orang = User::factory()->create();
        $this->laporan(['nama_barang' => 'Milik orang lain', 'id_user' => $orang->id_user]);

        $this->actingAs($this->user)->get('/riwayat-saya')->assertOk()
            ->assertSee('Milik saya')->assertDontSee('Milik orang lain');
    }
}
