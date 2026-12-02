const BATAS = 8;
const JEDA = 150;

const input = document.querySelector('.header-cari input[type="search"]');
const wadah = document.querySelector('.cari-wadah');
const panel = document.querySelector('#cari-panel');
const daftar = document.querySelector('#cari-daftar');
const kosong = document.querySelector('#cari-kosong');
const jumlah = document.querySelector('#cari-jumlah');
const ikonPin = document.querySelector('#cari-ikon-pin');
const tombolTutup = document.querySelector('.cari-tutup');
const PONSEL = matchMedia('(max-width: 639px)');
const placeholderPenuh = input.placeholder;

function aturPlaceholder() {
    input.placeholder = PONSEL.matches ? 'Cari kelurahan' : placeholderPenuh;
}

aturPlaceholder();
PONSEL.addEventListener('change', aturPlaceholder);

let opsi = [];
let aktif = -1;
let terakhir = null;
let timer;
let pengendali;

function buka() {
    panel.hidden = false;
    input.setAttribute('aria-expanded', 'true');
}

function tutup() {
    panel.hidden = true;
    input.setAttribute('aria-expanded', 'false');
    input.removeAttribute('aria-activedescendant');
    aktif = -1;
}

function masukLayarPenuh() {
    if (PONSEL.matches) {
        document.body.classList.add('cari-penuh');
    }
}

function keluarLayarPenuh() {
    document.body.classList.remove('cari-penuh');
}

function aktifkan(indeks) {
    aktif = indeks;
    daftar.querySelectorAll('[role="option"]').forEach((el, i) => {
        el.setAttribute('aria-selected', String(i === indeks));
        if (i === indeks) {
            input.setAttribute('aria-activedescendant', el.id);
            el.scrollIntoView({ block: 'nearest' });
        }
    });
}

function pilih(data) {
    input.value = data.nama;
    tutup();
    keluarLayarPenuh();
    input.blur();
    document.dispatchEvent(new CustomEvent('kelurahan:pilih', { detail: { nama: data.nama, distrik: data.distrik } }));
}

function buatOpsi(data, i) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.id = `cari-opsi-${i}`;
    tombol.className = 'cari-opsi';
    tombol.setAttribute('role', 'option');
    tombol.setAttribute('aria-selected', 'false');

    const teks = document.createElement('span');
    teks.className = 'cari-opsi-teks';
    const nama = document.createElement('span');
    nama.textContent = data.nama;
    const distrik = document.createElement('span');
    distrik.textContent = data.distrik;
    teks.append(nama, distrik);
    tombol.append(ikonPin.content.cloneNode(true), teks);

    if (data.kategori) {
        const badge = document.createElement('span');
        badge.className = `badge badge-${data.kategori.toLowerCase()}`;
        badge.textContent = data.kategori;
        tombol.append(badge);
    }
    tombol.addEventListener('click', () => pilih(data));
    tombol.addEventListener('mousemove', () => aktif !== i && aktifkan(i));

    return tombol;
}

function tampilkan(data) {
    terakhir = data;
    opsi = data.hasil;
    aktif = -1;
    input.removeAttribute('aria-activedescendant');
    daftar.replaceChildren(...opsi.map(buatOpsi));
    kosong.hidden = opsi.length > 0;
    jumlah.hidden = opsi.length === 0;
    jumlah.textContent = data.total > BATAS ? `${BATAS} dari ${data.total} hasil` : `${data.total} hasil`;
    buka();
}

async function cari(kata) {
    pengendali?.abort();
    pengendali = new AbortController();
    try {
        const respons = await fetch(`/api/cari?q=${encodeURIComponent(kata)}`, { signal: pengendali.signal });
        if (respons.ok) {
            tampilkan(await respons.json());
        }
    } catch (galat) {
        if (galat.name !== 'AbortError') {
            tutup();
        }
    }
}

input.addEventListener('input', () => {
    clearTimeout(timer);
    const kata = input.value.trim();
    if (!kata) {
        pengendali?.abort();
        terakhir = null;
        tutup();
        return;
    }
    timer = setTimeout(() => cari(kata), JEDA);
});

input.addEventListener('focus', () => {
    masukLayarPenuh();
    if (terakhir && input.value.trim()) {
        tampilkan(terakhir);
    }
});

input.addEventListener('keydown', (e) => {
    const terbuka = !panel.hidden && opsi.length > 0;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        if (!terbuka) {
            return;
        }
        e.preventDefault();
        const arah = e.key === 'ArrowDown' ? 1 : -1;
        aktifkan((aktif + arah + opsi.length) % opsi.length);
    } else if (e.key === 'Enter' && terbuka) {
        e.preventDefault();
        pilih(opsi[aktif >= 0 ? aktif : 0]);
    } else if (e.key === 'Escape' && (!panel.hidden || document.body.classList.contains('cari-penuh'))) {
        e.preventDefault();
        e.stopPropagation();
        tutup();
        keluarLayarPenuh();
    }
});

input.form.addEventListener('submit', (e) => e.preventDefault());
document.addEventListener('click', (e) => !wadah.contains(e.target) && tutup());
// di layar penuh, menyentuh area kosong tidak boleh menutup pencarian
wadah.addEventListener('focusout', (e) => !wadah.contains(e.relatedTarget) && !document.body.classList.contains('cari-penuh') && tutup());
tombolTutup.addEventListener('click', () => {
    tutup();
    keluarLayarPenuh();
    input.blur();
});
