<?php $invalid = $gagal ? ' aria-invalid="true"' : '' ?>
<div class="masuk">
    <form class="kartu masuk-kartu" method="post" action="/admin/login">
        <?= csrfInput() ?>
        <div>
            <h1>Masuk Admin</h1>
            <p>Hanya untuk pengelola data sistem.</p>
        </div>
        <?php if ($gagal): ?>
            <?= render('components/alert', ['jenis' => 'galat', 'judul' => 'Username atau kata sandi salah', 'pesan' => 'Periksa kembali data Anda.']) ?>
        <?php endif ?>
        <label class="field">Username
            <input class="input" name="username" value="<?= e($username) ?>" placeholder="Masukkan username" autocomplete="username" required autofocus<?= $invalid ?>>
        </label>
        <label class="field">Kata sandi
            <input class="input" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required<?= $invalid ?>>
        </label>
        <button class="tombol tombol-primer tombol-lebar">Masuk</button>
        <a class="masuk-kembali" href="/">Kembali ke peta</a>
    </form>
</div>
