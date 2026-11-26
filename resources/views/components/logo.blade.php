@props(['putih' => false])
<a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.laporan.index') : route('beranda')) : route('login') }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
    <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand text-white"><x-ikon nama="cari" :ukuran="18" class="stroke-[2.75]" /></span>
    <span class="leading-tight">
        <span class="block text-[17px] font-extrabold {{ $putih ? 'text-ink' : 'text-ink' }}">TemuDinus</span>
        <span class="block text-micro text-ink-muted">Lost &amp; Found UDINUS</span>
    </span>
</a>
