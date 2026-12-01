<section class="galat galat-<?= (int) $kode ?>">
    <span class="galat-ikon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <?php if ($kode === 404): ?>
                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
            <?php else: ?>
                <path d="M12 3 2 20h20L12 3zM12 10v4M12 17.5v.01"/>
            <?php endif ?>
        </svg>
    </span>
    <span class="galat-kode">Galat <?= (int) $kode ?></span>
    <h1><?= e($judul) ?></h1>
    <p><?= e($pesan) ?></p>
    <a class="tombol tombol-primer" href="/">Kembali ke peta</a>
</section>
