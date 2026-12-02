const KATEGORI = ['Tinggi', 'Sedang', 'Rendah'];
const TINGGI_BAR_MAKS = 80;

const panelKosong = document.querySelector('#panel-kosong');
const panelIsi = document.querySelector('#panel-isi');
const badge = document.querySelector('#panel-badge');
const barKasus = document.querySelector('#panel-bar');
const catatan = document.querySelector('#panel-catatan');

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
}

export function kosongkanPanel() {
    panelIsi.hidden = true;
    panelKosong.hidden = false;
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
