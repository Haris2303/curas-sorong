<div class="skeleton" role="status">
    <span class="skeleton-judul"><?= e($judul ?? 'Memuat data') ?></span>
    <div class="skeleton-isi" aria-hidden="true">
        <?= str_repeat('<span></span>', $baris ?? 4) ?>
    </div>
</div>
