const wadah = document.querySelector('#peta');
const status = document.querySelector('#peta-status');
const gaya = getComputedStyle(document.documentElement);
const token = (nama) => gaya.getPropertyValue(nama).trim();

const WARNA = { Tinggi: token('--tinggi'), Sedang: token('--sedang'), Rendah: token('--rendah') };
const TANPA_HASIL = token('--border-strong');
const GARIS = token('--background');

function tampilkanStatus(pesan) {
    status.textContent = pesan;
    status.hidden = false;
}

function isiLegenda(ringkasan, adaHasil) {
    document.querySelectorAll('[data-jumlah]').forEach((el) => {
        el.textContent = adaHasil ? ringkasan[el.dataset.jumlah] : '–';
    });
}

function gayaWilayah(fitur) {
    const kategori = fitur.properties.kategori;
    return {
        color: GARIS,
        weight: 1.5,
        lineJoin: 'round',
        fillColor: WARNA[kategori] ?? TANPA_HASIL,
        fillOpacity: kategori ? 0.9 : 1,
    };
}

function gambarPeta(data) {
    const peta = L.map(wadah, { attributionControl: false, zoomControl: false, zoomSnap: 0.25 });
    L.control.zoom({ position: 'bottomright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(peta);

    const lapisan = L.geoJSON(data, { style: gayaWilayah }).addTo(peta);
    if (data.features.length) {
        peta.fitBounds(lapisan.getBounds(), { padding: [24, 24] });
    } else {
        peta.setView([-0.88, 131.26], 12);
        tampilkanStatus('Batas wilayah belum tersedia.');
    }
}

async function muat() {
    try {
        const respons = await fetch(wadah.dataset.sumber, { headers: { Accept: 'application/json' } });
        if (!respons.ok) {
            throw new Error(respons.status);
        }
        const data = await respons.json();
        isiLegenda(data.ringkasan, data.ada_hasil);
        gambarPeta(data);
    } catch {
        tampilkanStatus('Peta tidak dapat dimuat. Muat ulang halaman.');
    }
}

muat();
