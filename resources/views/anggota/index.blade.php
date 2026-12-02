<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Anggota - Sistem Perpustakaan RFID</title>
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

        .member-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 22px;
            background: linear-gradient(112deg, #272c70 0%, #4d48d7 53%, #168db5 115%);
            box-shadow: 0 16px 36px rgba(59,70,170,.18);
            color: white;
        }

        .member-hero::after {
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

        .member-hero h1 {
            color: white !important;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .member-hero p {
            color: rgba(255,255,255,.8) !important;
        }

        .member-hero .member-actions {
            position: relative;
            z-index: 1;
        }

        .member-hero .member-actions a,
        .member-hero .member-actions button {
            box-shadow: 0 5px 14px rgba(15,23,42,.12);
        }

        .member-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 18px !important;
            background: white;
            box-shadow: 0 7px 20px rgba(25,39,72,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .member-stat::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #5b55e9;
        }

        .member-stat:nth-child(2)::before {
            background: #13a779;
        }

        .member-stat:nth-child(3)::before {
            background: #8b5cf6;
        }

        .member-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(25,39,72,.09);
        }

        .member-stat .stat-number {
            color: #17233d;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .member-table-card {
            overflow: hidden;
            border: 1px solid #e4eaf4 !important;
            border-radius: 20px !important;
            background: white;
            box-shadow: 0 10px 28px rgba(28,42,74,.055);
        }

        .member-table-card .table-heading {
            background: linear-gradient(180deg, #fff, #fbfcff);
        }

        .member-table-card input[type="text"] {
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .member-table-card input[type="text"]:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99,102,241,.12);
        }

        .member-table-card table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .member-table-card thead th {
            background: #f7f9fd;
            color: #687791;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .member-table-card tbody tr {
            transition: background-color .15s ease;
        }

        .member-table-card tbody tr:hover {
            background: #f5f8ff;
        }

        .member-table-card tbody td {
            border-bottom: 1px solid #edf1f7;
        }

        .member-table-card tbody tr:last-child td {
            border-bottom: 0;
        }

        .member-toolbar {
            background: #f7f9fd !important;
            border-bottom: 1px solid #e8edf5 !important;
        }

        .member-action {
            transition: transform .15s ease, filter .15s ease;
        }

        .member-action:hover {
            transform: translateY(-1px);
            filter: brightness(.96);
        }

        @media (max-width: 768px) {
            .member-hero {
                padding: 22px;
                border-radius: 18px;
            }

            .member-stat .stat-number {
                font-size: 28px;
            }

            .member-table-card {
                border-radius: 16px !important;
            }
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
                        <h2 class="text-lg font-bold text-slate-800">Data Anggota</h2>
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
                                    {{ session('user_username', 'Admin') }}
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

        <div class="p-5 sm:p-8">

            {{-- HEADER + ACTION --}}
            <div class="member-hero mb-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Data Anggota</h1>
                    <p class="text-sm mt-1">
                        Kelola data anggota perpustakaan.
                    </p>
                </div>

                <div class="member-actions flex flex-wrap items-center gap-2">
                    <button id="openImportInfo" type="button"
                            class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L8 8m4-4l4 4M5 20h14"/>
                        </svg>
                        Import Excel
                    </button>

                    <form id="importForm" action="{{ route('anggota.import') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" name="file" id="importFile" accept=".xlsx,.xls,.csv">
                    </form>

                    {{-- Modal Import (sama seperti sebelumnya) --}}
                    <div id="importInfoModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true">
                        <div class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
                            <div class="flex items-center justify-between bg-slate-900 px-6 py-5 text-white">
                                <div>
                                    <span class="mb-2 inline-block rounded-full bg-blue-400/20 px-3 py-1 text-xs font-semibold text-blue-100">Petunjuk Import</span>
                                    <h2 class="text-xl font-bold">Format Excel Data Anggota</h2>
                                </div>
                                <button id="closeImportInfo" type="button" class="rounded-lg px-3 py-2 text-2xl leading-none text-white hover:bg-white/10">&times;</button>
                            </div>
                            <div class="max-h-[65vh] overflow-y-auto p-6">
                                <p class="mb-4 text-sm leading-6 text-slate-600">
                                    Baris pertama harus berisi nama kolom. Kolom bertanda <strong>Wajib</strong> harus diisi.
                                </p>
                                <div class="mb-5 overflow-x-auto rounded-xl border border-slate-200">
                                    <table class="w-full min-w-[560px] border-collapse text-left text-sm">
                                        <thead class="bg-slate-100 text-slate-700">
                                            <tr>
                                                <th class="px-4 py-3 font-semibold">Nama kolom</th>
                                                <th class="px-4 py-3 font-semibold">Ketentuan</th>
                                                <th class="px-4 py-3 font-semibold">Contoh isi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-slate-600">
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">NIM</td><td class="px-4 py-3">Wajib</td><td class="px-4 py-3">2301001</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">NAMA</td><td class="px-4 py-3">Wajib</td><td class="px-4 py-3">Nama Anggota</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">PRODI</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">Teknik Informatika</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">ANGKATAN</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">2023</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">KELAS</td><td class="px-4 py-3">Wajib</td><td class="px-4 py-3">TI-1A</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">EMAIL</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">nama@email.com</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">NO HP</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">08xxxxxxxxxx</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">UID KARTU</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">UID RFID</td></tr>
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">STATUS</td><td class="px-4 py-3">Opsional</td><td class="px-4 py-3">AKTIF / NONAKTIF</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                                    <strong>Urutan kolom yang disarankan:</strong><br>
                                    NIM, NAMA, PRODI, ANGKATAN, KELAS, EMAIL, NO HP, UID KARTU, STATUS
                                </div>
                            </div>
                            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 px-6 py-4">
                                <button id="downloadImportTemplate" type="button"
                                        class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    Unduh Contoh CSV
                                </button>
                                <button id="chooseImportFile" type="button"
                                        class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                                    Pilih File Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('anggota.export') }}"
                       class="inline-flex items-center justify-center gap-2 bg-slate-700 hover:bg-slate-800 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14"/>
                        </svg>
                        Export Excel
                    </a>

                    <a href="{{ route('anggota.create') }}"
                       class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Anggota
                    </a>
                </div>
            </div>

            {{-- ALERTS --}}
            @if (session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('import_errors'))
                <div class="mb-5 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold mb-2">Beberapa data tidak berhasil diimport:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach (session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STATISTICS --}}
            @php
                // Anggota dihitung belum lengkap jika ada data kontak atau akademik yang kosong.
                $jumlahDataBelumLengkap = $anggotas->filter(function ($anggota) {
                    return blank($anggota->nim)
                        || blank($anggota->prodi)
                        || blank($anggota->angkatan)
                        || blank($anggota->kelas)
                        || blank($anggota->email)
                        || blank($anggota->no_hp);
                })->count();
            @endphp

            <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="member-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Anggota</p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">{{ $anggotas->count() }}</p>
                            <p class="mt-1 text-xs text-slate-500">Anggota terdaftar</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="member-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Anggota Aktif</p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">{{ $anggotas->where('status', 'AKTIF')->count() }}</p>
                            <p class="mt-1 text-xs text-slate-500">Status keanggotaan aktif</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="member-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">RFID Terdaftar</p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">{{ $anggotas->whereNotNull('uid_kartu')->count() }}</p>
                            <p class="mt-1 text-xs text-slate-500">Kartu RFID anggota</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="member-stat bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Data Belum Lengkap</p>
                            <p class="stat-number mt-2 text-3xl font-bold text-slate-800">{{ $jumlahDataBelumLengkap }}</p>
                            <p class="mt-1 text-xs text-slate-500">Kontak atau akademik belum lengkap</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="member-table-card bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="table-heading px-6 py-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Daftar Anggota</h3>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Total anggota: <span class="font-semibold text-slate-700">{{ $anggotas->count() }}</span>
                        </p>
                    </div>

                    <div class="relative w-full sm:w-80">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="searchMember"
                               placeholder="Cari NIM, nama, prodi, kelas, email..."
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                    </div>
                </div>

                {{-- BULK ACTION (tetap sama) --}}
                <div id="memberToolbar" class="member-toolbar hidden px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="selectAllButton"
                                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Pilih Semua
                        </button>
                        <button type="button" id="clearSelectionButton"
                                class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Batalkan
                        </button>
                        <div class="relative">
                            <button type="button" id="actionDropdownButton"
                                    class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                Aksi
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="actionDropdownMenu" class="hidden absolute left-0 top-full mt-2 w-60 bg-white border border-slate-200 rounded-xl shadow-xl z-50 overflow-hidden">
                                <form id="activateSelectedForm" action="{{ route('anggota.activate-selected') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                        Aktifkan
                                    </button>
                                </form>
                                <form id="deactivateSelectedForm" action="{{ route('anggota.deactivate-selected') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-slate-700 hover:bg-orange-50 hover:text-orange-700 transition">
                                        Nonaktifkan
                                    </button>
                                </form>

                                <button type="button" id="btnNaikKelasOtomatis"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                                    </svg>
                                    Naik Kelas Otomatis
                                </button>

                                <div class="border-t border-slate-100"></div>
                                <form id="deleteSelectedForm" action="{{ route('anggota.delete-selected') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span id="selectedCount" class="text-xs text-slate-500">0 anggota dipilih</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="memberTable">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3.5 text-center w-12">
                                    <input type="checkbox" id="selectAllCheckbox" class="hidden w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                </th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIM</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Anggota</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">RFID</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 whitespace-nowrap">Terdaftar</th>
                                <th class="px-4 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($anggotas as $anggota)
                                <tr class="member-row hover:bg-slate-50 transition"
                                    data-search="{{ strtolower(($anggota->nim ?? '') . ' ' . ($anggota->nama ?? '') . ' ' . ($anggota->prodi ?? '') . ' ' . ($anggota->angkatan ?? '') . ' ' . ($anggota->kelas ?? '') . ' ' . ($anggota->email ?? '') . ' ' . ($anggota->no_hp ?? '') . ' ' . ($anggota->uid_kartu ?? '')) }}">

                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" value="{{ $anggota->id_user }}" class="anggota-checkbox w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">{{ $loop->iteration }}</td>

                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                            {{ $anggota->nim ?: '-' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 min-w-[190px]">
                                        <div class="font-semibold text-slate-800">{{ $anggota->nama }}</div>
                                        <div class="mt-1 text-xs text-slate-500">
                                            {{ $anggota->prodi ?: 'Prodi belum diisi' }}
                                            <span class="mx-1 text-slate-300">·</span>
                                            Kelas {{ $anggota->kelas ?: '-' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($anggota->uid_kartu)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Terdaftar
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Belum ada
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($anggota->status === 'AKTIF')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> NONAKTIF
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if ($anggota->created_at)
                                            <div class="text-sm font-medium text-slate-700">{{ $anggota->created_at->format('d/m/Y') }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $anggota->created_at->format('H:i') }}</div>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('anggota.show', ['anggota' => $anggota->id_user]) }}"
                                               class="member-action inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Detail
                                            </a>
                                            <a href="{{ route('anggota.edit', ['anggota' => $anggota->id_user]) }}"
                                               class="member-action inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('anggota.destroy', ['anggota' => $anggota->id_user]) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="member-action inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-14 text-center">
                                        <p class="text-sm font-semibold text-slate-700">Belum ada data anggota</p>
                                        <p class="text-xs text-slate-400 mt-1">Tambahkan anggota baru untuk mulai mengelola data perpustakaan.</p>
                                        <a href="{{ route('anggota.create') }}"
                                           class="inline-flex items-center gap-2 mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                                            + Tambah Anggota
                                        </a>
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

{{-- ===================== MODAL NAIK KELAS OTOMATIS ===================== --}}
<div id="modalNaikKelas" class="fixed inset-0 z-[110] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="judulNaikKelas">
    <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="bg-indigo-600 px-6 py-4 text-white">
            <h3 id="judulNaikKelas" class="text-lg font-bold">Naik Kelas Otomatis</h3>
            <p class="mt-1 text-sm text-indigo-100">Sistem akan menaikkan angka kelas anggota secara otomatis.</p>
        </div>
        <div class="p-6">
            <div class="mb-4 rounded-xl bg-indigo-50 p-4 text-sm text-indigo-800">
                <p class="mb-1 font-semibold">Contoh perubahan:</p>
                <ul class="list-disc space-y-1 pl-5">
                    <li>TI-1A → TI-2A</li>
                    <li>TI-2B → TI-3B</li>
                    <li>TKJ-1 → TKJ-2</li>
                    <li>1A → 2A</li>
                </ul>
            </div>
            <p class="mb-5 text-sm text-slate-600">
                <span id="jumlahDipilihNaik" class="font-bold text-indigo-600">0</span> anggota terpilih akan diproses.
                Kelas yang kosong atau formatnya tidak dikenali akan dilewati dan dilaporkan.
            </p>
            <form id="formNaikKelas" action="{{ route('anggota.naik-kelas-otomatis') }}" method="POST">
                @csrf
                <div id="naikKelasIdsContainer"></div>
                <div class="flex justify-end gap-3">
                    <button type="button" id="batalNaikKelas" class="rounded-xl border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700">
                        Ya, Naikkan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== JAVASCRIPT ===================== --}}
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

    // Search
    const searchInput = document.getElementById('searchMember');
    const memberRows = document.querySelectorAll('.member-row');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            memberRows.forEach(function (row) {
                const searchData = row.getAttribute('data-search') || '';
                row.style.display = searchData.includes(keyword) ? '' : 'none';
            });
            updateSelectedCount();
        });
    }

    // Checkbox & Bulk Action (sama seperti sebelumnya)
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const selectAllButton = document.getElementById('selectAllButton');
    const clearSelectionButton = document.getElementById('clearSelectionButton');
    const selectedCount = document.getElementById('selectedCount');
    const memberToolbar = document.getElementById('memberToolbar');
    const actionDropdownButton = document.getElementById('actionDropdownButton');
    const actionDropdownMenu = document.getElementById('actionDropdownMenu');
    const activateSelectedForm = document.getElementById('activateSelectedForm');
    const deactivateSelectedForm = document.getElementById('deactivateSelectedForm');
    const deleteSelectedForm = document.getElementById('deleteSelectedForm');
    const checkboxes = Array.from(document.querySelectorAll('.anggota-checkbox'));

    function getSelectedIds() {
        return checkboxes.filter(cb => cb.checked).map(cb => cb.value);
    }

    function updateSelectedCount() {
        const selectedIds = getSelectedIds();
        const totalSelected = selectedIds.length;
        const hasSelection = totalSelected > 0;
        if (memberToolbar) memberToolbar.classList.toggle('hidden', !hasSelection);
        if (selectAllCheckbox) {
            const visibleCheckboxes = getVisibleCheckboxes();
            const visibleSelected = visibleCheckboxes.filter(cb => cb.checked).length;
            selectAllCheckbox.classList.toggle('hidden', !hasSelection);
            selectAllCheckbox.checked = visibleCheckboxes.length > 0 && visibleSelected === visibleCheckboxes.length;
            selectAllCheckbox.indeterminate = visibleSelected > 0 && visibleSelected < visibleCheckboxes.length;
        }
        if (selectedCount) selectedCount.textContent = totalSelected + ' anggota dipilih';
        if (!hasSelection && actionDropdownMenu) actionDropdownMenu.classList.add('hidden');
    }

    function getVisibleCheckboxes() {
        return checkboxes.filter(cb => {
            const row = cb.closest('.member-row');
            return row && row.style.display !== 'none';
        });
    }

    function setAllCheckboxes(checked, visibleOnly = false) {
        const targets = visibleOnly ? getVisibleCheckboxes() : checkboxes;
        targets.forEach(cb => cb.checked = checked);
        updateSelectedCount();
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            setAllCheckboxes(this.checked, true);
        });
    }
    if (selectAllButton) selectAllButton.addEventListener('click', () => setAllCheckboxes(true, true));
    if (clearSelectionButton) clearSelectionButton.addEventListener('click', () => setAllCheckboxes(false));
    checkboxes.forEach(cb => cb.addEventListener('change', updateSelectedCount));

    if (actionDropdownButton && actionDropdownMenu) {
        actionDropdownButton.addEventListener('click', function (e) {
            e.stopPropagation();
            actionDropdownMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', function (e) {
            if (!actionDropdownButton.contains(e.target) && !actionDropdownMenu.contains(e.target)) {
                actionDropdownMenu.classList.add('hidden');
            }
        });
    }

    function addSelectedIdsToForm(form) {
        if (!form) return false;
        form.querySelectorAll('.selected-member-id').forEach(el => el.remove());
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Pilih minimal satu anggota terlebih dahulu.');
            return false;
        }
        selectedIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            input.className = 'selected-member-id';
            form.appendChild(input);
        });
        return true;
    }

    function handleBulkAction(form, actionName) {
        if (!form) return;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert('Pilih minimal satu anggota terlebih dahulu.');
                return;
            }
            if (!confirm('Yakin ingin ' + actionName + ' ' + selectedIds.length + ' anggota yang dipilih?')) return;
            if (!addSelectedIdsToForm(this)) return;
            this.submit();
        });
    }

    handleBulkAction(activateSelectedForm, 'mengaktifkan');
    handleBulkAction(deactivateSelectedForm, 'menonaktifkan');
    handleBulkAction(deleteSelectedForm, 'menghapus');
    updateSelectedCount();

    // Naik Kelas Otomatis
    const btnNaikKelasOtomatis = document.getElementById('btnNaikKelasOtomatis');
    const modalNaikKelas = document.getElementById('modalNaikKelas');
    const formNaikKelas = document.getElementById('formNaikKelas');
    const batalNaikKelas = document.getElementById('batalNaikKelas');
    const naikKelasIdsContainer = document.getElementById('naikKelasIdsContainer');
    const jumlahDipilihNaik = document.getElementById('jumlahDipilihNaik');

    function tutupModalNaikKelas() {
        if (!modalNaikKelas) return;
        modalNaikKelas.classList.add('hidden');
        modalNaikKelas.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    if (btnNaikKelasOtomatis && modalNaikKelas && naikKelasIdsContainer) {
        btnNaikKelasOtomatis.addEventListener('click', function () {
            const selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert('Pilih minimal satu anggota terlebih dahulu.');
                return;
            }

            jumlahDipilihNaik.textContent = selectedIds.length;
            naikKelasIdsContainer.innerHTML = '';

            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                naikKelasIdsContainer.appendChild(input);
            });

            actionDropdownMenu?.classList.add('hidden');
            modalNaikKelas.classList.remove('hidden');
            modalNaikKelas.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });
    }

    if (batalNaikKelas) {
        batalNaikKelas.addEventListener('click', tutupModalNaikKelas);
    }

    if (modalNaikKelas) {
        modalNaikKelas.addEventListener('click', function (e) {
            if (e.target === modalNaikKelas) tutupModalNaikKelas();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modalNaikKelas && !modalNaikKelas.classList.contains('hidden')) {
            tutupModalNaikKelas();
        }
    });

    if (formNaikKelas) {
        formNaikKelas.addEventListener('submit', function (e) {
            if (getSelectedIds().length === 0) {
                e.preventDefault();
                alert('Pilih minimal satu anggota terlebih dahulu.');
            }
        });
    }

    // Modal Import
    const importInfoModal = document.getElementById('importInfoModal');
    const openImportInfoButton = document.getElementById('openImportInfo');
    const closeImportInfoButton = document.getElementById('closeImportInfo');
    const chooseImportFileButton = document.getElementById('chooseImportFile');
    const downloadImportTemplateButton = document.getElementById('downloadImportTemplate');
    const importFileInput = document.getElementById('importFile');
    const importForm = document.getElementById('importForm');

    if (importInfoModal) document.body.appendChild(importInfoModal);

    function openImportInfoModal() {
        if (!importInfoModal) return;
        importInfoModal.classList.remove('hidden');
        importInfoModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeImportInfoModal() {
        if (!importInfoModal) return;
        importInfoModal.classList.add('hidden');
        importInfoModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    if (openImportInfoButton) openImportInfoButton.addEventListener('click', openImportInfoModal);
    if (closeImportInfoButton) closeImportInfoButton.addEventListener('click', closeImportInfoModal);
    if (importInfoModal) {
        importInfoModal.addEventListener('click', function (e) {
            if (e.target === importInfoModal) closeImportInfoModal();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && importInfoModal && !importInfoModal.classList.contains('hidden')) {
            closeImportInfoModal();
        }
    });

    if (downloadImportTemplateButton) {
        downloadImportTemplateButton.addEventListener('click', function () {
            const csvRows = [
                'NIM,NAMA,PRODI,ANGKATAN,KELAS,EMAIL,NO HP,UID KARTU,STATUS',
                '2301001,Nama Anggota,Teknik Informatika,2023,TI-1A,nama@email.com,08xxxxxxxxxx,,AKTIF'
            ];
            const csvFile = new Blob(['\uFEFF' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const downloadUrl = URL.createObjectURL(csvFile);
            const downloadLink = document.createElement('a');
            downloadLink.href = downloadUrl;
            downloadLink.download = 'template-import-anggota.csv';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            downloadLink.remove();
            setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
        });
    }

    if (chooseImportFileButton && importFileInput) {
        chooseImportFileButton.addEventListener('click', function () {
            closeImportInfoModal();
            importFileInput.click();
        });
    }

    if (importFileInput && importForm) {
        importFileInput.addEventListener('change', function () {
            if (!this.files || this.files.length === 0) return;
            const file = this.files[0];
            const allowed = ['xlsx', 'xls', 'csv'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(ext)) {
                alert('Format file tidak didukung. Gunakan XLSX, XLS, atau CSV.');
                this.value = '';
                return;
            }
            if (!confirm('Import data anggota dari file "' + file.name + '"?')) {
                this.value = '';
                return;
            }
            if (importForm.requestSubmit) importForm.requestSubmit();
            else importForm.submit();
        });
    }
});
</script>

</body>
</html>