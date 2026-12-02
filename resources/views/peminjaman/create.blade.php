<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Peminjaman - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen p-6">

    <div class="max-w-3xl mx-auto">

        {{-- Header --}}
        <div class="mb-6">

            <h1 class="text-3xl font-bold">
                Tambah Peminjaman
            </h1>

            <p class="text-gray-500 mt-1">
                Catat transaksi peminjaman buku.
            </p>

        </div>


        {{-- Error --}}
        @if ($errors->any())

            <div class="mb-5 bg-red-100 border border-red-200 text-red-700 rounded-lg p-4">

                <ul class="list-disc list-inside">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="bg-white rounded-xl shadow p-6">

            <form action="{{ route('peminjaman.store') }}" method="POST">

                @csrf


                {{-- Anggota --}}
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
                                {{ old('id_user') == $anggota->id_user ? 'selected' : '' }}
                            >

                                {{ $anggota->nim }}
                                -
                                {{ $anggota->nama }}
                                ({{ $anggota->kelas }})

                            </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        Hanya anggota dengan status AKTIF yang ditampilkan.
                    </p>

                </div>


                {{-- Eksemplar Buku --}}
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
                                {{ old('id_eksemplar') == $eksemplar->id_eksemplar ? 'selected' : '' }}
                            >

                                {{ $eksemplar->buku->kode_buku ?? '-' }}
                                -
                                {{ $eksemplar->buku->judul ?? 'Buku tidak ditemukan' }}
                                | Eksemplar {{ $eksemplar->no_eksemplar }}

                                @if ($eksemplar->uid_rfid)
                                    | RFID: {{ $eksemplar->uid_rfid }}
                                @else
                                    | Tanpa RFID
                                @endif

                            </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        Hanya eksemplar dengan status TERSEDIA yang ditampilkan.
                    </p>

                </div>


                {{-- Metode Identifikasi --}}
                <div class="mb-6">

                    <label class="block font-semibold mb-2">
                        Metode Identifikasi
                    </label>

                    <select
                        name="metode_identifikasi"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option value="">
                            -- Pilih Metode --
                        </option>

                        <option
                            value="RFID"
                            {{ old('metode_identifikasi') == 'RFID' ? 'selected' : '' }}
                        >
                            RFID
                        </option>

                        <option
                            value="BARCODE"
                            {{ old('metode_identifikasi') == 'BARCODE' ? 'selected' : '' }}
                        >
                            Barcode
                        </option>

                        <option
                            value="MANUAL"
                            {{ old('metode_identifikasi') == 'MANUAL' ? 'selected' : '' }}
                        >
                            Manual
                        </option>

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        RFID hanya dapat digunakan jika eksemplar memiliki RFID aktif.
                        Buku tanpa RFID tetap dapat dipinjam menggunakan Barcode atau Manual.
                    </p>

                </div>


                {{-- Informasi Peminjaman --}}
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

                        <li>
                            • Buku rusak berat tidak dapat dipinjam.
                        </li>

                    </ul>

                </div>


                {{-- Tombol --}}
                <div class="flex gap-3">

                    <a
                        href="{{ route('peminjaman.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg font-semibold"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold"
                    >
                        Simpan Peminjaman
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>