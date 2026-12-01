<?php $invalid = $gagal ? ' aria-invalid="true" aria-describedby="pesan-login"' : '' ?>
<div class="login">
    <div class="login-panel">
        <?= render('components/merek', ['kelas' => 'merek-terang']) ?>
        <div class="login-pengantar">
            <h2>Peta kerawanan begal per kelurahan, Kota Sorong</h2>
            <p>Kelola data kasus CURAS dari Polresta Sorong Kota dan jalankan pengelompokan K-Means untuk memperbarui peta publik.</p>
        </div>
        <div class="login-peta">
            <?= render('components/peta-ilustrasi') ?>
        </div>
    </div>
    <div class="login-sisi">
        <form class="kartu login-kartu" method="post" action="/admin/login">
            <?= csrfInput() ?>
            <div class="login-judul">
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
            <button class="tombol tombol-primer tombol-lebar">Masuk</button>
            <a class="login-kembali" href="/">Kembali ke peta</a>
        </form>
    </div>
</div>
