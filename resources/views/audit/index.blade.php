<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log - Sistem Perpustakaan RFID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

        /* ========== STYLE HALAMAN AUDIT ========== */
        main { min-width: 0; background: #f4f7fc; }
        main > header {
            background: rgba(255,255,255,.96) !important;
            border-bottom: 1px solid #e5eaf3 !important;
            box-shadow: 0 4px 20px rgba(27,41,72,.04);
            backdrop-filter: blur(12px);
        }
        main > header h2 { color: #192642 !important; letter-spacing: -.025em; }

        .audit-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }
        .audit-hero::after {
            content: "";
            position: absolute;
            width: 210px; height: 210px;
            right: -65px; top: -120px;
            border: 32px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }
        .audit-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .audit-hero p { color: rgba(255,255,255,.8) !important; }

        .filter-card {
            border: 1px solid #e4eaf4;
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
        }
        .filter-card label { color: #334155; font-weight: 600; }
        .filter-card input,
        .filter-card select {
            min-height: 44px;
            background: #fff;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            color: #1e293b;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .filter-card input:focus,
        .filter-card select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }
        .filter-card button,
        .filter-card a { min-height: 42px; }

        .audit-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }
        .audit-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }
        .audit-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .audit-table-card tbody tr { transition: background-color .18s ease; }
        .audit-table-card tbody tr:hover { background: #f5f8ff; }
        .audit-table-card tbody td {
            border-bottom: 1px solid #edf1f7;
            vertical-align: middle;
        }
        .audit-table-card tbody tr:last-child td { border-bottom: 0; }

        @media (max-width: 768px) {
            .audit-hero { padding: 22px; border-radius: 18px; }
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
                        <h2 class="text-lg font-bold text-slate-800">Audit Log</h2>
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

            <div class="audit-hero mb-6">
                <h1 class="text-2xl font-bold">Audit Aktivitas</h1>
                <p class="text-sm mt-1">Riwayat aktivitas admin pada sistem perpustakaan.</p>
            </div>

            {{-- FILTER --}}
            <div class="filter-card p-5 sm:p-6 mb-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4h18M6 12h12M10 20h4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Filter Aktivitas</h3>
                        <p class="text-xs text-slate-500">Gunakan filter untuk mencari aktivitas tertentu.</p>
                    </div>
                </div>

                <form action="{{ route('audit.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm mb-2">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm mb-2">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm mb-2">Modul</label>
                        <select name="modul" class="w-full px-3 py-2.5 text-sm">
                            <option value="">Semua Modul</option>
                            <option value="Data Anggota" @selected(request('modul') === 'Data Anggota')>Data Anggota</option>
                            <option value="Data Buku" @selected(request('modul') === 'Data Buku')>Data Buku</option>
                            <option value="Data Eksemplar" @selected(request('modul') === 'Data Eksemplar')>Data Eksemplar</option>
                            <option value="Data RFID" @selected(request('modul') === 'Data RFID')>Data RFID</option>
                            <option value="RFID Migration" @selected(request('modul') === 'RFID Migration')>RFID Migration</option>
                            <option value="Peminjaman" @selected(request('modul') === 'Peminjaman')>Peminjaman</option>
                            <option value="Pengembalian" @selected(request('modul') === 'Pengembalian')>Pengembalian</option>
                            <option value="Admin" @selected(request('modul') === 'Admin')>Admin</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 transition">Filter</button>
                        <a href="{{ route('audit.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold hover:bg-slate-200 transition">Reset</a>
                    </div>
                </form>
            </div>

            {{-- TABEL --}}
            @php
                $jumlahLog = method_exists($logs, 'total') ? $logs->total() : $logs->count();
            @endphp

            <div class="audit-table-card">
                <div class="table-heading px-5 md:px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Riwayat Aktivitas</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Log aktivitas admin berdasarkan filter</p>
                    </div>
                    <p class="text-sm text-slate-500">
                        Total <span class="font-semibold text-slate-700">{{ $jumlahLog }}</span> aktivitas
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[900px]">
                        <thead>
                            <tr>
                                <th class="px-5 py-3.5 text-left">Waktu</th>
                                <th class="px-5 py-3.5 text-left">Admin</th>
                                <th class="px-5 py-3.5 text-left">Aktivitas</th>
                                <th class="px-5 py-3.5 text-left">Modul</th>
                                <th class="px-5 py-3.5 text-left">Keterangan</th>
                                <th class="px-5 py-3.5 text-left">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <p class="font-medium text-slate-700">{{ $log->created_at?->format('d/m/Y') }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $log->created_at?->format('H:i:s') }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-700">{{ $log->admin?->nama_admin ?? 'Admin' }}</p>
                                        <p class="text-xs text-slate-400">{{ $log->admin?->username ? '@' . $log->admin->username : '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $log->aktivitas }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($log->modul)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">{{ $log->modul }}</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 min-w-[240px]">
                                        <p class="text-slate-600">{{ $log->keterangan ?: '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="text-slate-500 text-xs">{{ $log->ip_address ?: '-' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <p class="text-sm font-semibold text-slate-700">Belum ada aktivitas</p>
                                        <p class="text-xs text-slate-400 mt-1">Aktivitas admin akan muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($logs, 'links'))
                    <div class="px-5 md:px-6 py-4 border-t border-slate-100">
                        {{ $logs->withQueryString()->links() }}
                    </div>
                @endif
            </div>

            <footer class="text-center py-6">
                <p class="text-sm text-slate-500">Sistem Perpustakaan RFID · Politeknik Negeri Semarang</p>
                <p class="text-xs text-slate-400 mt-1">© {{ date('Y') }}</p>
            </footer>
        </div>
    </main>
</div>

<script>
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
</script>
</body>
</html>