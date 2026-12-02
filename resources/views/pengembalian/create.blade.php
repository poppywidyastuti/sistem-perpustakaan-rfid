<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Proses Pengembalian - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen p-6">

    <div class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">

            <h1 class="text-3xl font-bold">
                Proses Pengembalian
            </h1>

            <p class="text-gray-500 mt-1">
                Catat pengembalian buku dan hitung denda keterlambatan.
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


        {{-- SUCCESS --}}
        @if (session('success'))

            <div class="mb-5 bg-green-100 border border-green-200 text-green-700 rounded-lg p-4">

                {{ session('success') }}

            </div>

        @endif


        {{-- FORM --}}
        <div class="bg-white rounded-xl shadow p-6">

            <form
                action="{{ route('pengembalian.store') }}"
                method="POST"
            >

                @csrf


                {{-- TRANSAKSI PEMINJAMAN --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Transaksi Peminjaman
                    </label>

                    <select
                        name="id_peminjaman"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >

                        <option value="">
                            -- Pilih Transaksi Peminjaman --
                        </option>

                        @foreach ($peminjamans as $peminjaman)

                            <option
                                value="{{ $peminjaman->id_peminjaman }}"
                                {{ old('id_peminjaman') == $peminjaman->id_peminjaman ? 'selected' : '' }}
                            >

                                {{ $peminjaman->user->nama ?? '-' }}
                                -
                                {{ $peminjaman->user->nim ?? '-' }}

                                |
                                {{ $peminjaman->eksemplar->buku->judul ?? '-' }}

                                |
                                Eksemplar {{ $peminjaman->eksemplar->no_eksemplar ?? '-' }}

                                |
                                Jatuh tempo
                                {{ optional($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') }}

                            </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-1">
                        Pilih transaksi buku yang akan dikembalikan.
                    </p>

                </div>


                {{-- INFORMASI --}}
                <div class="mb-6 bg-blue-50 border border-blue-100 rounded-lg p-4">

                    <h2 class="font-semibold text-blue-800 mb-3">
                        Ketentuan Pengembalian
                    </h2>

                    <div class="space-y-1 text-sm text-blue-700">

                        <p>
                            • Denda keterlambatan:
                            <strong>Rp3.000/hari</strong>
                        </p>

                        <p>
                            • Denda dihitung otomatis berdasarkan tanggal jatuh tempo.
                        </p>

                        <p>
                            • Buku yang berhasil dikembalikan akan menjadi
                            <strong>TERSEDIA</strong>.
                        </p>

                        <p>
                            • Jika menggunakan RFID, UID harus sesuai dengan eksemplar yang dipinjam.
                        </p>

                        <p>
                            • Jika buku belum memiliki RFID, pengembalian dapat menggunakan Barcode atau Manual.
                        </p>

                    </div>

                </div>


                {{-- METODE IDENTIFIKASI --}}
                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Metode Identifikasi
                    </label>

                    <select
                        name="metode_identifikasi"
                        id="metode_identifikasi"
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
                        Pilih metode yang digunakan saat proses pengembalian.
                    </p>

                </div>


                {{-- UID RFID --}}
                <div
                    id="rfidField"
                    class="mb-6"
                >

                    <label class="block font-semibold mb-2">
                        UID RFID Buku
                    </label>

                    <input
                        type="text"
                        name="uid_rfid"
                        value="{{ old('uid_rfid') }}"
                        placeholder="Scan atau masukkan UID RFID buku"
                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:border-green-500 focus:ring-green-500"
                    >

                    <p class="text-sm text-gray-500 mt-1">
                        Wajib diisi jika metode identifikasi menggunakan RFID.
                    </p>

                </div>


                {{-- KETERANGAN --}}
                <div class="mb-6">

                    <label class="block font-semibold mb-2">
                        Keterangan Pengembalian
                    </label>

                    <textarea
                        name="keterangan_pengembalian"
                        rows="4"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Contoh: Buku dikembalikan dalam kondisi baik."
                    >{{ old('keterangan_pengembalian') }}</textarea>

                </div>


                {{-- TOMBOL --}}
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-200">

                    <a
                        href="{{ route('pengembalian.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold border-2 border-gray-600 shadow-md"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-bold border-2 border-green-800 shadow-lg"
                    >
                        ✓ Proses Pengembalian
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

    const metodeIdentifikasi =
        document.getElementById('metode_identifikasi');

    const rfidField =
        document.getElementById('rfidField');


    function updateRfidField() {

        if (metodeIdentifikasi.value === 'RFID') {

            rfidField.classList.remove('hidden');

        } else {

            rfidField.classList.add('hidden');

        }

    }


    metodeIdentifikasi.addEventListener(
        'change',
        updateRfidField
    );


    updateRfidField();

</script>


</body>
</html>