<?php
$ringkas = ['K = ' . $parameter['Jumlah cluster (K)'], 'Seed ' . $parameter['Seed acak'], $parameter['Normalisasi'], "$jumlahKelurahan kelurahan"];
?>
<?= render('components/dialog', [
    'id' => 'konfirmasi',
    'jenis' => 'info',
    'judul' => 'Jalankan K-Means sekarang?',
    'pesan' => 'Hasil pengelompokan baru akan menggantikan hasil sebelumnya dan langsung tampil di peta publik.',
    'label' => 'Jalankan',
    'badan' => '<ul class="ringkas-dialog">' . implode('', array_map(fn ($teks) => '<li>' . e($teks) . '</li>', $ringkas)) . '</ul>',
]) ?>
<script type="module" src="/assets/js/proses.js"></script>
