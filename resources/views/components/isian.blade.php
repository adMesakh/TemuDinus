@props(['nama', 'label' => null, 'tipe' => 'text', 'wajib' => false, 'bantuan' => null, 'nilai' => null])
@php $galat = $errors->first($nama); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)<label for="{{ $nama }}" class="label">{{ $label }}@if ($wajib) <span class="text-bahaya">*</span>@endif</label>@endif
    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}" value="{{ $tipe === 'password' ? '' : old($nama, $nilai) }}"
        {{ $attributes->except('class')->merge(['class' => 'isian' . ($galat ? ' isian-galat' : '')]) }}
        @if ($galat) aria-invalid="true" aria-describedby="{{ $nama }}-galat" @endif>
    @if ($galat)
        <p id="{{ $nama }}-galat" class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $galat }}</p>
    @elseif ($bantuan)
        <p class="bantuan">{{ $bantuan }}</p>
    @endif
</div>
