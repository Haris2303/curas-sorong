// formulir unggah: kirim otomatis saat berkas dipilih atau diseret
function siapkanUnggah(form) {
    const zona = form.querySelector('.unggah');
    const isian = form.querySelector('input[type="file"]');
    const judul = zona.querySelector('b');
    const keterangan = zona.querySelector('span');
    const maks = Number(form.dataset.maks);

    function kirim() {
        const berkas = isian.files[0];
        if (!berkas) {
            return;
        }
        if (berkas.size > maks) {
            keterangan.className = 'pesan-galat';
            keterangan.setAttribute('role', 'alert');
            keterangan.textContent = `Ukuran berkas melebihi ${maks / 1048576} MB.`;
            isian.value = '';
            return;
        }
        judul.textContent = 'Mengunggah berkas...';
        keterangan.textContent = berkas.name;
        form.submit();
    }

    isian.addEventListener('change', kirim);
    zona.addEventListener('dragover', (e) => {
        e.preventDefault();
        zona.classList.add('disorot');
    });
    zona.addEventListener('dragleave', () => zona.classList.remove('disorot'));
    zona.addEventListener('drop', (e) => {
        e.preventDefault();
        zona.classList.remove('disorot');
        isian.files = e.dataTransfer.files;
        kirim();
    });
}

document.querySelectorAll('[data-unggah]').forEach(siapkanUnggah);
