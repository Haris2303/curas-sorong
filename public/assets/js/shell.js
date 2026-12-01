const sidebar = document.getElementById('sidebar');
const tombolMenu = document.querySelector('[data-menu-buka]');
const utama = document.querySelector('.admin-utama');

function aturMenu(buka) {
    sidebar.classList.toggle('terbuka', buka);
    tombolMenu.setAttribute('aria-expanded', buka);
    utama.inert = buka;
    const tujuan = buka ? sidebar.querySelector('[aria-current]') ?? sidebar.querySelector('a') : tombolMenu;
    tujuan.focus();
}

const menuTerbuka = () => sidebar.classList.contains('terbuka');

tombolMenu.addEventListener('click', () => aturMenu(true));
document.querySelector('[data-menu-tutup]').addEventListener('click', () => aturMenu(false));

// Esc milik dialog didahulukan bila dialog sedang terbuka
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menuTerbuka() && !document.querySelector('dialog[open]')) {
        aturMenu(false);
    }
});

window.matchMedia('(min-width: 640px)').addEventListener('change', (e) => {
    if (e.matches && menuTerbuka()) {
        aturMenu(false);
    }
});
