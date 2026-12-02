<?php if ($bagian === 'langkah'): ?>
    <section class="kartu" id="langkah" data-saat-jalan hidden>
        <div class="kartu-judul">
            <h2>Proses berjalan</h2>
            <p id="mulai-proses">Estimasi selesai kurang dari satu menit</p>
        </div>
        <?= render('components/langkah', ['langkah' => $langkah]) ?>
    </section>
<?php else: ?>
    <section class="kartu" id="kartu-berjalan" data-saat-jalan hidden>
        <div class="status-proses">
            <span class="badge badge-info">Berjalan</span>
            <b>Sedang diproses</b>
        </div>
        <p>Jangan menutup halaman ini. Peta publik tetap menampilkan hasil sebelumnya sampai proses selesai.</p>
        <span class="memproses" role="status"><span class="putar" aria-hidden="true"></span>Memproses…</span>
    </section>
<?php endif ?>
