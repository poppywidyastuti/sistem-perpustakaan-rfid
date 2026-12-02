<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Sistem Perpustakaan RFID</title>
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

    {{-- ===================== MAIN ===================== --}}
    <main class="flex-1 lg:ml-72">

        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="px-5 sm:px-8 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400">Monitoring</p>
                    <h2 class="text-lg font-bold text-slate-800">Pengaturan</h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 text-sm text-slate-600">
                        <span class="status-dot bg-emerald-500"></span> Sesi Admin
                    </div>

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
        </header>

        <div class="p-5 sm:p-8">

            {{-- HERO --}}
            <div class="pengaturan-hero mb-6">
                <h1>Pengaturan Akun & Perangkat</h1>
                <p class="text-sm mt-1">
                    Kelola profil, keamanan akun, dan operasional perangkat Smart Library RFID.
                </p>
            </div>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PROFIL DAN PASSWORD --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

                <div class="settings-card">
                    <div class="card-heading px-5 md:px-6 py-4">
                        <h3 class="text-base font-bold text-slate-800">Profil</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Perbarui nama tampilan akun Anda.</p>
                    </div>

                    <form action="{{ route('pengaturan.profil') }}" method="POST" class="p-5 md:p-6 space-y-4">
                        @csrf

                        <div>
                            <label class="block mb-2">Nama</label>
                            <input type="text" name="nama"
                                   value="{{ old('nama', session('user_nama', '')) }}"
                                   required maxlength="255" placeholder="Nama lengkap">
                        </div>

                        <div>
                            <label class="block mb-2">Username</label>
                            <input type="text" value="{{ session('user_username', 'admin') }}" disabled>
                            <p class="text-xs text-slate-400 mt-1.5">Username tidak dapat diubah.</p>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                                Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <div class="settings-card">
                    <div class="card-heading px-5 md:px-6 py-4">
                        <h3 class="text-base font-bold text-slate-800">Ganti Password</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Gunakan password yang kuat dan unik.</p>
                    </div>

                    <form action="{{ route('pengaturan.password') }}" method="POST" class="p-5 md:p-6 space-y-4">
                        @csrf

                        <div>
                            <label class="block mb-2">Password Saat Ini</label>
                            <input type="password" name="password_lama" required
                                   placeholder="Masukkan password lama" autocomplete="current-password">
                        </div>

                        <div>
                            <label class="block mb-2">Password Baru</label>
                            <input type="password" name="password_baru" required minlength="6"
                                   placeholder="Minimal 6 karakter" autocomplete="new-password">
                        </div>

                        <div>
                            <label class="block mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="password_baru_confirmation" required
                                   placeholder="Ulangi password baru" autocomplete="new-password">
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                                Perbarui Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- PENGATURAN RFID --}}
            <div class="rfid-card mb-6">
                <div class="card-heading px-5 md:px-6 py-4">
                    <h3 class="text-base font-bold text-slate-800">Pengaturan Perangkat RFID</h3>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Pantauan koneksi dan atur mode operasional perangkat RFID.
                    </p>
                </div>

                <div class="p-5 md:p-6 space-y-6">
                    <div>
                        <div class="mb-3">
                            <h4 class="font-bold text-slate-800">Mode Operasional</h4>
                        </div>

                        <form action="{{ route('pengaturan.rfid.mode') }}" method="POST" class="space-y-4">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <label class="rfid-mode-option">
                                    <input type="radio" name="mode" value="TRANSAKSI"
                                        {{ old('mode', $device->mode) === 'TRANSAKSI' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Transaksi</p>
                                        <p class="text-xs text-slate-500 mt-1">Peminjaman dan pengembalian</p>
                                    </div>
                                </label>

                                <label class="rfid-mode-option">
                                    <input type="radio" name="mode" value="CEK_RFID"
                                        {{ old('mode', $device->mode) === 'CEK_RFID' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Cek RFID</p>
                                        <p class="text-xs text-slate-500 mt-1">Pemeriksaan kartu</p>
                                    </div>
                                </label>

                                <label class="rfid-mode-option">
                                    <input type="radio" name="mode" value="STANDBY"
                                        {{ old('mode', $device->mode) === 'STANDBY' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Standby</p>
                                        <p class="text-xs text-slate-500 mt-1">Mode siaga</p>
                                    </div>
                                </label>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <p class="text-xs text-slate-400">
                                    Mode tersimpan:
                                    <span class="font-bold text-indigo-600" id="savedMode">
                                        {{ str_replace('_', ' ', $device->mode) }}
                                    </span>
                                </p>

                                <button type="submit"
                                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                                    Simpan Mode RFID
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="border-t border-slate-100"></div>

                    <div>
                        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h4 class="font-bold text-slate-800">Pemindaian Terakhir</h4>
                                <p class="text-sm text-slate-500 mt-1">
                                    Informasi kartu RFID terakhir yang dipindai perangkat.
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <span id="deviceStatusDot"
                                    class="status-dot {{ $perangkatOnline ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                <span id="deviceStatusText"
                                    class="text-xs font-semibold {{ $perangkatOnline ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $perangkatOnline ? 'Online' : 'Offline' }}
                                </span>
                            </div>
                        </div>

                        <div id="scanData" data-has-scan="{{ $device->last_scan_at ? '1' : '0' }}">
                            @if($device->last_scan_at)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">UID RFID</p>
                                        <p class="rfid-info-value mt-1" id="scanUid">{{ $device->last_uid ?? '—' }}</p>
                                    </div>
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">Jenis RFID</p>
                                        <p class="rfid-info-value mt-1" id="scanType">{{ $device->last_scan_type ?? '—' }}</p>
                                    </div>
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">Status Pendaftaran</p>
                                        <p class="rfid-info-value mt-1" id="scanStatus">{{ $device->last_scan_status ?? '—' }}</p>
                                    </div>
                                    <div class="rfid-info {{ $device->last_scan_type === 'BUKU' ? 'hidden' : '' }}"
                                        id="transactionMemberBox">
                                        <p class="rfid-info-label">Nama Anggota</p>
                                        <p class="rfid-info-value mt-1" id="transactionMember">
                                            {{ $device->last_scan_type === 'ANGGOTA' ? ($device->last_scan_name ?? '—') : '—' }}
                                        </p>
                                    </div>
                                    <div class="rfid-info" id="transactionBookBox">
                                        <p class="rfid-info-label">Judul Buku</p>
                                        <p class="rfid-info-value mt-1" id="transactionBook">{{ $device->last_transaction_book ?? '—' }}</p>
                                    </div>
                                    <div class="rfid-info sm:col-span-2">
                                        <p class="rfid-info-label">Waktu Pemindaian</p>
                                        <p class="rfid-info-value mt-1" id="scanTime">{{ $device->last_scan_at->format('d/m/Y, H:i:s') }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="scan-empty px-5 py-8 text-center" id="scanEmpty">
                                    <p class="text-sm font-semibold text-slate-600">Belum ada data pemindaian</p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Informasi akan muncul setelah perangkat RFID mengirimkan hasil pemindaian.
                                    </p>
                                </div>

                                <div id="scanFields" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">UID RFID</p>
                                        <p class="rfid-info-value mt-1" id="scanUid">—</p>
                                    </div>
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">Jenis RFID</p>
                                        <p class="rfid-info-value mt-1" id="scanType">—</p>
                                    </div>
                                    <div class="rfid-info">
                                        <p class="rfid-info-label">Status Pendaftaran</p>
                                        <p class="rfid-info-value mt-1" id="scanStatus">—</p>
                                    </div>
                                    <div class="rfid-info" id="transactionMemberBox">
                                        <p class="rfid-info-label">Nama Peminjam</p>
                                        <p class="rfid-info-value mt-1" id="transactionMember">—</p>
                                    </div>
                                    <div class="rfid-info {{ $device->last_scan_type !== 'BUKU' ? 'hidden' : '' }}"
                                        id="transactionBookBox">
                                        <p class="rfid-info-label">Judul Buku</p>
                                        <p class="rfid-info-value mt-1" id="transactionBook">
                                            {{ $device->last_scan_type === 'BUKU' ? ($device->last_scan_name ?? '—') : '—' }}
                                        </p>
                                    </div>
                                    <div class="rfid-info sm:col-span-2">
                                        <p class="rfid-info-label">Waktu Pemindaian</p>
                                        <p class="rfid-info-value mt-1" id="scanTime">—</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <p class="text-xs text-slate-400 mt-3" id="scanRefreshInfo">
                            Pembaruan otomatis setiap 5 detik
                        </p>
                    </div>
                </div>
            </div>

            {{-- ZONA BAHAYA --}}
            <div class="danger-card">
                <div class="card-heading px-5 md:px-6 py-4">
                    <h3 class="text-base font-bold text-red-700">Zona Bahaya</h3>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Tindakan di bawah ini bersifat permanen dan tidak dapat dibatalkan.
                    </p>
                </div>

                <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="font-semibold text-slate-800">Hapus Akun</p>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Semua data terkait akun ini akan dihapus secara permanen.
                        </p>
                    </div>

                    <button type="button" onclick="bukaModalHapus()"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold transition shrink-0">
                        Hapus Akun
                    </button>
                </div>
            </div>

            <footer class="text-center py-6">
                <p class="text-sm text-slate-500">Sistem Perpustakaan RFID · Politeknik Negeri Semarang</p>
                <p class="text-xs text-slate-400 mt-1">© {{ date('Y') }}</p>
            </footer>
        </div>
    </main>
</div>

{{-- MODAL HAPUS AKUN --}}
<div id="modalHapus" class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Hapus Akun</h3>
                <p class="text-xs text-slate-400 mt-0.5">Konfirmasi dengan password Anda</p>
            </div>
            <button type="button" onclick="tutupModalHapus()"
                    class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                ✕
            </button>
        </div>

        <form action="{{ route('pengaturan.hapus') }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="px-6 py-5 space-y-4">
                <div class="rounded-xl bg-red-50 border border-red-100 px-4 py-3 text-sm text-red-700">
                    Tindakan ini tidak dapat dibatalkan. Pastikan Anda yakin sebelum melanjutkan.
                </div>
                <div>
                    <label class="block mb-2">Password</label>
                    <input type="password" name="password" required
                           placeholder="Masukkan password" autocomplete="current-password">
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 flex gap-3">
                <button type="button" onclick="tutupModalHapus()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold transition"
                        onclick="return confirm('Yakin ingin menghapus akun secara permanen?')">
                    Hapus Permanen
                </button>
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

    // ========== MODAL HAPUS ==========
    function bukaModalHapus() {
        const modal = document.getElementById('modalHapus');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalHapus() {
        const modal = document.getElementById('modalHapus');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('modalHapus').addEventListener('click', function (e) {
        if (e.target === this) tutupModalHapus();
    });

    // ========== RFID STATUS ==========
    const statusUrl = "{{ url('/api/rfid/device/status') }}";

    function formatWaktu(value) {
        if (!value) return '-';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return value;
        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: '2-digit', year: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(date);
    }

    function setStatusPerangkat(online) {
        const dot = document.getElementById('deviceStatusDot');
        const text = document.getElementById('deviceStatusText');
        dot.classList.toggle('bg-emerald-500', online);
        dot.classList.toggle('bg-red-500', !online);
        text.classList.toggle('text-emerald-700', online);
        text.classList.toggle('text-red-600', !online);
        text.textContent = online ? 'Online' : 'Offline';
    }

    
    function tampilkanScan(scan) {
        if (!scan || (!scan.last_scan_at && !scan.waktu && !scan.scan_at)) return;

        const uid = scan.last_uid ?? scan.uid ?? '-';

        const type = (
            scan.last_scan_type ?? scan.tipe ?? scan.type ?? '-'
        ).toUpperCase();

        const status = scan.last_scan_status ?? scan.status ?? '-';

        // Nama anggota atau judul buku dari Controller Laravel
        const name = scan.last_scan_name ?? scan.nama ?? scan.name ?? '-';

        const time = scan.last_scan_at ?? scan.waktu ?? scan.scan_at ?? null;

        const empty = document.getElementById('scanEmpty');
        const fields = document.getElementById('scanFields');

        if (empty) empty.classList.add('hidden');
        if (fields) fields.classList.remove('hidden');

        const setText = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value ?? '-';
        };

        // Informasi umum RFID
        setText('scanUid', uid);
        setText('scanType', type);
        setText('scanStatus', status);
        setText('scanTime', formatWaktu(time));

        const memberBox = document.getElementById('transactionMemberBox');
        const bookBox = document.getElementById('transactionBookBox');

        // Jika kartu siswa dipindai
        if (type === 'ANGGOTA') {
            if (memberBox) memberBox.classList.remove('hidden');
            if (bookBox) bookBox.classList.add('hidden');

            setText('transactionMember', name);
            setText('transactionBook', '-');
        }

        // Jika RFID buku dipindai
        else if (type === 'BUKU') {
            if (memberBox) memberBox.classList.add('hidden');
            if (bookBox) bookBox.classList.remove('hidden');

            setText('transactionMember', '-');
            setText('transactionBook', name);
        }

        // Jika RFID tidak dikenal
        else {
            if (memberBox) memberBox.classList.add('hidden');
            if (bookBox) bookBox.classList.add('hidden');

            setText('transactionMember', '-');
            setText('transactionBook', '-');
        }
    }

    async function perbaruiStatusRfid() {
        try {
            const response = await fetch(statusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil status perangkat.');
            }

            const result = await response.json();
            const data = result.data ?? result.device ?? result;

            let online = false;

            if (typeof data.online === 'boolean') {
                online = data.online;
            } else if (data.last_seen_at) {
                const lastSeen = new Date(data.last_seen_at);
                online = !Number.isNaN(lastSeen.getTime()) &&
                    (Date.now() - lastSeen.getTime()) <= 120000;
            }

            setStatusPerangkat(online);

            const modeElement = document.getElementById('savedMode');

            if (modeElement && data.mode) {
                modeElement.textContent = data.mode.replaceAll('_', ' ');
            }

            // Perbarui hasil pemindaian terakhir
            tampilkanScan(data);

            document.getElementById('scanRefreshInfo').textContent =
                'Diperbarui ' + new Date().toLocaleTimeString('id-ID');

        } catch (error) {
            document.getElementById('scanRefreshInfo').textContent =
                'Gagal memperbarui data · mencoba kembali';
        }
    }

    perbaruiStatusRfid();
    setInterval(perbaruiStatusRfid, 5000);

</script>

</body>
</html>