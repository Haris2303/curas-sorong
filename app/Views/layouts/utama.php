<?php
$menu ??= '';
$contoh = ($contohCari ?? null) ? ', misalnya ' . $contohCari : '';
?>
<!doctype html>
<html lang="id">
<?= render('layouts/kepala', ['judul' => $judul, 'css' => $css ?? [], 'skrip' => $skrip ?? [], 'modul' => $modul ?? []]) ?>
<body>
    <a class="lewati" href="#konten">Lewati ke konten utama</a>
    <header class="kaca header">
        <?= render('components/merek', ['sub' => true]) ?>
        <form class="header-cari" action="/" method="get" role="search">
            <div class="cari-wadah">
                <div class="cari-baris">
                    <label class="cari">
                        <?= ikon('cari') ?>
                        <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="Cari kelurahan<?= e($contoh) ?>" aria-label="Cari kelurahan" autocomplete="off"
                            role="combobox" aria-expanded="false" aria-controls="cari-daftar" aria-autocomplete="list">
                    </label>
                    <button type="button" class="tombol-ikon cari-tutup" aria-label="Tutup pencarian"><?= ikon('tutup') ?></button>
                </div>
                <template id="cari-ikon-pin"><?= ikon('pin') ?></template>
                <div id="cari-panel" class="kaca cari-panel" hidden>
                    <span id="cari-jumlah" class="cari-jumlah"></span>
                    <div id="cari-daftar" role="listbox" aria-label="Hasil pencarian kelurahan"></div>
                    <div id="cari-kosong" class="cari-kosong" hidden>
                        <span class="bulatan bulatan-info"><?= ikon('cari', 20) ?></span>
                        <b>Kelurahan tidak ditemukan</b>
                        <span class="cari-kosong-saran">Periksa penulisan, atau ketik sebagian nama kelurahan<?= $contohCari ?? null ? ', misalnya "' . e(str_replace('Kelurahan ', '', $contohCari)) . '"' : '' ?>.</span>
                    </div>
                </div>
            </div>
        </form>
        <nav class="header-nav" aria-label="Utama">
            <a class="header-tautan" href="/tentang"<?= $menu === '/tentang' ? ' aria-current="page"' : '' ?>>Tentang</a>
            <a class="tombol tombol-gelap header-masuk" href="/admin/login">Masuk Admin</a>
        </nav>
    </header>
    <main class="konten" id="konten">
        <?= $isi ?>
    </main>
</body>
</html>
