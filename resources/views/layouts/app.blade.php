<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SIG Sekolah</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }
        .app-nav {
            background: #1e3a8a;
            color: #ffffff;
            border-bottom: 1px solid #172554;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        }
        .app-nav-inner {
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 10px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .app-nav-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }
        .app-brand {
            color: #ffffff;
            text-decoration: none;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin-right: 10px;
            white-space: nowrap;
        }
        .app-link {
            color: #eff6ff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 7px 12px;
            border-radius: 7px;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .app-link:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }
        .app-link.is-active {
            background: #ffffff;
            color: #1e3a8a;
            font-weight: 700;
        }
        .app-nav-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .app-user {
            font-size: 13px;
            font-weight: 600;
            color: #dbeafe;
            background: rgba(255, 255, 255, 0.12);
            padding: 6px 11px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .app-btn-logout {
            background: #ffffff;
            color: #1e3a8a;
            border: none;
            border-radius: 7px;
            padding: 7px 13px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .app-btn-logout:hover {
            background: #eff6ff;
            transform: translateY(-1px);
        }
        .app-main {
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 24px 28px;
        }
        #map-picker {
            height: 320px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
        }

        /* Tabel: lebih lega + ada garis pembatas kolom & baris */
        .app-main table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
        }
        .app-main thead th {
            background: #e2e8f0;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            padding: 13px 18px;
            border-right: 1px solid #cbd5e1;
            border-bottom: 1px solid #94a3b8;
            white-space: nowrap;
        }
        .app-main thead th:last-child {
            border-right: none;
        }
        .app-main tbody td {
            padding: 12px 18px;
            font-size: 14px;
            color: #1e293b;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        .app-main tbody td:last-child {
            border-right: none;
        }
        .app-main tbody tr:last-child td {
            border-bottom: none;
        }
        .app-main tbody tr:hover {
            background: #f8fafc;
        }

        /* Input pencarian, filter, dan tombol Cari/Filter */
        .app-main input[type="text"],
        .app-main input[type="search"],
        .app-main select {
            padding: 8px 12px;
            border: 1px solid #94a3b8;
            border-radius: 7px;
            background: #ffffff;
            color: #0f172a;
            font-size: 14px;
        }
        .app-main input[type="submit"],
        .app-main form button[type="submit"],
        .app-main button[type="submit"] {
            padding: 8px 16px;
            border-radius: 7px;
            border: 1px solid #1e3a8a;
            background: #1e3a8a;
            color: #fffffff5;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .app-main input[type="submit"]:hover,
        .app-main form button[type="submit"]:hover,
        .app-main button[type="submit"]:hover {
            background: #1d4ed8;
        }

        /* Link & tombol aksi di dalam sel tabel */
        .app-main tbody td a {
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-right: 10px;
        }
        .app-main tbody td a:hover {
            text-decoration: underline;
        }
        .app-main tbody td button[type="submit"] {
            padding: 4px 10px;
            border-radius: 6px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12px;
        }
        .app-main tbody td button[type="submit"]:hover {
            background: #fecaca;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <nav class="app-nav">
        <div class="app-nav-inner">
            <div class="app-nav-left">
                <a href="{{ url('/') }}" class="app-brand">SIG Sekolah</a>

                <a href="{{ url('/') }}"
                   class="app-link {{ request()->is('/') ? 'is-active' : '' }}">
                    Peta Publik
                </a>

                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}"
                       class="app-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        Dashboard
                    </a>
                @endif

                @if (Route::has('admin.sekolah.index'))
                    <a href="{{ route('admin.sekolah.index') }}"
                       class="app-link {{ request()->routeIs('admin.sekolah.*') ? 'is-active' : '' }}">
                        Data Sekolah
                    </a>
                @endif

                @if (Route::has('admin.users.index') && auth()->check() && (method_exists(auth()->user(), 'isAdmin') ? auth()->user()->isAdmin() : ((auth()->user()->role ?? null) === 'admin')))
                    <a href="{{ route('admin.users.index') }}"
                       class="app-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                        Pengguna
                    </a>
                @endif
            </div>

            <div class="app-nav-right">
                @auth
                    <span class="app-user">{{ auth()->user()->name }}</span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="app-btn-logout">Keluar</button>
                        </form>
                    @endif
                @elseif (Route::has('login'))
                    <a href="{{ route('login') }}" class="app-btn-logout" style="text-decoration: none;">
                        Masuk
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="app-main">
        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-900 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 border border-red-300 text-red-900 text-sm">
                <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>