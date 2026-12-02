<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota - Sistem Perpustakaan RFID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    @php
        $nama = data_get($anggota, 'nama', '-');
        $inisial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))->implode('');
        $peminjaman = $riwayatPeminjaman ?? collect();
        $pengembalian = $riwayatPengembalian ?? collect();
        $dendaBelumLunasKoleksi = $riwayatDendaBelumLunas ?? collect();

        $totalPeminjamanCount = $totalPeminjaman ?? $peminjaman->count();
        $totalPengembalianCount = $totalPengembalian ?? $pengembalian->count();
        $jumlahDendaBelumLunasCount = $jumlahDendaBelumLunas ?? $dendaBelumLunasKoleksi->count();
        $nominalDendaBelumLunasTotal = $nominalDendaBelumLunas ?? $dendaBelumLunasKoleksi->sum(fn ($item) => (float) data_get($item, 'denda', 0));

        $statusAnggota = data_get($anggota, 'status', 'Belum diatur');
        $uid = data_get($anggota, 'uid_kartu');
    @endphp

    <div class="min-h-screen">
        <header class="border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div>
                    <a href="{{ route('anggota.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
                        <span aria-hidden="true">←</span> Kembali ke Data Anggota
                    </a>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                        <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Profil Anggota</h1>
                    </div>
                </div>
                <a href="{{ route('anggota.edit', ['anggota' => $anggota->id_user]) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    <span>✎</span> Edit Profil
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-6 px-4 py-7 sm:px-6 lg:px-8">
            <!-- Hero profil -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-700 p-6 text-white shadow-xl shadow-indigo-950/10 sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-3xl border border-white/20 bg-white/10 text-3xl font-black tracking-wide shadow-inner backdrop-blur">
                        {{ $inisial ?: 'A' }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-200">Perpustakaan · Member Profile</p>
                        <h2 class="mt-2 break-words text-2xl font-black tracking-tight sm:text-3xl">{{ $nama }}</h2>
                        <p class="mt-2 text-sm text-indigo-100">NIM <span class="font-bold text-white">{{ data_get($anggota, 'nim', '-') }}</span></p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-50">{{ data_get($anggota, 'prodi', 'Program studi belum diisi') }}</span>
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-50">Kelas {{ data_get($anggota, 'kelas', '-') }}</span>
                        </div>
                    </div>
                    <div class="sm:self-start">
                        @if (strtoupper((string) $statusAnggota) === 'AKTIF')
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-4 py-2 text-xs font-extrabold tracking-wide text-emerald-200 ring-1 ring-inset ring-emerald-300/30"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> AKTIF</span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-extrabold tracking-wide text-white ring-1 ring-inset ring-white/20">{{ strtoupper($statusAnggota) }}</span>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Ringkasan cepat -->
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Anggota</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-lg">✓</span>
                    </div>
                    <p class="mt-3 text-xl font-extrabold text-slate-900">{{ $statusAnggota }}</p>
                    <p class="mt-1 text-xs text-slate-400">Status keanggotaan saat ini</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Kartu RFID</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-lg">▦</span>
                    </div>
                    <p class="mt-3 text-xl font-extrabold {{ $uid ? 'text-emerald-600' : 'text-amber-600' }}">{{ $uid ? 'Terdaftar' : 'Belum Terdaftar' }}</p>
                    <p class="mt-1 text-xs text-slate-400">Koneksi kartu anggota</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Transaksi Peminjaman</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-lg">▤</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $totalPeminjamanCount }}</p>
                    <p class="mt-1 text-xs text-slate-400">Kembali: {{ $totalPengembalianCount }} transaksi</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Denda Belum Lunas</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-lg">!</span>
                    </div>
                    <p class="mt-3 text-2xl font-extrabold {{ $jumlahDendaBelumLunasCount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $jumlahDendaBelumLunasCount }}</p>
                    <p class="mt-1 text-xs text-slate-400">Total: Rp{{ number_format((float) $nominalDendaBelumLunasTotal, 0, ',', '.') }}</p>
                </div>
            </section>

            <!-- Informasi anggota -->
            <section>
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Informasi Anggota</p>
                        <h3 class="mt-1 text-lg font-extrabold text-slate-900">Data pribadi & keanggotaan</h3>
                    </div>
                </div>
                <div class="grid gap-5 lg:grid-cols-2">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-lg">♙</span>
                            <div><h4 class="font-extrabold text-slate-900">Identitas Anggota</h4><p class="text-xs text-slate-400">Informasi data diri</p></div>
                        </div>
                        <dl class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
                            @foreach (['Nama Lengkap' => 'nama', 'NIM' => 'nim', 'Jenis Kelamin' => 'jenis_kelamin', 'Tempat Lahir' => 'tempat_lahir', 'Tanggal Lahir' => 'tanggal_lahir', 'Status Anggota' => 'status'] as $label => $field)
                                <div class="min-w-0"><dt class="text-xs font-medium text-slate-400">{{ $label }}</dt><dd class="mt-1 break-words text-sm font-bold text-slate-800">{{ data_get($anggota, $field) ?: '-' }}</dd></div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-lg">▣</span>
                            <div><h4 class="font-extrabold text-slate-900">Informasi Akademik</h4><p class="text-xs text-slate-400">Data pendidikan anggota</p></div>
                        </div>
                        <dl class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
                            @foreach (['Program Studi' => 'prodi', 'Angkatan' => 'angkatan', 'Kelas' => 'kelas'] as $label => $field)
                                <div class="min-w-0"><dt class="text-xs font-medium text-slate-400">{{ $label }}</dt><dd class="mt-1 break-words text-sm font-bold text-slate-800">{{ data_get($anggota, $field) ?: '-' }}</dd></div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-lg">✉</span>
                            <div><h4 class="font-extrabold text-slate-900">Informasi Kontak</h4><p class="text-xs text-slate-400">Detail komunikasi anggota</p></div>
                        </div>
                        <dl class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
                            @foreach (['Email' => 'email', 'Nomor HP' => 'no_hp', 'Alamat' => 'alamat'] as $label => $field)
                                <div class="min-w-0 {{ $field === 'alamat' ? 'sm:col-span-2' : '' }}"><dt class="text-xs font-medium text-slate-400">{{ $label }}</dt><dd class="mt-1 break-words text-sm font-bold text-slate-800">{{ data_get($anggota, $field) ?: '-' }}</dd></div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg">▦</span>
                            <div><h4 class="font-extrabold text-slate-900">Informasi Kartu RFID</h4><p class="text-xs text-slate-400">Identitas kartu akses perpustakaan</p></div>
                        </div>
                        <div class="space-y-5 p-5">
                            <div><p class="text-xs font-medium text-slate-400">UID RFID</p><p class="mt-1 break-all rounded-xl bg-slate-50 px-3 py-2 font-mono text-sm font-bold text-indigo-700">{{ $uid ?: 'Belum terdaftar' }}</p></div>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div><p class="text-xs font-medium text-slate-400">Status Kartu</p>
                                    @if ($uid)
                                        <span class="mt-2 inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">● Terhubung</span>
                                    @else
                                        <span class="mt-2 inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">● Belum Terhubung</span>
                                    @endif
                                </div>
                                <div><p class="text-xs font-medium text-slate-400">Tanggal Registrasi</p><p class="mt-2 text-sm font-bold text-slate-800">{{ data_get($anggota, 'created_at') ? \Carbon\Carbon::parse(data_get($anggota, 'created_at'))->format('d/m/Y H:i') : '-' }}</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Aktivitas perpustakaan -->
            <section>
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Aktivitas Perpustakaan</p>
                    <h3 class="mt-1 text-lg font-extrabold text-slate-900">Riwayat transaksi anggota</h3>
                </div>
                <div class="grid gap-5 xl:grid-cols-3">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div><h4 class="font-extrabold text-slate-900">Riwayat Peminjaman</h4><p class="mt-0.5 text-xs text-slate-400">Daftar buku yang pernah dipinjam</p></div>
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $peminjaman->count() }} data</span>
                        </div>
                        @if ($peminjaman->isNotEmpty())
                            <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400"><tr><th class="px-5 py-3">Buku / ID</th><th class="px-5 py-3">Tanggal Pinjam</th><th class="px-5 py-3">Jatuh Tempo</th><th class="px-5 py-3">Status</th></tr></thead>
                                <tbody class="divide-y divide-slate-100">
                                @foreach ($peminjaman as $item)
                                    @php
                                        $judulBuku = data_get($item, 'eksemplar.buku.judul') ?: ('Transaksi #' . data_get($item, 'id_peminjaman', '-'));
                                        $tglPinjam = data_get($item, 'tanggal_pinjam');
                                        $tglJatuhTempo = data_get($item, 'tanggal_jatuh_tempo');
                                    @endphp
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-5 py-4 font-bold text-slate-800">{{ $judulBuku }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $tglPinjam ? \Carbon\Carbon::parse($tglPinjam)->format('d M Y') : '-' }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $tglJatuhTempo ? \Carbon\Carbon::parse($tglJatuhTempo)->format('d M Y') : '-' }}</td>
                                        <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ data_get($item, 'status_peminjaman', '-') }}</span></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table></div>
                        @else
                            <div class="px-5 py-10 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-xl">▤</span>
                                <p class="mt-3 text-sm font-bold text-slate-700">Belum ada riwayat peminjaman</p>
                                <p class="mt-1 text-xs text-slate-400">Belum ada transaksi peminjaman tercatat untuk anggota ini.</p>
                            </div>
                        @endif
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div><h4 class="font-extrabold text-slate-900">Denda Belum Lunas</h4><p class="mt-0.5 text-xs text-slate-400">Tagihan anggota</p></div>
                            <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">{{ $dendaBelumLunasKoleksi->count() }} data</span>
                        </div>
                        <div class="space-y-3 p-5">
                            @if ($dendaBelumLunasKoleksi->isNotEmpty())
                                @foreach ($dendaBelumLunasKoleksi as $item)
                                    @php
                                        $judulBukuDenda = data_get($item, 'eksemplar.buku.judul') ?: ('Transaksi #' . data_get($item, 'id_peminjaman', '-'));
                                        $hariTelat = (int) data_get($item, 'hari_terlambat', 0);
                                        $nominalItem = (float) data_get($item, 'denda', 0);
                                        $statusDendaItem = data_get($item, 'status_denda', 'BELUM_LUNAS');
                                    @endphp
                                    <div class="rounded-xl border border-rose-100 bg-rose-50/70 p-4">
                                        <p class="text-xs font-semibold text-rose-700">{{ $judulBukuDenda }}{{ $hariTelat > 0 ? ' · Terlambat ' . $hariTelat . ' hari' : '' }}</p>
                                        <p class="mt-2 text-xl font-black text-rose-800">Rp{{ number_format($nominalItem, 0, ',', '.') }}</p>
                                        <p class="mt-2 text-xs text-rose-600">Status: {{ $statusDendaItem === 'BELUM_LUNAS' ? 'Belum lunas' : $statusDendaItem }}</p>
                                    </div>
                                @endforeach
                            @else
                                <div class="rounded-xl bg-emerald-50 px-4 py-6 text-center">
                                    <span class="text-2xl text-emerald-600">✓</span>
                                    <p class="mt-2 text-sm font-bold text-emerald-800">Tidak ada denda</p>
                                    <p class="mt-1 text-xs text-emerald-700">Anggota tidak memiliki denda yang belum lunas.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div><h4 class="font-extrabold text-slate-900">Riwayat Pengembalian</h4><p class="mt-0.5 text-xs text-slate-400">Daftar transaksi pengembalian buku</p></div>
                    <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ $pengembalian->count() }} data</span>
                </div>
                @if ($pengembalian->isNotEmpty())
                    <div class="overflow-x-auto"><table class="w-full min-w-[500px] text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400"><tr><th class="px-5 py-3">Buku / ID</th><th class="px-5 py-3">Tanggal Kembali</th><th class="px-5 py-3">Status</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @foreach ($pengembalian as $item)
                            @php
                                $judulBukuKembali = data_get($item, 'eksemplar.buku.judul') ?: ('Transaksi #' . data_get($item, 'id_peminjaman', '-'));
                                $tglKembali = data_get($item, 'tanggal_kembali');
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $judulBukuKembali }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $tglKembali ? \Carbon\Carbon::parse($tglKembali)->format('d M Y') : '-' }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ data_get($item, 'status_peminjaman', '-') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @else
                    <div class="px-5 py-10 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-xl">↩</span>
                        <p class="mt-3 text-sm font-bold text-slate-700">Belum ada riwayat pengembalian</p>
                        <p class="mt-1 text-xs text-slate-400">Belum ada transaksi pengembalian tercatat untuk anggota ini.</p>
                    </div>
                @endif
            </section>

            <footer class="pb-3 text-center text-xs text-slate-400">
                Sistem Informasi Perpustakaan RFID · Detail Anggota
            </footer>
        </main>
    </div>
</body>
</html>