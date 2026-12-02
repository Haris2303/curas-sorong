<?php
$langkah = [
    ['Data kasus', "Jumlah kasus CURAS per kelurahan tahun $rentang dari Polresta Sorong Kota."],
    ['Normalisasi', 'Empat variabel diseragamkan skalanya dengan Min-Max agar adil dibandingkan.'],
    ['K-Means', 'Kelurahan dikelompokkan menjadi tiga cluster berdasarkan kemiripan pola kasus.'],
    ['Peta', 'Cluster diberi kategori Rendah, Sedang, Tinggi lalu diwarnai pada peta per kelurahan.'],
];
$cara = [
    'Tinggi' => 'Riwayat kasus relatif banyak dibanding kelurahan lain.',
    'Sedang' => 'Riwayat kasus berada di tingkat menengah.',
    'Rendah' => 'Riwayat kasus relatif sedikit.',
];
$batasan = [
    'Peta menunjukkan riwayat kasus yang tercatat, bukan prediksi kejadian di masa depan.',
    'Data tahun berjalan dikonversi ke dasar satu tahun penuh.',
    'Kategori bersifat relatif antar kelurahan di Kota Sorong, bukan ukuran keselamatan mutlak.',
    'Kasus yang tidak dilaporkan ke kepolisian tidak tercakup.',
];
$sumber = [
    "Data kasus: Polresta Sorong Kota, $rentang.",
    'Batas wilayah kelurahan: BPS.',
    'Hanya data agregat per kelurahan. Tidak ada identitas korban atau pelaku.',
];
?>
<div class="tentang">
    <div class="tentang-kepala">
        <a class="tentang-kembali" href="/">← Kembali ke peta</a>
        <h1>Tentang peta kerawanan ini</h1>
        <p>Peta ini membantu masyarakat dan pemangku kepentingan melihat sebaran riwayat kasus pencurian dengan kekerasan (CURAS, atau begal) per kelurahan di Kota Sorong. Pengelompokan dilakukan dengan algoritma K-Means.</p>
    </div>

    <div>
        <h2 class="tentang-judul">Dari data ke peta</h2>
        <div class="tentang-langkah">
            <?php foreach ($langkah as $no => [$nama, $uraian]): ?>
                <div class="kartu tentang-langkah-isi">
                    <span class="tentang-no"><?= $no + 1 ?></span>
                    <b><?= e($nama) ?></b>
                    <span><?= e($uraian) ?></span>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <div class="tentang-baris">
        <section class="kartu tentang-kartu">
            <h2>Cara membaca peta</h2>
            <?php foreach ($cara as $nama => $uraian): ?>
                <div class="tentang-kategori">
                    <span class="badge badge-<?= e(strtolower($nama)) ?>"><?= e($nama) ?></span>
                    <span><?= e($uraian) ?></span>
                </div>
            <?php endforeach ?>
        </section>
        <section class="kartu tentang-kartu">
            <h2>Batasan</h2>
            <ul>
                <?php foreach ($batasan as $butir): ?>
                    <li><?= e($butir) ?></li>
                <?php endforeach ?>
            </ul>
        </section>
        <section class="kartu tentang-kartu">
            <h2>Sumber data dan privasi</h2>
            <ul>
                <?php foreach ($sumber as $butir): ?>
                    <li><?= e($butir) ?></li>
                <?php endforeach ?>
            </ul>
        </section>
    </div>
</div>
