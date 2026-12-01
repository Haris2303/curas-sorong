<div class="toast" role="<?= $jenis === 'galat' ? 'alert' : 'status' ?>"<?= empty($tetap) && in_array($jenis, ['sukses', 'info'], true) ? ' data-otomatis' : '' ?>>
    <span class="bulatan bulatan-kecil bulatan-<?= e($jenis) ?>"><?= ikon(ikonJenis($jenis), 16) ?></span>
    <div class="toast-isi">
        <b><?= e($judul) ?></b>
        <span><?= e($pesan) ?></span>
    </div>
    <button type="button" class="toast-tutup" aria-label="Tutup" data-toast-tutup>&times;</button>
</div>
