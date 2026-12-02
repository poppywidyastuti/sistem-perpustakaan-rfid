<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Sistem Perpustakaan RFID</title>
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
        main { min-width: 0; background: #f4f7fc; }
        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e5eaf3 !important;
            box-shadow: 0 4px 20px rgba(27,41,72,.04);
            backdrop-filter: blur(12px);
        }
        main > header h2 { color: #192642 !important; letter-spacing: -.025em; }

        .koleksi-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }
        .koleksi-hero::after {
            content: "";
            position: absolute;
            width: 210px; height: 210px;
            right: -65px; top: -120px;
            border: 32px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }
        .koleksi-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .koleksi-hero p { color: rgba(255,255,255,.8) !important; }

        .filter-bar {
            border: 1px solid #e4eaf4;
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
        }
        .filter-bar input,
        .filter-bar select {
            min-height: 44px;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .filter-bar input:focus,
        .filter-bar select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }

        .book-card {
            transition: transform .25s ease, box-shadow .25s ease;
            cursor: pointer;
            border: 1px solid #e4eaf4;
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            overflow: hidden;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.1);
        }

        .cover-gradient-1 { background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%); }
        .cover-gradient-2 { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .cover-gradient-3 { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); }
        .cover-gradient-4 { background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%); }
        .cover-gradient-5 { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
        .cover-gradient-6 { background: linear-gradient(135deg, #e11d48 0%, #9f1239 100%); }

        .koleksi-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }
        .koleksi-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
        }
        .koleksi-table-card tbody tr:hover { background: #f5f8ff; }
        .koleksi-table-card tbody td { border-bottom: 1px solid #edf1f7; }
        .koleksi-table-card tbody tr:last-child td { border-bottom: 0; }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        @media (max-width: 768px) {
            .koleksi-hero { padding: 22px; border-radius: 18px; }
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
                        <p class="text-xs text-slate-400">Koleksi</p>
                        <h2 class="text-lg font-bold text-slate-800">Koleksi Buku</h2>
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

            <div class="koleksi-hero mb-6">
                <h1 class="text-2xl font-bold">Koleksi Buku</h1>
                <p class="text-sm mt-1">Jelajahi koleksi, cari judul, dan lihat sinopsis buku.</p>
            </div>

            {{-- SEARCH + FILTER --}}
            <div class="filter-bar p-4 sm:p-5 mb-8">
                <div class="flex flex-col lg:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="searchKoleksi" placeholder="Cari judul, penulis, kategori, atau kode buku..."
                               class="w-full pl-12 pr-4 py-2.5 text-sm bg-white">
                    </div>
                    <div class="w-full lg:w-56">
                        <select id="filterKategori" class="w-full px-4 py-2.5 text-sm bg-white">
                            <option value="">Semua Kategori</option>
                            @php
                                $kategoris = $bukus->pluck('kategori')->filter()->unique()->sort();
                            @endphp
                            @foreach($kategoris as $kat)
                                <option value="{{ strtolower($kat) }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            @if ($bukus->count() > 0)
                <section class="mb-10">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Rekomendasi</h3>
                            <p class="text-sm text-slate-500">Klik kartu untuk melihat sinopsis</p>
                        </div>
                        <p class="text-sm text-slate-400">{{ $bukus->count() }} judul</p>
                    </div>

                    <div id="koleksiGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5">
                        @foreach ($bukus as $index => $buku)
                            @php
                                $gradients = ['cover-gradient-1','cover-gradient-2','cover-gradient-3','cover-gradient-4','cover-gradient-5','cover-gradient-6'];
                                $gradient = $gradients[$index % count($gradients)];

                                $coverUrl = !empty($buku->cover)
                                    ? asset('storage/' . ltrim($buku->cover, '/'))
                                    : null;
                            @endphp

                            <div class="book-card"
                                 data-search="{{ strtolower(($buku->judul ?? '') . ' ' . ($buku->penulis ?? '') . ' ' . ($buku->kategori ?? '') . ' ' . ($buku->kode_buku ?? '')) }}"
                                 data-kategori="{{ strtolower($buku->kategori ?? '') }}"
                                 data-cover="{{ $coverUrl ?? '' }}"
                                 data-judul="{{ $buku->judul ?? '-' }}"
                                 data-penulis="{{ $buku->penulis ?? '-' }}"
                                 data-penerbit="{{ $buku->penerbit ?? '-' }}"
                                 data-tahun="{{ $buku->tahun_terbit ?? '-' }}"
                                 data-kategori-label="{{ $buku->kategori ?? '-' }}"
                                 data-kode="{{ $buku->kode_buku ?? '-' }}"
                                 data-sinopsis="{{ $buku->sinopsis ?? 'Sinopsis belum tersedia.' }}">

                                <div class="h-48 relative overflow-hidden bg-slate-200">
                                    @if($coverUrl)
                                        <img src="{{ $coverUrl }}"
                                             alt="{{ $buku->judul }}"
                                             class="absolute inset-0 w-full h-full object-cover"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="absolute inset-0 {{ $gradient }} flex items-center justify-center" style="display:none;">
                                            <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="absolute inset-0 {{ $gradient }} flex items-center justify-center">
                                            <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent pointer-events-none"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-4 z-10 pointer-events-none">
                                        <p class="text-white/80 text-[11px] font-medium mb-1 truncate">{{ $buku->kode_buku ?? '-' }}</p>
                                        <h4 class="text-white font-bold text-sm leading-snug line-clamp-2">{{ $buku->judul ?? '-' }}</h4>
                                    </div>
                                </div>

                                <div class="p-4">
                                    @php
                                        $kat = strtolower($buku->kategori ?? '');
                                        $badgeColor = match(true) {
                                            str_contains($kat, 'fiksi') || str_contains($kat, 'fiction') => 'bg-emerald-50 text-emerald-700',
                                            str_contains($kat, 'misteri') || str_contains($kat, 'mystery') => 'bg-amber-50 text-amber-700',
                                            str_contains($kat, 'biografi') || str_contains($kat, 'biographic') => 'bg-violet-50 text-violet-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeColor }}">
                                        {{ $buku->kategori ?? 'Umum' }}
                                    </span>
                                    <p class="text-sm font-semibold text-slate-800 mt-2 line-clamp-1">{{ $buku->judul ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $buku->penulis ?? '-' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="searchEmpty" class="hidden py-16 text-center">
                        <p class="text-sm font-semibold text-slate-700">Buku tidak ditemukan</p>
                        <p class="text-xs text-slate-400 mt-1">Coba kata kunci atau kategori lain.</p>
                    </div>
                </section>

                <section class="koleksi-table-card">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100">
                        <h3 class="text-base font-bold text-slate-800">Daftar Lengkap</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Semua koleksi yang terdaftar</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm min-w-[900px]">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3.5 text-left">Judul</th>
                                    <th class="px-6 py-3.5 text-left">Penulis</th>
                                    <th class="px-6 py-3.5 text-left">Kategori</th>
                                    <th class="px-6 py-3.5 text-left">Tahun</th>
                                    <th class="px-6 py-3.5 text-left">Kode</th>
                                    <th class="px-6 py-3.5 text-left whitespace-nowrap">Tanggal Ditambahkan</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBody">
                                @foreach ($bukus as $buku)
                                    <tr class="table-row"
                                        data-search="{{ strtolower(($buku->judul ?? '') . ' ' . ($buku->penulis ?? '') . ' ' . ($buku->kategori ?? '') . ' ' . ($buku->kode_buku ?? '')) }}"
                                        data-kategori="{{ strtolower($buku->kategori ?? '') }}">
                                        <td class="px-6 py-4"><p class="font-semibold text-slate-800 line-clamp-1">{{ $buku->judul ?? '-' }}</p></td>
                                        <td class="px-6 py-4 text-slate-600">{{ $buku->penulis ?? '-' }}</td>
                                        <td class="px-6 py-4"><span class="inline-flex px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">{{ $buku->kategori ?? '-' }}</span></td>
                                        <td class="px-6 py-4 text-slate-600">{{ $buku->tahun_terbit ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-500 font-mono text-xs">{{ $buku->kode_buku ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                            {{ $buku->created_at ? $buku->created_at->format('d M Y') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @else
                <div class="bg-white border border-slate-200 rounded-2xl py-20 text-center shadow-sm">
                    <p class="text-sm font-semibold text-slate-700">Belum ada koleksi buku</p>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan data buku terlebih dahulu di menu Data Buku.</p>
                    <a href="{{ route('buku.create') }}" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">Tambah Buku</a>
                </div>
            @endif

            <footer class="text-center py-8">
                <p class="text-sm text-slate-500">Sistem Perpustakaan RFID · Politeknik Negeri Semarang</p>
                <p class="text-xs text-slate-400 mt-1">© {{ date('Y') }}</p>
            </footer>
        </div>
    </main>
</div>

{{-- MODAL SINOPSIS --}}
<div id="modalSinopsis" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm" onclick="if(event.target === this) closeModal()">
    <div class="relative w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl">
        <button type="button" onclick="closeModal()" class="absolute right-4 top-4 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow-lg hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
        <div class="grid max-h-[90vh] overflow-y-auto md:grid-cols-[320px_1fr]">
            <div class="flex min-h-[430px] items-center justify-center bg-gradient-to-br from-indigo-50 via-slate-100 to-violet-100 p-8">
                <div class="relative w-full max-w-[245px]">
                    <div class="absolute -inset-3 rounded-3xl bg-indigo-300/30 blur-xl"></div>
                    <div class="relative overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200">
                        <img id="modalCover" src="" alt="Cover buku" class="aspect-[2/3] w-full object-cover">
                        <div id="modalCoverFallback" class="hidden aspect-[2/3] w-full items-center justify-center bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 p-6 text-center text-white">
                            <div>
                                <svg class="mx-auto mb-4 h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                </svg>
                                <p class="font-semibold">Cover belum tersedia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 sm:p-8 md:p-10">
                <div class="mb-6 pr-10">
                    <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold tracking-wide text-indigo-700">DETAIL BUKU</span>
                    <h2 id="modalJudul" class="mt-3 text-2xl font-bold leading-tight text-slate-900 sm:text-3xl"></h2>
                    <p id="modalPenulis" class="mt-2 text-sm font-medium text-slate-500"></p>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs text-slate-400">Kode Buku</p><p id="modalKode" class="mt-1 break-words text-sm font-bold text-slate-800"></p></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs text-slate-400">Kategori</p><p id="modalKategori" class="mt-1 break-words text-sm font-bold text-slate-800"></p></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs text-slate-400">Penerbit</p><p id="modalPenerbit" class="mt-1 break-words text-sm font-bold text-slate-800"></p></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs text-slate-400">Tahun</p><p id="modalTahun" class="mt-1 text-sm font-bold text-slate-800"></p></div>
                </div>
                <div class="mt-6">
                    <div class="mb-2 flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-indigo-500"></span><h3 class="text-sm font-bold uppercase tracking-wide text-slate-700">Sinopsis</h3></div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-5">
                        <p id="modalSinopsisText" class="whitespace-pre-line text-sm leading-7 text-slate-600"></p>
                    </div>
                </div>
                <div class="mt-7 flex justify-end">
                    <button type="button" onclick="closeModal()" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ========== SIDEBAR ==========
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

    document.addEventListener('DOMContentLoaded', function () {
        const t = document.querySelector('#submenu-transaksi a.bg-indigo-600');
        if (t) {
            document.getElementById('submenu-transaksi').classList.remove('hidden');
            document.getElementById('icon-transaksi').style.transform = 'rotate(180deg)';
        }
        const m = document.querySelector('#submenu-monitoring a.bg-indigo-600');
        if (m) {
            document.getElementById('submenu-monitoring').classList.remove('hidden');
            document.getElementById('icon-monitoring').style.transform = 'rotate(180deg)';
        }
    });

    // ========== FILTER ==========
    const searchInput = document.getElementById('searchKoleksi');
    const filterKategori = document.getElementById('filterKategori');
    const cards = document.querySelectorAll('.book-card');
    const tableRows = document.querySelectorAll('.table-row');
    const searchEmpty = document.getElementById('searchEmpty');
    const koleksiGrid = document.getElementById('koleksiGrid');

    function filterAll() {
        const keyword = (searchInput?.value || '').toLowerCase().trim();
        const kategori = (filterKategori?.value || '').toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const text = card.getAttribute('data-search') || '';
            const kat = card.getAttribute('data-kategori') || '';
            const match = (!keyword || text.includes(keyword)) && (!kategori || kat === kategori);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        tableRows.forEach(row => {
            const text = row.getAttribute('data-search') || '';
            const kat = row.getAttribute('data-kategori') || '';
            const match = (!keyword || text.includes(keyword)) && (!kategori || kat === kategori);
            row.style.display = match ? '' : 'none';
        });
        if ((keyword || kategori) && visible === 0) {
            searchEmpty?.classList.remove('hidden');
            if (koleksiGrid) koleksiGrid.style.display = 'none';
        } else {
            searchEmpty?.classList.add('hidden');
            if (koleksiGrid) koleksiGrid.style.display = '';
        }
    }
    searchInput?.addEventListener('input', filterAll);
    filterKategori?.addEventListener('change', filterAll);

    // ========== MODAL ==========
    function openModal(card) {
        const modal = document.getElementById('modalSinopsis');
        document.getElementById('modalJudul').textContent = card.dataset.judul || '-';
        document.getElementById('modalPenulis').textContent = card.dataset.penulis ? 'Oleh ' + card.dataset.penulis : 'Penulis tidak tersedia';
        document.getElementById('modalKode').textContent = card.dataset.kode || '-';
        document.getElementById('modalKategori').textContent = card.dataset.kategoriLabel || card.dataset.kategori || '-';
        document.getElementById('modalPenerbit').textContent = card.dataset.penerbit || '-';
        document.getElementById('modalTahun').textContent = card.dataset.tahun || '-';
        document.getElementById('modalSinopsisText').textContent = card.dataset.sinopsis || 'Sinopsis belum tersedia.';

        const cover = document.getElementById('modalCover');
        const fallback = document.getElementById('modalCoverFallback');
        const coverUrl = card.dataset.cover || '';

        cover.onerror = function () {
            cover.classList.add('hidden');
            fallback.classList.remove('hidden');
            fallback.classList.add('flex');
        };

        if (coverUrl) {
            cover.src = coverUrl;
            cover.classList.remove('hidden');
            fallback.classList.add('hidden');
            fallback.classList.remove('flex');
        } else {
            cover.removeAttribute('src');
            cover.classList.add('hidden');
            fallback.classList.remove('hidden');
            fallback.classList.add('flex');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal() {
        const modal = document.getElementById('modalSinopsis');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    cards.forEach(card => card.addEventListener('click', () => openModal(card)));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>