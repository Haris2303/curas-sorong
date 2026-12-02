<?php
$bentuk = [
    'cari' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'centang' => '<path d="m5 12 5 5 9-10"/>',
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
    'grafik' => '<path d="M4 20V4M4 20h16M8 16v-4M13 16V8M18 16v-6"/>',
    'hapus' => '<path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13M10 11v6M14 11v6"/>',
    'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
    'keluar' => '<path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/>',
    'lapisan' => '<path d="m12 3 9 5-9 5-9-5 9-5zM3 13l9 5 9-5"/>',
    'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'panah' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'peringatan' => '<path d="M12 3 2.5 20h19L12 3zM12 10v4M12 17.5v.5"/>',
    'peta' => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2zM9 4v14M15 6v14"/>',
    'pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'putar' => '<path d="M7 4.5v15l12-7.5z" fill="currentColor"/>',
    'tambah' => '<path d="M12 5v14M5 12h14"/>',
    'tutup' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'ubah' => '<path d="M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4"/>',
];
?>
<svg width="<?= (int) $ukuran ?>" height="<?= (int) $ukuran ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $bentuk[$nama] ?></svg>
