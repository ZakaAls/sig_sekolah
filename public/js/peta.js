const Peta = {
    // Pusat Kota Banjarmasin, urutan [latitude, longitude]
    pusat: [-3.3194, 114.5908],

    buat(idElemen, zoom = 12) {
        const map = L.map(idElemen).setView(Peta.pusat, zoom);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors',
        }).addTo(map);

        return map;
    },

    // Mencegah teks dari database dibaca sebagai HTML (XSS)
    esc(teks) {
        const d = document.createElement('div');
        d.textContent = teks ?? '';
        return d.innerHTML;
    },

    // Mengambil seluruh fitur (Feature) sekolah dari endpoint GeoJSON
    async ambilSekolah(jenjang = '') {
        const url = `${window.PETA_URL.data}?jenjang=${encodeURIComponent(jenjang)}`;
        const respon = await fetch(url);

        if (!respon.ok) {
            throw new Error('Gagal memuat data sekolah');
        }

        const data = await respon.json();
        return data.features;
    },

    // GeoJSON [lng, lat] menjadi Leaflet [lat, lng]
    latlng(fitur) {
        const [lng, lat] = fitur.geometry.coordinates;
        return [lat, lng];
    },

    popup(fitur) {
        const p = fitur.properties;
        const [lat, lng] = Peta.latlng(fitur);

        return `
            ${Peta.esc(p.nama)}
            NPSN: ${Peta.esc(p.npsn)}
            ${Peta.esc(p.jenjang)} - ${Peta.esc(p.status)}
            ${Peta.esc(p.alamat)}, ${Peta.esc(p.kecamatan)}
            Telp: ${Peta.esc(p.telepon) || '-'}
            Kepala sekolah: ${Peta.esc(p.kepala_sekolah) || '-'}
            Akreditasi: ${Peta.esc(p.akreditasi) || '-'}
            Siswa: ${p.jumlah_siswa ?? '-'} | Guru: ${p.jumlah_guru ?? '-'}
            Koordinat: ${lat}, ${lng}
        `;
    },

    // Jarak garis lurus (km) antara dua titik [lat, lng], rumus Haversine
    jarakKm(a, b) {
        const R = 6371;
        const rad = (x) => (x * Math.PI) / 180;
        const dLat = rad(b[0] - a[0]);
        const dLng = rad(b[1] - a[1]);
        const h = Math.sin(dLat / 2) ** 2 +
            Math.cos(rad(a[0])) * Math.cos(rad(b[0])) * Math.sin(dLng / 2) ** 2;

        return 2 * R * Math.asin(Math.sqrt(h));
    },

    // Penanda bulat berisi angka (dipakai pada menu Rute)
    ikonAngka(angka, warna) {
        return L.divIcon({
            className: '',
            iconSize: [30, 30],
            iconAnchor: [15, 15],
            html: `${angka}`,
        });
    },
};