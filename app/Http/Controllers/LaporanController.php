<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class LaporanController extends Controller
{
    // UC-04 Melihat Riwayat Laporan Barang Hilang + UC-05 Filter Riwayat Laporan
    public function index(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'array'],
            'kategori.*' => ['integer', 'exists:kategori,id_kategori'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'urut' => ['nullable', 'in:terbaru,terlama'],
        ], [
            'q.max' => 'Kata kunci maksimal 100 karakter.',
            'kategori.*.exists' => 'Kategori tidak dikenal.',
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Memvalidasi kata kunci dan filter; filter yang tidak valid diabaikan dan pesan ditampilkan.
        $filter = $validator->fails()
            ? collect($request->only('q', 'urut'))->filter(fn ($v) => is_string($v) && mb_strlen($v) <= 100)->all()
            : $validator->validated();

        $laporan = Laporan::query()
            ->with(['kategori', 'lokasi', 'foto'])
            ->aktif()
            ->filter($filter)
            ->paginate(12)
            ->withQueryString();

        $adaFilter = collect($filter)->except('urut')->filter()->isNotEmpty();

        return view('laporan.index', [
            'laporan' => $laporan,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'filter' => $filter,
            'adaFilter' => $adaFilter,
            'filterErrors' => $validator->errors(),
        ]);
    }

    // UC-06 Melihat Detail Laporan Barang Hilang
    public function show(Laporan $laporan): View
    {
        // Laporan yang dihapus admin tidak tersedia (layar D-14), kecuali untuk admin.
        abort_if($laporan->status === 'dihapus' && ! auth()->user()->isAdmin(), 404);

        $laporan->load(['kategori', 'lokasi', 'foto', 'pelapor', 'logModerasi.admin']);

        return view('laporan.show', ['laporan' => $laporan]);
    }

    // UC-03 Membuat Laporan Barang Hilang
    public function create(): View
    {
        return view('laporan.create', [
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'lokasi' => Lokasi::orderBy('id_lokasi')->get(),
        ]);
    }

    public function store(LaporanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $laporan = DB::transaction(function () use ($request, $data) {
            $laporan = Laporan::create([
                'id_user' => $request->user()->id_user,
                'id_kategori' => $data['id_kategori'],
                'id_lokasi' => $data['id_lokasi'],
                'jenis' => 'hilang',
                'nama_barang' => $data['nama_barang'],
                'deskripsi' => $data['deskripsi'],
                'detail_lokasi' => $data['detail_lokasi'] ?? null,
                'waktu_kejadian' => Carbon::parse($data['tanggal'] . ' ' . ($data['jam'] ?? '00:00')),
                'status' => 'aktif',
            ]);

            foreach (array_values($request->file('foto', [])) as $i => $file) {
                $laporan->foto()->create([
                    'path_file' => $file->store('laporan', 'public'),
                    'urutan' => $i + 1,
                ]);
            }

            return $laporan;
        });

        return redirect()->route('laporan.terbit', $laporan)->with('sukses', 'Laporan berhasil dibuat.');
    }

    // Layar D-07 Laporan Terbit
    public function terbit(Request $request, Laporan $laporan): View
    {
        abort_unless($laporan->id_user === $request->user()->id_user, 403);
        $laporan->load(['kategori', 'lokasi', 'foto']);

        return view('laporan.terbit', ['laporan' => $laporan]);
    }

    // Riwayat laporan milik pengguna (layar D-08 Riwayat Saya)
    public function riwayatSaya(Request $request): View
    {
        $status = $request->query('status');
        $semua = $request->user()->laporan();

        $ringkasan = [
            'total' => (clone $semua)->count(),
            'aktif' => (clone $semua)->where('status', 'aktif')->count(),
            'selesai' => (clone $semua)->where('status', 'selesai')->count(),
            'dihapus' => (clone $semua)->where('status', 'dihapus')->count(),
        ];

        $laporan = $semua->with(['kategori', 'lokasi', 'foto', 'logModerasi'])
            ->when(in_array($status, ['aktif', 'selesai', 'dihapus'], true), fn ($q) => $q->where('status', $status))
            ->latest('created_at')->latest('id_laporan')
            ->paginate(10)->withQueryString();

        return view('laporan.riwayat', compact('laporan', 'ringkasan', 'status'));
    }
}
