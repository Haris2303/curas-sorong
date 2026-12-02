const halaman = document.getElementById('proses');
const dialog = document.getElementById('konfirmasi');
const daftarLangkah = [...document.querySelectorAll('#langkah li')];
const JEDA_PANTAU = 400;

const jeda = (ms) => new Promise((selesai) => setTimeout(selesai, ms));
let berjalan = false;

function tandai(sekarang, status) {
    daftarLangkah.forEach((li, i) => {
        const nomor = i + 1;
        if (nomor < sekarang) {
            li.dataset.keadaan = 'selesai';
        } else if (nomor === sekarang) {
            li.dataset.keadaan = { berhasil: 'selesai', gagal: 'gagal' }[status] ?? 'jalan';
        } else {
            li.dataset.keadaan = 'menunggu';
        }
    });
}

function tampilkanBerjalan() {
    ['prasyarat', 'riwayat', 'kartu-siap'].forEach((id) => { document.getElementById(id).hidden = true; });
    ['langkah', 'kartu-berjalan'].forEach((id) => { document.getElementById(id).hidden = false; });
    const mulai = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('mulai-proses').textContent = `Mulai ${mulai}, estimasi selesai kurang dari satu menit`;
    tandai(1, 'berjalan');
}

// status proses lama (id tidak lebih besar dari saat halaman dimuat) diabaikan
async function pantau() {
    while (berjalan) {
        try {
            const respons = await fetch('/admin/proses/status');
            const status = await respons.json();
            if (status.proses_id > Number(halaman.dataset.terakhir)) {
                tandai(status.langkah, status.status);
            }
        } catch {
            // gangguan sesaat, coba lagi pada putaran berikutnya
        }
        await jeda(JEDA_PANTAU);
    }
}

async function mulai() {
    berjalan = true;
    tampilkanBerjalan();
    pantau();
    const _token = document.querySelector('input[name="_token"]').value;
    try {
        await fetch('/admin/proses/jalankan', { method: 'POST', body: new URLSearchParams({ _token }) });
    } finally {
        berjalan = false;
        location.reload();
    }
}

dialog.addEventListener('close', () => {
    if (dialog.returnValue === 'ya' && !berjalan) {
        mulai();
    }
});
