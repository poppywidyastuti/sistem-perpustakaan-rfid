<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Laporan Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">
    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">

        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold">Tambah Laporan Buku</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Catat kehilangan atau kerusakan fisik buku.
                </p>
            </div>

            <a href="{{ route('laporan-buku.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-50">
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="font-semibold">Formulir Laporan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Isi informasi laporan dengan benar.
                </p>
            </div>

            <form action="{{ route('laporan-buku.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6 p-6">

                @csrf

                <div>
                    <label for="id_eksemplar"
                           class="mb-2 block text-sm font-medium">
                        Eksemplar Buku
                    </label>

                    <select name="id_eksemplar"
                            id="id_eksemplar"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Eksemplar --</option>

                        @foreach($eksemplarBukus as $eksemplar)
                            <option value="{{ $eksemplar->id_eksemplar }}"
                                @selected(old('id_eksemplar') == $eksemplar->id_eksemplar)>
                                {{ $eksemplar->no_eksemplar ?? $eksemplar->id_eksemplar }}
                                — {{ $eksemplar->buku->judul ?? 'Judul tidak tersedia' }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_eksemplar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pilihan Transaksi Peminjaman -->
                <div>
                    <label for="id_peminjaman" class="mb-2 block text-sm font-medium">
                        Transaksi Peminjaman
                    </label>

                    <select name="id_peminjaman"
                            id="id_peminjaman"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">-- Tidak terkait transaksi peminjaman --</option>

                        @foreach($peminjamans as $p)
                            <option value="{{ $p->id_peminjaman }}"
                                data-eksemplar="{{ $p->id_eksemplar }}"
                                {{ old('id_peminjaman') == $p->id_peminjaman ? 'selected' : '' }}>

                                {{ $p->user->nama
                                    ?? $p->user->name
                                    ?? $p->anggota->nama
                                    ?? 'Nama anggota tidak tersedia' }}

                                — {{ $p->tanggal_pinjam
                                    ? \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y')
                                    : '-' }}

                                — {{ strtoupper($p->status_peminjaman ?? 'Tidak diketahui') }}

                            </option>
                        @endforeach

                    </select>

                    @error('id_peminjaman')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-slate-500">
                        Pilih transaksi yang berkaitan dengan kehilangan atau kerusakan.
                        Kosongkan jika laporan berasal dari pemeriksaan stok.
                    </p>
                </div>

                <div>
                    <label for="jenis_laporan"
                           class="mb-2 block text-sm font-medium">
                        Jenis Laporan
                    </label>

                    <select name="jenis_laporan"
                            id="jenis_laporan"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Jenis Laporan --</option>
                        <option value="HILANG"
                            @selected(old('jenis_laporan') === 'HILANG')>
                            Buku Hilang
                        </option>
                        <option value="RUSAK"
                            @selected(old('jenis_laporan') === 'RUSAK')>
                            Buku Rusak
                        </option>
                    </select>

                    @error('jenis_laporan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Kondisi Fisik Buku -->
                <div>
                    <label for="kondisi_buku"
                           class="mb-2 block text-sm font-medium">
                        Kondisi Fisik Buku
                    </label>

                    <select name="kondisi_buku"
                            id="kondisi_buku"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik" @selected(old('kondisi_buku') === 'baik')>Baik</option>
                        <option value="rusak_ringan" @selected(old('kondisi_buku') === 'rusak_ringan')>Rusak Ringan</option>
                        <option value="rusak_berat" @selected(old('kondisi_buku') === 'rusak_berat')>Rusak Berat</option>
                        <option value="hilang" @selected(old('kondisi_buku') === 'hilang')>Hilang</option>
                    </select>

                    @error('kondisi_buku')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Tanggal Laporan -->
                <div>
                    <label for="tanggal_laporan"
                           class="mb-2 block text-sm font-medium">
                        Tanggal Laporan
                    </label>

                    <input type="date"
                           name="tanggal_laporan"
                           id="tanggal_laporan"
                           value="{{ old('tanggal_laporan', date('Y-m-d')) }}"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none">

                    @error('tanggal_laporan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kronologi"
                           class="mb-2 block text-sm font-medium">
                        Kronologi Kejadian
                    </label>

                    <textarea name="kronologi"
                              id="kronologi"
                              rows="5"
                              maxlength="5000"
                              required
                              placeholder="Jelaskan kronologi buku hilang atau rusak..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none">{{ old('kronologi') }}</textarea>

                    @error('kronologi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="foto_dokumentasi"
                           class="mb-2 block text-sm font-medium">
                        Foto Dokumentasi (Opsional)
                    </label>

                    <input type="file"
                           name="foto_dokumentasi"
                           id="foto_dokumentasi"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5">

                    <p class="mt-1 text-xs text-slate-500">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    @error('foto_dokumentasi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Simpan Laporan
                    </button>

                    <a href="{{ route('laporan-buku.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-50">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const eksemplarSelect = document.getElementById('id_eksemplar');
    const peminjamanSelect = document.getElementById('id_peminjaman');

    function filterPeminjaman() {
        const selectedEksemplar = eksemplarSelect.value;

        Array.from(peminjamanSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const cocok = option.dataset.eksemplar === selectedEksemplar;
            option.hidden = !cocok;
        });

        const selectedOption =
            peminjamanSelect.options[peminjamanSelect.selectedIndex];

        if (selectedOption && selectedOption.hidden) {
            peminjamanSelect.value = '';
        }
    }

    eksemplarSelect.addEventListener('change', filterPeminjaman);

    filterPeminjaman();
});
</script>
</body>
</html>