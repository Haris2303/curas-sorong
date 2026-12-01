import { bukaDialog } from './komponen.js';

const ISIAN = ['id', 'nama', 'distrik', 'kode'];

function isiDialog(dialog, data) {
    for (const nama of ISIAN) {
        const isian = dialog.querySelector(`input[name="${nama}"]`);
        if (isian) {
            isian.value = data[nama] ?? '';
            isian.removeAttribute('aria-invalid');
        }
    }
    dialog.querySelectorAll('.pesan-galat').forEach((pesan) => pesan.remove());
}

// dijalankan sebelum dialog dibuka oleh komponen.js
document.querySelectorAll('.admin-isi [data-dialog-buka]').forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const dialog = document.getElementById(tombol.dataset.dialogBuka);
        isiDialog(dialog, tombol.dataset);
        if (dialog.id === 'hapus') {
            dialog.querySelector('p').textContent = `${tombol.dataset.nama} beserta data kasus dan hasil pengelompokannya akan dihapus permanen.`;
        }
    });
});

const formImpor = document.querySelector('[data-impor]');
const zona = formImpor.querySelector('.unggah');
const isianBerkas = formImpor.querySelector('input[type="file"]');
const judulZona = zona.querySelector('b');
const keteranganZona = zona.querySelector('span');

function kirimBerkas() {
    const berkas = isianBerkas.files[0];
    if (!berkas) {
        return;
    }
    if (berkas.size > Number(formImpor.dataset.maks)) {
        keteranganZona.className = 'pesan-galat';
        keteranganZona.setAttribute('role', 'alert');
        keteranganZona.textContent = 'Ukuran berkas melebihi 10 MB.';
        isianBerkas.value = '';
        return;
    }
    judulZona.textContent = 'Mengunggah berkas...';
    keteranganZona.textContent = berkas.name;
    formImpor.submit();
}

isianBerkas.addEventListener('change', kirimBerkas);

zona.addEventListener('dragover', (e) => {
    e.preventDefault();
    zona.classList.add('disorot');
});
zona.addEventListener('dragleave', () => zona.classList.remove('disorot'));
zona.addEventListener('drop', (e) => {
    e.preventDefault();
    zona.classList.remove('disorot');
    isianBerkas.files = e.dataTransfer.files;
    kirimBerkas();
});

// isian yang ditolak server: buka lagi dialognya
const bergalat = document.querySelector('dialog [aria-invalid="true"]');
if (bergalat) {
    bukaDialog(bergalat.closest('dialog').id);
    bergalat.focus();
}
