<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Area Anggota - Portal Layanan Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f7fb] text-slate-800 antialiased flex flex-col">

    {{-- 1. TOPBAR PUTIH --}}
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">

            <a href="{{ route('katalog') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#0b2e5e] text-amber-400 flex items-center justify-center font-extrabold text-base shrink-0 shadow-xs">
                    P
                </div>
                <div class="truncate">
                    <div class="font-extrabold text-sm sm:text-base text-[#0b2e5e] leading-tight truncate">
                        Perpustakaan
                    </div>
                    <div class="text-[10px] font-semibold tracking-wider uppercase text-slate-500 truncate">
                        Layanan Katalog & Sirkulasi
                    </div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-600">
                <a href="{{ route('katalog') }}" class="text-[#0b2e5e] border-b-2 border-amber-400 pb-1">Beranda</a>
                <a href="#koleksi-pilihan" class="hover:text-[#0b2e5e] transition">Koleksi</a>
                <a href="#pemustaka-teraktif" class="hover:text-[#0b2e5e] transition">Peringkat</a>
                <a href="#footer-info" class="hover:text-[#0b2e5e] transition">Layanan & Jam Buka</a>
            </nav>

            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-400 text-[#0b2e5e] text-xs sm:text-sm font-bold shadow-xs shrink-0">
                <span class="w-2 h-2 rounded-full bg-[#0b2e5e]"></span>
                Area Anggota
            </div>

        </div>
    </header>


    {{-- 2. HERO BIRU TUA DENGAN GAMBAR LATAR & AKSEN TAMBAHAN --}}
    @php
        $sumberCari = request('sumber', 'semua');
    @endphp
    <section class="relative bg-[#062248] text-white pt-10 pb-24 px-4 sm:px-6 overflow-hidden">

        {{-- GAMBAR LATAR BELAKANG (GANTI URL JIKA PUNYA FOTO PERPUSTAKAAN SENDIRI) --}}
        <div
            aria-hidden="true"
            class="absolute inset-0 bg-cover bg-center opacity-75 scale-105 pointer-events-none"
            style="background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80');"
        ></div>

        {{-- GRADASI BIRU TUA AGAR TEKS & FORM TETAP JELAS --}}
        <div
            aria-hidden="true"
            class="absolute inset-0 bg-gradient-to-br from-[#062248]/95 via-[#0b356b]/90 to-[#11488c]/85 pointer-events-none"
        ></div>

        {{-- DEKORASI CAHAYA HALUS --}}
        <div aria-hidden="true" class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-amber-400/10 blur-3xl pointer-events-none"></div>
        <div aria-hidden="true" class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-sky-400/15 blur-3xl pointer-events-none"></div>

        <div class="max-w-5xl mx-auto relative z-10">

            <div class="text-left sm:text-center">
                <div class="inline-flex flex-wrap items-center sm:justify-center gap-2 text-xs font-semibold text-amber-300 mb-2">
                    <span class="w-5 h-0.5 bg-amber-400 inline-block"></span>
                    <span>Selamat Datang di</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/10 border border-white/15 text-[11px] text-sky-100">
                        Layanan Katalog & RFID Perpustakaan
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-tight">
                    Portal Layanan <span class="text-amber-400">Perpustakaan</span>
                </h1>

                <p class="text-sm sm:text-base text-sky-100/90 mt-2.5 max-w-2xl sm:mx-auto">
                    Telusuri koleksi buku perpustakaan, cek ketersediaan eksemplar, dan baca sinopsis secara praktis.
                </p>

                {{-- INFO SINGKAT JAM LAYANAN & TOMBOL CEK JAM BUKA --}}
                <div class="mt-4 inline-flex flex-wrap items-center sm:justify-center gap-2 text-[11px] text-sky-100/90">
                    <span class="px-3 py-1 rounded-full bg-white/10 border border-white/10">
                        🕒 Sen–Kam: 07.30–16.00 · Jum: 07.30–16.30 WIB
                    </span>
                    <button
                        type="button"
                        onclick="toggleJamBukaModal(true)"
                        class="px-3 py-1 rounded-full bg-amber-400/20 hover:bg-amber-400/30 border border-amber-300/40 text-amber-200 font-semibold transition cursor-pointer"
                    >
                        Lihat Jadwal Jam Buka
                    </button>
                </div>
            </div>

            {{-- FORM PENCARIAN --}}
            <form
                method="GET"
                action="{{ url()->current() }}"
                class="mt-6 bg-white rounded-2xl p-2 shadow-xl text-slate-800 flex flex-col sm:flex-row items-stretch sm:items-center gap-2"
            >
                <input type="hidden" name="sumber" id="inputSumberCari" value="{{ $sumberCari }}">

                <div class="flex-1 flex items-center px-3">
                    <span class="text-slate-400 mr-2.5 text-sm">🔍</span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $keyword ?? '' }}"
                        placeholder="Masukkan kata kunci untuk mencari koleksi..."
                        class="w-full py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent"
                    >
                </div>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#0b2e5e] hover:bg-[#134282] text-white text-sm font-bold transition shrink-0 cursor-pointer"
                >
                    🔍 Cari
                </button>
            </form>

            {{-- BARIS "CARI DI" --}}
            <div class="mt-3.5 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-sky-200/80 font-medium mr-1">Cari di</span>

                <a
                    href="{{ route('katalog', ['search' => $keyword ?? '', 'sumber' => 'semua']) }}"
                    class="px-3 py-1 rounded-lg font-semibold transition {{ $sumberCari === 'semua' ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-white/10 text-white hover:bg-white/20' }}"
                >
                    Semua koleksi
                </a>

                <a
                    href="{{ route('katalog', ['search' => $keyword ?? '', 'sumber' => 'perpustakaan']) }}"
                    class="px-3 py-1 rounded-lg font-semibold transition {{ $sumberCari === 'perpustakaan' ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-white/10 text-white hover:bg-white/20' }}"
                >
                    📚 Koleksi perpustakaan
                </a>

                <a
                    href="{{ route('katalog', ['search' => $keyword ?? '', 'sumber' => 'etd']) }}"
                    class="px-3 py-1 rounded-lg font-semibold transition {{ $sumberCari === 'etd' ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-white/10 text-white hover:bg-white/20' }}"
                >
                    🎓 Repositori ETD
                </a>

                <a
                    href="{{ route('katalog', ['search' => $keyword ?? '', 'sumber' => 'epustaka']) }}"
                    class="px-3 py-1 rounded-lg font-semibold transition {{ $sumberCari === 'epustaka' ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-white/10 text-white hover:bg-white/20' }}"
                >
                    📖 ePustaka
                </a>
            </div>

        </div>
    </section>


    {{-- KONTEN UTAMA --}}
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 -mt-14 pb-16 relative z-20 flex-1 space-y-12">

        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- 4 KARTU STATISTIK MENGAMBANG --}}
        @php
            $totalJudulStat = $totalBuku ?? (method_exists($bukus ?? new stdClass(), 'total') ? $bukus->total() : ($bukus ?? collect())->count());
            $totalEksemplarStat = $totalEksemplar ?? ($bukus ?? collect())->sum('eksemplars_count');
            $peminjamanStat = $totalPeminjaman ?? ($sedangDipinjam ?? 0);
            $pengunjungStat = $totalPengunjung ?? ($totalAnggota ?? 0);
        @endphp
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Total Judul Buku</span>
                    <span class="w-7 h-7 rounded-lg bg-sky-50 text-[#0b2e5e] flex items-center justify-center">📚</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] mt-3">
                    {{ number_format($totalJudulStat) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Total Eksemplar Buku</span>
                    <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center">📖</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] mt-3">
                    {{ number_format($totalEksemplarStat) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Peminjaman {{ date('Y') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">⇄</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] mt-3">
                    {{ number_format($peminjamanStat) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Anggota Terdaftar</span>
                    <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">👥</span>
                </div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] mt-3">
                    {{ number_format($pengunjungStat) }}
                </div>
            </div>
        </section>


        {{-- 3. KOLEKSI PILIHAN PEMUSTAKA (TERPOPULER & TERBARU) --}}
        <section id="koleksi-pilihan">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                <div>
                    <span class="inline-block px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold mb-2">
                        📚 Koleksi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] tracking-tight">
                        Koleksi <span class="text-[#154c93]">pilihan</span> pemustaka
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Klik sampul buku untuk membaca sinopsis dan melihat ketersediaan eksemplar di perpustakaan.
                    </p>
                </div>

                @if(($keyword ?? '') !== '' || $sumberCari !== 'semua')
                    <a
                        href="{{ route('katalog') }}"
                        class="text-xs font-semibold text-[#133b6b] hover:underline"
                    >
                        Reset Pencarian
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- KOTAK KOLEKSI TERPOPULER --}}
                <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-sm font-bold">🔥</span>
                            <div>
                                <h3 class="font-bold text-base sm:text-lg text-[#0b2e5e]">Koleksi Terpopuler</h3>
                                <p class="text-xs text-slate-500">Paling sering dipinjam & diminati pemustaka</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full">Top 4</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                        @php
                            $popSumber = ($koleksiTerpopuler ?? collect())->isNotEmpty()
                                ? ($koleksiTerpopuler ?? collect())
                                : ($bukus ?? collect());
                            $popList = $popSumber->take(4);
                        @endphp
                        @forelse($popList as $buku)
                            @php
                                $tersedia = $buku->eksemplar_tersedia_count ?? 0;
                                $totalEks = $buku->eksemplars_count ?? 0;
                                $coverSrc = $buku->cover_url ?? (!empty($buku->cover) ? asset('storage/' . ltrim($buku->cover, '/')) : null);
                            @endphp
                            <div
                                data-judul="{{ $buku->judul }}"
                                data-penulis="{{ $buku->penulis ?? '-' }}"
                                data-penerbit="{{ $buku->penerbit ?? '-' }}"
                                data-tahun="{{ $buku->tahun_terbit ?? '-' }}"
                                data-kategori="{{ $buku->kategori ?? 'Umum' }}"
                                data-kode="{{ $buku->kode_buku }}"
                                data-tersedia="{{ $tersedia }}"
                                data-total="{{ $totalEks }}"
                                data-cover="{{ $coverSrc ?? '' }}"
                                data-sinopsis="{{ $buku->sinopsis ?: 'Sinopsis belum tersedia.' }}"
                                onclick="openSinopsisModal(this)"
                                class="group cursor-pointer"
                            >
                                <div class="relative aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 shadow-xs border border-slate-200/70">
                                    @if($coverSrc)
                                        <img
                                            src="{{ $coverSrc }}"
                                            alt="{{ $buku->judul }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >
                                        <div class="w-full h-full flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#0b2e5e] to-[#154c93] text-white" style="display:none;">
                                            <span class="text-2xl mb-1">📘</span>
                                            <span class="text-[10px] font-medium text-sky-100">Tanpa Sampul</span>
                                        </div>
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#0b2e5e] to-[#154c93] text-white">
                                            <span class="text-2xl mb-1">📘</span>
                                            <span class="text-[10px] font-medium text-sky-100">Tanpa Sampul</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-amber-400 text-[#0b2e5e] text-[10px] font-extrabold shadow-xs">
                                        #{{ $loop->iteration }}
                                    </span>
                                </div>
                                <h4 class="mt-2 text-xs font-bold text-[#0b2e5e] leading-snug line-clamp-2 group-hover:text-[#154c93]">
                                    {{ $buku->judul }}
                                </h4>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                    {{ $buku->penulis ?? '-' }}
                                </p>
                            </div>
                        @empty
                            <p class="col-span-full text-xs text-slate-400 py-6 text-center">Belum ada data koleksi populer.</p>
                        @endforelse
                    </div>
                </div>

                {{-- KOTAK KOLEKSI TERBARU --}}
                <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-sm font-bold">★</span>
                            <div>
                                <h3 class="font-bold text-base sm:text-lg text-[#0b2e5e]">Koleksi Terbaru</h3>
                                <p class="text-xs text-slate-500">Judul yang baru masuk katalog perpustakaan</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Terbaru</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                        @php
                            $newSumber = ($koleksiTerbaru ?? collect())->isNotEmpty()
                                ? ($koleksiTerbaru ?? collect())
                                : ($bukus ?? collect());
                            $newList = $newSumber->take(4);
                        @endphp
                        @forelse($newList as $buku)
                            @php
                                $tersedia = $buku->eksemplar_tersedia_count ?? 0;
                                $totalEks = $buku->eksemplars_count ?? 0;
                                $coverSrc = $buku->cover_url ?? (!empty($buku->cover) ? asset('storage/' . ltrim($buku->cover, '/')) : null);
                            @endphp
                            <div
                                data-judul="{{ $buku->judul }}"
                                data-penulis="{{ $buku->penulis ?? '-' }}"
                                data-penerbit="{{ $buku->penerbit ?? '-' }}"
                                data-tahun="{{ $buku->tahun_terbit ?? '-' }}"
                                data-kategori="{{ $buku->kategori ?? 'Umum' }}"
                                data-kode="{{ $buku->kode_buku }}"
                                data-tersedia="{{ $tersedia }}"
                                data-total="{{ $totalEks }}"
                                data-cover="{{ $coverSrc ?? '' }}"
                                data-sinopsis="{{ $buku->sinopsis ?: 'Sinopsis belum tersedia.' }}"
                                onclick="openSinopsisModal(this)"
                                class="group cursor-pointer"
                            >
                                <div class="relative aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 shadow-xs border border-slate-200/70">
                                    @if($coverSrc)
                                        <img
                                            src="{{ $coverSrc }}"
                                            alt="{{ $buku->judul }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >
                                        <div class="w-full h-full flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#0b2e5e] to-[#154c93] text-white" style="display:none;">
                                            <span class="text-2xl mb-1">📗</span>
                                            <span class="text-[10px] font-medium text-sky-100">Tanpa Sampul</span>
                                        </div>
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#0b2e5e] to-[#154c93] text-white">
                                            <span class="text-2xl mb-1">📗</span>
                                            <span class="text-[10px] font-medium text-sky-100">Tanpa Sampul</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow-xs">
                                        Baru
                                    </span>
                                </div>
                                <h4 class="mt-2 text-xs font-bold text-[#0b2e5e] leading-snug line-clamp-2 group-hover:text-[#154c93]">
                                    {{ $buku->judul }}
                                </h4>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                    {{ $buku->penulis ?? '-' }}
                                </p>
                            </div>
                        @empty
                            <p class="col-span-full text-xs text-slate-400 py-6 text-center">Belum ada data koleksi terbaru.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </section>


        {{-- 4. PEMUSTAKA TERAKTIF (PERINGKAT) --}}
        @if(($pengunjungTeraktif ?? collect())->isNotEmpty() || ($peminjamTeraktif ?? collect())->isNotEmpty())
            <section id="pemustaka-teraktif">
                <div class="mb-5">
                    <span class="inline-block px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold mb-2">
                        🏆 Peringkat {{ date('Y') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2e5e] tracking-tight">
                        Pemustaka <span class="text-[#154c93]">teraktif</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Apresiasi bagi anggota yang aktif berkunjung dan meminjam koleksi perpustakaan.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- PENGUNJUNG TERAKTIF --}}
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                        <div class="flex items-center gap-2.5 mb-5">
                            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">👤</span>
                            <div>
                                <h3 class="font-bold text-base sm:text-lg text-[#0b2e5e]">Pengunjung Teraktif</h3>
                                <p class="text-xs text-slate-500">Paling sering berkunjung tahun ini</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                            @forelse(($pengunjungTeraktif ?? collect())->take(4) as $anggota)
                                @php
                                    $namaAnggota = $anggota->nama ?? 'Anggota';
                                    $inisial = strtoupper(substr($namaAnggota, 0, 1));
                                    $rank = $loop->iteration;
                                @endphp
                                <div class="flex flex-col items-center">
                                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#0b2e5e] text-white flex items-center justify-center text-xl sm:text-2xl font-bold shadow-md {{ $rank <= 3 ? 'ring-2 ring-amber-400 ring-offset-2' : '' }}">
                                        {{ $inisial }}
                                        <span class="absolute -top-1.5 -left-1.5 px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $rank <= 3 ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-slate-700 text-white' }}">
                                            #{{ $rank }}
                                        </span>
                                    </div>
                                    <div class="mt-2.5 text-xs font-bold text-[#0b2e5e] leading-snug line-clamp-2">
                                        {{ $namaAnggota }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $anggota->status_label ?? 'Anggota' }}
                                    </div>
                                </div>
                            @empty
                                <p class="col-span-full text-xs text-slate-400 py-4">Belum ada data peringkat pengunjung.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- PEMINJAM TERAKTIF --}}
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                        <div class="flex items-center gap-2.5 mb-5">
                            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">🎓</span>
                            <div>
                                <h3 class="font-bold text-base sm:text-lg text-[#0b2e5e]">Peminjam Teraktif</h3>
                                <p class="text-xs text-slate-500">Paling banyak meminjam buku tahun ini</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                            @forelse(($peminjamTeraktif ?? collect())->take(4) as $anggota)
                                @php
                                    $namaAnggota = $anggota->nama ?? 'Anggota';
                                    $inisial = strtoupper(substr($namaAnggota, 0, 1));
                                    $rank = $loop->iteration;
                                @endphp
                                <div class="flex flex-col items-center">
                                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#0b2e5e] text-white flex items-center justify-center text-xl sm:text-2xl font-bold shadow-md {{ $rank <= 3 ? 'ring-2 ring-amber-400 ring-offset-2' : '' }}">
                                        {{ $inisial }}
                                        <span class="absolute -top-1.5 -left-1.5 px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $rank <= 3 ? 'bg-amber-400 text-[#0b2e5e]' : 'bg-slate-700 text-white' }}">
                                            #{{ $rank }}
                                        </span>
                                    </div>
                                    <div class="mt-2.5 text-xs font-bold text-[#0b2e5e] leading-snug line-clamp-2">
                                        {{ $namaAnggota }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $anggota->status_label ?? 'Anggota' }}
                                    </div>
                                </div>
                            @empty
                                <p class="col-span-full text-xs text-slate-400 py-4">Belum ada data peringkat peminjam.</p>
                            @endforelse
                        </div>
                    </div>

                </div>
            </section>
        @endif

    </main>


    {{-- 5. FOOTER --}}
    <footer id="footer-info" class="bg-[#072449] text-slate-200 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-11 grid grid-cols-1 md:grid-cols-12 gap-8 text-xs">

            <div class="md:col-span-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-white text-[#072449] flex items-center justify-center font-extrabold text-sm shrink-0">
                        P
                    </div>
                    <div>
                        <div class="font-bold text-white text-sm leading-tight">Perpustakaan RFID</div>
                        <div class="text-sky-200/80 text-[11px]">Layanan Katalog & Sirkulasi Buku</div>
                    </div>
                </div>
                <p class="text-slate-300/90 leading-relaxed">
                    Sistem informasi perpustakaan memudahkan siswa dan warga sekolah dalam menemukan serta memanfaatkan koleksi buku. Melalui katalog ini, Anda dapat mencari buku, melihat ketersediaan koleksi, serta membaca sinopsis sebelum meminjam.
                </p>
            </div>

            <div class="md:col-span-2">
                <div class="font-bold text-amber-400 mb-2.5">Layanan</div>
                <ul class="space-y-1.5 text-slate-300">
                    <li>Cek Pinjaman</li>
                    <li>Sirkulasi</li>
                    <li>Baca Sinopsis Koleksi</li>
                    <li>Referensi</li>
                    <li>Layanan RFID Mandiri</li>
                </ul>
            </div>

            <div class="md:col-span-2">
                <div class="font-bold text-amber-400 mb-2.5">Koleksi</div>
                <ul class="space-y-1.5 text-slate-300">
                    <li>Katalog Perpustakaan</li>
                    <li>Koleksi Terbaru</li>
                    <li>Koleksi Terpopuler</li>
                    <li>Bacaan & Referensi</li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <div class="font-bold text-amber-400 mb-2.5">Jam Buka Perpustakaan</div>
                <div class="space-y-1.5 text-slate-300">
                    <div class="flex items-center justify-between gap-3 bg-white/5 px-3 py-1.5 rounded-lg">
                        <span>Senin - Kamis</span>
                        <span class="font-semibold text-white">07.30 - 16.00 WIB</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 bg-white/5 px-3 py-1.5 rounded-lg">
                        <span>Jum'at</span>
                        <span class="font-semibold text-white">07.30 - 16.30 WIB</span>
                    </div>
                </div>

                <div class="mt-4 space-y-1.5 text-slate-300/90 leading-relaxed">
                    <p>Perpustakaan Sekolah · Jl. Prof. H. Soedarto, S.H., Tembalang, Semarang</p>
                </div>
            </div>

        </div>

        <div class="border-t border-white/10 py-4 px-4 sm:px-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
                <span>© {{ date('Y') }} — Sistem Perpustakaan</span>
                <button
                    type="button"
                    onclick="toggleLoginModal(true)"
                    class="text-slate-400 hover:text-amber-300 transition cursor-pointer"
                >
                    Login Petugas / Admin
                </button>
            </div>
        </div>
    </footer>


    {{-- POPUP PERINGATAN JAM BUKA PERPUSTAKAAN (HANYA JADWAL, TANPA NPP & TANPA SINTA) --}}
    <div id="jamBukaModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-950/65 backdrop-blur-[2px] px-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">

            {{-- HEADER MODAL --}}
            <div class="bg-[#0b2e5e] px-6 py-4 text-white flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-400 text-[#0b2e5e] text-xs font-extrabold">
                        🕒 Pengumuman
                    </span>
                    <h3 class="text-base sm:text-lg font-extrabold tracking-tight">
                        Jam Buka Perpustakaan
                    </h3>
                </div>
                <button
                    type="button"
                    onclick="toggleJamBukaModal(false)"
                    class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white flex items-center justify-center text-base font-bold transition cursor-pointer"
                    aria-label="Tutup pengumuman"
                >
                    ✕
                </button>
            </div>

            {{-- ISI JADWAL PERPUSTAKAAN --}}
            <div class="p-5 sm:p-6 overflow-y-auto bg-[#eef2f8] space-y-4">

                <div class="rounded-2xl bg-white border border-slate-200/90 shadow-sm overflow-hidden">
                    <div class="bg-[#0b2e5e] px-5 py-3 flex items-center gap-3 text-white">
                        <div class="w-9 h-9 rounded-full bg-amber-400 text-[#0b2e5e] flex items-center justify-center font-extrabold text-sm shrink-0">
                            P
                        </div>
                        <div class="leading-tight">
                            <div class="text-xs sm:text-sm font-bold text-white">Perpustakaan</div>
                            <div class="text-[11px] text-sky-200">Jadwal Operasional & Kunjungan</div>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="text-center">
                            <h4 class="text-xl sm:text-2xl font-black text-[#0b2e5e] leading-tight">
                                Jam Buka Perpustakaan
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Harap perhatikan waktu layanan sebelum berkunjung atau meminjam buku.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            {{-- BLOK JAM LAYANAN --}}
                            <div class="rounded-xl bg-[#0b356b] text-white p-4 shadow-xs">
                                <div class="text-xs font-extrabold text-amber-300 mb-2.5">
                                    Jam Layanan
                                </div>
                                <div class="space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Senin - Kamis</span>
                                        <span class="font-bold text-white">: 07.30 - 16.00 WIB</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Jum'at</span>
                                        <span class="font-bold text-white">: 07.30 - 16.30 WIB</span>
                                    </div>
                                    <div class="flex items-start justify-between gap-2 pt-1 text-sky-100/90">
                                        <span>Sabtu, Minggu & Hari Besar</span>
                                        <span class="font-bold text-amber-300 text-right">: Tutup</span>
                                    </div>
                                </div>
                            </div>

                            {{-- BLOK RUANG INSPIRASI / BACA --}}
                            <div class="rounded-xl bg-[#072449] text-white p-4 shadow-xs">
                                <div class="text-xs font-extrabold text-amber-300 mb-2.5">
                                    Ruang Inspirasi / Baca
                                </div>
                                <div class="space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Senin - Jum'at</span>
                                        <span class="font-bold text-white">: 07.00 - 18.00 WIB</span>
                                    </div>
                                    <div class="flex items-start justify-between gap-2 pt-1 text-sky-100/90">
                                        <span>Sabtu, Minggu & Hari Besar</span>
                                        <span class="font-bold text-amber-300 text-right">: Tutup</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL: HANYA TOMBOL TUTUP --}}
            <div class="px-6 py-3.5 bg-white border-t border-slate-200 flex items-center justify-end shrink-0">
                <button
                    type="button"
                    onclick="toggleJamBukaModal(false)"
                    class="px-6 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#0b2e5e] text-xs sm:text-sm font-extrabold transition shadow-xs cursor-pointer"
                >
                    Tutup
                </button>
            </div>

        </div>
    </div>


    {{-- MODAL SINOPSIS BUKU --}}
    <div id="sinopsisModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-950/60 backdrop-blur-[2px] px-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0b2e5e] text-white px-6 py-4 flex items-start justify-between gap-4">
                <div>
                    <span id="modalKategori" class="inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-md bg-amber-400 text-[#0b2e5e]"></span>
                    <h3 id="modalJudul" class="text-base sm:text-lg font-bold mt-1.5 leading-snug"></h3>
                    <p id="modalMeta" class="text-xs text-sky-200/80 mt-0.5"></p>
                </div>
                <button
                    type="button"
                    onclick="closeSinopsisModal()"
                    class="text-slate-300 hover:text-white text-lg font-bold leading-none cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-[150px_1fr] gap-5 items-start">
                <div class="aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 border border-slate-200">
                    <img
                        id="modalCoverImg"
                        src=""
                        alt="Cover buku"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; document.getElementById('modalCoverPlaceholder').classList.remove('hidden'); document.getElementById('modalCoverPlaceholder').classList.add('flex');"
                    >
                    <div id="modalCoverPlaceholder" class="hidden w-full h-full flex-col items-center justify-center p-3 text-center bg-slate-100 text-slate-500">
                        <span class="text-2xl mb-1">📚</span>
                        <span class="text-[11px]">Tanpa Sampul</span>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        Sinopsis Buku
                    </h4>
                    <p id="modalSinopsis" class="text-sm text-slate-700 leading-relaxed max-h-56 overflow-y-auto whitespace-pre-line"></p>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span id="modalStok" class="text-xs font-semibold text-slate-600"></span>
                        <button
                            type="button"
                            onclick="closeSinopsisModal()"
                            class="px-4 py-2 rounded-xl bg-[#0b2e5e] hover:bg-[#134282] text-white text-xs font-semibold transition cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- MODAL LOGIN ADMIN --}}
    @php
        $bukaLoginModal = session('error') || $errors->any();
    @endphp
    <div id="loginModal" class="fixed inset-0 z-50 {{ $bukaLoginModal ? 'flex' : 'hidden' }} items-center justify-center bg-slate-950/65 backdrop-blur-[2px] px-4">

        <div class="w-full max-w-md">

            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

                <div class="bg-[#0b2e5e] px-8 py-7 text-center relative">

                    <button
                        type="button"
                        onclick="toggleLoginModal(false)"
                        class="absolute right-4 top-4 text-slate-300 hover:text-white text-lg font-bold leading-none cursor-pointer"
                    >
                        ✕
                    </button>

                    <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-400
                                flex items-center justify-center
                                text-[#0b2e5e] text-2xl font-extrabold shadow-lg">
                        P
                    </div>

                    <h2 class="text-xl font-bold text-white mt-3.5">
                        Login Admin
                    </h2>

                    <p class="text-xs text-sky-200/80 mt-1">
                        Sistem Perpustakaan RFID
                    </p>

                </div>

                <div class="p-7">

                    <div class="mb-5">
                        <p class="text-sm text-slate-500">
                            Silakan masuk untuk mengelola sistem perpustakaan.
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="mb-5 rounded-xl
                                    bg-red-50
                                    border border-red-200
                                    px-4 py-3
                                    text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 rounded-xl
                                    bg-red-50
                                    border border-red-200
                                    px-4 py-3
                                    text-sm text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form
                        action="{{ route('login.process') }}"
                        method="POST"
                    >
                        @csrf

                        <div class="mb-4">
                            <label
                                for="username"
                                class="block text-sm font-semibold
                                       text-slate-700 mb-1.5"
                            >
                                Username
                            </label>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                class="w-full px-4 py-2.5 rounded-xl
                                       border border-slate-300
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-[#134282]
                                       focus:border-[#134282]
                                       text-sm"
                            >
                        </div>

                        <div class="mb-6">
                            <label
                                for="password"
                                class="block text-sm font-semibold
                                       text-slate-700 mb-1.5"
                            >
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                class="w-full px-4 py-2.5 rounded-xl
                                       border border-slate-300
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-[#134282]
                                       focus:border-[#134282]
                                       text-sm"
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3 rounded-xl
                                   bg-[#0b2e5e]
                                   hover:bg-[#134282]
                                   text-white
                                   text-sm font-semibold
                                   transition
                                   shadow-sm cursor-pointer"
                        >
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <script>
        function toggleLoginModal(show) {
            const modal = document.getElementById('loginModal');
            if (!modal) return;
            if (show) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => document.getElementById('username')?.focus(), 50);
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function toggleJamBukaModal(show) {
            const modal = document.getElementById('jamBukaModal');
            if (!modal) return;
            if (show) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function openSinopsisModal(btn) {
            document.getElementById('modalKategori').textContent = btn.dataset.kategori;
            document.getElementById('modalJudul').textContent = btn.dataset.judul;
            document.getElementById('modalMeta').textContent =
                `${btn.dataset.penulis} · ${btn.dataset.penerbit} (${btn.dataset.tahun}) · Kode: ${btn.dataset.kode}`;
            document.getElementById('modalSinopsis').textContent = btn.dataset.sinopsis;
            document.getElementById('modalStok').textContent =
                `Eksemplar tersedia: ${btn.dataset.tersedia} dari ${btn.dataset.total}`;

            const coverImg = document.getElementById('modalCoverImg');
            const coverPlaceholder = document.getElementById('modalCoverPlaceholder');
            const coverUrl = btn.dataset.cover || '';

            if (coverUrl) {
                coverImg.style.display = '';
                coverImg.src = coverUrl;
                coverPlaceholder.classList.add('hidden');
                coverPlaceholder.classList.remove('flex');
            } else {
                coverImg.removeAttribute('src');
                coverImg.style.display = 'none';
                coverPlaceholder.classList.remove('hidden');
                coverPlaceholder.classList.add('flex');
            }

            const modal = document.getElementById('sinopsisModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSinopsisModal() {
            const modal = document.getElementById('sinopsisModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {
            sessionStorage.removeItem('polines_jam_buka_dismissed');
            const loginTerbuka = {{ $bukaLoginModal ? 'true' : 'false' }};
            if (!loginTerbuka) {
                setTimeout(() => toggleJamBukaModal(true), 300);
            }
        });
    </script>

</body>

</html>