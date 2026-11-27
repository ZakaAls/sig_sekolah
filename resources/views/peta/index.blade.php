@extends('layouts.public')
@section('title', 'Peta Sekolah')

@push('styles')
    <style>
        .peta-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .peta-filter-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .peta-filter-group label {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
        }
        .peta-filter-group select {
            padding: 7px 12px;
            font-size: 14px;
            font-weight: 500;
            color: #0f172a;
            background-color: #f8fafc;
            border: 1px solid #94a3b8;
            border-radius: 8px;
            cursor: pointer;
            outline: none;
        }
        .peta-filter-group select:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.2);
        }
        .peta-status {
            font-size: 13px;
            font-weight: 600;
            color: #1e3a8a;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 5px 12px;
            border-radius: 999px;
        }
        .peta {
            height: 72vh;
            min-height: 460px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
    </style>
@endpush

@section('content')
    <div class="peta-toolbar">
        <div class="peta-filter-group">
            <label for="jenjang">Jenjang</label>
            <select id="jenjang">
                <option value="">Semua jenjang</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="SMK">SMK</option>
            </select>
        </div>

        <span id="jumlah-sekolah" class="peta-status">Memuat data...</span>
    </div>

    <div id="peta" class="peta"></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const map = Peta.buat('peta');
            const layerGroup = L.layerGroup().addTo(map);
            const jumlahEl = document.getElementById('jumlah-sekolah');
            const selectJenjang = document.getElementById('jenjang');

            async function muatData(jenjang = '') {
                layerGroup.clearLayers();
                jumlahEl.textContent = 'Memuat data...';

                try {
                    const features = await Peta.ambilSekolah(jenjang);
                    const bounds = [];

                    features.forEach(fitur => {
                        const [lat, lng] = Peta.latlng(fitur);
                        if (lat !== undefined && lng !== undefined && !Number.isNaN(Number(lat)) && !Number.isNaN(Number(lng))) {
                            const marker = L.marker([lat, lng]).bindPopup(Peta.popup(fitur));
                            layerGroup.addLayer(marker);
                            bounds.push([lat, lng]);
                        }
                    });

                    jumlahEl.textContent = `${features.length} sekolah`;

                    if (bounds.length > 0) {
                        map.fitBounds(bounds, { padding: [30, 30] });
                    }
                } catch (error) {
                    console.error(error);
                    jumlahEl.textContent = 'Gagal memuat data';
                }
            }

            await muatData();

            selectJenjang.addEventListener('change', (e) => {
                muatData(e.target.value);
            });
        });
    </script>
@endpush