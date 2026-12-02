import { isiRingkasan, kosongkanPanel, sembunyikanDaftar, tampilkanDaftar, tampilkanKelurahan } from './panel-peta.js';
import { pasangFilter } from './filter-peta.js';

const wadah = document.querySelector('#peta');
const status = document.querySelector('#peta-status');
const gaya = getComputedStyle(document.documentElement);
const token = (nama) => gaya.getPropertyValue(nama).trim();

const WARNA = { Tinggi: token('--tinggi'), Sedang: token('--sedang'), Rendah: token('--rendah') };
const TANPA_HASIL = token('--tanpa-hasil');
const GARIS = token('--background');
const GARIS_TERPILIH = token('--text-primary');
const OPASITAS_REDUP = 0.18;

let peta;
let lapisan;
let terpilih = null;
let kategoriAktif = '';

function tampilkanStatus(pesan) {
    status.textContent = pesan;
    status.hidden = false;
}

function gayaWilayah(fitur) {
    const kategori = fitur.properties.kategori;
    const redup = kategoriAktif && kategori !== kategoriAktif;
    return {
        color: GARIS,
        weight: 1.5,
        lineJoin: 'round',
        fillColor: WARNA[kategori] ?? TANPA_HASIL,
        fillOpacity: redup ? OPASITAS_REDUP : kategori ? 0.9 : 1,
        bubblingMouseEvents: false,
    };
}

function gayaTerpilih(layer) {
    layer.setStyle({ color: GARIS_TERPILIH, weight: 3 });
    layer.bringToFront();
}

function terapkanFilter(kategori, data) {
    kategoriAktif = kategori;
    lapisan.setStyle(gayaWilayah);
    if (terpilih) {
        gayaTerpilih(terpilih);
    }
    if (kategori) {
        tampilkanDaftar(kategori, data.features.map((f) => f.properties));
    } else {
        sembunyikanDaftar();
    }
}

function tampilkanBelumAdaHasil() {
    document.querySelector('#belum-ada-hasil').hidden = false;
    document.querySelectorAll('#legenda .legenda-baris').forEach((baris) => {
        baris.hidden = baris.id !== 'legenda-kosong';
    });
}

function lepasPilihan() {
    if (!terpilih) {
        return;
    }
    terpilih.unbindTooltip();
    lapisan.resetStyle(terpilih);
    terpilih = null;
    kosongkanPanel();
}

function pilih(layer) {
    if (layer === terpilih) {
        return;
    }
    lepasPilihan();
    terpilih = layer;
    gayaTerpilih(layer);
    layer.bindTooltip(layer.feature.properties.nama, { permanent: true, direction: 'center', className: 'label-terpilih' }).openTooltip();
    tampilkanKelurahan(layer.feature.properties);
}

function tampilkanSebentar(pesan) {
    tampilkanStatus(pesan);
    setTimeout(() => status.textContent === pesan && (status.hidden = true), 4000);
}

function pilihDariCari({ nama, distrik }) {
    const layer = lapisan?.getLayers().find((l) => l.feature.properties.nama === nama && l.feature.properties.distrik === distrik);
    if (!layer) {
        tampilkanSebentar('Batas wilayah kelurahan ini belum tersedia di peta.');
        return;
    }
    pilih(layer);
    peta.fitBounds(layer.getBounds(), { maxZoom: 15, padding: [80, 80] });
}

function bisaDiakses(layer) {
    const { nama, kategori } = layer.feature.properties;
    const el = layer.getElement();
    el.setAttribute('tabindex', '0');
    el.setAttribute('role', 'button');
    el.setAttribute('aria-label', `${nama}, kerawanan ${kategori ? kategori.toLowerCase() : 'belum ada hasil'}`);
    el.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            pilih(layer);
        }
    });
}

function gambarPeta(data) {
    peta = L.map(wadah, { attributionControl: false, zoomControl: false, zoomSnap: 0.25 });
    L.control.zoom({ position: 'topright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(peta);

    lapisan = L.geoJSON(data, {
        style: gayaWilayah,
        onEachFeature: (fitur, layer) => layer.on('click', () => pilih(layer)),
    }).addTo(peta);
    peta.on('click', lepasPilihan);
    document.addEventListener('keydown', (e) => e.key === 'Escape' && lepasPilihan());

    if (data.features.length) {
        peta.fitBounds(lapisan.getBounds(), { padding: [24, 24] });
    } else {
        peta.setView([-0.88, 131.26], 12);
        tampilkanStatus('Batas wilayah belum tersedia.');
    }
    // elemen SVG baru ada setelah peta punya posisi
    lapisan.eachLayer(bisaDiakses);
}

async function muat() {
    try {
        const respons = await fetch(wadah.dataset.sumber, { headers: { Accept: 'application/json' } });
        if (!respons.ok) {
            throw new Error(respons.status);
        }
        const data = await respons.json();
        isiRingkasan(data.ringkasan, data.ada_hasil);
        gambarPeta(data);
        pasangFilter(data.ringkasan, data.ada_hasil, (kategori) => terapkanFilter(kategori, data));
        if (!data.ada_hasil) {
            tampilkanBelumAdaHasil();
        }
    } catch {
        tampilkanStatus('Peta tidak dapat dimuat. Muat ulang halaman.');
    }
}

document.addEventListener('kelurahan:pilih', (e) => pilihDariCari(e.detail));
muat();
