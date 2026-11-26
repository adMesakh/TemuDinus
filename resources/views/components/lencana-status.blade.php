@props(['status'])
@php
$gaya = [
    'aktif' => ['bg-brand-subtle text-brand', 'Aktif'],
    'selesai' => ['bg-netral-subtle text-ink-secondary', 'Selesai'],
    'dihapus' => ['bg-bahaya-subtle text-bahaya', 'Dihapus'],
][$status] ?? ['bg-netral-subtle text-ink-secondary', ucfirst($status)];
@endphp
<span {{ $attributes->merge(['class' => 'lencana ' . $gaya[0]]) }}><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $gaya[1] }}</span>
