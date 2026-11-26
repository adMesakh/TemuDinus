{{-- Modal konfirmasi hapus (layar D-09b): admin wajib memilih alasan. --}}
@php $alasanOpsi = \App\Models\LogModerasi::ALASAN; @endphp
<dialog id="dialog-hapus" @if ($errors->has('alasan') || $errors->has('catatan')) data-buka-otomatis @endif
    class="w-[calc(100%-2rem)] max-w-md rounded-2xl p-0 shadow-pop backdrop:bg-ink/50">
    <form method="POST" action="{{ old('_aksi', '') }}" class="p-6">
        @csrf @method('DELETE')
        <input type="hidden" name="_aksi" value="{{ old('_aksi') }}" data-aksi-isian>
        <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-bahaya-subtle text-bahaya"><x-ikon nama="sampah" :ukuran="18" /></span>
            <div>
                <h2 class="text-lg font-bold">Hapus laporan ini?</h2>
                <p class="mt-0.5 text-sm text-ink-muted">“<span data-isi="nama">{{ old('_nama') }}</span>” akan disembunyikan dari pengguna. Alasan dicatat di log moderasi.</p>
                <input type="hidden" name="_nama" value="{{ old('_nama') }}">
            </div>
        </div>
        <fieldset class="mt-5">
            <legend class="label">Alasan penghapusan <span class="text-bahaya">*</span></legend>
            <div class="space-y-2">
                @foreach ($alasanOpsi as $v => $t)
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg border border-line px-3 py-2.5 text-sm has-[:checked]:border-brand has-[:checked]:bg-brand-subtle/40">
                        <input type="radio" name="alasan" value="{{ $v }}" @checked(old('alasan') === $v) class="border-line text-brand focus:ring-brand">{{ $t }}
                    </label>
                @endforeach
            </div>
            @error('alasan')<p class="galat"><x-ikon nama="peringatan" :ukuran="13" />{{ $message }}</p>@enderror
        </fieldset>
        <div class="mt-4">
            <label for="catatan" class="label">Catatan <span class="font-normal text-ink-muted">(opsional)</span></label>
            <textarea id="catatan" name="catatan" rows="2" maxlength="255" class="isian" placeholder="mis. Duplikat dari laporan #12">{{ old('catatan') }}</textarea>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="tombol-garis" data-tutup-dialog>Batal</button>
            <button class="tombol-bahaya" data-kirim="Menghapus…">Hapus laporan</button>
        </div>
    </form>
</dialog>
