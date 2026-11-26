<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanRequest;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\LogModerasi;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// UC-07 Mengelola Laporan Barang Hilang (Admin)
class KelolaLaporanController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['aktif', 'selesai', 'dihapus'], true) ? $request->query('status') : null;
        $q = trim((string) $request->query('q', ''));

        $laporan = Laporan::query()
            ->with(['kategori', 'lokasi', 'foto', 'pelapor'])
            ->when($status, fn ($w) => $w->where('status', $status), fn ($w) => $w->where('status', '!=', 'dihapus'))
            ->when($request->query('kategori'), fn ($w, $k) => $w->where('id_kategori', $k))
            ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s->where('nama_barang', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%")
                ->orWhereHas('pelapor', fn ($p) => $p->where('nama', 'like', "%{$q}%")->orWhere('nim_nip', 'like', "%{$q}%"))))
            ->latest('created_at')->latest('id_laporan')
            ->paginate(10)->withQueryString();

        $statistik = [
            'aktif' => Laporan::where('status', 'aktif')->count(),
            'baru' => Laporan::where('created_at', '>=', now()->subDays(7))->where('status', '!=', 'dihapus')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'dihapus' => Laporan::where('status', 'dihapus')->count(),
        ];

        return view('admin.index', [
            'laporan' => $laporan,
            'statistik' => $statistik,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'status' => $status,
            'q' => $q,
            'alasan' => LogModerasi::ALASAN,
        ]);
    }

    // Alternatif 3a: admin mengubah data laporan
    public function edit(Laporan $laporan): View
    {
        abort_if($laporan->status === 'dihapus', 404);
        $laporan->load(['foto', 'pelapor']);

        return view('admin.edit', [
            'laporan' => $laporan,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'lokasi' => Lokasi::orderBy('id_lokasi')->get(),
        ]);
    }

    public function update(Request $request, Laporan $laporan): RedirectResponse
    {
        abort_if($laporan->status === 'dihapus', 404);

        // Memvalidasi data laporan
        $data = $request->validate(LaporanRequest::aturanDasar() + [
            'status' => ['required', Rule::in(['aktif', 'selesai'])],
        ], LaporanRequest::pesan() + ['status.in' => 'Status tidak valid.']);

        // Menyimpan perubahan
        $laporan->update([
            'nama_barang' => $data['nama_barang'],
            'id_kategori' => $data['id_kategori'],
            'deskripsi' => $data['deskripsi'],
            'id_lokasi' => $data['id_lokasi'],
            'detail_lokasi' => $data['detail_lokasi'] ?? null,
            'waktu_kejadian' => Carbon::parse($data['tanggal'] . ' ' . ($data['jam'] ?? '00:00')),
            'status' => $data['status'],
        ]);

        // Memperbarui tampilan daftar laporan
        return redirect()->route('admin.laporan.index')->with('sukses', 'Laporan "' . $laporan->nama_barang . '" berhasil diperbarui.');
    }

    // Skenario utama: hapus laporan dan catat alasan penghapusan
    public function destroy(Request $request, Laporan $laporan): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', Rule::in(array_keys(LogModerasi::ALASAN))],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'alasan.required' => 'Pilih alasan penghapusan.',
            'alasan.in' => 'Alasan penghapusan tidak valid.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ]);

        abort_if($laporan->status === 'dihapus', 404);

        DB::transaction(function () use ($request, $laporan, $data) {
            // Soft delete: status menjadi "dihapus" agar log moderasi tetap merujuk ke laporan.
            $laporan->update(['status' => 'dihapus']);
            LogModerasi::create([
                'id_laporan' => $laporan->id_laporan,
                'id_admin' => $request->user()->id_user,
                'alasan' => $data['alasan'],
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('admin.laporan.index', $request->only('status', 'q', 'kategori'))
            ->with('sukses', 'Laporan berhasil dihapus.');
    }

    public function log(): View
    {
        $log = LogModerasi::with(['laporan.pelapor', 'admin'])->latest('created_at')->latest('id_log')->paginate(15);

        return view('admin.log', ['log' => $log]);
    }
}
