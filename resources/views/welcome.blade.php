<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Layanan Administrasi Perpustakaan Digital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            color-scheme: light;
            --ui-line: #e5eaf3;
            --ui-shadow: 0 12px 30px rgba(24, 39, 75, .07);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f3f6fc !important;
            color: #182338;
        }

        aside {
            background: linear-gradient(180deg, #111c3a 0%, #172554 58%, #1e1b4b 100%) !important;
            box-shadow: 12px 0 32px rgba(15, 23, 42, .13);
            border-right: 1px solid rgba(255,255,255,.08);
        }

        aside > div:first-child {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
            border-color: rgba(255,255,255,.12) !important;
        }

        .sidebar-item {
            transition: all .15s ease;
            border: 1px solid transparent;
            border-radius: 12px;
            margin-top: 3px;
        }

        .sidebar-item:hover {
            background: rgba(255,255,255,.09);
            border-color: rgba(255,255,255,.08);
            transform: translateX(3px);
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        main { min-width: 0; }

        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e6eaf2 !important;
            box-shadow: 0 5px 22px rgba(20, 35, 70, .04);
            backdrop-filter: blur(14px);
        }

        main > header > div {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        main > div {
            max-width: 1740px;
            margin-inline: auto;
            padding-top: 1.5rem;
            padding-bottom: 2.5rem;
        }

        main > div > section { margin-bottom: 1.8rem; }

        /* HERO */
        .hero-section {
            position: relative;
            overflow: hidden;
            min-height: 310px;
            padding: 2.8rem 2.4rem 7.5rem;
            border-radius: 0 0 24px 24px;
            color: #fff;
            background:
                linear-gradient(100deg, rgba(4, 35, 73, .96), rgba(8, 54, 99, .83)),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=2000&q=85');
            background-size: cover;
            background-position: center 48%;
            box-shadow: 0 16px 35px rgba(7, 39, 76, .18);
        }

        .hero-section::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -75px;
            top: -145px;
            border-radius: 50%;
            border: 38px solid rgba(255,255,255,.09);
            pointer-events: none;
        }

        .hero-section h1 {
            color: #fff !important;
            font-size: clamp(1.9rem, 3.4vw, 3rem);
            line-height: 1.15;
            letter-spacing: -.035em;
            max-width: 850px;
            font-weight: 800;
        }

        .hero-section p { color: rgba(255,255,255,.85) !important; }

        .hero-section a {
            color: #07366a !important;
            background: #fff !important;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(15,23,42,.12);
            position: relative;
            z-index: 2;
        }

        .hero-section a:hover { background: #f1f5f9 !important; }

        /* STATISTIK */
        .stats-wrapper {
            position: relative;
            z-index: 5;
            margin-top: -75px;
            padding: 0 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--ui-line) !important;
            border-radius: 19px !important;
            padding: 1.45rem !important;
            box-shadow: 0 10px 25px rgba(24, 39, 75, .09);
            background: #fff;
            min-height: 145px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4f46e5, #818cf8);
        }

        .stat-card:nth-child(2)::before {
            background: linear-gradient(90deg, #2563eb, #60a5fa);
        }

        .stat-card:nth-child(3)::before {
            background: linear-gradient(90deg, #0284c7, #38bdf8);
        }

        .stat-card:nth-child(4)::before {
            background: linear-gradient(90deg, #d97706, #fbbf24);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 35px rgba(28,43,76,.13);
        }

        /* AKSES CEPAT */
        .quick-access-card {
            min-height: 150px;
            border: 1px solid #e3e9f4 !important;
            border-radius: 18px !important;
            padding: 1.2rem !important;
            box-shadow: 0 7px 20px rgba(28, 43, 76, .045);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .quick-access-card:hover {
            transform: translateY(-4px);
            border-color: #c7d2fe !important;
            box-shadow: 0 15px 28px rgba(79,70,229,.11);
        }

        .quick-access-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
        }

        /* PANEL */
        .dashboard-panel {
            background: #fff !important;
            border: 1px solid var(--ui-line) !important;
            border-radius: 20px !important;
            box-shadow: var(--ui-shadow) !important;
        }

        .progress-bar {
            background: linear-gradient(90deg, #4f46e5, #06b6d4) !important;
            transition: width .6s ease;
        }

        .chart-container {
            position: relative;
            height: 280px;
        }

        /* PERINGATAN */
        .alert-panel {
            background: #fff7f7;
            border: 1px solid #fecaca;
            border-left: 5px solid #dc2626;
            border-radius: 18px;
            padding: 20px 22px;
            box-shadow: 0 6px 18px rgba(220, 38, 38, .05);
        }

        /* KOLEKSI BUKU */
        .collection-section { width: 100%; }

        .collection-panel {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .collection-box {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 22px;
            min-width: 0;
            box-shadow: 0 2px 5px rgba(15, 23, 42, .04);
        }

        .collection-heading { margin-bottom: 20px; }

        .collection-heading h3 {
            color: #172554;
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .collection-heading p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .collection-books {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .collection-item { min-width: 0; }

        .collection-image {
            width: 100%;
            aspect-ratio: 3 / 4;
            position: relative;
            overflow: hidden;
            border-radius: 13px;
            background: #f1f5f9;
            box-shadow: 0 5px 12px rgba(15, 23, 42, .12);
        }

        .collection-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .collection-rank,
        .collection-new {
            position: absolute;
            top: 8px;
            left: 8px;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .collection-rank {
            color: #172554;
            background: #fbbf24;
        }

        .collection-new {
            color: #fff;
            background: #1e40af;
        }

        .collection-no-cover {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #64748b;
            text-align: center;
            padding: 5px;
        }

        .collection-no-cover span { font-size: 30px; }
        .collection-no-cover small { font-size: 10px; }

        .collection-info { margin-top: 10px; }

        .collection-info h4 {
            color: #172554;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
            margin: 0 0 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .collection-info p {
            color: #64748b;
            font-size: 12px;
            margin: 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .collection-empty {
            color: #94a3b8;
            font-size: 13px;
            grid-column: 1 / -1;
        }

        /* BAR INVENTORY PER JUDUL */
        .inventory-slider { position: relative; overflow: hidden; }
        .inventory-slider-track { display:flex; transition:transform .35s ease; }
        .inventory-slider-page { flex:0 0 100%; min-width:0; }
        .inventory-bar-list { display:flex; flex-direction:column; gap:17px; padding:4px 0; }
        .inventory-bar-item { min-width:0; }
        .inventory-bar-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:7px; }
        .inventory-bar-title { color:#334155; font-size:12px; font-weight:600; line-height:1.4; min-width:0; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
        .inventory-bar-count { flex-shrink:0; color:#4338ca; background:#eef2ff; border-radius:7px; padding:3px 8px; font-size:11px; font-weight:700; white-space:nowrap; }
        .inventory-bar-track { width:100%; height:9px; border-radius:99px; overflow:hidden; background:#f1f5f9; }
        .inventory-bar-fill { height:100%; min-width:3px; border-radius:99px; background:linear-gradient(90deg,#6366f1,#8b5cf6); transition:width .4s ease; }
        .inventory-slider-footer { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:18px; }
        .inventory-slider-dots { display:flex; align-items:center; gap:6px; }
        .inventory-slider-dot { width:7px; height:7px; padding:0; border:0; border-radius:99px; background:#cbd5e1; cursor:pointer; }
        .inventory-slider-dot.active { width:22px; background:#4f46e5; }
        .inventory-slider-nav { display:flex; align-items:center; gap:8px; }
        .inventory-slider-nav button { width:32px; height:32px; border:1px solid #e2e8f0; border-radius:9px; background:#fff; color:#334155; cursor:pointer; font-size:18px; }
        .inventory-slider-nav button:hover:not(:disabled) { background:#4f46e5; color:#fff; border-color:#4f46e5; }
        .inventory-slider-nav button:disabled { opacity:.35; cursor:not-allowed; }
        .inventory-slider-empty { padding:35px 15px; text-align:center; color:#94a3b8; font-size:13px; }

        /* TABEL */
        table { border-collapse: separate; border-spacing: 0; }

        table thead th {
            letter-spacing: .06em;
            font-size: .68rem;
            color: #64748b;
            background: #f8faff;
        }

        table tbody tr { transition: background-color .15s ease; }
        table tbody tr:hover { background: #f7f9ff; }
        table tbody td { border-bottom-color: #edf1f7 !important; }

        @media (max-width: 1100px) {
            .collection-books {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .collection-panel { grid-template-columns: 1fr; }
            .hero-section { min-height: 290px; }
            .stats-wrapper { margin-top: -55px; }
        }

        @media (max-width: 640px) {
            main > div { padding: 1rem; }

            .hero-section {
                padding: 2rem 1.3rem 6rem;
                min-height: 270px;
                border-radius: 0 0 19px 19px;
            }

            .hero-section h1 { font-size: 1.8rem; }

            .stats-wrapper {
                padding: 0 .25rem;
                margin-top: -45px;
            }

            .stat-card {
                min-height: 125px;
                padding: 1rem !important;
            }

            .quick-access-card {
                min-height: 130px;
                padding: 1rem !important;
            }

            .chart-container { height: 240px; }

            .alert-panel { padding: 17px; }
        }

        @media (max-width: 500px) {
            .collection-box { padding: 15px; }

            .collection-books {
                gap: 9px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .collection-info h4 { font-size: 11px; }
            .collection-info p { font-size: 10px; }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">
<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="w-72 bg-slate-900 text-white fixed left-0 top-0 bottom-0 z-40 hidden lg:flex flex-col">
        <div class="px-6 py-5 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-lg font-bold shadow-md">P</div>
                <div>
                    <h1 class="font-bold text-base leading-tight">Perpustakaan</h1>
                    <p class="text-[11px] text-slate-400 mt-0.5">Politeknik Negeri Semarang</p>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-5 scrollbar-hide">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 px-3 mb-3">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-sm">Dashboard</span>
            </a>

            <a href="{{ route('anggota.index') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('anggota.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-sm">Data Anggota</span>
            </a>

            <a href="{{ route('buku.index') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('buku.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="text-sm">Data Buku</span>
            </a>

            <a href="{{ route('eksemplar.index') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('eksemplar.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm4 0h6M8 9h8M8 13h8M8 17h5"/>
                </svg>
                <span class="text-sm">Data Eksemplar</span>
            </a>

            {{-- TRANSAKSI --}}
            <div class="mt-1">
                <button type="button" id="btn-transaksi"
                        class="w-full sidebar-item flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span class="text-sm">Transaksi</span>
                    </span>
                    <svg id="icon-transaksi" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="submenu-transaksi" class="hidden mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="{{ route('peminjaman.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('peminjaman.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Peminjaman
                    </a>
                    <a href="{{ route('pengembalian.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('pengembalian.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Pengembalian
                    </a>
                    <a href="{{ route('denda.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('denda.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Denda
                    </a>
                </div>
            </div>

            {{-- MONITORING --}}
            <div class="mt-1">
                <button type="button" id="btn-monitoring"
                        class="w-full sidebar-item flex items-center justify-between px-4 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0120 6v13a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm">Monitoring</span>
                    </span>
                    <svg id="icon-monitoring" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="submenu-monitoring" class="hidden mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="{{ route('riwayat-laporan.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('riwayat-laporan.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Riwayat & Laporan
                    </a>
                    <a href="{{ route('audit.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('audit.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Audit Log
                    </a>
                    <a href="{{ route('laporan-buku.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('laporan-buku.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Buku Hilang/Rusak
                    </a>
                    <a href="{{ route('pengaturan.index') }}"
                       class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-xl text-sm
                              {{ request()->routeIs('pengaturan.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Pengaturan
                    </a>
                </div>
            </div>
        </div>

        <div class="px-4 pb-5 border-t border-slate-800 pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12H3m0 0l4-4m-4 4l4 4m5-9V5a2 2 0 012-2h4a2 2 0 012 2v14a2 2 0 01-2 2h-4a2 2 0 01-2-2v-2"/>
                    </svg>
                    <span class="text-sm font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ===================== MAIN CONTENT ===================== --}}
    <main class="flex-1 lg:ml-72">

        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Dashboard</p>
                        <h2 class="text-lg font-bold text-slate-800">
                            Sistem Perpustakaan RFID
                        </h2>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-2 text-sm text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Online
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center font-semibold text-indigo-700 text-sm">
                                {{ strtoupper(substr(session('user_nama', 'Administrator'), 0, 1)) }}
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ session('user_nama', 'Administrator') }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ '@' . session('user_username', 'admin') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-5 sm:p-8">

            {{-- 1. HERO --}}
            <section class="hero-section mb-0">
                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-widest mb-3">
                            Sistem Informasi Perpustakaan
                        </p>

                        <h1>
                            Portal Layanan Administrasi Perpustakaan Digital
                        </h1>

                        <p class="text-sm sm:text-base mt-4 max-w-2xl">
                            Selamat datang, {{ session('user_nama', 'Administrator') }}.
                            Kelola koleksi buku, anggota, peminjaman, dan pengembalian
                            melalui satu sistem perpustakaan digital.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('buku.koleksi') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold transition">
                            Lihat Koleksi
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- 2. STATISTIK --}}
            <section class="stats-wrapper">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="stat-card">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Total Buku</p>
                                <p class="text-3xl font-bold text-slate-800 mt-2">
                                    {{ $totalBuku ?? 0 }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">Koleksi terdaftar</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Buku Tersedia</p>
                                <p class="text-3xl font-bold text-slate-800 mt-2">
                                    {{ $bukuTersedia ?? 0 }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">Siap dipinjam</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                                <p class="text-3xl font-bold text-slate-800 mt-2">
                                    {{ $sedangDipinjam ?? 0 }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">Aktif dipinjam</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Total Anggota</p>
                                <p class="text-3xl font-bold text-slate-800 mt-2">
                                    {{ $totalAnggota ?? 0 }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">Anggota terdaftar</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- 3. AKSES CEPAT --}}
            <section class="mb-7">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-800">Akses Cepat</h3>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Akses menu yang sering digunakan
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4">

                    <a href="{{ route('anggota.create') }}" class="quick-access-card bg-white group">
                        <div class="quick-access-icon bg-violet-50 text-violet-600 flex items-center justify-center group-hover:bg-violet-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M18 9v6m3-3h-6m-3-6a4 4 0 11-8 0 4 4 0 018 0zM3 20a7 7 0 0114 0"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-800 mt-3">Tambah Anggota</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Daftarkan anggota baru</p>
                    </a>

                    <a href="{{ route('buku.create') }}" class="quick-access-card bg-white group">
                        <div class="quick-access-icon bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-800 mt-3">Tambah Buku</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Tambahkan koleksi baru</p>
                    </a>

                    <a href="{{ route('eksemplar.create') }}" class="quick-access-card bg-white group">
                        <div class="quick-access-icon bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-800 mt-3">Tambah Eksemplar</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Tambahkan salinan buku</p>
                    </a>

                    <a href="{{ route('peminjaman.create') }}" class="quick-access-card bg-white group">
                        <div class="quick-access-icon bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-800 mt-3">Peminjaman</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Catat transaksi baru</p>
                    </a>

                    <a href="{{ route('pengembalian.create') }}" class="quick-access-card bg-white group">
                        <div class="quick-access-icon bg-red-50 text-red-600 flex items-center justify-center group-hover:bg-red-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-800 mt-3">Pengembalian</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Proses buku kembali</p>
                    </a>

                </div>
            </section>

            {{-- 4. PERINGATAN --}}
            @if(($totalTerlambat ?? 0) > 0 || ($totalDendaBelumLunas ?? 0) > 0)
                <section class="alert-panel mb-7">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-red-800 flex items-center gap-2">
                                <span class="text-xl">⚠️</span>
                                Perhatian: Keterlambatan & Denda
                            </h3>

                            <p class="text-sm text-red-700 mt-1.5">
                                <span class="font-semibold">{{ $totalTerlambat ?? 0 }}</span>
                                transaksi terlambat

                                @if(($totalDendaBelumLunas ?? 0) > 0)
                                    · Total denda belum lunas:
                                    <span class="font-semibold">
                                        Rp {{ number_format($totalDendaBelumLunas ?? 0, 0, ',', '.') }}
                                    </span>
                                @endif
                            </p>

                            <p class="text-sm text-red-600 mt-1">
                                Beberapa transaksi membutuhkan perhatian karena telah melewati tanggal jatuh tempo.
                            </p>
                        </div>

                        <a href="{{ route('denda.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold transition shrink-0">
                            Kelola Denda →
                        </a>
                    </div>
                </section>
            @endif

            {{-- 5. STATUS RFID --}}
            <section class="dashboard-panel overflow-hidden mb-7">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Status RFID</h3>
                            <p class="text-sm text-slate-500 mt-0.5">
                                Coverage & kesiapan perangkat
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-3xl font-bold text-indigo-600">{{ $rfidCoverage ?? 0 }}%</p>
                            <p class="text-xs text-slate-400">Coverage RFID</p>
                        </div>
                    </div>
                </div>

                <div class="px-6 pt-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-slate-600">RFID terpasang</span>
                        <span class="text-sm font-semibold text-slate-800">
                            {{ $sudahRfid ?? 0 }} / {{ $totalEksemplar ?? 0 }}
                        </span>
                    </div>

                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full progress-bar"
                             data-progress="{{ min(($rfidCoverage ?? 0), 100) }}"
                             style="width: 0%">
                        </div>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">RFID Aktif</p>
                        <p class="text-2xl font-bold text-blue-700 mt-1">{{ $rfidAktif ?? 0 }}</p>
                    </div>

                    <div class="rounded-xl bg-amber-50 border border-amber-100 p-4">
                        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Belum RFID</p>
                        <p class="text-2xl font-bold text-amber-700 mt-1">{{ $belumRfid ?? 0 }}</p>
                    </div>

                    <div class="rounded-xl bg-orange-50 border border-orange-100 p-4">
                        <p class="text-xs font-semibold text-orange-600 uppercase tracking-wide">Perlu Cek</p>
                        <p class="text-2xl font-bold text-orange-700 mt-1">{{ $rfidPerluPemeriksaan ?? 0 }}</p>
                    </div>

                    <div class="rounded-xl bg-slate-100 border border-slate-200 p-4">
                        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide">RFID Rusak</p>
                        <p class="text-2xl font-bold text-slate-700 mt-1">{{ $rfidRusak ?? 0 }}</p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    <p class="text-sm text-slate-500">
                        Total RFID terdaftar:
                        <span class="font-semibold text-slate-700">{{ $totalRfid ?? 0 }}</span>
                    </p>
                </div>
            </section>

            {{-- 6. GRAFIK TRANSAKSI --}}
            <section class="mb-7">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-800">
                        Statistik Transaksi Perpustakaan
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan peminjaman dan pengembalian berdasarkan data transaksi
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    <div class="dashboard-panel p-5">
                        <h4 class="font-bold text-slate-800">Peminjaman Buku</h4>
                        <p class="text-xs text-slate-400 mt-1">
                            Status seluruh transaksi peminjaman
                        </p>
                        <div class="chart-container mt-4">
                            <canvas id="chartPeminjaman"></canvas>
                        </div>
                    </div>

                    <div class="dashboard-panel p-5">
                        <h4 class="font-bold text-slate-800">Pengembalian Buku</h4>
                        <p class="text-xs text-slate-400 mt-1">
                            Perbandingan ketepatan waktu pengembalian
                        </p>
                        <div class="chart-container mt-4">
                            <canvas id="chartPengembalian"></canvas>
                        </div>
                    </div>

                </div>
            </section>

            {{-- ================= INVENTORY PERPUSTAKAAN ================= --}}
            <section class="mb-7">
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-slate-800">
                        Inventory Koleksi Perpustakaan
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan ketersediaan dan distribusi koleksi fisik perpustakaan.
                    </p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                    {{-- STATUS INVENTORY --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="mb-4">
                            <h4 class="font-bold text-slate-800">
                                Status Inventory Eksemplar
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Distribusi buku berdasarkan status eksemplar
                            </p>
                        </div>
                        <div class="relative h-[320px]">
                            <canvas id="chartInventoryStatus"></canvas>
                        </div>
                    </div>

                    {{-- INVENTORY PER JUDUL BUKU --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="mb-4">
                            <h4 class="font-bold text-slate-800">Inventory per Judul Buku</h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Jumlah eksemplar pada setiap judul buku di katalog
                            </p>
                        </div>

                        <div class="inventory-slider" id="inventoryBookSlider">
                            <div class="inventory-slider-track" id="inventoryBookTrack"></div>
                        </div>
                        <div class="inventory-slider-footer" id="inventoryBookControls" style="display:none;">
                            <div class="inventory-slider-dots" id="inventoryBookDots"></div>
                            <div class="inventory-slider-nav">
                                <span class="text-xs text-slate-400 mr-1" id="inventoryBookPage">1 / 1</span>
                                <button type="button" id="inventoryBookPrev" aria-label="Slide sebelumnya">‹</button>
                                <button type="button" id="inventoryBookNext" aria-label="Slide berikutnya">›</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 7. KOLEKSI --}}
            <section class="collection-section mb-7">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-800">
                        Koleksi Perpustakaan
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Buku yang paling diminati dan koleksi yang baru ditambahkan
                    </p>
                </div>

                <div class="collection-panel">

                    {{-- TERPOPULER --}}
                    <div class="collection-box">
                        <div class="collection-heading">
                            <h3>🔥 Koleksi Terpopuler</h3>
                            <p>Paling sering dipinjam oleh pemustaka</p>
                        </div>

                        <div class="collection-books">
                            @php $koleksiTerpopuler = $koleksiTerpopuler ?? collect(); @endphp
                            @forelse($koleksiTerpopuler->take(4) as $buku)
                                <div class="collection-item">
                                    <div class="collection-image">
                                        @if(!empty($buku->cover))
                                            <img src="{{ asset('storage/' . ltrim($buku->cover, '/')) }}"
                                                 alt="{{ $buku->judul ?? 'Buku' }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <div class="collection-no-cover" style="display:none;">
                                                <span>📚</span>
                                                <small>Sampul tidak ditemukan</small>
                                            </div>
                                        @else
                                            <div class="collection-no-cover">
                                                <span>📚</span>
                                                <small>Tidak ada sampul</small>
                                            </div>
                                        @endif

                                        <span class="collection-rank">#{{ $loop->iteration }}</span>
                                    </div>

                                    <div class="collection-info">
                                        <h4 title="{{ $buku->judul ?? '-' }}">{{ $buku->judul ?? '-' }}</h4>
                                        <p>{{ $buku->penulis ?? 'Penulis tidak diketahui' }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="collection-empty">
                                    Belum ada data koleksi populer.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- TERBARU --}}
                    <div class="collection-box">
                        <div class="collection-heading">
                            <h3>⭐ Koleksi Terbaru</h3>
                            <p>Buku yang baru ditambahkan ke katalog</p>
                        </div>

                        <div class="collection-books">
                            @php $koleksiTerbaru = $koleksiTerbaru ?? collect(); @endphp
                            @forelse($koleksiTerbaru->take(4) as $buku)
                                <div class="collection-item">
                                    <div class="collection-image">
                                        @if(!empty($buku->cover))
                                            <img src="{{ asset('storage/' . ltrim($buku->cover, '/')) }}"
                                                 alt="{{ $buku->judul ?? 'Buku' }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                            <div class="collection-no-cover" style="display:none;">
                                                <span>📚</span>
                                                <small>Sampul tidak ditemukan</small>
                                            </div>
                                        @else
                                            <div class="collection-no-cover">
                                                <span>📚</span>
                                                <small>Tidak ada sampul</small>
                                            </div>
                                        @endif

                                        <span class="collection-new">Baru</span>
                                    </div>

                                    <div class="collection-info">
                                        <h4 title="{{ $buku->judul ?? '-' }}">{{ $buku->judul ?? '-' }}</h4>
                                        <p>{{ $buku->penulis ?? 'Penulis tidak diketahui' }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="collection-empty">
                                    Belum ada buku terbaru.
                                </p>
                            @endforelse
                        </div>
                    </div>

                </div>
            </section>

            {{-- 8. PEMUSTAKA AKTIF --}}
            <section class="dashboard-panel overflow-hidden mb-7">
                <div class="p-5 sm:p-6 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">
                        Pemustaka Aktif Meminjam
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Daftar anggota yang masih memiliki pinjaman aktif
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="px-6 py-3.5 text-left">Anggota</th>
                                <th class="px-6 py-3.5 text-left">Judul Buku</th>
                                <th class="px-6 py-3.5 text-left">Tanggal Pinjam</th>
                                <th class="px-6 py-3.5 text-left">Jatuh Tempo</th>
                                <th class="px-6 py-3.5 text-left">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @php $peminjamanAktif = $peminjamanAktif ?? collect(); @endphp
                            @forelse($peminjamanAktif as $transaksi)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $transaksi->user?->nama ?? $transaksi->anggota?->nama ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            {{ $transaksi->user?->nim ?? $transaksi->anggota?->nim ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-800">
                                            {{ $transaksi->eksemplar?->buku?->judul ?? $transaksi->buku?->judul ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        {{ $transaksi->tanggal_pinjam
                                            ? \Carbon\Carbon::parse($transaksi->tanggal_pinjam)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        {{ $transaksi->tanggal_jatuh_tempo
                                            ? \Carbon\Carbon::parse($transaksi->tanggal_jatuh_tempo)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $status = strtoupper($transaksi->status_peminjaman ?? $transaksi->status ?? '');
                                        @endphp
                                        @if($status === 'TERLAMBAT')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                                Dipinjam
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="text-sm font-semibold text-slate-700">
                                            Belum ada pemustaka yang sedang meminjam
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            Data peminjaman aktif akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <footer class="text-center py-5">
                <p class="text-sm text-slate-500">
                    Sistem Perpustakaan RFID · Politeknik Negeri Semarang
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    © {{ date('Y') }}
                </p>
            </footer>

        </div>
    </main>
</div>

<script id="dashboard-chart-data" type="application/json">
{
    "peminjamanLabels": {!! json_encode($chartPeminjamanLabels ?? []) !!},
    "peminjamanData": {!! json_encode($chartPeminjamanData ?? []) !!},
    "pengembalianLabels": {!! json_encode($chartPengembalianLabels ?? []) !!},
    "pengembalianData": {!! json_encode($chartPengembalianData ?? []) !!},
    "inventoryStatusLabels": {!! json_encode($inventoryStatusLabels ?? ['Tersedia', 'Dipinjam', 'Perlu Pemeriksaan', 'Hilang / Rusak']) !!},
    "inventoryStatusData": {!! json_encode($inventoryStatusData ?? [2, 3, 0, 2]) !!},
    "inventoryKategoriLabels": {!! json_encode($inventoryKategoriLabels ?? ['Pareidolia', 'Home Sweet Loan', 'Sebuah Seni untuk Bersikap Bodo Amat', 'Sejarah Nasional Indonesia', 'Seporsi mie ayam sebelum mati', 'Hujan']) !!},
    "inventoryKategoriData": {!! json_encode($inventoryKategoriData ?? [1, 1, 1, 1, 2, 1]) !!},
    "inventoryKategoriCovers": {!! json_encode(
        collect($koleksiTerpopuler ?? [])->concat(collect($koleksiTerbaru ?? []))
            ->filter(fn($buku) => !empty($buku->cover))
            ->mapWithKeys(fn($buku) => [($buku->judul ?? '') => asset('storage/' . ltrim($buku->cover, '/'))])
            ->all()
    ) !!}
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Sidebar dropdown
    function setupDropdown(btnId, submenuId, iconId) {
        const btn = document.getElementById(btnId);
        const submenu = document.getElementById(submenuId);
        const icon = document.getElementById(iconId);

        if (!btn || !submenu || !icon) return;

        btn.addEventListener('click', function () {
            submenu.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    }

    setupDropdown('btn-transaksi', 'submenu-transaksi', 'icon-transaksi');
    setupDropdown('btn-monitoring', 'submenu-monitoring', 'icon-monitoring');

    const path = window.location.pathname;
    if (path.includes('peminjaman') || path.includes('pengembalian') || path.includes('denda')) {
        document.getElementById('submenu-transaksi')?.classList.remove('hidden');
        document.getElementById('icon-transaksi')?.classList.add('rotate-180');
    }
    if (path.includes('riwayat-laporan') || path.includes('audit') || path.includes('laporan-buku') || path.includes('pengaturan')) {
        document.getElementById('submenu-monitoring')?.classList.remove('hidden');
        document.getElementById('icon-monitoring')?.classList.add('rotate-180');
    }

    // Chart helper — pie / doughnut
    function buatGrafikPie(idCanvas, labels, data, warna, tipe) {
        const canvas = document.getElementById(idCanvas);
        if (!canvas) return;

        labels = Array.isArray(labels) ? labels : [];
        data = Array.isArray(data) ? data : [];
        tipe = tipe || 'pie';

        if (labels.length === 0 || data.length === 0) {
            const ctx = canvas.getContext('2d');
            ctx.font = '14px Inter, sans-serif';
            ctx.fillStyle = '#94a3b8';
            ctx.textAlign = 'center';
            ctx.fillText('Belum ada data', canvas.width / 2, canvas.height / 2);
            return;
        }

        new Chart(canvas, {
            type: tipe,
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: warna,
                    borderWidth: tipe === 'doughnut' ? 0 : 2,
                    borderColor: '#ffffff',
                    hoverOffset: tipe === 'doughnut' ? 8 : 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: tipe === 'doughnut' ? '65%' : undefined,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 16
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + ': ' + context.raw + ' eksemplar';
                            }
                        }
                    }
                }
            }
        });
    }

    // Progress bar RFID — set width dari data-progress (hindari Blade di atribut style)
    document.querySelectorAll('.progress-bar[data-progress]').forEach(function (el) {
        var value = parseFloat(el.getAttribute('data-progress')) || 0;
        if (value > 100) value = 100;
        if (value < 0) value = 0;
        el.style.width = value + '%';
    });

    // Ambil data chart dari script type=application/json (tidak di-parse sebagai JS)
    var chartDataEl = document.getElementById('dashboard-chart-data');
    var chartData = {};
    try {
        chartData = chartDataEl ? JSON.parse(chartDataEl.textContent) : {};
    } catch (e) {
        chartData = {};
    }

    // Grafik Peminjaman (donut)
    buatGrafikPie(
        'chartPeminjaman',
        chartData.peminjamanLabels || [],
        chartData.peminjamanData || [],
        ['#1e3a8a', '#4f46e5', '#f59e0b'],
        'doughnut'
    );

    // Grafik Pengembalian (donut)
    buatGrafikPie(
        'chartPengembalian',
        chartData.pengembalianLabels || [],
        chartData.pengembalianData || [],
        ['#2563eb', '#93c5fd'],
        'doughnut'
    );

    // ==================================================
    // INVENTORY STATUS (Donut)
    // ==================================================
    var canvasInventoryStatus = document.getElementById('chartInventoryStatus');
    if (canvasInventoryStatus) {
        var invStatusLabels = chartData.inventoryStatusLabels || ['Tersedia', 'Dipinjam', 'Perlu Pemeriksaan', 'Hilang / Rusak'];
        var invStatusData = chartData.inventoryStatusData || [2, 3, 0, 2];

        if (invStatusLabels.length === 0 || invStatusData.length === 0) {
            var ctx1 = canvasInventoryStatus.getContext('2d');
            ctx1.font = '14px Inter, sans-serif';
            ctx1.fillStyle = '#94a3b8';
            ctx1.textAlign = 'center';
            ctx1.fillText('Belum ada data', canvasInventoryStatus.width / 2, canvasInventoryStatus.height / 2);
        } else {
            new Chart(canvasInventoryStatus, {
                type: 'doughnut',
                data: {
                    labels: invStatusLabels,
                    datasets: [{
                        data: invStatusData,
                        backgroundColor: ['#10b981', '#6366f1', '#f59e0b', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': ' + context.raw + ' eksemplar';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    // ==================================================
    // INVENTORY PER JUDUL BUKU - BAR PER SLIDE
    // ==================================================
    const inventoryLabels = chartData.inventoryKategoriLabels || [];
    const inventoryCounts = chartData.inventoryKategoriData || [];
    const inventoryTrack = document.getElementById('inventoryBookTrack');
    const inventoryControls = document.getElementById('inventoryBookControls');

    if (inventoryTrack) {
        const books = inventoryLabels.map((title, index) => ({
            title: String(title ?? ''),
            count: Math.max(0, Number(inventoryCounts[index] ?? 0))
        }));
        const maxCount = Math.max(1, ...books.map(book => book.count));
        const pageSize = 5;
        const pages = [];
        for (let i = 0; i < books.length; i += pageSize) pages.push(books.slice(i, i + pageSize));

        if (books.length === 0) {
            inventoryTrack.innerHTML = '<div class="inventory-slider-page"><div class="inventory-slider-empty">Belum ada data inventory buku.</div></div>';
        } else {
            inventoryTrack.innerHTML = pages.map(page => `
                <div class="inventory-slider-page">
                    <div class="inventory-bar-list">
                        ${page.map(book => {
                            const safeTitle = book.title.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
                            const width = book.count > 0 ? Math.max(2, (book.count / maxCount) * 100) : 0;
                            return `
                                <div class="inventory-bar-item">
                                    <div class="inventory-bar-heading">
                                        <span class="inventory-bar-title" title="${safeTitle}">${safeTitle}</span>
                                        <span class="inventory-bar-count">${book.count} eksemplar</span>
                                    </div>
                                    <div class="inventory-bar-track" role="progressbar" aria-valuenow="${book.count}" aria-valuemin="0" aria-valuemax="${maxCount}">
                                        <div class="inventory-bar-fill" style="width:${width}%"></div>
                                    </div>
                                </div>`;
                        }).join('')}
                    </div>
                </div>
            `).join('');

            if (pages.length > 1 && inventoryControls) {
                inventoryControls.style.display = 'flex';
                const dotsContainer = document.getElementById('inventoryBookDots');
                dotsContainer.innerHTML = pages.map((_, index) =>
                    `<button type="button" class="inventory-slider-dot ${index === 0 ? 'active' : ''}" data-page="${index}" aria-label="Buka halaman ${index + 1}"></button>`
                ).join('');
            }

            let currentPage = 0;
            const prev = document.getElementById('inventoryBookPrev');
            const next = document.getElementById('inventoryBookNext');
            const pageLabel = document.getElementById('inventoryBookPage');
            const dots = Array.from(document.querySelectorAll('#inventoryBookDots .inventory-slider-dot'));

            function showInventoryPage(pageIndex) {
                currentPage = Math.max(0, Math.min(pageIndex, pages.length - 1));
                inventoryTrack.style.transform = `translateX(-${currentPage * 100}%)`;
                if (pageLabel) pageLabel.textContent = `${currentPage + 1} / ${pages.length}`;
                if (prev) prev.disabled = currentPage === 0;
                if (next) next.disabled = currentPage === pages.length - 1;
                dots.forEach((dot, index) => dot.classList.toggle('active', index === currentPage));
            }

            prev?.addEventListener('click', () => showInventoryPage(currentPage - 1));
            next?.addEventListener('click', () => showInventoryPage(currentPage + 1));
            dots.forEach((dot, index) => dot.addEventListener('click', () => showInventoryPage(index)));
            showInventoryPage(0);
        }
    }



});
</script>

</body>
</html>