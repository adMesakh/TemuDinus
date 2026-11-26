@props(['laporan', 'kelas' => ''])
@php $foto = $laporan->fotoUtama(); @endphp
@if ($foto)
    <img src="{{ $foto->url() }}" alt="Foto {{ $laporan->nama_barang }}" loading="lazy" {{ $attributes->merge(['class' => 'object-cover ' . $kelas]) }}>
@else
    <div {{ $attributes->merge(['class' => 'grid place-items-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 ' . $kelas]) }}>
        <x-ikon nama="gambar" :ukuran="28" />
    </div>
@endif
