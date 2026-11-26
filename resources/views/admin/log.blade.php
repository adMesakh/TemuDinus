@extends('layouts.app')
@section('judul', 'Log Moderasi')
@section('konten')
<div class="wadah py-6 md:py-8">
    <p class="text-xs font-semibold uppercase tracking-wider text-brand">Dashboard admin</p>
    <h1 class="mt-1 text-[28px] font-extrabold">Log moderasi</h1>
    <p class="mt-1 text-[15px] text-ink-muted">Jejak audit setiap penghapusan laporan beserta alasannya.</p>
    <div class="kartu mt-6 overflow-x-auto">
        @if ($log->isEmpty())
            <p class="px-6 py-14 text-center text-sm text-ink-muted">Belum ada laporan yang dihapus.</p>
        @else
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-canvas text-left text-micro font-bold uppercase tracking-wider text-ink-muted">
                    <tr><th class="px-5 py-3">Waktu</th><th class="px-3 py-3">Laporan</th><th class="px-3 py-3">Pelapor</th><th class="px-3 py-3">Alasan</th><th class="px-5 py-3">Admin</th></tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($log as $g)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3.5 text-ink-secondary">{{ $g->created_at->translatedFormat('j M Y, H.i') }}</td>
                            <td class="px-3 py-3.5"><a href="{{ route('laporan.show', $g->id_laporan) }}" class="font-semibold hover:text-brand">{{ $g->laporan->nama_barang }}</a><p class="text-xs text-ink-muted">#{{ $g->id_laporan }}</p></td>
                            <td class="px-3 py-3.5">{{ $g->laporan->pelapor->nama }}</td>
                            <td class="px-3 py-3.5"><span class="lencana bg-bahaya-subtle text-bahaya">{{ $g->labelAlasan() }}</span>@if ($g->catatan)<p class="mt-1 text-xs text-ink-muted">{{ $g->catatan }}</p>@endif</td>
                            <td class="px-5 py-3.5">{{ $g->admin->nama }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($log->hasPages())<div class="border-t border-line px-5 py-3">{{ $log->links() }}</div>@endif
        @endif
    </div>
</div>
@endsection
