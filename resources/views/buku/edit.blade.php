<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen p-6">

        <div class="max-w-3xl mx-auto">

            <div class="mb-6">
                <h1 class="text-3xl font-bold">
                    Edit Buku
                </h1>

                <p class="text-gray-500 mt-1">
                    Perbarui data buku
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
                <form action="{{ route('buku.update', ['buku' => $buku->id_buku]) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Kode Buku
                        </label>

                        <input
                            type="text"
                            name="kode_buku"
                            value="{{ old('kode_buku', $buku->kode_buku) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            value="{{ old('judul', $buku->judul) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            value="{{ old('penulis', $buku->penulis) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            value="{{ old('penerbit', $buku->penerbit) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                            min="1900"
                            max="{{ date('Y') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            value="{{ old('kategori', $buku->kategori) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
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
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        >{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                    </div>

                    {{-- COVER BUKU --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Cover Buku</label>

                        @if(!empty($buku->cover))
                            <p class="text-xs text-slate-500 mb-2">Cover saat ini:</p>
                            <img src="{{ asset('storage/' . ltrim($buku->cover, '/')) }}"
                                 alt="Cover {{ $buku->judul }}"
                                 class="w-32 h-44 object-cover rounded-xl border border-slate-200 mb-3">
                        @endif

                        <input type="file" name="cover" accept="image/*"
                               class="block w-full text-sm text-slate-600
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-indigo-50 file:text-indigo-700
                                      hover:file:bg-indigo-100">
                        <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti cover.</p>
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('buku.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg font-semibold">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg font-semibold">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>