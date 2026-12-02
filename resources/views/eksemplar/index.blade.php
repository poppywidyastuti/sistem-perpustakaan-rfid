<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Eksemplar - Sistem Perpustakaan RFID</title>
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

        .eksemplar-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }

        .eksemplar-hero::after {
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

        .eksemplar-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .eksemplar-hero p {
            color: rgba(255,255,255,.8) !important;
        }

        .eksemplar-hero .eksemplar-actions {
            position: relative;
            z-index: 1;
        }

        .eksemplar-hero .eksemplar-actions a {
            box-shadow: 0 5px 14px rgba(15,23,42,.12);
        }

        .eksemplar-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 18px !important;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .eksemplar-stat::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #5b55e9;
        }

        .eksemplar-stat:nth-child(2)::before { background: #13a779; }
        .eksemplar-stat:nth-child(3)::before { background: #64748b; }
        .eksemplar-stat:nth-child(4)::before { background: #f59e0b; }
        .eksemplar-stat:nth-child(5)::before { background: #ef4444; }
        .eksemplar-stat:nth-child(6)::before { background: #94a3b8; }

        .eksemplar-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.09);
        }

        .eksemplar-stat .stat-number {
            color: #17233d;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .eksemplar-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }

        .eksemplar-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }

        .eksemplar-table-card input[type="text"]:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99,102,241,.12);
        }

        .eksemplar-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .eksemplar-table-card tbody tr:hover {
            background: #f5f8ff;
        }

        .eksemplar-table-card tbody td {
            border-bottom: 1px solid #edf1f7;
        }

        .eksemplar-table-card tbody tr:last-child td {
            border-bottom: 0;
        }

        @media (max-width: 768px) {
            .eksemplar-hero { padding: 22px; border-radius: 18px; }
            .eksemplar-stat .stat-number { font-size: 24px; }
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

    {{-- ===================== MAIN ===================== --}}
    <main class="flex-1 lg:ml-72">
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Menu Utama</p>
                        <h2 class="text-lg font-bold text-slate-800">Data Eksemplar</h2>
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

            {{-- HERO --}}
            <div class="eksemplar-hero mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Data Eksemplar Buku</h1>
                    <p class="text-sm mt-1">Kelola setiap buku fisik dan keterkaitan RFID.</p>
                </div>
                <div class="eksemplar-actions">
                    <a href="{{ route('eksemplar.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Eksemplar
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STATISTIK --}}
            @php
                $totalEks = $eksemplars->count();
                $eksemplarAktif = $eksemplars->where('status_eksemplar', '!=', 'NONAKTIF');
                $rfidAktif = $eksemplarAktif->where('status_rfid', 'AKTIF')->count();
                $rfidBelum = $eksemplarAktif->filter(fn($e) => empty($e->uid_rfid) || $e->status_rfid === 'BELUM_TERPASANG')->count();
                $rfidPerlu = $eksemplarAktif->where('status_rfid', 'PERLU_PEMERIKSAAN')->count();
                $rfidRusak = $eksemplarAktif->where('status_rfid', 'RUSAK')->count();
                $totalNonaktif = $eksemplars->where('status_eksemplar', 'NONAKTIF')->count();
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">Total Eksemplar</p>
                    <p class="stat-number mt-1">{{ $totalEks }}</p>
                </div>
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">RFID Aktif</p>
                    <p class="stat-number mt-1 text-emerald-600">{{ $rfidAktif }}</p>
                </div>
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">Belum Terpasang</p>
                    <p class="stat-number mt-1">{{ $rfidBelum }}</p>
                </div>
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">Perlu Pemeriksaan</p>
                    <p class="stat-number mt-1 text-amber-600">{{ $rfidPerlu }}</p>
                </div>
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">RFID Rusak</p>
                    <p class="stat-number mt-1 text-red-600">{{ $rfidRusak }}</p>
                </div>
                <div class="eksemplar-stat p-4">
                    <p class="text-xs text-slate-500">Eksemplar Nonaktif</p>
                    <p class="stat-number mt-1 text-slate-500">{{ $totalNonaktif }}</p>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="eksemplar-table-card overflow-hidden">
                <div class="table-heading px-5 md:px-6 py-4 border-b border-slate-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Daftar Eksemplar</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Total eksemplar: <span class="font-semibold text-slate-700">{{ $eksemplars->count() }}</span></p>
                        </div>
                        <div class="relative w-full md:w-72">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" id="searchEksemplar" placeholder="Cari kode, judul, RFID..."
                                   class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[1100px]">
                        <thead>
                            <tr>
                                <th class="px-5 py-3.5 text-left">No</th>
                                <th class="px-5 py-3.5 text-left">Kode Buku</th>
                                <th class="px-5 py-3.5 text-left">Judul</th>
                                <th class="px-5 py-3.5 text-left">No. Eksemplar</th>
                                <th class="px-5 py-3.5 text-left">UID RFID</th>
                                <th class="px-5 py-3.5 text-left">Status RFID</th>
                                <th class="px-5 py-3.5 text-left">Status Eksemplar</th>
                                <th class="px-5 py-3.5 text-left">Kondisi</th>
                                <th class="px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableEksemplar" class="divide-y divide-slate-100">
                            @forelse ($eksemplars as $eksemplar)
                                <tr class="hover:bg-slate-50 transition"
                                    data-search="{{ strtolower(($eksemplar->buku->kode_buku ?? '') . ' ' . ($eksemplar->buku->judul ?? '') . ' ' . ($eksemplar->no_eksemplar ?? '') . ' ' . ($eksemplar->uid_rfid ?? '') . ' ' . ($eksemplar->status_rfid ?? '') . ' ' . ($eksemplar->status_eksemplar ?? '') . ' ' . ($eksemplar->kondisi_buku ?? '')) }}">

                                    <td class="px-5 py-4 text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="px-5 py-4"><span class="font-semibold text-slate-800">{{ $eksemplar->buku->kode_buku ?? '-' }}</span></td>
                                    <td class="px-5 py-4"><div class="font-semibold text-slate-800 max-w-xs truncate">{{ $eksemplar->buku->judul ?? '-' }}</div></td>
                                    <td class="px-5 py-4"><span class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $eksemplar->no_eksemplar }}</span></td>
                                    <td class="px-5 py-4">
                                        @if ($eksemplar->uid_rfid)
                                            <span class="font-mono text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded-md">{{ $eksemplar->uid_rfid }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum ada RFID</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($eksemplar->status_rfid === 'AKTIF')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>AKTIF</span>
                                        @elseif ($eksemplar->status_rfid === 'TERPASANG')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>TERPASANG</span>
                                        @elseif ($eksemplar->status_rfid === 'PERLU_PEMERIKSAAN')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>PERLU PEMERIKSAAN</span>
                                        @elseif ($eksemplar->status_rfid === 'RUSAK')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>RUSAK</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>BELUM TERPASANG</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($eksemplar->status_eksemplar === 'TERSEDIA')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>TERSEDIA</span>
                                        @elseif ($eksemplar->status_eksemplar === 'DIPINJAM')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>DIPINJAM</span>
                                        @elseif ($eksemplar->status_eksemplar === 'PERLU_PEMERIKSAAN')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-orange-600"></span>PERLU PEMERIKSAAN</span>
                                        @elseif ($eksemplar->status_eksemplar === 'NONAKTIF')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-200 text-slate-600 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>NONAKTIF</span>
                                        @else
                                            {{-- Semua status yang tidak dikenal diganti jadi RUSAK --}}
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>RUSAK</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($eksemplar->kondisi_buku === 'BAIK')
                                            <span class="text-sm text-emerald-600 font-medium">Baik</span>
                                        @elseif ($eksemplar->kondisi_buku === 'RUSAK_RINGAN')
                                            <span class="text-sm text-amber-600 font-medium">Rusak Ringan</span>
                                        @else
                                            <span class="text-sm text-red-600 font-medium">Rusak Berat</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($eksemplar->status_eksemplar === 'NONAKTIF')
                                            <form action="{{ route('eksemplar.aktifkan', $eksemplar->id_eksemplar) }}" method="POST" onsubmit="return confirm('Aktifkan kembali eksemplar ini?')">
                                                @csrf
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">Aktifkan Kembali</button>
                                            </form>
                                        @else
                                            <div class="relative inline-block text-left">
                                                <button type="button" onclick="toggleDropdown('menu-{{ $eksemplar->id_eksemplar }}')" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">Pilih</button>
                                                <div id="menu-{{ $eksemplar->id_eksemplar }}" class="dropdown-menu hidden absolute right-0 top-full mt-1 w-44 bg-white border border-slate-200 rounded-lg shadow-xl z-[9999] py-1 text-left">
                                                    @if (empty($eksemplar->uid_rfid))
                                                        <button type="button" onclick="openPasang('{{ $eksemplar->id_eksemplar }}')" class="block w-full text-left px-4 py-2 text-xs hover:bg-slate-100">Pasang RFID</button>
                                                    @endif
                                                    @if (!empty($eksemplar->uid_rfid))
                                                        <form action="{{ route('eksemplar.tes-rfid', $eksemplar->id_eksemplar) }}" method="POST">@csrf<input type="hidden" name="hasil_tes" value="BERHASIL"><button type="submit" class="block w-full text-left px-4 py-2 text-xs hover:bg-slate-100">Tes OK</button></form>
                                                        <form action="{{ route('eksemplar.tes-rfid', $eksemplar->id_eksemplar) }}" method="POST">@csrf<input type="hidden" name="hasil_tes" value="GAGAL"><button type="submit" class="block w-full text-left px-4 py-2 text-xs hover:bg-slate-100">Tes Gagal</button></form>
                                                    @endif
                                                    <button type="button" onclick="openGanti('{{ $eksemplar->id_eksemplar }}')" class="block w-full text-left px-4 py-2 text-xs hover:bg-slate-100">Ganti RFID</button>
                                                    @if ($eksemplar->status_eksemplar !== 'DIPINJAM')
                                                        <form action="{{ route('eksemplar.nonaktifkan', $eksemplar->id_eksemplar) }}" method="POST" onsubmit="return confirm('Nonaktifkan eksemplar ini?')">@csrf<button type="submit" class="block w-full text-left px-4 py-2 text-xs hover:bg-slate-100">Nonaktifkan</button></form>
                                                        <form action="{{ route('eksemplar.destroy', $eksemplar->id_eksemplar) }}" method="POST" onsubmit="return confirm('Yakin hapus / nonaktifkan?')">@csrf @method('DELETE')<button type="submit" class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-red-50">Hapus</button></form>
                                                    @else
                                                        <div class="px-4 py-2 text-xs text-slate-400">Sedang Dipinjam</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-14 text-center">
                                        <p class="text-sm font-semibold text-slate-700">Belum ada data eksemplar buku</p>
                                        <p class="text-xs text-slate-400 mt-1">Tambahkan eksemplar baru untuk mulai mengelola inventaris fisik.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="searchEmpty" class="hidden px-6 py-12 text-center border-t border-slate-100">
                    <p class="text-sm font-semibold text-slate-700">Data tidak ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain.</p>
                </div>

                <div class="px-5 md:px-6 py-3.5 border-t border-slate-100 bg-slate-50">
                    <p class="text-xs text-slate-500">Total <span class="font-semibold text-slate-700">{{ $eksemplars->count() }}</span> eksemplar buku</p>
                </div>
            </div>

            <footer class="text-center py-6">
                <p class="text-sm text-slate-500">Sistem Perpustakaan RFID · Politeknik Negeri Semarang</p>
                <p class="text-xs text-slate-400 mt-1">© {{ date('Y') }}</p>
            </footer>
        </div>
    </main>
</div>

{{-- MODAL PASANG RFID --}}
<div id="modalPasang" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Pasang RFID</h3>
        <form id="formPasang" method="POST">
            @csrf
            <label class="block text-sm font-medium text-slate-700 mb-1">UID RFID</label>
            <input type="text" name="uid_rfid" required autofocus class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm mb-4 outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400" placeholder="Scan atau ketik UID RFID...">
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closePasang()" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL GANTI RFID --}}
<div id="modalGanti" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Ganti RFID</h3>
        <form id="formGanti" method="POST">
            @csrf
            <label class="block text-sm font-medium text-slate-700 mb-1">UID RFID Baru</label>
            <input type="text" name="uid_rfid" required autofocus class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm mb-4 outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400" placeholder="Scan atau ketik UID baru...">
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeGanti()" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold">Ganti & Aktifkan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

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

    const searchInput = document.getElementById('searchEksemplar');
    const rows = document.querySelectorAll('#tableEksemplar tr[data-search]');
    const searchEmpty = document.getElementById('searchEmpty');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleRows = 0;
            rows.forEach(row => {
                const text = row.getAttribute('data-search') || '';
                if (text.includes(keyword)) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });
            if (keyword !== '' && visibleRows === 0) searchEmpty.classList.remove('hidden');
            else searchEmpty.classList.add('hidden');
        });
    }

    window.openPasang = function(id) {
        document.getElementById('formPasang').action = '/eksemplar/' + id + '/pasang-rfid';
        document.getElementById('modalPasang').classList.remove('hidden');
        document.getElementById('modalPasang').classList.add('flex');
    };

    window.closePasang = function() {
        document.getElementById('modalPasang').classList.add('hidden');
        document.getElementById('modalPasang').classList.remove('flex');
    };

    window.openGanti = function(id) {
        document.getElementById('formGanti').action = '/eksemplar/' + id + '/ganti-rfid';
        document.getElementById('modalGanti').classList.remove('hidden');
        document.getElementById('modalGanti').classList.add('flex');
    };

    window.closeGanti = function() {
        document.getElementById('modalGanti').classList.add('hidden');
        document.getElementById('modalGanti').classList.remove('flex');
    };

    document.getElementById('modalPasang')?.addEventListener('click', function (e) {
        if (e.target === this) closePasang();
    });
    document.getElementById('modalGanti')?.addEventListener('click', function (e) {
        if (e.target === this) closeGanti();
    });

    window.toggleDropdown = function(id) {
        document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
            if (menu.id !== id) menu.classList.add('hidden');
        });
        const menu = document.getElementById(id);
        if (menu) menu.classList.toggle('hidden');
    };

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                menu.classList.add('hidden');
            });
        }
    });
});
</script>
</body>
</html>