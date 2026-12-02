<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Buku | Perpustakaan</title>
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

        /* ========== SIDEBAR (sama dengan Index) ========== */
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

        /* Card styles (sama dengan Index) */
        .settings-card, .rfid-card, .detail-section {
            border: 1px solid #e4eaf4;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
            overflow: hidden;
        }

        .detail-section .card-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
            border-bottom: 1px solid #edf1f7;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .055em;
            color: #64748b;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .detail-card-item {
            border: 1px solid #e4eaf4;
            border-radius: 16px;
            background: #f8fafc;
            padding: 18px 20px;
            transition: .2s ease;
        }

        .detail-card-item:hover {
            border-color: #c7d2fe;
            background: #f8faff;
        }

        .action-btn {
            transition: transform .18s ease, background .18s ease;
        }

        .action-btn:hover { transform: translateY(-2px); }

        .photo-frame {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .pengaturan-hero {
                padding: 22px;
                border-radius: 18px;
            }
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
                        <h2 class="text-lg font-bold text-slate-800">Detail Laporan Buku</h2>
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

                        <h1>Detail Laporan Buku</h1>

                        <p class="text-sm sm:text-base mt-4 max-w-2xl">
                            Informasi lengkap mengenai kondisi koleksi, kronologi kejadian,
                            dokumentasi, dan status tindak lanjut laporan.
                        </p>
                    </div>

                    <div class="report-hero-actions flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('laporan-buku.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Daftar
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

            <!-- INFORMASI LAPORAN -->
            <section class="detail-section mb-6">
                <div class="card-heading p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-bold text-slate-800">Informasi Laporan</h2>
                        </div>
                        <p class="text-xs text-slate-400 mt-2 ml-0.5">
                            Identitas dan informasi utama laporan koleksi.
                        </p>
                    </div>
                    <div>
                        @if(strtolower($laporanBuku->jenis_laporan ?? '') === 'hilang')
                            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 border border-red-100 px-4 py-2 text-xs font-bold text-red-700">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Buku Hilang
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-100 px-4 py-2 text-xs font-bold text-amber-700">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Buku Rusak
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                        <div class="detail-card-item">
                            <p class="detail-label">ID Laporan</p>
                            <p class="detail-value">#{{ $laporanBuku->getKey() }}</p>
                        </div>

                        <div class="detail-card-item">
                            <p class="detail-label">Tanggal Laporan</p>
                            <p class="detail-value">
                                {{ $laporanBuku->tanggal_laporan
                                    ? \Carbon\Carbon::parse($laporanBuku->tanggal_laporan)->format('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="detail-card-item">
                            <p class="detail-label">ID Eksemplar</p>
                            <p class="detail-value">{{ $laporanBuku->id_eksemplar ?? '-' }}</p>
                        </div>

                        <div class="detail-card-item">
                            <p class="detail-label">Status Penanganan</p>
                            @php
                                $status = strtolower($laporanBuku->status_penanganan ?? '');
                            @endphp
                            @if($status === 'selesai')
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @elseif($status === 'diverifikasi')
                                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 border border-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    Diverifikasi
                                </span>
                            @elseif($status === 'dilaporkan')
                                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Dilaporkan
                                </span>
                            @else
                                <span class="text-sm font-bold text-slate-500">
                                    {{ $laporanBuku->status_penanganan ?? 'Belum ditentukan' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Koleksi -->
                    <div class="rounded-xl border border-slate-200 p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                      d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                            </svg>
                            <h3 class="text-sm font-bold text-slate-800">Informasi Koleksi Buku</h3>
                        </div>

                        <p class="detail-label">Judul Buku</p>
                        <p class="text-base sm:text-lg font-bold text-slate-800 mb-4">
                            {{ $laporanBuku->eksemplarBuku->buku->judul_buku
                                ?? $laporanBuku->eksemplarBuku->buku->judul
                                ?? '-' }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-slate-100">
                            <div>
                                <p class="detail-label">Nomor Eksemplar</p>
                                <p class="detail-value">
                                    {{ $laporanBuku->eksemplarBuku->no_eksemplar
                                        ?? $laporanBuku->id_eksemplar
                                        ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="detail-label">Kondisi Fisik Buku</p>
                                <p class="detail-value">
                                    {{ $laporanBuku->kondisi_buku
                                        ? ucwords(str_replace('_', ' ', $laporanBuku->kondisi_buku))
                                        : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PENGGANTIAN & PEMBAYARAN -->
            <section class="detail-section mb-6">
                <div class="card-heading p-5 sm:p-6">
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-bold text-slate-800">Penggantian Buku &amp; Pembayaran</h2>
                    </div>
                    <p class="text-xs text-slate-400 mt-2 ml-0.5">
                        Informasi kewajiban penggantian dan transaksi pembayaran buku.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    @php
                        $wajibGanti = in_array(
                            strtolower($laporanBuku->kondisi_buku ?? ''),
                            ['hilang', 'rusak_berat']
                        );
                        $statusBayar = strtoupper($laporanBuku->status_pembayaran ?? 'BELUM_DITETAPKAN');
                    @endphp

                    @if($wajibGanti)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="detail-card-item">
                                <p class="detail-label">Harga Penggantian</p>
                                <p class="text-xl font-extrabold text-slate-800">
                                    Rp {{ number_format($laporanBuku->harga_penggantian ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="detail-card-item">
                                <p class="detail-label">Status Pembayaran</p>
                                @if($statusBayar === 'LUNAS')
                                    <span class="inline-flex rounded-full bg-emerald-100 text-emerald-700 px-3 py-2 text-xs font-bold">
                                        LUNAS
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 text-red-700 px-3 py-2 text-xs font-bold">
                                        BELUM LUNAS
                                    </span>
                                @endif
                            </div>

                            <div class="detail-card-item">
                                <p class="detail-label">Alasan Penetapan Harga</p>
                                <p class="detail-value">
                                    {{ $laporanBuku->alasan_harga ?? 'Harga penggantian ditetapkan oleh perpustakaan.' }}
                                </p>
                            </div>
                        </div>

                        {{-- FORM PEMBAYARAN --}}
                        @if($statusBayar !== 'LUNAS')
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 mb-6">
                                <h3 class="font-bold text-slate-800 mb-4">Input Pembayaran Penggantian</h3>

                                <form action="{{ route('laporan-buku.pembayaran.store', $laporanBuku->getKey()) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="space-y-4">
                                    @csrf

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Pembayaran</label>
                                            <input type="number"
                                                   name="jumlah_bayar"
                                                   min="1"
                                                   max="{{ $laporanBuku->harga_penggantian }}"
                                                   step="0.01"
                                                   value="{{ old('jumlah_bayar', $laporanBuku->harga_penggantian) }}"
                                                   required
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:ring-2 focus:ring-indigo-400 outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Pembayaran</label>
                                            <input type="datetime-local"
                                                   name="tanggal_bayar"
                                                   value="{{ old('tanggal_bayar', now()->format('Y-m-d\TH:i')) }}"
                                                   required
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:ring-2 focus:ring-indigo-400 outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Metode Pembayaran</label>
                                            <select name="metode_pembayaran"
                                                    required
                                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                                                <option value="">Pilih Metode</option>
                                                <option value="TUNAI" @selected(old('metode_pembayaran') == 'TUNAI')>Tunai</option>
                                                <option value="TRANSFER" @selected(old('metode_pembayaran') == 'TRANSFER')>Transfer</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Transaksi</label>
                                            <input type="text"
                                                   name="nomor_transaksi"
                                                   value="{{ old('nomor_transaksi') }}"
                                                   placeholder="Nomor transaksi (opsional)"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                                        </div>

                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Bukti Pembayaran</label>
                                            <input type="file"
                                                   name="bukti_pembayaran"
                                                   accept=".jpg,.jpeg,.png,.webp"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                                            <p class="text-xs text-slate-400 mt-1">Opsional, maksimal 2 MB.</p>
                                        </div>

                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan</label>
                                            <textarea name="catatan"
                                                      rows="3"
                                                      placeholder="Catatan pembayaran (opsional)"
                                                      class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">{{ old('catatan') }}</textarea>
                                        </div>
                                    </div>

                                    <button type="submit"
                                            onclick="return confirm('Simpan pembayaran penggantian buku ini?')"
                                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-3 text-white text-sm font-bold transition">
                                        Simpan Pembayaran
                                    </button>

                                    <p class="text-xs text-amber-700 mt-2">
                                        Pembayaran penggantian dilakukan sekaligus (lunas), bukan cicilan.
                                    </p>
                                </form>
                            </div>
                        @endif

                        {{-- RIWAYAT PEMBAYARAN --}}
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h3 class="font-bold text-slate-800">Riwayat Pembayaran</h3>
                            </div>

                            @if($laporanBuku->pembayaranPenggantian && $laporanBuku->pembayaranPenggantian->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left">
                                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                                            <tr>
                                                <th class="px-4 py-3">Tanggal</th>
                                                <th class="px-4 py-3">Jumlah</th>
                                                <th class="px-4 py-3">Metode</th>
                                                <th class="px-4 py-3">No. Transaksi</th>
                                                <th class="px-4 py-3">Bukti</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($laporanBuku->pembayaranPenggantian as $bayar)
                                                <tr>
                                                    <td class="px-4 py-3 text-slate-700">
                                                        {{ $bayar->tanggal_bayar
                                                            ? \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d M Y H:i')
                                                            : '-' }}
                                                    </td>
                                                    <td class="px-4 py-3 font-bold text-slate-800">
                                                        Rp {{ number_format($bayar->jumlah_bayar ?? 0, 0, ',', '.') }}
                                                    </td>
                                                    <td class="px-4 py-3 text-slate-700">{{ $bayar->metode_pembayaran ?? '-' }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $bayar->nomor_transaksi ?: '-' }}</td>
                                                    <td class="px-4 py-3">
                                                        @if($bayar->bukti_pembayaran)
                                                            <a href="{{ asset('storage/' . $bayar->bukti_pembayaran) }}"
                                                               target="_blank"
                                                               rel="noopener noreferrer"
                                                               class="text-xs font-bold text-indigo-600 underline hover:text-indigo-800">
                                                                Lihat Bukti
                                                            </a>
                                                        @else
                                                            <span class="text-xs text-slate-400">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-6 text-center text-sm text-slate-400">
                                    Belum ada riwayat pembayaran untuk laporan ini.
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-5 text-sm text-slate-600">
                            Kondisi buku pada laporan ini tidak mewajibkan pembayaran penggantian penuh
                            (status: <span class="font-bold">{{ $statusBayar }}</span>).
                        </div>
                    @endif
                </div>
            </section>

            <!-- KRONOLOGI & CATATAN -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
                <section class="detail-section">
                    <div class="card-heading p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-800">Kronologi Kejadian</h2>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-50 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="detail-label">Deskripsi Laporan</p>
                                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                                    {{ $laporanBuku->kronologi ?: 'Tidak ada kronologi yang dicatat.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="detail-section">
                    <div class="card-heading p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-800">Catatan Penanganan</h2>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="detail-label">Tindak Lanjut</p>
                                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                                    {{ $laporanBuku->catatan_penanganan ?: 'Belum ada catatan penanganan.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- DOKUMENTASI -->
            <section class="detail-section mb-6">
                <div class="card-heading p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-slate-800">Dokumentasi Laporan</h2>
                    <p class="text-xs text-slate-400 mt-2 ml-0.5">
                        Bukti visual kondisi koleksi yang dilaporkan.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    @if ($laporanBuku->foto_dokumentasi)
                        <div class="photo-frame p-4 sm:p-6 text-center">
                            <a href="{{ asset('storage/' . $laporanBuku->foto_dokumentasi) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <img src="{{ asset('storage/' . $laporanBuku->foto_dokumentasi) }}"
                                     alt="Foto dokumentasi laporan buku"
                                     class="max-h-[450px] max-w-full mx-auto object-contain rounded-xl">
                            </a>
                        </div>
                    @else
                        <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 py-12 text-center">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center mb-3">
                                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 7a2 2 0 012-2h2l2-2h6l2 2h2a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                    <circle cx="12" cy="13" r="3"/>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-slate-600">Tidak Ada Dokumentasi</p>
                            <p class="text-xs text-slate-400 mt-1">Foto dokumentasi belum ditambahkan pada laporan ini.</p>
                        </div>
                    @endif
                </div>
            </section>

            <!-- ACTIONS -->
            <section class="detail-section mb-6">
                <div class="p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Pengelolaan Laporan</h3>
                            <p class="text-xs text-slate-400 mt-1">
                                Perbarui informasi atau hapus laporan apabila diperlukan.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('laporan-buku.index') }}"
                               class="action-btn inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali
                            </a>

                            <a href="{{ route('laporan-buku.edit', ['laporanBuku' => $laporanBuku->getKey()]) }}"
                               class="action-btn inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-800 text-sm font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4z"/>
                                </svg>
                                Edit Laporan
                            </a>

                            <form action="{{ route('laporan-buku.destroy', ['laporanBuku' => $laporanBuku->getKey()]) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="action-btn inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-red-50 border border-red-100 hover:bg-red-100 text-red-700 text-sm font-bold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 6h18m-2 0l-1 14H6L5 6m3 0V4h8v2m-7 4v6m4-6v6"/>
                                    </svg>
                                    Hapus Laporan
                                </button>
                            </form>
                        </div>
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
    const transaksiActive = document.querySelector('#submenu-transaksi a.bg-indigo-600');
    if (transaksiActive) {
        document.getElementById('submenu-transaksi')?.classList.remove('hidden');
        document.getElementById('icon-transaksi')?.classList.add('rotate-180');
        document.getElementById('btn-transaksi')?.setAttribute('aria-expanded', 'true');
    }

    const monitoringActive = document.querySelector('#submenu-monitoring a.bg-indigo-600');
    if (monitoringActive) {
        document.getElementById('submenu-monitoring')?.classList.remove('hidden');
        document.getElementById('icon-monitoring')?.classList.add('rotate-180');
        document.getElementById('btn-monitoring')?.setAttribute('aria-expanded', 'true');
    }
});
</script>

</body>
</html>