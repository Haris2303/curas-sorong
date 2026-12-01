<?php
$invalid = $gagal ? ' aria-invalid="true" aria-describedby="pesan-login"' : '';
['awal' => $awal, 'akhir' => $akhir] = $ringkasan;
$labelKasus = $awal ? 'Kasus ' . ($awal === $akhir ? $awal : "{$awal}–{$akhir}") : 'Kasus tercatat';
$angka = ['Kelurahan' => $ringkasan['kelurahan'], 'Distrik' => $ringkasan['distrik'], $labelKasus => $ringkasan['kasus']];
?>
<div class="login">
    <div class="login-latar">
        <?= render('components/peta-ilustrasi') ?>
    </div>
    <div class="login-pengantar">
        <?= render('components/merek', ['sub' => true, 'kelas' => 'merek-terang']) ?>
        <div>
            <h2>Riwayat kasus begal,<br> terbaca per kelurahan.</h2>
            <p>Kelola data CURAS dan perbarui peta publik Kota Sorong dengan pengelompokan K-Means.</p>
        </div>
        <dl class="login-angka">
            <?php foreach ($angka as $label => $nilai): ?>
                <div>
                    <dt><?= e($label) ?></dt>
                    <dd><?= (int) $nilai ?></dd>
                </div>
            <?php endforeach ?>
        </dl>
    </div>
    <form class="kaca login-kartu" method="post" action="/admin/login">
        <?= csrfInput() ?>
        <div>
            <h1>Masuk Admin</h1>
            <p>Hanya untuk pengelola data sistem.</p>
        </div>
        <?php if ($gagal): ?>
            <div id="pesan-login">
                <?= render('components/alert', ['jenis' => 'galat', 'judul' => 'Username atau kata sandi salah',
                    'pesan' => 'Periksa kembali data Anda. Setelah 5 kali gagal, akun dikunci selama 15 menit.']) ?>
            </div>
        <?php endif ?>
        <label class="field">Username
            <input class="input" name="username" value="<?= e($username) ?>" placeholder="Masukkan username" autocomplete="username" required<?= $invalid ?>>
        </label>
        <label class="field">Kata sandi
            <input class="input" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required<?= $invalid ?>>
        </label>
        <button class="tombol tombol-primer tombol-lebar">Masuk <?= ikon('panah', 18) ?></button>
        <a class="login-kembali" href="/">Kembali ke peta</a>
    </form>
</div>
<?= empty($sesiHabis) ? '' : render('components/dialog-sesi') ?>
