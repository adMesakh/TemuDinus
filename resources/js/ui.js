// Interaksi kecil tanpa framework: menu, dialog, galeri foto, pratinjau unggahan, notifikasi.
const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));

// Buka/tutup menu (dropdown) — [data-menu] berisi [data-menu-tombol] dan [data-menu-isi]
document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-menu-tombol]');
    $$('[data-menu]').forEach((m) => {
        const isi = m.querySelector('[data-menu-isi]');
        if (tombol && m.contains(tombol)) {
            isi.classList.toggle('hidden');
            tombol.setAttribute('aria-expanded', String(!isi.classList.contains('hidden')));
        } else if (!m.contains(e.target)) {
            isi.classList.add('hidden');
        }
    });
});

// Dialog: [data-buka-dialog="id"] membuka <dialog id="id">; data-* lain disalin ke isian dialog
document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-buka-dialog]');
    if (t) {
        const d = document.getElementById(t.dataset.bukaDialog);
        if (t.dataset.aksi) {
            const f = d.querySelector('form');
            f.action = t.dataset.aksi;
            if (f._aksi) f._aksi.value = t.dataset.aksi;
            if (f._nama) f._nama.value = t.dataset.nama ?? '';
        }
        $$('[data-isi]', d).forEach((el) => { el.textContent = t.dataset[el.dataset.isi] ?? ''; });
        d.showModal();
    }
    const tutup = e.target.closest('[data-tutup-dialog]');
    if (tutup) tutup.closest('dialog').close();
});
$$('dialog').forEach((d) => d.addEventListener('click', (e) => { if (e.target === d) d.close(); }));
$$('dialog[data-buka-otomatis]').forEach((d) => d.showModal());

// Galeri detail laporan
$$('[data-galeri]').forEach((g) => {
    const utama = g.querySelector('[data-galeri-utama]');
    const label = g.querySelector('[data-galeri-label]');
    $$('[data-galeri-thumb]', g).forEach((th, i, semua) => th.addEventListener('click', () => {
        utama.src = th.dataset.src;
        if (label) label.textContent = `Foto ${i + 1} dari ${semua.length}`;
        semua.forEach((x) => x.classList.toggle('ring-2', x === th));
    }));
});

// Unggah foto (maks. 3) dengan pratinjau dan tombol hapus
$$('[data-unggah]').forEach((wadah) => {
    const input = wadah.querySelector('input[type=file]');
    const daftar = wadah.querySelector('[data-unggah-daftar]');
    const zona = wadah.querySelector('[data-unggah-zona]');
    const galat = wadah.querySelector('[data-unggah-galat]');
    const maks = Number(input.dataset.maks || 3);
    let berkas = [];

    const render = () => {
        const dt = new DataTransfer();
        berkas.forEach((f) => dt.items.add(f));
        input.files = dt.files;
        daftar.innerHTML = '';
        berkas.forEach((f, i) => {
            const el = document.createElement('div');
            el.className = 'relative h-[86px] w-[86px] shrink-0 overflow-hidden rounded-lg border border-line bg-netral-subtle';
            el.innerHTML = `<img class="h-full w-full object-cover" alt=""><button type="button" class="absolute right-1 top-1 grid h-6 w-6 place-items-center rounded-full bg-ink/80 text-white hover:bg-ink" aria-label="Hapus foto ${i + 1}">&times;</button>`;
            el.querySelector('img').src = URL.createObjectURL(f);
            el.querySelector('button').onclick = () => { berkas.splice(i, 1); render(); };
            daftar.appendChild(el);
        });
        zona.classList.toggle('hidden', berkas.length >= maks);
    };
    const tambah = (files) => {
        galat.textContent = '';
        for (const f of files) {
            if (!['image/jpeg', 'image/png'].includes(f.type)) { galat.textContent = 'Foto harus berformat JPG atau PNG.'; continue; }
            if (f.size > 5 * 1024 * 1024) { galat.textContent = `"${f.name}" lebih dari 5 MB.`; continue; }
            if (berkas.length >= maks) { galat.textContent = `Maksimal ${maks} foto per laporan.`; break; }
            berkas.push(f);
        }
        render();
    };
    const pemilih = document.createElement('input');
    pemilih.type = 'file'; pemilih.accept = 'image/jpeg,image/png'; pemilih.multiple = true;
    pemilih.onchange = () => { tambah(pemilih.files); pemilih.value = ''; };
    zona.addEventListener('click', () => pemilih.click());
    zona.addEventListener('dragover', (e) => { e.preventDefault(); zona.classList.add('border-brand', 'bg-brand-subtle/40'); });
    zona.addEventListener('dragleave', () => zona.classList.remove('border-brand', 'bg-brand-subtle/40'));
    zona.addEventListener('drop', (e) => { e.preventDefault(); zona.classList.remove('border-brand', 'bg-brand-subtle/40'); tambah(e.dataTransfer.files); });
});

// Tampilkan/sembunyikan kata sandi
document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-lihat-sandi]');
    if (!t) return;
    const input = document.getElementById(t.dataset.lihatSandi);
    input.type = input.type === 'password' ? 'text' : 'password';
    t.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyikan';
});

// Tombol kirim: cegah klik ganda
document.addEventListener('submit', (e) => {
    const b = e.target.querySelector('[data-kirim]');
    if (b) { b.disabled = true; if (b.dataset.kirim) b.textContent = b.dataset.kirim; }
});

// Notifikasi (toast) hilang sendiri
$$('[data-toast]').forEach((t) => setTimeout(() => t.remove(), 5000));

// Hitung mundur akun terkunci
$$('[data-hitung-mundur]').forEach((el) => {
    let s = Number(el.dataset.hitungMundur);
    const tick = () => {
        el.textContent = s;
        if (s-- <= 0) { location.reload(); return; }
        setTimeout(tick, 1000);
    };
    tick();
});
