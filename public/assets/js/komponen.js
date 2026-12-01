const BISA_FOKUS = 'a[href], button:not(:disabled), input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled)';
const LAMA_TOAST = 6000;

export function bukaDialog(id) {
    const dialog = document.getElementById(id);
    dialog.returnValue = '';
    dialog.showModal();
}

function jebakFokus(e) {
    const dialog = document.querySelector('dialog[open]');
    if (e.key !== 'Tab' || !dialog) {
        return;
    }
    const daftar = [...dialog.querySelectorAll(BISA_FOKUS)];
    const posisi = daftar.indexOf(document.activeElement);
    let tujuan = null;
    if (e.shiftKey && posisi <= 0) {
        tujuan = daftar.at(-1);
    } else if (!e.shiftKey && (posisi === -1 || posisi === daftar.length - 1)) {
        tujuan = daftar[0];
    }
    if (tujuan) {
        e.preventDefault();
        tujuan.focus();
    }
}

// toast yang sedang disorot atau difokus ditunda penutupannya
function tutupNanti(toast) {
    setTimeout(() => {
        if (toast.matches(':hover, :focus-within')) {
            tutupNanti(toast);
        } else {
            toast.remove();
        }
    }, LAMA_TOAST);
}

document.addEventListener('keydown', jebakFokus);

document.addEventListener('click', (e) => {
    const pembuka = e.target.closest('[data-dialog-buka]');
    if (pembuka) {
        bukaDialog(pembuka.dataset.dialogBuka);
    }
    e.target.closest('[data-dialog-tutup]')?.closest('dialog').close();
    e.target.closest('[data-toast-tutup]')?.closest('.toast').remove();
});

document.querySelectorAll('.toast[data-otomatis]').forEach(tutupNanti);
