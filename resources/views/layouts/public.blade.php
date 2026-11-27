<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Peta Sekolah</title>
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        header.bar,
        .bar {
            min-height: 58px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px 18px;
            background: #1e3a8a;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
            z-index: 1000;
        }
        .brand {
            white-space: nowrap;
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.01em;
            margin-right: 4px;
        }
        .menu {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            flex: 1;
            padding: 2px 0;
        }
        .menu a {
            color: #f8fafc;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 7px;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .menu a:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }
        .menu a.aktif {
            background: #ffffff;
            color: #1e3a8a;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.2);
        }
        .masuk {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #1e3a8a;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 7px;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 700;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .masuk:hover {
            background: #eff6ff;
            transform: translateY(-1px);
        }
        main {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            padding: 10px 16px;
            font-size: 14px;
            background: #ffffff;
            border-bottom: 1px solid #cbd5e1;
        }
        .toolbar input,
        .toolbar select,
        .toolbar button {
            padding: 8px 11px;
            border: 1px solid #94a3b8;
            border-radius: 7px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
        }
        .toolbar button {
            background: #1e3a8a;
            color: #ffffff;
            border-color: #1e3a8a;
            font-weight: 600;
            cursor: pointer;
        }
        .toolbar button:hover {
            background: #1d4ed8;
        }
        .peta {
            flex: 1;
            min-height: 300px;
        }
        .panel {
            position: absolute;
            z-index: 1000;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.16);
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="bar">
        <strong class="brand">Peta Sekolah</strong>

        @php
            $menu = [
                'peta.index'   => 'Peta Sekolah',
                'peta.cari'    => 'Pencarian',
                'peta.klaster' => 'Klaster',
                'peta.panas'   => 'Peta Panas',
                'peta.wilayah' => 'Wilayah',
                'peta.rute'    => 'Rute',
                'peta.alamat'  => 'Cek Lokasi',
            ];
        @endphp
        <nav class="menu">
            @foreach ($menu as $nama => $label)
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}"
                        @class(['aktif' => request()->routeIs($nama)])>
                        {{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>

        @auth
            <a class="masuk" href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a class="masuk" href="{{ route('login') }}">Masuk</a>
        @endauth
    </header>

    <main>
        @yield('content')
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        window.PETA_URL = {
            data: "{{ route('peta.data') }}",
            wilayah: "{{ route('peta.data.wilayah') }}",
        };
    </script>
    <script src="{{ asset('js/peta.js') }}"></script>
    @stack('scripts')
</body>
</html>