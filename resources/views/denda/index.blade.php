<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denda - Sistem Perpustakaan RFID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: #f4f7fc;
            color: #17233d;
        }

        /* ========== SIDEBAR ========== */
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

        /* ========== STYLE HALAMAN DENDA ========== */
        main { min-width: 0; background: #f4f7fc; }
        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e5eaf3 !important;
            box-shadow: 0 4px 20px rgba(27,41,72,.04);
            backdrop-filter: blur(12px);
        }
        main > header h2 { color: #192642 !important; letter-spacing: -.025em; }

        .denda-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }
        .denda-hero::after {
            content: "";
            position: absolute;
            width: 210px; height: 210px;
            right: -65px; top: -120px;
            border: 32px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }
        .denda-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .denda-hero p { color: rgba(255,255,255,.8) !important; }

        .denda-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 18px !important;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .denda-stat::before {
            content: "";
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            background: #ef4444;
        }
        .denda-stat:nth-child(2)::before { background: #dc2626; }
        .denda-stat:nth-child(3)::before { background: #10b981; }
        .denda-stat:nth-child(4)::before { background: #059669; }
        .denda-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.09);
        }
        .denda-stat .stat-number {
            color: #17233d;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .denda-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }
        .denda-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }
        .denda-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .denda-table-card tbody tr:hover { background: #f5f8ff; }
        .denda-table-card tbody td { border-bottom: 1px solid #edf1f7; }
        .denda-table-card tbody tr:last-child td { border-bottom: 0; }

        .filter-card {
            border: 1px solid #e4eaf4;
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
        }

        .modal-backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
        }
        .metode-card {
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .metode-card:hover {
            border-color: #6366f1;
            background: #eef2ff;
        }
        .metode-card.selected {
            border-color: #4f46e5;
            background: #eef2ff;
            box-shadow: 0 0 0 2px #6366f1;
        }

        @media (max-width: 768px) {
            .denda-hero { padding: 22px; border-radius: 18px; }
            .denda-stat .stat-number { font-size: 24px; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR ===================== --}}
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

    {{-- ===================== MAIN CONTENT ===================== --}}
    <main class="flex-1 lg:ml-72">
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Transaksi</p>
                        <h2 class="text-lg font-bold text-slate-800">Kelola Denda</h2>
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

            <div class="denda-hero mb-6">
                <h1 class="text-2xl font-bold">Kelola Denda</h1>
                <p class="text-sm mt-1">Pantau dan proses pembayaran denda keterlambatan pengembalian buku.</p>
            </div>

            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="denda-stat p-5">
                    <p class="text-sm text-slate-500">Belum Lunas</p>
                    <p class="stat-number mt-1 text-red-600">{{ $jumlahBelumLunas }}</p>
                    <p class="text-xs text-slate-400 mt-1">Transaksi</p>
                </div>
                <div class="denda-stat p-5">
                    <p class="text-sm text-slate-500">Total Denda Belum Lunas</p>
                    <p class="stat-number mt-1 text-red-700">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Harus ditagih</p>
                </div>
                <div class="denda-stat p-5">
                    <p class="text-sm text-slate-500">Sudah Lunas</p>
                    <p class="stat-number mt-1 text-emerald-600">{{ $jumlahLunas }}</p>
                    <p class="text-xs text-slate-400 mt-1">Transaksi</p>
                </div>
                <div class="denda-stat p-5">
                    <p class="text-sm text-slate-500">Total Denda Lunas</p>
                    <p class="stat-number mt-1 text-emerald-700">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Sudah dibayar</p>
                </div>
            </div>

            {{-- Filter --}}
            <div class="filter-card p-5 mb-6">
                <form method="GET" action="{{ route('denda.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari anggota / buku..."
                           class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                    <select name="status_denda" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400">
                        <option value="">Belum Lunas (default)</option>
                        <option value="BELUM_LUNAS" {{ request('status_denda') === 'BELUM_LUNAS' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="LUNAS" {{ request('status_denda') === 'LUNAS' ? 'selected' : '' }}>Lunas</option>
                    </select>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">Filter</button>
                    <a href="{{ route('denda.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold text-center transition">Reset</a>
                </form>
            </div>

            {{-- Tabel Denda --}}
            <div class="denda-table-card overflow-hidden">
                <div class="table-heading px-5 md:px-6 py-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-800">Daftar Denda</h3>
                    <p class="text-sm text-slate-500 mt-0.5">{{ $dendas->count() }} data ditampilkan</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[900px]">
                        <thead>
                            <tr>
                                <th class="px-5 py-3.5 text-left">Anggota</th>
                                <th class="px-5 py-3.5 text-left">Buku</th>
                                <th class="px-5 py-3.5 text-left">Jatuh Tempo</th>
                                <th class="px-5 py-3.5 text-left">Hari</th>
                                <th class="px-5 py-3.5 text-left">Denda</th>
                                <th class="px-5 py-3.5 text-left">Status</th>
                                <th class="px-5 py-3.5 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($dendas as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">{{ $item->user->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->user->nim ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $item->eksemplar->buku->judul ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->eksemplar->buku->kode_buku ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    {{ $item->hari_terlambat ?? 0 }} hari
                                </td>
                                <td class="px-5 py-4 font-bold text-red-600 whitespace-nowrap">
                                    Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    @if(($item->status_denda ?? '') === 'LUNAS')
                                        <div class="flex flex-col gap-1">
                                            <span class="inline-flex px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold w-fit">Lunas</span>
                                            @if(!empty($item->metode_pembayaran_denda))
                                                <span class="text-[11px] text-slate-500">via {{ $item->metode_pembayaran_denda === 'QRIS' ? 'QRIS' : 'Cash' }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if(($item->status_denda ?? '') !== 'LUNAS')
                                        <button type="button"
                                                class="btn-bayar-denda px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition"
                                                data-id="{{ $item->id_peminjaman }}"
                                                data-nama="{{ $item->user->nama ?? '-' }}"
                                                data-buku="{{ $item->eksemplar->buku->judul ?? '-' }}"
                                                data-nominal="{{ (int) ($item->denda ?? 0) }}"
                                                onclick="bukaModalBayar(this)">
                                            Bayar Denda
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            {{ $item->tanggal_bayar_denda ? \Carbon\Carbon::parse($item->tanggal_bayar_denda)->format('d M Y H:i') : '-' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center text-slate-500">
                                    Tidak ada data denda.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="text-center py-6">
                <p class="text-sm text-slate-500">Sistem Perpustakaan RFID · Politeknik Negeri Semarang</p>
                <p class="text-xs text-slate-400 mt-1">© {{ date('Y') }}</p>
            </footer>
        </div>
    </main>
</div>

{{-- ===================== MODAL BAYAR DENDA ===================== --}}
<div id="modalBayar" class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Bayar Denda</h3>
                <p class="text-xs text-slate-400 mt-0.5">Pilih metode pembayaran</p>
            </div>
            <button type="button" onclick="tutupModalBayar()" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formBayar" method="POST" action="">
            @csrf
            <div class="px-6 py-5 space-y-5">
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Anggota</span>
                        <span class="font-semibold text-slate-800" id="modalNama">-</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Buku</span>
                        <span class="font-medium text-slate-700 text-right max-w-[60%]" id="modalBuku">-</span>
                    </div>
                    <div class="flex justify-between text-sm pt-2 border-t border-slate-200">
                        <span class="text-slate-500">Nominal Denda</span>
                        <span class="font-bold text-red-600 text-base" id="modalNominal">Rp 0</span>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-700 mb-3">Metode Pembayaran</p>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="metode-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-slate-200 bg-white" id="cardCash" onclick="pilihMetode('CASH')">
                            <input type="radio" name="metode_pembayaran" value="CASH" class="sr-only" id="radioCash">
                            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <span class="text-sm font-semibold text-slate-800">Cash</span>
                            <span class="text-[11px] text-slate-400">Tunai</span>
                        </label>
                        <label class="metode-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-slate-200 bg-white" id="cardQris" onclick="pilihMetode('QRIS')">
                            <input type="radio" name="metode_pembayaran" value="QRIS" class="sr-only" id="radioQris">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            </div>
                            <span class="text-sm font-semibold text-slate-800">QRIS</span>
                            <span class="text-[11px] text-slate-400">Scan QR</span>
                        </label>
                    </div>
                    <p id="errorMetode" class="text-xs text-red-600 mt-2 hidden">Pilih metode pembayaran terlebih dahulu.</p>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 flex gap-3">
                <button type="button" onclick="tutupModalBayar()" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold">Konfirmasi Bayar</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ========== SIDEBAR ACCORDION ==========
    function toggleSubmenu(btnId, submenuId, iconId) {
        const btn = document.getElementById(btnId);
        const submenu = document.getElementById(submenuId);
        const icon = document.getElementById(iconId);

        btn.addEventListener('click', function () {
            const isHidden = submenu.classList.contains('hidden');
            submenu.classList.toggle('hidden');
            icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
        });
    }

    toggleSubmenu('btn-transaksi', 'submenu-transaksi', 'icon-transaksi');
    toggleSubmenu('btn-monitoring', 'submenu-monitoring', 'icon-monitoring');

    // Auto open submenu yang sedang aktif
    document.addEventListener('DOMContentLoaded', function () {
        const transaksiActive = document.querySelector('#submenu-transaksi a.bg-indigo-600');
        if (transaksiActive) {
            document.getElementById('submenu-transaksi').classList.remove('hidden');
            document.getElementById('icon-transaksi').style.transform = 'rotate(180deg)';
        }

        const monitoringActive = document.querySelector('#submenu-monitoring a.bg-indigo-600');
        if (monitoringActive) {
            document.getElementById('submenu-monitoring').classList.remove('hidden');
            document.getElementById('icon-monitoring').style.transform = 'rotate(180deg)';
        }
    });

    // ========== MODAL BAYAR DENDA ==========
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function bukaModalBayar(btn) {
        const id = btn.getAttribute('data-id');
        const nama = btn.getAttribute('data-nama');
        const buku = btn.getAttribute('data-buku');
        const nominal = parseInt(btn.getAttribute('data-nominal')) || 0;

        document.getElementById('formBayar').action = '{{ url("denda") }}/' + id + '/bayar';
        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalBuku').textContent = buku;
        document.getElementById('modalNominal').textContent = formatRupiah(nominal);

        document.getElementById('radioCash').checked = false;
        document.getElementById('radioQris').checked = false;
        document.getElementById('cardCash').classList.remove('selected');
        document.getElementById('cardQris').classList.remove('selected');
        document.getElementById('errorMetode').classList.add('hidden');

        const modal = document.getElementById('modalBayar');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalBayar() {
        const modal = document.getElementById('modalBayar');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function pilihMetode(metode) {
        document.getElementById('errorMetode').classList.add('hidden');
        if (metode === 'CASH') {
            document.getElementById('radioCash').checked = true;
            document.getElementById('cardCash').classList.add('selected');
            document.getElementById('cardQris').classList.remove('selected');
        } else {
            document.getElementById('radioQris').checked = true;
            document.getElementById('cardQris').classList.add('selected');
            document.getElementById('cardCash').classList.remove('selected');
        }
    }

    document.getElementById('formBayar').addEventListener('submit', function (e) {
        const cash = document.getElementById('radioCash').checked;
        const qris = document.getElementById('radioQris').checked;
        if (!cash && !qris) {
            e.preventDefault();
            document.getElementById('errorMetode').classList.remove('hidden');
            return false;
        }
        const metode = cash ? 'Cash' : 'QRIS';
        if (!confirm('Konfirmasi pembayaran denda via ' + metode + '?')) {
            e.preventDefault();
            return false;
        }
    });

    document.getElementById('modalBayar').addEventListener('click', function (e) {
        if (e.target === this) tutupModalBayar();
    });
</script>
</body>
</html>