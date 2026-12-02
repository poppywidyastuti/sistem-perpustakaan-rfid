<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Peminjaman - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen p-6">

    <div class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">

            <h1 class="text-3xl font-bold">
                Edit Peminjaman
            </h1>

            <p class="text-gray-500 mt-1">
                Ubah data transaksi peminjaman buku.
            </p>

        </div>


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
                action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- ANGGOTA --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Anggota
                    </label>

                    <select
                        name="id_user"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option value="">
                            -- Pilih Anggota --
                        </option>

                        @foreach ($anggotas as $anggota)

                            <option
                                value="{{ $anggota->id_user }}"
                                {{ old('id_user', $peminjaman->id_user) == $anggota->id_user ? 'selected' : '' }}
                            >

                                {{ $anggota->nama }}
                                -
                                {{ $anggota->nim }}
                                ({{ $anggota->kelas }})

                            </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        Hanya anggota dengan status AKTIF yang dapat dipilih.
                    </p>

                </div>


                {{-- EKSEMPLAR --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Buku / Eksemplar
                    </label>

                    <select
                        name="id_eksemplar"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option value="">
                            -- Pilih Buku --
                        </option>

                        @foreach ($eksemplars as $eksemplar)

                            <option
                                value="{{ $eksemplar->id_eksemplar }}"
                                {{ old('id_eksemplar', $peminjaman->id_eksemplar) == $eksemplar->id_eksemplar ? 'selected' : '' }}
                            >

                                {{ $eksemplar->buku->judul ?? '-' }}

                                |
                                {{ $eksemplar->buku->kode_buku ?? '-' }}

                                |
                                Eksemplar {{ $eksemplar->no_eksemplar }}

                                @if ($eksemplar->uid_rfid)
                                    | RFID: {{ $eksemplar->uid_rfid }}
                                @else
                                    | Tanpa RFID
                                @endif

                            </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        Eksemplar yang sedang dipinjam tetap ditampilkan jika merupakan eksemplar transaksi ini.
                    </p>

                </div>


                {{-- TANGGAL PINJAM --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Tanggal Pinjam
                    </label>

                    <input
                        type="date"
                        name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam', optional($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                </div>


                {{-- JATUH TEMPO --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Tanggal Jatuh Tempo
                    </label>

                    <input
                        type="date"
                        name="tanggal_jatuh_tempo"
                        value="{{ old('tanggal_jatuh_tempo', optional($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                    <p class="text-sm text-gray-500 mt-1">
                        Lama peminjaman normal adalah 3 hari.
                    </p>

                </div>


                {{-- STATUS --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Status Peminjaman
                    </label>

                    <select
                        name="status_peminjaman"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option
                            value="DIPINJAM"
                            {{ old('status_peminjaman', $peminjaman->status_peminjaman) == 'DIPINJAM' ? 'selected' : '' }}
                        >
                            DIPINJAM
                        </option>

                        <option
                            value="TERLAMBAT"
                            {{ old('status_peminjaman', $peminjaman->status_peminjaman) == 'TERLAMBAT' ? 'selected' : '' }}
                        >
                            TERLAMBAT
                        </option>

                        <option
                            value="DIKEMBALIKAN"
                            {{ old('status_peminjaman', $peminjaman->status_peminjaman) == 'DIKEMBALIKAN' ? 'selected' : '' }}
                        >
                            DIKEMBALIKAN
                        </option>

                    </select>

                </div>


                {{-- METODE --}}
                <div class="mb-6">

                    <label class="block font-semibold mb-2">
                        Metode Identifikasi
                    </label>

                    <select
                        name="metode_identifikasi"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option
                            value="RFID"
                            {{ old('metode_identifikasi', $peminjaman->metode_identifikasi) == 'RFID' ? 'selected' : '' }}
                        >
                            RFID
                        </option>

                        <option
                            value="BARCODE"
                            {{ old('metode_identifikasi', $peminjaman->metode_identifikasi) == 'BARCODE' ? 'selected' : '' }}
                        >
                            Barcode
                        </option>

                        <option
                            value="MANUAL"
                            {{ old('metode_identifikasi', $peminjaman->metode_identifikasi) == 'MANUAL' ? 'selected' : '' }}
                        >
                            Manual
                        </option>

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        RFID hanya dapat digunakan jika eksemplar memiliki RFID aktif.
                    </p>

                </div>


                {{-- KETENTUAN --}}
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">

                    <h2 class="font-semibold text-blue-800 mb-2">
                        Ketentuan Peminjaman
                    </h2>

                    <ul class="text-sm text-blue-700 space-y-1">

                        <li>
                            • Maksimal 3 buku yang sedang dipinjam per anggota.
                        </li>

                        <li>
                            • Lama peminjaman adalah 3 hari.
                        </li>

                        <li>
                            • Denda keterlambatan Rp3.000 per hari.
                        </li>

                        <li>
                            • Keterlambatan tidak memblokir anggota.
                        </li>

                    </ul>

                </div>


                {{-- TOMBOL --}}
                <div class="flex items-center gap-3 border-t border-gray-200 pt-5">

                    <a
                        href="{{ route('peminjaman.index') }}"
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