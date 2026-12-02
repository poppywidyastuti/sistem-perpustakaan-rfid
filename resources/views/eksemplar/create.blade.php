<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Eksemplar - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen p-6">

        <div class="max-w-3xl mx-auto">

            <div class="mb-6">
                <h1 class="text-3xl font-bold">
                    Tambah Eksemplar Buku
                </h1>

                <p class="text-gray-500 mt-1">
                    Tambahkan buku fisik sebagai eksemplar baru. Nomor eksemplar akan dibuat otomatis.
                </p>
            </div>


            <div class="bg-white rounded-xl shadow p-6">

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="mb-5 bg-red-100 text-red-700 rounded-lg p-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 bg-red-100 text-red-700 rounded-lg p-4">
                        {{ session('error') }}
                    </div>
                @endif


                <form action="{{ route('eksemplar.store') }}" method="POST">

                    @csrf


                    {{-- ================= BUKU ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Buku
                        </label>

                        <select
                            name="id_buku"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                            required
                        >
                            <option value="">
                                -- Pilih Buku --
                            </option>

                            @foreach ($bukus as $buku)
                                <option
                                    value="{{ $buku->id_buku }}"
                                    {{ old('id_buku') == $buku->id_buku ? 'selected' : '' }}
                                >
                                    {{ $buku->kode_buku }} - {{ $buku->judul }}
                                </option>
                            @endforeach
                        </select>

                        @error('id_buku')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= INFO NOMOR OTOMATIS ================= --}}
                    <div class="mb-5 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                        <p class="text-sm font-semibold text-blue-800">
                            Nomor Eksemplar
                        </p>
                        <p class="text-sm text-blue-700 mt-1">
                            Nomor akan dibuat otomatis (01, 02, 03, dst.) berdasarkan buku yang dipilih.
                            Tidak perlu diisi manual.
                        </p>
                    </div>


                    {{-- ================= RFID ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            UID RFID
                        </label>

                        <input
                            type="text"
                            name="uid_rfid"
                            value="{{ old('uid_rfid') }}"
                            placeholder="Kosongkan jika belum dipasang RFID"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >

                        <p class="text-sm text-gray-500 mt-1">
                            UID RFID dapat dikosongkan untuk buku lama yang belum menggunakan RFID.
                            UID harus unik untuk setiap eksemplar.
                        </p>

                        @error('uid_rfid')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= STATUS RFID ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Status RFID
                        </label>

                        <select
                            name="status_rfid"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                            required
                        >
                            <option
                                value="BELUM_TERPASANG"
                                {{ old('status_rfid', 'BELUM_TERPASANG') == 'BELUM_TERPASANG' ? 'selected' : '' }}
                            >
                                BELUM TERPASANG
                            </option>

                            <option
                                value="TERPASANG"
                                {{ old('status_rfid') == 'TERPASANG' ? 'selected' : '' }}
                            >
                                TERPASANG
                            </option>

                            <option
                                value="AKTIF"
                                {{ old('status_rfid') == 'AKTIF' ? 'selected' : '' }}
                            >
                                AKTIF
                            </option>

                            <option
                                value="PERLU_PEMERIKSAAN"
                                {{ old('status_rfid') == 'PERLU_PEMERIKSAAN' ? 'selected' : '' }}
                            >
                                PERLU PEMERIKSAAN
                            </option>

                            <option
                                value="RUSAK"
                                {{ old('status_rfid') == 'RUSAK' ? 'selected' : '' }}
                            >
                                RUSAK
                            </option>
                        </select>

                        <p class="text-sm text-gray-500 mt-1">
                            Buku lama dapat disimpan tanpa RFID. RFID yang gagal dibaca dapat diberi status perlu pemeriksaan.
                        </p>

                        @error('status_rfid')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= TANGGAL PASANG RFID ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Tanggal Pasang RFID
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_pasang_rfid"
                            value="{{ old('tanggal_pasang_rfid') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >

                        <p class="text-sm text-gray-500 mt-1">
                            Diisi ketika RFID sudah dipasang pada eksemplar. Bisa dikosongkan, sistem akan mengisi otomatis jika status RFID sudah terpasang.
                        </p>

                        @error('tanggal_pasang_rfid')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= TANGGAL PEMERIKSAAN RFID ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Tanggal Pemeriksaan RFID
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_pemeriksaan_rfid"
                            value="{{ old('tanggal_pemeriksaan_rfid') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >

                        <p class="text-sm text-gray-500 mt-1">
                            Digunakan untuk mencatat pemeriksaan RFID ketika terjadi masalah saat peminjaman atau pengembalian.
                        </p>

                        @error('tanggal_pemeriksaan_rfid')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= KONDISI RFID ================= --}}
                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Kondisi RFID
                        </label>

                        <select
                            name="kondisi_rfid"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >
                            <option value="">
                                -- Belum Diperiksa --
                            </option>

                            <option
                                value="BAIK"
                                {{ old('kondisi_rfid') == 'BAIK' ? 'selected' : '' }}
                            >
                                BAIK
                            </option>

                            <option
                                value="RUSAK"
                                {{ old('kondisi_rfid') == 'RUSAK' ? 'selected' : '' }}
                            >
                                RUSAK
                            </option>
                        </select>

                        <p class="text-sm text-gray-500 mt-1">
                            Jangan langsung pilih RUSAK hanya karena RFID gagal terbaca. Lakukan pemeriksaan terlebih dahulu.
                        </p>

                        @error('kondisi_rfid')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= KONDISI BUKU ================= --}}
                    <div class="mb-6">

                        <label class="block font-semibold mb-2">
                            Kondisi Buku
                        </label>

                        <select
                            name="kondisi_buku"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                            required
                        >
                            <option
                                value="BAIK"
                                {{ old('kondisi_buku', 'BAIK') == 'BAIK' ? 'selected' : '' }}
                            >
                                BAIK
                            </option>

                            <option
                                value="RUSAK_RINGAN"
                                {{ old('kondisi_buku') == 'RUSAK_RINGAN' ? 'selected' : '' }}
                            >
                                RUSAK RINGAN
                            </option>

                            <option
                                value="RUSAK_BERAT"
                                {{ old('kondisi_buku') == 'RUSAK_BERAT' ? 'selected' : '' }}
                            >
                                RUSAK BERAT
                            </option>
                        </select>

                        @error('kondisi_buku')
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- ================= BUTTON ================= --}}
                    <div class="flex gap-3">

                        <a
                            href="{{ route('eksemplar.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg font-semibold"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold"
                        >
                            Simpan Eksemplar
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>