const panel = document.getElementById('panel-rekap');
const form = panel.querySelector('form');
const { kelurahan_id: pilihan, tahun, jumlah_kasus: kasus, bulan_data: bulan } = form.elements;
const tahunAwal = Number(form.dataset.tahunAwal);
const tahunKini = Number(form.dataset.tahunKini);
const kasusMaks = Number(form.dataset.kasusMaks);
const subjudul = panel.querySelector('[data-subjudul]');
const kotakX4 = panel.querySelector('[data-x4]');
const teksAwalX4 = kotakX4.textContent;
const bulat = (teks) => /^\d+$/.test(teks);

let baris = null;
let pembuka = null;

// aturan dan pesannya sama dengan ValidasiRekap.php
const aturan = {
    kelurahan_id: (nilai) => (nilai || form.action.endsWith('/ubah') ? '' : 'Pilih kelurahan'),
    tahun(nilai) {
        if (nilai === '') return 'Tahun wajib diisi';
        if (!bulat(nilai)) return 'Tahun harus berupa angka';
        if (nilai < tahunAwal || nilai > tahunKini) return `Tahun harus antara ${tahunAwal} dan ${tahunKini}`;
        return '';
    },
    jumlah_kasus(nilai) {
        if (nilai === '') return 'Jumlah kasus wajib diisi';
        if (/^-\d*([.,]\d+)?$/.test(nilai)) return 'Jumlah kasus tidak boleh negatif';
        if (!bulat(nilai)) return 'Jumlah kasus harus bilangan bulat';
        if (Number(nilai) > kasusMaks) return `Jumlah kasus maksimal ${kasusMaks}`;
        return '';
    },
    bulan_data(nilai) {
        if (nilai === '') return 'Jumlah bulan data wajib diisi';
        if (!bulat(nilai) || nilai < 1 || nilai > 12) return 'Bulan data harus antara 1 dan 12';
        const tahunIsi = tahun.value.trim();
        if (!aturan.tahun(tahunIsi) && tahunIsi < tahunKini && Number(nilai) !== 12) return 'Tahun penuh wajib 12 bulan data';
        return '';
    },
};

const periksa = (isian) => aturan[isian.name](isian.value.trim());

function tampilkanGalat(isian, pesan) {
    const id = `rekap-${isian.name}`;
    document.getElementById(id)?.remove();
    isian.toggleAttribute('aria-invalid', false);
    isian.removeAttribute('aria-describedby');
    if (!pesan) return;

    const catatan = document.createElement('span');
    catatan.className = 'pesan-galat';
    catatan.id = id;
    catatan.append(panel.querySelector('[data-ikon-galat]').content.cloneNode(true), pesan);
    isian.after(catatan);
    isian.setAttribute('aria-invalid', 'true');
    isian.setAttribute('aria-describedby', id);
}

// X4 = (kasus / bulan data) x 12, hanya untuk tahun berjalan
function hitungX4() {
    if ([tahun, kasus, bulan].some(periksa)) {
        kotakX4.textContent = teksAwalX4;
    } else if (Number(tahun.value) !== tahunKini) {
        kotakX4.textContent = `X4 hanya dihitung dari data tahun berjalan (${tahunKini}).`;
    } else {
        const x4 = (Number(kasus.value) / Number(bulan.value)) * 12;
        const angka = x4.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        kotakX4.textContent = `Perkiraan X4 = (${Number(kasus.value)} ÷ ${Number(bulan.value)}) × 12 = ${angka}`;
    }
}

// isi kasus dan bulan mengikuti data tahun yang dipilih
function muatTahun() {
    const ubah = form.action.endsWith('/ubah');
    const nilai = tahun.value.trim();
    if (ubah) subjudul.textContent = `${baris?.dataset.nama ?? ''} · ${nilai}`;
    if (aturan.tahun(nilai)) return;

    const penuh = Number(nilai) < tahunKini;
    if (ubah && baris) {
        const data = JSON.parse(baris.dataset.rekap)[nilai];
        kasus.value = data?.k ?? '';
        bulan.value = data?.b ?? (penuh ? 12 : '');
        tampilkanGalat(kasus, '');
        tampilkanGalat(bulan, '');
    } else if (penuh) {
        bulan.value = 12;
        tampilkanGalat(bulan, '');
    }
}

function sorotBaris(tombol) {
    baris?.closest('tr').classList.remove('terpilih');
    baris = tombol;
    baris?.closest('tr').classList.add('terpilih');
}

function bukaPanel(tombol) {
    const ubah = tombol.dataset.panelBuka === 'ubah';
    pembuka = tombol;
    form.action = ubah ? '/admin/kasus/ubah' : '/admin/kasus';
    panel.querySelector('h2').textContent = ubah ? 'Ubah data rekap' : 'Tambah data rekap';
    subjudul.textContent = 'Isi data kasus satu kelurahan';
    pilihan.closest('label').hidden = ubah;
    pilihan.value = tombol.dataset.id ?? '';
    tahun.value = ubah && form.dataset.saring ? form.dataset.saring : tahunKini;
    kasus.value = '';
    bulan.value = '';
    [pilihan, tahun, kasus, bulan].forEach((isian) => tampilkanGalat(isian, ''));
    sorotBaris(ubah ? tombol : null);
    panel.hidden = false;
    muatTahun();
    hitungX4();
    panel.scrollIntoView({ block: 'nearest' });
    (ubah ? kasus : pilihan).focus();
}

document.querySelectorAll('[data-panel-buka]').forEach((tombol) => {
    tombol.addEventListener('click', () => bukaPanel(tombol));
});

panel.querySelector('[data-panel-tutup]').addEventListener('click', () => {
    panel.hidden = true;
    sorotBaris(null);
    pembuka?.focus();
});

form.addEventListener('input', (e) => {
    if (e.target === tahun) muatTahun();
    tampilkanGalat(e.target, periksa(e.target));
    if (e.target === tahun && bulan.value) tampilkanGalat(bulan, periksa(bulan));
    hitungX4();
});

form.addEventListener('submit', (e) => {
    const isian = [pilihan, tahun, kasus, bulan];
    isian.forEach((satu) => tampilkanGalat(satu, periksa(satu)));
    const salah = isian.find(periksa);
    if (salah) {
        e.preventDefault();
        salah.focus();
    }
});

const dialogHapus = document.getElementById('hapus-rekap');
const tahunHapus = dialogHapus.querySelector('select');
let rekapDihapus = {};
let namaDihapus = '';

function tulisPesanHapus() {
    const th = tahunHapus.value;
    dialogHapus.querySelector('p').textContent = `Data kasus ${namaDihapus} tahun ${th} (${rekapDihapus[th].k} kasus) akan dihapus permanen. `
        + 'Hasil clustering yang ada tidak berubah sampai K-Means dijalankan ulang.';
}

// dijalankan sebelum dialog dibuka oleh komponen.js
document.querySelectorAll('[data-dialog-buka="hapus-rekap"]').forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const saring = form.dataset.saring;
        rekapDihapus = JSON.parse(tombol.dataset.rekap);
        namaDihapus = tombol.dataset.nama;
        dialogHapus.querySelector('[name="kelurahan_id"]').value = tombol.dataset.id;
        tahunHapus.replaceChildren(...Object.keys(rekapDihapus).map((th) => new Option(th, th)));
        tahunHapus.value = saring || Object.keys(rekapDihapus).at(-1);
        // saat tabel disaring, tahunnya sudah pasti
        tahunHapus.closest('label').hidden = saring !== '';
        tulisPesanHapus();
    });
});

tahunHapus.addEventListener('change', tulisPesanHapus);

// panel yang dikembalikan server karena isiannya ditolak
if (!panel.hidden) {
    if (form.action.endsWith('/ubah')) {
        sorotBaris(document.querySelector(`[data-panel-buka="ubah"][data-id="${pilihan.value}"]`));
    }
    hitungX4();
    panel.querySelector('[aria-invalid="true"]')?.focus();
}
