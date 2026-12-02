<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Hilang dan Rusak | Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: #f4f7fc;
            color: #17233d;
        }

        /* ========== SIDEBAR (sama dengan Denda) ========== */
        aside {
            background: linear-gradient(165deg, #111b34 0%, #17294b 65%, #153c50 140%) !important;
            border-right: 1px solid rgba(255,255,255,.08);
            box-shadow: 8px 0 30px rgba(17,27,52,.12);
        }

        .sidebar-item {
            transition: background .2s ease, transform .2s ease, border-color .2s ease;
            border: 1px solid transparent;
        }

        .sidebar-item:hover {
            transform: translateX(3px);
            background: rgba(255,255,255,.08);
        }

        a.sidebar-item.bg-indigo-600 {
            background: linear-gradient(110deg, #6259ed, #4941c9) !important;
            box-shadow: 0 7px 18px rgba(79,70,229,.22);
            color: white !important;
        }

        #submenu-transaksi,
        #submenu-monitoring {
            overflow: hidden;
            transition: all 0.25s ease;
        }

        main {
            min-width: 0;
            background: #f4f7fc;
        }

        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e5eaf3 !important;
            box-shadow: 0 4px 20px rgba(27,41,72,.04);
            backdrop-filter: blur(12px);
        }

        .pengaturan-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }

        .pengaturan-hero::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: -65px;
            top: -120px;
            border: 32px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .pengaturan-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .pengaturan-hero p {
            color: rgba(255,255,255,.8) !important;
        }

        .settings-card, .rfid-card {
            border: 1px solid #e4eaf4;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
            overflow: hidden;
        }

        .settings-card .card-heading,
        .rfid-card .card-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
            border-bottom: 1px solid #edf1f7;
        }

        .settings-card label, .danger-card label {
            color: #334155;
            font-weight: 600;
            font-size: .875rem;
        }

        .settings-card input, .danger-card input {
            min-height: 44px;
            width: 100%;
            background: #fff;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            color: #1e293b;
            padding: .625rem 1rem;
            font-size: .875rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .settings-card input:focus, .danger-card input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .settings-card input:disabled {
            background: #f8fafc;
            color: #64748b;
            cursor: not-allowed;
        }

        .danger-card {
            border: 1px solid #fecaca;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
            overflow: hidden;
        }

        .danger-card .card-heading {
            background: linear-gradient(180deg, #fff5f5, #fff);
            border-bottom: 1px solid #fecaca;
        }

        .modal-backdrop {
            background: rgba(15,23,42,.55);
            backdrop-filter: blur(4px);
        }

        .rfid-mode-option {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            cursor: pointer;
            transition: .2s ease;
        }

        .rfid-mode-option:hover {
            border-color: #818cf8;
            background: #f8faff;
        }

        .rfid-mode-option input[type="radio"] {
            width: 17px;
            min-height: 17px;
            margin-top: 3px;
            accent-color: #4f46e5;
            flex-shrink: 0;
        }

        .rfid-mode-option:has(input:checked) {
            border-color: #6366f1;
            background: #eef2ff;
        }

        .rfid-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 15px;
            min-width: 0;
        }

        .rfid-info-label {
            color: #64748b;
            font-size: 12px;
        }

        .rfid-info-value {
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .scan-empty {
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            border-radius: 14px;
        }

        @media (max-width: 768px) {
            .pengaturan-hero {
                padding: 22px;
                border-radius: 18px;
            }
        }
    

        /* Komponen halaman Buku Hilang/Rusak dengan pola visual halaman Pengaturan */
        .report-hero-actions a {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .7rem 1.1rem;
            border-radius: 12px;
            font-size: .875rem;
            font-weight: 600;
            transition: .2s ease;
        }

        .report-hero-actions a:first-child {
            color: #4338ca !important;
            background: #fff !important;
            border: 1px solid rgba(255,255,255,.7);
        }

        .report-hero-actions a:last-child {
            color: #fff !important;
            background: rgba(255,255,255,.14) !important;
            border: 1px solid rgba(255,255,255,.35);
        }

        .report-hero-actions a:hover { transform: translateY(-2px); }

        .report-stat-grid { margin-bottom: 24px; }

        .report-stat-card {
            border: 1px solid #e4eaf4;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
            padding: 22px;
            min-height: 142px;
            transition: .2s ease;
        }

        .report-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(28,42,74,.09);
        }

        .report-table {
            border: 1px solid #e4eaf4;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
            overflow: hidden;
        }

        .report-table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
            border-bottom: 1px solid #edf1f7;
        }

        .report-table table { border-collapse: separate; border-spacing: 0; }

        .report-table thead th {
            color: #64748b;
            background: #f8fafc;
            font-size: .7rem;
            letter-spacing: .055em;
            white-space: nowrap;
        }

        .report-table tbody tr { transition: background .18s ease; }
        .report-table tbody tr:hover { background: #f8faff; }
        .report-table tbody td { border-bottom: 1px solid #edf1f7; }

        .report-table .pagination {
            background: #fff;
            border-top: 1px solid #edf1f7;
        }

        .report-table .pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .report-table .pagination svg { width: 18px; height: 18px; }

        .report-table .pagination a,
        .report-table .pagination span {
            border-radius: 9px;
        }

        .report-table .action-btn {
            transition: transform .18s ease, background .18s ease;
        }

        .report-table .action-btn:hover { transform: translateY(-2px); }

        @media (max-width: 768px) {
            .report-stat-card { min-height: 125px; padding: 18px; }
            .report-hero-actions { width: 100%; }
            .report-hero-actions a { flex: 1; }
        }

    </style>
</head>
<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR (ACCORDION) ===================== --}}
    <aside class="w-72 text-white fixed left-0 top-0 bottom-0 z-40 hidden lg:flex flex-col">
        <div class="px-6 py-5 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-lg font-bold shadow-md">P</div>
                <div>
                    <h1 class="font-bold text-base leading-tight">Perpustakaan</h1>
                    <p class="text-[11px] text-slate-400 mt-0.5">Politeknik Negeri Semarang</p>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-5">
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
                        <p class="text-xs text-slate-400">Monitoring</p>
                        <h2 class="text-lg font-bold text-slate-800">Buku Hilang / Rusak</h2>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-2 text-sm text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Online
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center font-semibold text-indigo-700 text-sm">
                                {{ strtoupper(substr(session('user_nama', 'Administrator'), 0, 1)) }}
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-slate-800">{{ session('user_nama', 'Administrator') }}</p>
                                <p class="text-xs text-slate-400">{{ '@' . session('user_username', 'admin') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-5 sm:p-8">

            <!-- MAIN BANNER -->
            <section class="pengaturan-hero mb-6">
                <div class="absolute -right-12 -top-24 w-72 h-72 rounded-full border border-white/10"></div>
                <div class="absolute right-16 -bottom-32 w-72 h-72 rounded-full border border-white/10"></div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div>
                        <div class="mb-3">
                            <span class="text-sm font-semibold uppercase tracking-widest">
                                Sistem Informasi Perpustakaan
                            </span>
                        </div>

                        <h1>Laporan Buku Hilang & Rusak</h1>

                        <p class="text-sm sm:text-base mt-4 max-w-2xl">
                            Pusat pengelolaan laporan kondisi fisik koleksi perpustakaan,
                            dokumentasi kejadian, serta tindak lanjut eksemplar buku.
                        </p>
                    </div>

                    <div class="report-hero-actions flex flex-wrap gap-2 shrink-0">

                        <a href="{{ route('laporan-buku.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                            </svg>
                            Tambah Laporan
                        </a>
                    </div>
                </div>
            </section>

            <!-- NOTIFICATIONS -->
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-800">
                    <strong class="text-sm">Terjadi kesalahan:</strong>
                    <ul class="list-disc pl-5 mt-2 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- STATISTICS -->
            <div class="report-stat-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                <div class="report-stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Laporan</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ $laporanBukus->total() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">Seluruh laporan tercatat</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="report-stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Laporan Hilang</p>
                            <h3 class="text-3xl font-bold text-red-600 mt-2">
                                {{ \App\Models\LaporanBuku::where('jenis_laporan', 'hilang')->count() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">Koleksi dilaporkan hilang</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="report-stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Laporan Rusak</p>
                            <h3 class="text-3xl font-bold text-amber-600 mt-2">
                                {{ \App\Models\LaporanBuku::where('jenis_laporan', 'rusak')->count() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">Koleksi dilaporkan rusak</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLE SECTION -->
            <section class="report-table">
                <div class="report-table-heading p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-bold text-slate-800">Data Laporan Koleksi</h2>
                        </div>
                        <p class="text-xs text-slate-400 mt-2 ml-3.5">
                            Informasi laporan kondisi buku yang tersimpan dalam sistem.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Data sistem perpustakaan
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[1050px] w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50/90 text-slate-500 border-b border-slate-100">
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider">No.</th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider">Eksemplar</th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider">Judul Buku</th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider">Jenis Laporan</th>
                                <th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider">Kronologi</th>
                                <th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($laporanBukus as $laporan)
                                <tr class="table-row">
                                    <td class="px-5 py-5 text-slate-400 font-semibold">
                                        {{ ($laporanBukus->firstItem() ?? 0) + $loop->index }}
                                    </td>
                                    <td class="px-5 py-5">
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">
                                            {{ $laporan->eksemplarBuku?->no_eksemplar ?? $laporan->id_eksemplar ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-5">
                                        <div class="font-bold text-slate-800 max-w-[220px] leading-relaxed">
                                            {{ $laporan->eksemplarBuku?->buku?->judul ?? '-' }}
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">Data koleksi perpustakaan</p>
                                    </td>
                                    <td class="px-5 py-5">
                                        @if(strtolower($laporan->jenis_laporan) === 'hilang')
                                            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 border border-red-100 px-3 py-1.5 text-xs font-bold text-red-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Hilang
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Rusak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-5">
                                        <p class="max-w-[220px] text-xs leading-relaxed text-slate-500 line-clamp-3">
                                            {{ $laporan->kronologi ?: '-' }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-5">
                                        <div class="flex justify-center items-center gap-2">
                                            <a href="{{ route('laporan-buku.show', $laporan) }}"
                                               title="Detail laporan"
                                               class="action-btn w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                                    <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('laporan-buku.edit', $laporan) }}"
                                               title="Edit laporan"
                                               class="action-btn w-9 h-9 flex items-center justify-center rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('laporan-buku.destroy', $laporan) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="Hapus laporan"
                                                        class="action-btn w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0l-1 14H6L5 6m3 0V4h8v2m-7 4v6m4-6v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-20 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <h3 class="heading-font font-bold text-slate-700">Belum Ada Laporan</h3>
                                        <p class="text-xs text-slate-400 mt-2">
                                            Belum terdapat laporan buku hilang atau rusak dalam sistem.
                                        </p>
                                        <a href="{{ route('laporan-buku.create') }}"
                                           class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-lg bg-[#1b365d] hover:bg-[#274a78] text-white text-xs font-bold transition">
                                            + Tambahkan Laporan
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination px-5 sm:px-6 py-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-xs text-slate-400">
                        Menampilkan
                        <span class="font-bold text-slate-700">{{ $laporanBukus->firstItem() ?? 0 }}</span>
                        –
                        <span class="font-bold text-slate-700">{{ $laporanBukus->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-bold text-slate-700">{{ $laporanBukus->total() }}</span>
                        laporan
                    </p>
                    <div>
                        {{ $laporanBukus->links() }}
                    </div>
                </div>
            </section>

            <footer class="mt-7 pb-3 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-[11px] text-slate-400">
                    © {{ date('Y') }} Library Management System. All Rights Reserved.
                </p>
                <p class="text-[11px] text-slate-400">
                    Sistem Pengelolaan Koleksi dan Administrasi Perpustakaan
                </p>
            </footer>
        </div>
    </main>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupDropdown(btnId, submenuId, iconId) {
        const btn = document.getElementById(btnId);
        const submenu = document.getElementById(submenuId);
        const icon = document.getElementById(iconId);

        if (!btn || !submenu || !icon) return;

        btn.addEventListener('click', function () {
            const isNowHidden = submenu.classList.toggle('hidden');
            icon.classList.toggle('rotate-180', !isNowHidden);
            btn.setAttribute('aria-expanded', String(!isNowHidden));
        });
    }

    setupDropdown('btn-transaksi', 'submenu-transaksi', 'icon-transaksi');
    setupDropdown('btn-monitoring', 'submenu-monitoring', 'icon-monitoring');

    // Buka otomatis submenu sesuai halaman aktif.
    const transaksiActive = document.querySelector(
        '#submenu-transaksi a.bg-indigo-600'
    );
    if (transaksiActive) {
        document.getElementById('submenu-transaksi')?.classList.remove('hidden');
        document.getElementById('icon-transaksi')?.classList.add('rotate-180');
        document.getElementById('btn-transaksi')?.setAttribute('aria-expanded', 'true');
    }

    const monitoringActive = document.querySelector(
        '#submenu-monitoring a.bg-indigo-600'
    );
    if (monitoringActive) {
        document.getElementById('submenu-monitoring')?.classList.remove('hidden');
        document.getElementById('icon-monitoring')?.classList.add('rotate-180');
        document.getElementById('btn-monitoring')?.setAttribute('aria-expanded', 'true');
    }
});
</script>

</body>
</html>