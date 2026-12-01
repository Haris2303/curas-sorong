import { bukaDialog } from './komponen.js';

const JEDA_LAPOR = 60_000;
const dialog = document.getElementById('sesi-habis');
const admin = document.querySelector('[data-sesi]');
let jadwal;
let laporanTerakhir = Date.now();

function tampilkan() {
    clearTimeout(jadwal);
    if (!dialog.open) {
        document.querySelectorAll('dialog[open]').forEach((lain) => lain.close());
        bukaDialog(dialog.id);
    }
}

function jadwalkan(detik) {
    clearTimeout(jadwal);
    jadwal = setTimeout(periksa, detik * 1000);
}

// GET hanya menanyakan sisa waktu, POST sekaligus memperpanjang sesi
async function periksa(opsi) {
    try {
        const respons = await fetch('/admin/sesi', opsi);
        if (respons.status === 401) {
            tampilkan();
            return;
        }
        const { sisa } = await respons.json();
        jadwalkan(sisa + 1);
    } catch {
        jadwalkan(JEDA_LAPOR / 1000);
    }
}

function laporkanAktivitas() {
    if (dialog.open || Date.now() - laporanTerakhir < JEDA_LAPOR) {
        return;
    }
    laporanTerakhir = Date.now();
    const _token = document.querySelector('input[name="_token"]').value;
    periksa({ method: 'POST', body: new URLSearchParams({ _token }) });
}

// ditutup lewat Esc pun tetap kembali ke login
dialog.addEventListener('close', () => location.assign('/admin/login'));

if (admin) {
    jadwalkan(Number(admin.dataset.sesi) + 1);
    document.addEventListener('keydown', laporkanAktivitas);
    document.addEventListener('pointerdown', laporkanAktivitas);
} else {
    tampilkan();
}
