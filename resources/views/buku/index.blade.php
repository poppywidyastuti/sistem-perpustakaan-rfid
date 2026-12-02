<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Sistem Perpustakaan RFID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: #f4f7fc;
            color: #17233d;
        }

        .sidebar-item {
            transition: background .2s ease, transform .2s ease, border-color .2s ease;
            border: 1px solid transparent;
        }

        .sidebar-item:hover {
            transform: translateX(3px);
            background: rgba(255,255,255,.08);
        }

        aside {
            background: linear-gradient(165deg, #111b34 0%, #17294b 65%, #153c50 140%) !important;
            border-right: 1px solid rgba(255,255,255,.08);
            box-shadow: 8px 0 30px rgba(17,27,52,.12);
        }

        aside .bg-indigo-600 {
            background: linear-gradient(110deg, #6259ed, #4941c9) !important;
            box-shadow: 0 7px 18px rgba(79,70,229,.22);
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

        main > header h2 {
            color: #192642 !important;
            letter-spacing: -.025em;
        }

        .book-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }

        .book-hero::after {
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

        .book-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .book-hero p {
            color: rgba(255,255,255,.8) !important;
        }

        .book-hero .book-actions {
            position: relative;
            z-index: 1;
        }

        .book-hero .book-actions a,
        .book-hero .book-actions button {
            box-shadow: 0 5px 14px rgba(15,23,42,.12);
        }

        .book-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 18px !important;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .book-stat::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #5b55e9;
        }

        .book-stat:nth-child(2)::before {
            background: #8b5cf6;
        }

        .book-stat:nth-child(3)::before {
            background: #f59e0b;
        }

        .book-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.09);
        }

        .book-stat .stat-number {
            color: #17233d;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .book-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }

        .book-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }

        .book-table-card input[type="text"] {
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .book-table-card input[type="text"]:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99,102,241,.12);
        }

        .book-table-card table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .book-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .book-table-card tbody tr {
            transition: background-color .15s ease;
        }

        .book-table-card tbody tr:hover {
            background: #f5f8ff;
        }

        .book-table-card tbody td {
            border-bottom: 1px solid #edf1f7;
        }

        .book-table-card tbody tr:last-child td {
            border-bottom: 0;
        }

        .book-action {
            transition: transform .15s ease, filter .15s ease;
        }

        .book-action:hover {
            transform: translateY(-1px);
            filter: brightness(.96);
        }

        .book-checkbox,
        #selectAllBooks {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #4f46e5;
        }

        #bulkToolbar {
            position: relative;
            z-index: 20;
        }

        #bulkActionMenu {
            min-width: 210px;
        }

        .bulk-menu-item {
            display: block;
            width: 100%;
            padding: 11px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            transition: background .15s ease;
        }

        .import-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .import-modal.active {
            display: flex;
        }

        .import-modal-content {
            width: 100%;
            max-width: 760px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, .25);
            animation: modalFade .2s ease;
        }

        @keyframes modalFade {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .book-hero {
                padding: 22px;
                border-radius: 18px;
            }

            .book-stat .stat-number {
                font-size: 28px;
            }

            .book-table-card {
                border-radius: 16px !important;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR (SAMA DENGAN ANGGOTA & DASHBOARD) ===================== --}}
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

        <div class="flex-1 overflow-y-auto px-4 py-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 px-3 mb-3">Menu Utama</p>

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-sm">Dashboard</span>
            </a>

            {{-- Data Anggota --}}
            <a href="{{ route('anggota.index') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('anggota.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-sm">Data Anggota</span>
            </a>

            {{-- Data Buku --}}
            <a href="{{ route('buku.index') }}"
               class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl mb-1
                      {{ request()->routeIs('buku.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="text-sm">Data Buku</span>
            </a>

            {{-- Data Eksemplar --}}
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

        {{-- LOGOUT --}}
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

    {{-- ===================== MAIN ===================== --}}
    <main class="flex-1 lg:ml-72">

        {{-- TOPBAR --}}
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-xs text-slate-400">Menu Utama</p>
                        <h2 class="text-lg font-bold text-slate-800">Data Buku</h2>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-2 text-sm text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Online
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center font-semibold text-indigo-700 text-sm">
                                {{ strtoupper(substr(session('user_nama', 'A'), 0, 1)) }}
                            </div>

                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ session('user_nama', 'Admin') }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ session('user_role', 'ADMIN') }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <div class="p-5 sm:p-8">

            {{-- HEADER + ACTION --}}
            <div class="book-hero mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Data Buku
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola seluruh data koleksi buku perpustakaan, mulai dari informasi buku hingga kategori koleksi.
                    </p>
                </div>

                <div class="book-actions flex flex-wrap items-center gap-2">

                    <button type="button"
                            onclick="openImportModal()"
                            class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-100 text-indigo-700 px-4 py-2.5 rounded-xl font-semibold text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                        </svg>
                        Import Excel
                    </button>

                    <a href="{{ route('buku.export') }}"
                       class="inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl font-semibold text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
                        </svg>
                        Export Excel
                    </a>

                    <a href="{{ route('buku.create') }}"
                       class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Buku
                    </a>

                </div>
            </div>

            {{-- SUCCESS ALERT --}}
            @if (session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR ALERT --}}
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDATION ERROR --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold mb-2">Terjadi kesalahan:</p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- IMPORT ERROR DETAILS --}}
            @if (session('import_errors'))
                <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <p class="font-semibold mb-2">Beberapa data tidak berhasil diimpor:</p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach (session('import_errors') as $importError)
                            <li>{{ $importError }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STATISTICS --}}
            <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                <div class="book-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Total Koleksi
                            </p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">
                                {{ number_format($totalBuku, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Data buku terdaftar
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="book-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Kategori
                            </p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">
                                {{ number_format($totalKategori, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Kategori berbeda
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="book-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Tahun Terbaru
                            </p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">
                                {{ $tahunTerbaru ?? '-' }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Tahun terbit terbaru
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- TABLE CARD --}}
            <div class="book-table-card bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                {{-- TABLE HEADER --}}
                <div class="table-heading px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Daftar Koleksi Buku
                        </h3>

                        <p class="text-sm text-slate-500 mt-0.5">
                            Total buku:
                            <span class="font-semibold text-slate-700">
                                {{ number_format($bukus->total(), 0, ',', '.') }}
                            </span>
                        </p>
                    </div>

                    {{-- SEARCH --}}
                    <form action="{{ route('buku.index') }}"
                          method="GET"
                          class="relative w-full sm:w-80">

                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>

                        <input
                            type="text"
                            name="search"
                            value="{{ $keyword }}"
                            placeholder="Cari kode, judul, penulis..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50
                                   py-2.5 pl-10 pr-4 text-sm outline-none
                                   focus:border-indigo-400 focus:bg-white
                                   focus:ring-4 focus:ring-indigo-100">

                        <button type="submit" class="sr-only">
                            Cari buku
                        </button>
                    </form>

                </div>

                {{-- TOOLBAR CHECKBOX --}}
                <div id="bulkToolbar"
                     class="hidden px-6 py-4 border-b border-slate-100 bg-indigo-50/60">

                    <div class="flex flex-wrap items-center gap-3">

                        <span id="selectedCount"
                              class="text-sm font-semibold text-slate-700">
                            0 buku dipilih
                        </span>

                        <button type="button"
                                id="selectAllButton"
                                class="rounded-lg border border-indigo-200 bg-white px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                            Pilih Semua
                        </button>

                        <button type="button"
                                id="cancelSelectionButton"
                                class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batalkan Pilihan
                        </button>

                        <div class="relative">

                            <button type="button"
                                    id="bulkActionButton"
                                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                                Aksi
                                <span class="ml-1">▾</span>
                            </button>

                            <div id="bulkActionMenu"
                                 class="hidden absolute left-0 top-full mt-2 w-52 rounded-xl border border-slate-200 bg-white py-1 shadow-xl z-30">

                                <button type="button"
                                        id="deleteSelectedButton"
                                        class="bulk-menu-item text-red-600 hover:bg-red-50">
                                    <span class="mr-2">✕</span>
                                    Hapus Terpilih
                                </button>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- FORM HAPUS TERPILIH --}}
                <form id="bulkDeleteForm"
                      action="{{ route('buku.destroySelected') }}"
                      method="POST"
                      class="hidden">
                    @csrf
                    @method('DELETE')
                    <div id="deleteBookInputs"></div>
                </form>

                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-sm" id="bookTable">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3.5 text-center">
                                    <input type="checkbox"
                                           id="selectAllBooks"
                                           title="Pilih semua buku pada halaman ini">
                                </th>

                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Buku</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Judul</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Penulis</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Penerbit</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Harga Buku</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Total Eksemplar</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Tersedia</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($bukus as $buku)

                                <tr class="book-row hover:bg-slate-50 transition">

                                    {{-- CHECKBOX SETIAP BUKU --}}
                                    <td class="px-5 py-4 text-center">
                                        <input type="checkbox"
                                               class="book-checkbox"
                                               value="{{ $buku->id_buku }}"
                                               aria-label="Pilih buku {{ $buku->judul }}">
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $bukus->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                            {{ $buku->kode_buku }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800 max-w-xs">
                                            {{ $buku->judul }}
                                        </div>
                                        <div class="text-xs text-slate-400 mt-0.5">
                                            Koleksi perpustakaan
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $buku->penulis }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $buku->penerbit }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                            {{ $buku->tahun_terbit ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($buku->kategori)
                                            <span class="inline-flex items-center rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                                {{ $buku->kategori }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400 italic">
                                                Belum diisi
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right whitespace-nowrap font-semibold text-slate-700">
                                        @if (!is_null($buku->harga_buku))
                                            Rp {{ number_format((float) $buku->harga_buku, 0, ',', '.') }}
                                        @else
                                            <span class="text-xs text-slate-400 italic font-normal">
                                                Belum diisi
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-lg bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                            {{ $buku->eksemplars_count }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            {{ $buku->eksemplar_tersedia_count }}
                                        </span>
                                    </td>

                                    {{-- AKSI PER BUKU --}}
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">

                                            <a href="{{ route('buku.edit', ['buku' => $buku->id_buku]) }}"
                                               class="book-action inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('buku.destroy', ['buku' => $buku->id_buku]) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="book-action inline-flex items-center gap-1.5 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="12" class="px-5 py-10 text-center text-slate-400">
                                        Belum ada data buku yang tersedia.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($bukus->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $bukus->links() }}
                    </div>
                @endif

            </div>

        </div>
    </main>

</div>

{{-- MODAL PETUNJUK IMPORT DATA BUKU --}}
<div id="importModal" class="import-modal">

    <div class="import-modal-content">

        <div class="flex items-center justify-between bg-slate-900 px-6 py-5">

            <div>
                <span class="inline-block rounded-full bg-blue-900 px-3 py-1 text-xs font-semibold text-blue-100">
                    Petunjuk Import
                </span>

                <h2 class="mt-2 text-xl font-bold text-white">
                    Format Excel Data Buku
                </h2>
            </div>

            <button type="button"
                    onclick="closeImportModal()"
                    class="text-2xl text-white hover:text-gray-300">
                &times;
            </button>

        </div>

        <div class="space-y-5 px-6 py-6">

            <p class="text-sm leading-7 text-slate-600">
                Baris pertama harus berisi nama kolom.
                Kolom bertanda <strong>Wajib</strong> harus diisi;
                kolom lainnya boleh dikosongkan.
            </p>

            <div class="overflow-x-auto rounded-xl border border-slate-200">

                <table class="w-full min-w-[550px] text-left text-sm">

                    <thead class="bg-slate-100 text-slate-700">
                        <tr>
                            <th class="px-4 py-4 font-semibold">Nama kolom</th>
                            <th class="px-4 py-4 font-semibold">Ketentuan</th>
                            <th class="px-4 py-4 font-semibold">Contoh isi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-slate-600">

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">KODE BUKU</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">BK001</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">JUDUL</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">Belajar Internet of Things</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">PENULIS</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">Budi Santoso</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">PENERBIT</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">Andi Publisher</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">TAHUN TERBIT</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">2024</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">KATEGORI</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">Teknologi</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">HARGA BUKU</td>
                            <td class="px-4 py-3">Wajib</td>
                            <td class="px-4 py-3">85000</td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">SINOPSIS</td>
                            <td class="px-4 py-3">Opsional</td>
                            <td class="px-4 py-3">Pengenalan teknologi IoT</td>
                        </tr>

                    </tbody>
                </table>

            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm leading-7 text-amber-800">
                    <strong>Urutan kolom:</strong>
                    KODE BUKU, JUDUL, PENULIS, PENERBIT,
                    TAHUN TERBIT, KATEGORI, HARGA BUKU, SINOPSIS.
                    Jangan gabungkan beberapa data ke dalam satu kolom.
                    Harga ditulis sebagai angka tanpa Rp, misalnya 85000.
                </p>
            </div>

            <div class="rounded-lg bg-indigo-50 border border-indigo-100 px-4 py-3">
                <p class="text-xs text-indigo-800 leading-relaxed">
                    <strong>Catatan:</strong> Data dengan kode buku yang sudah terdaftar akan dilewati.
                    Import hanya menambahkan data ke tabel buku dan tidak membuat data eksemplar atau RFID.
                    File yang didukung adalah .xlsx, .xls, dan .csv dengan ukuran maksimal 5 MB.
                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 px-6 py-4">

            <button type="button"
                    onclick="downloadBukuCSV()"
                    class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Unduh Contoh CSV
            </button>

            <button type="button"
                    onclick="document.getElementById('bukuImportFile').click()"
                    class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Pilih File Excel
            </button>

        </div>

        <form id="bukuImportForm"
              action="{{ route('buku.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="hidden">

            @csrf

            <input type="file"
                   id="bukuImportFile"
                   name="file"
                   accept=".xlsx,.xls,.csv"
                   onchange="submitBukuImport()">

        </form>

    </div>
</div>

{{-- ===================== JAVASCRIPT ===================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===================== SIDEBAR DROPDOWN =====================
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

    // Auto buka jika sedang di halaman anaknya
    const path = window.location.pathname;
    if (path.includes('peminjaman') || path.includes('pengembalian') || path.includes('denda')) {
        document.getElementById('submenu-transaksi')?.classList.remove('hidden');
        document.getElementById('icon-transaksi')?.classList.add('rotate-180');
    }
    if (path.includes('riwayat-laporan') || path.includes('audit') || path.includes('laporan-buku') || path.includes('pengaturan')) {
        document.getElementById('submenu-monitoring')?.classList.remove('hidden');
        document.getElementById('icon-monitoring')?.classList.add('rotate-180');
    }

    // ===================== MODAL IMPORT =====================
    window.openImportModal = function () {
        const modal = document.getElementById('importModal');
        if (modal) modal.classList.add('active');
    };

    window.closeImportModal = function () {
        const modal = document.getElementById('importModal');
        if (modal) modal.classList.remove('active');
    };

    const importModal = document.getElementById('importModal');
    if (importModal) {
        importModal.addEventListener('click', function(event) {
            if (event.target === this) {
                closeImportModal();
            }
        });
    }

    window.submitBukuImport = function () {
        const input = document.getElementById('bukuImportFile');
        if (input && input.files.length > 0) {
            document.getElementById('bukuImportForm').submit();
        }
    };

    // ===================== DOWNLOAD CONTOH CSV =====================
    window.downloadBukuCSV = function () {
        const csv = [
            ['KODE BUKU', 'JUDUL', 'PENULIS', 'PENERBIT', 'TAHUN TERBIT', 'KATEGORI', 'HARGA BUKU', 'SINOPSIS'],
            ['BK001', 'Belajar Internet of Things', 'Budi Santoso', 'Andi Publisher', '2024', 'Teknologi', '85000', 'Pengenalan teknologi IoT'],
            ['BK002', 'Dasar Jaringan Komputer', 'Andi Wijaya', 'Erlangga', '2023', 'Komputer', '75000', 'Dasar jaringan komputer']
        ];

        const content = '\uFEFF' + csv
            .map(row => row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(','))
            .join('\r\n');

        const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'Template_Import_Data_Buku.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    };

    // ===================== CHECKBOX & BULK ACTION =====================
    const bookCheckboxes = document.querySelectorAll('.book-checkbox');
    const bulkToolbar = document.getElementById('bulkToolbar');
    const selectedCount = document.getElementById('selectedCount');
    const selectAllBooks = document.getElementById('selectAllBooks');
    const selectAllButton = document.getElementById('selectAllButton');
    const cancelSelectionButton = document.getElementById('cancelSelectionButton');
    const bulkActionButton = document.getElementById('bulkActionButton');
    const bulkActionMenu = document.getElementById('bulkActionMenu');
    const deleteSelectedButton = document.getElementById('deleteSelectedButton');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const deleteBookInputs = document.getElementById('deleteBookInputs');

    function getSelectedBooks() {
        return Array.from(document.querySelectorAll('.book-checkbox:checked'));
    }

    function fillSelectedBookInputs(container) {
        container.innerHTML = '';
        const selected = getSelectedBooks();
        selected.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = checkbox.value;
            container.appendChild(input);
        });
        return selected.length;
    }

    function updateBulkToolbar() {
        const selected = getSelectedBooks();
        const total = bookCheckboxes.length;

        selectedCount.textContent = `${selected.length} buku dipilih`;

        if (selected.length > 0) {
            bulkToolbar.classList.remove('hidden');
        } else {
            bulkToolbar.classList.add('hidden');
            bulkActionMenu.classList.add('hidden');
        }

        selectAllBooks.checked = total > 0 && selected.length === total;
        selectAllBooks.indeterminate = selected.length > 0 && selected.length < total;
    }

    bookCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkToolbar);
    });

    selectAllBooks.addEventListener('change', function() {
        bookCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkToolbar();
    });

    selectAllButton.addEventListener('click', function() {
        bookCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        updateBulkToolbar();
    });

    cancelSelectionButton.addEventListener('click', function() {
        bookCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        selectAllBooks.checked = false;
        selectAllBooks.indeterminate = false;
        updateBulkToolbar();
    });

    bulkActionButton.addEventListener('click', function(event) {
        event.stopPropagation();
        bulkActionMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', function(event) {
        if (!bulkActionButton.contains(event.target) && !bulkActionMenu.contains(event.target)) {
            bulkActionMenu.classList.add('hidden');
        }
    });

    deleteSelectedButton.addEventListener('click', function() {
        const jumlahDipilih = getSelectedBooks().length;
        if (jumlahDipilih === 0) {
            alert('Pilih minimal satu buku terlebih dahulu.');
            return;
        }
        if (!confirm(`Apakah kamu yakin ingin menghapus ${jumlahDipilih} buku yang dipilih? Buku yang masih memiliki eksemplar tidak akan dihapus.`)) return;
        fillSelectedBookInputs(deleteBookInputs);
        bulkDeleteForm.submit();
    });

    updateBulkToolbar();

    // Tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeImportModal();
            bulkActionMenu.classList.add('hidden');
        }
    });
});
</script>

</body>
</html>