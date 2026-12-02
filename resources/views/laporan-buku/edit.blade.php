<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Laporan Buku - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen p-6">

    <div class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">

            <h1 class="text-3xl font-bold">
                Edit Laporan Buku
            </h1>

            <p class="text-gray-500 mt-1">
                Perbarui kondisi buku dan tindak lanjut laporan.
            </p>

        </div>


        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="mb-5 bg-green-100 border border-green-200 text-green-700 rounded-lg p-4">
                {{ session('success') }}
            </div>
        @endif


        {{-- ERROR --}}
        @if ($errors->any())

            <div class="mb-5 bg-red-100 border border-red-200 text-red-700 rounded-lg p-4">

                <ul class="list-disc list-inside">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- FORM --}}
        <div class="bg-white rounded-xl shadow p-6">

            <form
                action="{{ route('laporan-buku.update', ['laporanBuku' => $laporanBuku->getKey()]) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')


                {{-- EKSEMPLAR --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Eksemplar Buku
                    </label>

                    <select
                        name="id_eksemplar"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >
                        <option value="">-- Pilih Eksemplar --</option>

                        @foreach ($eksemplarBukus as $eksemplar)
                            <option
                                value="{{ $eksemplar->id_eksemplar }}"
                                {{ (string) old('id_eksemplar', $laporanBuku->id_eksemplar) === (string) $eksemplar->id_eksemplar ? 'selected' : '' }}
                            >
                                {{ $eksemplar->no_eksemplar ?? $eksemplar->id_eksemplar }}
                                —
                                {{ $eksemplar->buku->judul_buku ?? $eksemplar->buku->judul ?? 'Judul tidak tersedia' }}
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- JENIS LAPORAN --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Jenis Laporan
                    </label>

                    <select
                        name="jenis_laporan"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >
                        <option value="HILANG"
                            {{ strtoupper(old('jenis_laporan', $laporanBuku->jenis_laporan)) === 'HILANG' ? 'selected' : '' }}>
                            Buku Hilang
                        </option>

                        <option value="RUSAK"
                            {{ strtoupper(old('jenis_laporan', $laporanBuku->jenis_laporan)) === 'RUSAK' ? 'selected' : '' }}>
                            Buku Rusak
                        </option>
                    </select>

                </div>


                {{-- KONDISI BUKU --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Kondisi Fisik Buku
                    </label>

                    <select
                        name="kondisi_buku"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >
                        @foreach ([
                            'baik' => 'Baik',
                            'rusak_ringan' => 'Rusak Ringan',
                            'rusak_berat' => 'Rusak Berat',
                            'hilang' => 'Hilang'
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                {{ old('kondisi_buku', $laporanBuku->kondisi_buku) === $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- TANGGAL LAPORAN --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Tanggal Laporan
                    </label>

                    <input
                        type="date"
                        name="tanggal_laporan"
                        value="{{ old('tanggal_laporan', $laporanBuku->tanggal_laporan ? \Illuminate\Support\Carbon::parse($laporanBuku->tanggal_laporan)->format('Y-m-d') : '') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                </div>


                {{-- STATUS PENANGANAN --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Status Penanganan
                    </label>

                    <select
                        name="status_penanganan"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >
                        @foreach ([
                            'dilaporkan' => 'Dilaporkan',
                            'diverifikasi' => 'Diverifikasi',
                            'selesai' => 'Selesai'
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                {{ old('status_penanganan', $laporanBuku->status_penanganan) === $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- CATATAN PENANGANAN --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Catatan Penanganan
                    </label>

                    <textarea
                        name="catatan_penanganan"
                        rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        maxlength="5000"
                        placeholder="Contoh: buku sedang diperbaiki atau menunggu penggantian"
                    >{{ old('catatan_penanganan', $laporanBuku->catatan_penanganan) }}</textarea>

                </div>


                {{-- KRONOLOGI --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Kronologi Kejadian
                    </label>

                    <textarea
                        name="kronologi"
                        rows="4"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        maxlength="5000"
                        required
                    >{{ old('kronologi', $laporanBuku->kronologi) }}</textarea>

                </div>


                {{-- FOTO DOKUMENTASI --}}
                <div class="mb-6">

                    <label class="block font-semibold mb-2">
                        Foto Dokumentasi Saat Ini
                    </label>

                    @if ($laporanBuku->foto_dokumentasi)
                        <div class="mb-4">
                            <img
                                src="{{ asset('storage/' . $laporanBuku->foto_dokumentasi) }}"
                                alt="Foto dokumentasi"
                                class="max-w-xs max-h-52 object-contain border border-gray-200 rounded-lg p-2 bg-gray-50"
                            >
                        </div>
                    @else
                        <p class="text-sm text-gray-500 mb-3">
                            Belum ada foto dokumentasi.
                        </p>
                    @endif

                    <label class="block font-semibold mb-2">
                        Ganti Foto (Opsional)
                    </label>

                    <input
                        type="file"
                        name="foto_dokumentasi"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    <p class="text-sm text-gray-500 mt-1">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.
                    </p>

                </div>


                {{-- TOMBOL --}}
                <div class="flex items-center gap-3 border-t border-gray-200 pt-5">

                    <a
                        href="{{ route('laporan-buku.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 border-2 border-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 border-2 border-blue-800 text-white px-8 py-3 rounded-lg font-bold shadow-md"
                    >
                        ✓ Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>

</html>