<?php

// Pesan validasi umum berbahasa Indonesia (pesan khusus per form ada di controller/request).
return [
    'required' => ':attribute wajib diisi.',
    'email' => 'Format :attribute tidak valid.',
    'max' => ['string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.', 'array' => ':attribute maksimal :max item.', 'numeric' => ':attribute maksimal :max.'],
    'min' => ['string' => ':attribute minimal :min karakter.', 'file' => ':attribute minimal :min KB.', 'array' => ':attribute minimal :min item.', 'numeric' => ':attribute minimal :min.'],
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute tidak valid.',
    'in' => ':attribute tidak valid.',
    'date' => ':attribute bukan tanggal yang valid.',
    'date_format' => 'Format :attribute tidak valid.',
    'after_or_equal' => ':attribute harus setelah atau sama dengan :date.',
    'before_or_equal' => ':attribute harus sebelum atau sama dengan :date.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat :values.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'accepted' => ':attribute harus disetujui.',
    'array' => ':attribute tidak valid.',
    'integer' => ':attribute harus berupa angka.',
    'string' => ':attribute harus berupa teks.',
    'regex' => 'Format :attribute tidak valid.',
    'attributes' => [
        'nama' => 'Nama', 'nim_nip' => 'NIM/NIP', 'email' => 'Email', 'password' => 'Kata sandi',
        'no_whatsapp' => 'No. WhatsApp', 'q' => 'Kata kunci', 'dari' => 'Tanggal awal', 'sampai' => 'Tanggal akhir',
    ],
];
