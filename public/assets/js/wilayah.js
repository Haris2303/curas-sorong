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

// isian yang ditolak server: buka lagi dialognya
const bergalat = document.querySelector('dialog [aria-invalid="true"]');
if (bergalat) {
    bukaDialog(bergalat.closest('dialog').id);
    bergalat.focus();
}
