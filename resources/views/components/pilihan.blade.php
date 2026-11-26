@props(['nama', 'label' => null, 'opsi' => [], 'wajib' => false, 'nilai' => null, 'kosong' => null])
@php $galat = $errors->first($nama); $terpilih = (string) old($nama, $nilai); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)<label for="{{ $nama }}" class="label">{{ $label }}@if ($wajib) <span class="text-bahaya">*</span>@endif</label>@endif
    <select id="{{ $nama }}" name="{{ $nama }}" {{ $attributes->except('class')->merge(['class' => 'isian pr-9' . ($galat ? ' isian-galat' : '')]) }}
        @if ($galat) aria-invalid="true" aria-describedby="{{ $nama }}-galat" @endif>
        @if ($kosong)<option value="">{{ $kosong }}</option>@endif
        @foreach ($opsi as $v => $t)
            <option value="{{ $v }}" @selected($terpilih === (string) $v)>{{ $t }}</option>
        @endforeach
    </select>
    @if ($galat)<p id="{{ $nama }}-galat" class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $galat }}</p>@endif
</div>
