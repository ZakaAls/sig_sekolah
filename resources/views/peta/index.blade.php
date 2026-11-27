@extends('layouts.public')
@section('title', 'Peta Sekolah')

@section('content')
    <div class="toolbar">
        <label for="jenjang">Jenjang</label>
        <select id="jenjang">
            <option value="">Semua jenjang</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
    </div>

    <div id="peta" class="peta"></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const map = Peta.buat('peta');
            let layerGroup = L.layerGroup().addTo(map);

            async function muatData(jenjang = '') {
                layerGroup.clearLayers();
                try {
                    const features = await Peta.ambilSekolah(jenjang);
                    features.forEach(fitur => {
                        const [lat, lng] = Peta.latlng(fitur);
                        const marker = L.marker([lat, lng]).bindPopup(Peta.popup(fitur));
                        layerGroup.addLayer(marker);
                    });
                } catch (error) {
                    console.error(error);
                }
            }

            await muatData();

            document.getElementById('jenjang').addEventListener('change', (e) => {
                muatData(e.target.value);
            });
        });
    </script>
@endpush