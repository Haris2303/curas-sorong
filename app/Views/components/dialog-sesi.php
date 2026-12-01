<?= render('components/dialog', [
    'id' => 'sesi-habis',
    'jenis' => 'peringatan',
    'judul' => 'Sesi Anda berakhir',
    'pesan' => 'Demi keamanan, Anda otomatis keluar setelah 30 menit tidak aktif. Masuk kembali untuk melanjutkan.',
    'label' => 'Masuk lagi',
    'href' => '/admin/login',
    'batal' => false,
]) ?>
<script type="module" src="/assets/js/sesi.js"></script>
