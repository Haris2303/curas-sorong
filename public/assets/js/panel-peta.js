const KATEGORI = ['Tinggi', 'Sedang', 'Rendah'];
const TINGGI_BAR_MAKS = 80;

const panelKosong = document.querySelector('#panel-kosong');
const panelIsi = document.querySelector('#panel-isi');
const badge = document.querySelector('#panel-badge');
const barKasus = document.querySelector('#panel-bar');
const catatan = document.querySelector('#panel-catatan');
const sheet = document.querySelector('#panel-peta');
const daftarKategori = document.querySelector('#daftar-kategori');

// di ponsel panel hanya tampil sebagai bottom sheet bila ada isi
function aturSheet() {
    sheet.classList.toggle('ada-pilihan', !panelIsi.hidden);
    sheet.classList.toggle('terbuka', !panelIsi.hidden || !daftarKategori.hidden);
}

function angka(nilai, desimal = 0) {
    return nilai.toLocaleString('id-ID', { minimumFractionDigits: desimal, maximumFractionDigits: desimal });
}

function buatKolom(kasus, maks) {
    const nilai = kasus.berjalan ? kasus.setaraTahun : kasus.jumlah;
    const tinggi = Math.max(nilai / maks * TINGGI_BAR_MAKS, nilai > 0 ? 4 : 2);

    const kolom = document.createElement('div');
    kolom.className = 'kasus-kolom';
    const teksNilai = document.createElement('span');
    teksNilai.className = 'kasus-nilai';
    teksNilai.textContent = kasus.berjalan ? angka(nilai, 1) : angka(nilai);
    const bar = document.createElement('div');
    bar.className = kasus.berjalan ? 'kasus-isi kasus-berjalan' : 'kasus-isi';
    bar.style.height = `${tinggi}px`;
    const tahun = document.createElement('span');
    tahun.className = 'kasus-tahun';
    tahun.textContent = kasus.berjalan ? `${kasus.tahun}*` : String(kasus.tahun);
    kolom.append(teksNilai, bar, tahun);

    return kolom;
}

export function tampilkanKelurahan(properti) {
    document.querySelector('#panel-nama').textContent = properti.nama;
    document.querySelector('#panel-distrik').textContent = properti.distrik;

    badge.className = properti.kategori ? `badge badge-${properti.kategori.toLowerCase()}` : 'badge';
    badge.textContent = properti.kategori ?? 'Belum ada hasil';

    const maks = Math.max(1, ...properti.kasus.map((k) => (k.berjalan ? k.setaraTahun : k.jumlah)));
    barKasus.replaceChildren(...properti.kasus.map((k) => buatKolom(k, maks)));

    const berjalan = properti.kasus.find((k) => k.berjalan);
    catatan.hidden = !berjalan;
    catatan.textContent = berjalan ? `* ${berjalan.tahun} berjalan, dikonversi ke dasar satu tahun penuh.` : '';

    panelKosong.hidden = true;
    panelIsi.hidden = false;
    aturSheet();
}

export function kosongkanPanel() {
    panelIsi.hidden = true;
    panelKosong.hidden = false;
    aturSheet();
}

function totalKasus(properti) {
    return properti.kasus.reduce((jumlah, k) => jumlah + k.jumlah, 0);
}

function buatBaris(properti, urutan) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = 'daftar-baris';
    tombol.addEventListener('click', () => {
        document.dispatchEvent(new CustomEvent('kelurahan:pilih', { detail: { nama: properti.nama, distrik: properti.distrik } }));
    });
    const no = document.createElement('span');
    no.className = 'daftar-no';
    no.textContent = urutan;
    const nama = document.createElement('span');
    nama.className = 'daftar-nama';
    const judul = document.createElement('span');
    judul.textContent = properti.nama;
    const distrik = document.createElement('small');
    distrik.textContent = properti.distrik;
    nama.append(judul, distrik);
    const jumlah = document.createElement('span');
    jumlah.className = 'daftar-kasus';
    jumlah.textContent = `${angka(totalKasus(properti))} kasus`;
    tombol.append(no, nama, jumlah);

    const item = document.createElement('li');
    item.append(tombol);

    return item;
}

export function tampilkanDaftar(kategori, daftarProperti) {
    const urut = daftarProperti.filter((p) => p.kategori === kategori).sort((a, b) => totalKasus(b) - totalKasus(a) || a.nama.localeCompare(b.nama, 'id'));

    document.querySelector('#daftar-titik').className = `titik titik-${kategori.toLowerCase()}`;
    document.querySelector('#daftar-judul').textContent = `Kerawanan ${kategori.toLowerCase()}`;
    document.querySelector('#daftar-sub').textContent = `${urut.length} kelurahan`;
    document.querySelector('#daftar-isi').replaceChildren(...urut.map((p, i) => buatBaris(p, i + 1)));

    document.querySelector('#ringkasan').hidden = true;
    daftarKategori.hidden = false;
    aturSheet();
}

export function sembunyikanDaftar() {
    daftarKategori.hidden = true;
    document.querySelector('#ringkasan').hidden = false;
    aturSheet();
}

export function isiRingkasan(ringkasan, adaHasil) {
    document.querySelector('#ringkasan-judul').textContent = `Ringkasan ${ringkasan.total} kelurahan`;
    document.querySelectorAll('[data-jumlah]').forEach((el) => {
        el.textContent = adaHasil ? ringkasan[el.dataset.jumlah] : '–';
    });
    KATEGORI.forEach((nama) => {
        const baris = document.querySelector(`[data-ringkasan="${nama}"]`);
        const jumlah = adaHasil ? ringkasan[nama] : 0;
        baris.querySelector('[data-teks-jumlah]').textContent = adaHasil ? `${jumlah} kelurahan` : '–';
        baris.querySelector('.bar-isi').setAttribute('width', ringkasan.total ? (jumlah / ringkasan.total * 100).toFixed(1) : 0);
    });
}
