<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku - Sistem Perpustakaan RFID</title>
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

        main { min-width: 0; background: #f4f7fc; }

        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e5eaf3 !important;
            box-shadow: 0 4px 20px rgba(27,41,72,.04);
            backdrop-filter: blur(12px);
        }

        main > header h2 { color: #192642 !important; letter-spacing: -.025em; }

        .return-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }

        .return-hero::after {
            content: "";
            position: absolute;
            width: 210px; height: 210px;
            right: -65px; top: -120px;
            border: 32px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .return-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .return-hero p { color: rgba(255,255,255,.8) !important; }
        .return-hero .return-actions { position: relative; z-index: 1; }

        .return-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 18px !important;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .return-stat::before {
            content: "";
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            background: #5b55e9;
        }

        .return-stat:nth-child(2)::before { background: #4f46e5; }
        .return-stat:nth-child(3)::before { background: #ef4444; }
        .return-stat:nth-child(4)::before { background: #f59e0b; }

        .return-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.09);
        }

        .return-stat .stat-number {
            color: #17233d;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .return-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }

        .return-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }

        .return-table-card input[type="text"]:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99,102,241,.12);
        }

        .return-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .return-table-card tbody tr:hover { background: #f5f8ff; }
        .return-table-card tbody td { border-bottom: 1px solid #edf1f7; }
        .return-table-card tbody tr:last-child td { border-bottom: 0; }

        .return-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #047857;
            font-size: 12px;
            font-weight: 700;
            transition: background .15s ease;
        }

        .return-action-btn:hover { background: #d1fae5; }

        .edit-tanggal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            background: #fffbeb;
            color: #b45309;
            font-size: 12px;
            font-weight: 700;
            transition: background .15s ease;
        }

        .edit-tanggal-btn:hover { background: #fef3c7; }

        .modal-backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
        }

        @media (max-width: 768px) {
            .return-hero { padding: 22px; border-radius: 18px; }
            .return-stat .stat-number { font-size: 28px; }
        }
    </style>
</head>
<body
    class="bg-slate-50 text-slate-800"
    data-transaksi-route="{{ request()->routeIs('peminjaman.*', 'pengembalian.*', 'denda.*') ? '1' : '0' }}"
    data-monitoring-route="{{ request()->routeIs('riwayat-laporan.*', 'audit.*', 'laporan-buku.*', 'pengaturan.*') ? '1' : '0' }}"
>

<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR (KONSISTEN) ===================== --}}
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
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Transaksi</p>
                        <h2 class="text-lg font-bold text-slate-800">Pengembalian Buku</h2>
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

            <div class="return-hero mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Pengembalian Buku</h1>
                    <p class="text-sm mt-1">Kelola pengembalian dan perpanjang tanggal jatuh tempo.</p>
                </div>
                <div class="return-actions">
                    <a href="{{ route('pengembalian.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Proses Pengembalian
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
                    <p class="font-semibold mb-1">Terjadi Kesalahan</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $peminjamanAktif = $peminjamans->filter(function ($peminjaman) {
                    return in_array($peminjaman->status_peminjaman, ['DIPINJAM', 'TERLAMBAT'], true);
                });
                $totalAktif = $peminjamanAktif->count();
                $totalDipinjam = $peminjamanAktif->where('status_peminjaman', 'DIPINJAM')->count();
                $totalTerlambat = $peminjamanAktif->where('status_peminjaman', 'TERLAMBAT')->count();
                $jatuhTempoHariIni = $peminjamanAktif->filter(function ($peminjaman) {
                    return $peminjaman->tanggal_jatuh_tempo
                        && \Illuminate\Support\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->isToday();
                })->count();
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="return-stat p-5">
                    <p class="text-sm text-slate-500">Peminjaman Aktif</p>
                    <p class="stat-number mt-1">{{ $totalAktif }}</p>
                    <p class="text-xs text-slate-400 mt-1">Perlu diproses pengembalian</p>
                </div>
                <div class="return-stat p-5">
                    <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                    <p class="stat-number mt-1 text-indigo-600">{{ $totalDipinjam }}</p>
                    <p class="text-xs text-slate-400 mt-1">Belum melewati jatuh tempo</p>
                </div>
                <div class="return-stat p-5">
                    <p class="text-sm text-slate-500">Terlambat</p>
                    <p class="text-xs text-red-400 mt-1">Perlu segera dikembalikan</p>
                    <p class="stat-number mt-1 text-red-600">{{ $totalTerlambat }}</p>
                </div>
                <div class="return-stat p-5">
                    <p class="text-sm text-slate-500">Jatuh Tempo Hari Ini</p>
                    <p class="stat-number mt-1 text-amber-600">{{ $jatuhTempoHariIni }}</p>
                    <p class="text-xs text-amber-500 mt-1">Batas pengembalian hari ini</p>
                </div>
            </div>

            <div class="return-table-card overflow-hidden">
                <div class="table-heading px-5 md:px-6 py-4 border-b border-slate-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Daftar Buku yang Sedang Dipinjam</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Edit tanggal pinjam / jatuh tempo atau proses pengembalian.</p>
                        </div>
                        <div class="relative w-full md:w-72">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" id="searchPengembalian" placeholder="Cari anggota, buku, NIM, atau No. HP..."
                                   class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[1100px]" id="returnTable">
                        <thead>
                            <tr>
                                <th class="px-5 py-3.5 text-left">No</th>
                                <th class="px-5 py-3.5 text-left">Anggota</th>
                                <th class="px-5 py-3.5 text-left">No. HP</th>
                                <th class="px-5 py-3.5 text-left">Buku</th>
                                <th class="px-5 py-3.5 text-left">Eksemplar</th>
                                <th class="px-5 py-3.5 text-left">Tgl Pinjam</th>
                                <th class="px-5 py-3.5 text-left">Jatuh Tempo</th>
                                <th class="px-5 py-3.5 text-left">Status</th>
                                <th class="px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($peminjamanAktif as $peminjaman)
                                @php
                                    $namaAnggota = $peminjaman->user->nama ?? '';
                                    $nimAnggota = $peminjaman->user->nim ?? '';
                                    $noHpAnggota = $peminjaman->user->no_hp ?? '';

                                    $waAnggota = preg_replace('/[^0-9]/', '', $noHpAnggota);

                                    if (str_starts_with($waAnggota, '0')) {
                                        $waAnggota = '62' . substr($waAnggota, 1);
                                    } elseif (str_starts_with($waAnggota, '8')) {
                                        $waAnggota = '62' . $waAnggota;
                                    }

                                    $judulBuku = $peminjaman->eksemplar->buku->judul ?? '';
                                    $kodeBuku = $peminjaman->eksemplar->buku->kode_buku ?? '';
                                    $noEksemplar = $peminjaman->eksemplar->no_eksemplar ?? '';

                                    $tglPinjam = $peminjaman->tanggal_pinjam
                                        ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d')
                                        : '';

                                    $tglJatuhTempo = $peminjaman->tanggal_jatuh_tempo
                                        ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d')
                                        : '';
                                @endphp
                                <tr class="return-row hover:bg-slate-50 transition"
                                    data-search="{{ strtolower($namaAnggota . ' ' . $nimAnggota . ' ' . $noHpAnggota . ' ' . $judulBuku . ' ' . $kodeBuku . ' ' . $noEksemplar) }}">
                                    <td class="px-5 py-4 text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800">{{ $peminjaman->user->nama ?? '-' }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $peminjaman->user->nim ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if ($noHpAnggota)
                                            <div class="text-sm text-slate-700">{{ $noHpAnggota }}</div>

                                            @if ($waAnggota)
                                                <a href="https://wa.me/{{ $waAnggota }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1 mt-1 text-xs font-semibold text-green-600 hover:text-green-700">
                                                    Hubungi
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400">Belum diisi</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800 max-w-xs">{{ $peminjaman->eksemplar->buku->judul ?? '-' }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $peminjaman->eksemplar->buku->kode_buku ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $peminjaman->eksemplar->no_eksemplar ?? '-' }}</span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                        {{ $peminjaman->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') : '-' }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="text-slate-700">
                                            {{ $peminjaman->tanggal_jatuh_tempo ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                                        </div>
                                        @if (
                                            $peminjaman->tanggal_jatuh_tempo &&
                                            now()->startOfDay()->greaterThan(\Illuminate\Support\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay())
                                        )
                                            <div class="text-red-600 text-xs font-semibold mt-0.5">Melewati batas</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($peminjaman->status_peminjaman === 'DIPINJAM')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>DIPINJAM</span>
                                        @elseif ($peminjaman->status_peminjaman === 'TERLAMBAT')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>TERLAMBAT</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <div class="inline-flex items-center justify-center gap-2 flex-wrap">
                                            <button type="button"
                                                class="edit-tanggal-btn"
                                                data-id="{{ $peminjaman->id_peminjaman }}"
                                                data-nama="{{ $peminjaman->user->nama ?? '-' }}"
                                                data-judul="{{ $peminjaman->eksemplar->buku->judul ?? '-' }}"
                                                data-tgl-pinjam="{{ $tglPinjam }}"
                                                data-tgl-jatuh-tempo="{{ $tglJatuhTempo }}"
                                                onclick="bukaModalEditTanggal(
                                                    this.dataset.id,
                                                    this.dataset.nama,
                                                    this.dataset.judul,
                                                    this.dataset.tglPinjam,
                                                    this.dataset.tglJatuhTempo
                                                )">
                                                Edit
                                            </button>
                                            <a href="{{ route('pengembalian.create') }}" class="return-action-btn">Kembalikan</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-14 text-center">
                                        <p class="text-sm font-semibold text-slate-700">Tidak ada peminjaman aktif</p>
                                        <p class="text-xs text-slate-400 mt-1">Semua buku yang sedang dipinjam telah dikembalikan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

{{-- ===================== MODAL EDIT TANGGAL ===================== --}}
<div id="modalEditTanggal" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800">Edit Tanggal Peminjaman</h3>
            <button type="button" onclick="tutupModalEditTanggal()" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
        </div>

        <form id="formEditTanggal" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div class="bg-slate-50 rounded-xl p-3.5 text-xs space-y-1">
                    <div><span class="text-slate-400">Anggota:</span> <span id="modalNamaAnggota" class="font-semibold text-slate-700">-</span></div>
                    <div><span class="text-slate-400">Buku:</span> <span id="modalJudulBuku" class="font-semibold text-slate-700">-</span></div>
                </div>

                <div>
                    <label for="inputTanggalPinjam" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Pinjam</label>
                    <input type="date" id="inputTanggalPinjam" name="tanggal_pinjam" required
                           class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                </div>

                <div>
                    <label for="inputTanggalJatuhTempo" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Jatuh Tempo</label>
                    <input type="date" id="inputTanggalJatuhTempo" name="tanggal_jatuh_tempo" required
                           class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" onclick="tutupModalEditTanggal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Dropdown sidebar
    function toggleDropdown(btnId, submenuId, iconId) {
        const btn = document.getElementById(btnId);
        const submenu = document.getElementById(submenuId);
        const icon = document.getElementById(iconId);

        if (!btn || !submenu) return;

        btn.addEventListener('click', function () {
            submenu.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        });
    }

    toggleDropdown('btn-transaksi', 'submenu-transaksi', 'icon-transaksi');
    toggleDropdown('btn-monitoring', 'submenu-monitoring', 'icon-monitoring');

    // Buka submenu otomatis sesuai route aktif
    if (document.body.dataset.transaksiRoute === '1') {
        document.getElementById('submenu-transaksi')?.classList.remove('hidden');
        document.getElementById('icon-transaksi')?.classList.add('rotate-180');
    }

    if (document.body.dataset.monitoringRoute === '1') {
        document.getElementById('submenu-monitoring')?.classList.remove('hidden');
        document.getElementById('icon-monitoring')?.classList.add('rotate-180');
    }

    // Modal edit tanggal (tetap global karena dipanggil dari onclick HTML)
    window.bukaModalEditTanggal = function (id, nama, judul, tglPinjam, tglJatuhTempo) {
        const form = document.getElementById('formEditTanggal');
        const modal = document.getElementById('modalEditTanggal');
        if (!form || !modal) return;

        form.action = '{{ url("pengembalian") }}/' + encodeURIComponent(id) + '/edit-tanggal';
        document.getElementById('modalNamaAnggota').textContent = nama || '-';
        document.getElementById('modalJudulBuku').textContent = judul || '-';
        document.getElementById('inputTanggalPinjam').value = tglPinjam || '';
        document.getElementById('inputTanggalJatuhTempo').value = tglJatuhTempo || '';
        modal.classList.remove('hidden');
    };

    window.tutupModalEditTanggal = function () {
        document.getElementById('modalEditTanggal')?.classList.add('hidden');
    };

    const modal = document.getElementById('modalEditTanggal');
    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === this) window.tutupModalEditTanggal();
        });
    }

    // Pencarian tabel
    const searchInput = document.getElementById('searchPengembalian');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            document.querySelectorAll('#returnTable tbody tr.return-row').forEach(function (row) {
                const haystack = row.getAttribute('data-search') || '';
                row.style.display = haystack.includes(keyword) ? '' : 'none';
            });
        });
    }
});
</script>

</body>
</html>