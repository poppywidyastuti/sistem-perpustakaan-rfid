<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen p-6">

        <div class="max-w-3xl mx-auto">

            <div class="mb-6">
                <h1 class="text-3xl font-bold">
                    Tambah Buku
                </h1>

                <p class="text-gray-500 mt-1">
                    Tambahkan data buku baru ke perpustakaan
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">

                @if ($errors->any())
                    <div class="mb-5 bg-red-100 text-red-700 rounded-lg p-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- WAJIB: enctype supaya bisa upload file --}}
                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Kode Buku
                        </label>

                        <input
                            type="text"
                            name="kode_buku"
                            value="{{ old('kode_buku') }}"
                            placeholder="Contoh: BK001"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Judul Buku
                        </label>

                        <input
                            type="text"
                            name="judul"
                            value="{{ old('judul') }}"
                            placeholder="Masukkan judul buku"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Penulis
                        </label>

                        <input
                            type="text"
                            name="penulis"
                            value="{{ old('penulis') }}"
                            placeholder="Masukkan nama penulis"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Penerbit
                        </label>

                        <input
                            type="text"
                            name="penerbit"
                            value="{{ old('penerbit') }}"
                            placeholder="Masukkan nama penerbit"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Tahun Terbit
                        </label>

                        <input
                            type="number"
                            name="tahun_terbit"
                            value="{{ old('tahun_terbit') }}"
                            placeholder="Contoh: 2024"
                            min="1900"
                            max="{{ date('Y') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Kategori
                        </label>

                        <input
                            type="text"
                            name="kategori"
                            value="{{ old('kategori') }}"
                            placeholder="Contoh: Teknologi"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>

                    {{-- HARGA BUKU --}}
                    <div class="mb-5">
                        <label for="harga_buku" class="block font-semibold mb-2">
                            Harga Buku (Rp)
                        </label>

                        <input
                            type="number"
                            name="harga_buku"
                            id="harga_buku"
                            value="{{ old('harga_buku', $buku->harga_buku ?? '') }}"
                            min="1"
                            step="1"
                            placeholder="Contoh: 92000"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >

                        @error('harga_buku')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SINOPSIS --}}
                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Sinopsis
                        </label>

                        <textarea
                            name="sinopsis"
                            rows="4"
                            placeholder="Tulis ringkasan singkat isi buku (opsional)"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >{{ old('sinopsis') }}</textarea>
                    </div>

                    {{-- COVER BUKU (BARU) --}}
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">
                            Cover Buku
                        </label>

                        <input
                            type="file"
                            name="cover"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >

                        <p class="text-xs text-gray-500 mt-1">
                            Format: JPG, PNG, WEBP. Maksimal 2MB. (Opsional)
                        </p>
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('buku.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg font-semibold">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                            Simpan Buku
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>