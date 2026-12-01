<?php
$bentuk = [
    'cari' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'centang' => '<path d="m5 12 5 5 9-10"/>',
    'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
    'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
    'peringatan' => '<path d="M12 3 2.5 20h19L12 3zM12 10v4M12 17.5v.5"/>',
    'pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'tambah' => '<path d="M12 5v14M5 12h14"/>',
];
?>
<svg width="<?= (int) $ukuran ?>" height="<?= (int) $ukuran ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $bentuk[$nama] ?></svg>
