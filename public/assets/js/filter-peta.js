const nav = document.querySelector('#filter-kategori');
const chip = [...nav.querySelectorAll('.chip')];

function setJumlah(ringkasan) {
    chip.forEach((el) => {
        const kategori = el.dataset.kategori;
        el.querySelector('[data-chip-jumlah]').textContent = ` · ${kategori ? ringkasan[kategori] : ringkasan.total}`;
    });
}

function tandai(aktif) {
    chip.forEach((el) => el.setAttribute('aria-pressed', String(el.dataset.kategori === aktif)));
}

export function pasangFilter(ringkasan, adaHasil, saatUbah) {
    setJumlah(ringkasan);
    if (!adaHasil) {
        chip.forEach((el) => (el.disabled = true));
        return;
    }
    let aktif = '';
    nav.addEventListener('click', (e) => {
        const el = e.target.closest('.chip');
        if (!el) {
            return;
        }
        // klik chip yang sedang aktif kembali ke "Semua"
        aktif = el.dataset.kategori === aktif ? '' : el.dataset.kategori;
        tandai(aktif);
        saatUbah(aktif);
    });
}
