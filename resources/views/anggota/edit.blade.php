<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Sistem Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="p-8 max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Anggota</h1>
            <p class="text-gray-500 mt-1">Perbarui data anggota perpustakaan</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('anggota.show', $anggota) }}"
               class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg text-sm font-semibold">
                Lihat Detail
            </a>
            <a href="{{ route('anggota.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">
                &larr; Kembali ke Data Anggota
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('anggota.update', $anggota) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Identitas Anggota --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 border-b pb-2 mb-4">Identitas Anggota</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nim" value="{{ old('nim', $anggota->nim) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               required>
                        @error('nim')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               required>
                        @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                    @php
                        $jkVal = strtoupper((string) old('jenis_kelamin', $anggota->jenis_kelamin ?? ''));
                    @endphp
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ in_array($jkVal, ['L', 'LAKI-LAKI']) ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ in_array($jkVal, ['P', 'PEREMPUAN']) ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $anggota->tempat_lahir ?? '') }}"
                               placeholder="Contoh: Semarang"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @error('tempat_lahir')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @php
                        $tglLahirRaw = old('tanggal_lahir', $anggota->tanggal_lahir ?? '');
                        $tglLahirVal = '';
                        if (!empty($tglLahirRaw)) {
                            try {
                                $tglLahirVal = \Carbon\Carbon::parse($tglLahirRaw)->format('Y-m-d');
                            } catch (\Throwable $e) {
                                $tglLahirVal = (string) $tglLahirRaw;
                            }
                        }
                    @endphp
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ $tglLahirVal }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Anggota <span class="text-red-500">*</span>
                    </label>
                    <select name="status"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        <option value="AKTIF" {{ old('status', $anggota->status) === 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                        <option value="NONAKTIF" {{ old('status', $anggota->status) === 'NONAKTIF' ? 'selected' : '' }}>NONAKTIF</option>
                    </select>
                    <p class="text-gray-500 text-sm mt-1">
                        <strong>AKTIF</strong> = boleh meminjam buku &nbsp;|&nbsp;
                        <strong>NONAKTIF</strong> = tidak boleh meminjam
                    </p>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Informasi Akademik --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 border-b pb-2 mb-4">Informasi Akademik</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Program Studi</label>
                        <input type="text" name="prodi" value="{{ old('prodi', $anggota->prodi ?? '') }}"
                               placeholder="Contoh: Teknik Informatika"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @error('prodi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Angkatan</label>
                        <input type="text" name="angkatan" value="{{ old('angkatan', $anggota->angkatan ?? '') }}"
                               placeholder="Contoh: 2023"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @error('angkatan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kelas" value="{{ old('kelas', $anggota->kelas) }}"
                               placeholder="Contoh: TK-4G"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               required>
                        @error('kelas')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Informasi Kontak --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 border-b pb-2 mb-4">Informasi Kontak</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $anggota->email ?? '') }}"
                               placeholder="Contoh: nama@email.com"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                               placeholder="Contoh: 081234567890"
                               maxlength="20"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <p class="text-gray-500 text-sm mt-1">Masukkan nomor HP aktif yang terhubung WhatsApp.</p>
                        @error('no_hp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" rows="3"
                              placeholder="Masukkan alamat lengkap anggota"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                    @error('alamat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Informasi Kartu RFID --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 border-b pb-2 mb-4">Informasi Kartu RFID</h2>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">UID Kartu RFID</label>
                    <input type="text" name="uid_kartu" value="{{ old('uid_kartu', $anggota->uid_kartu) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <p class="text-gray-500 text-sm mt-1">Kosongkan jika kartu RFID belum didaftarkan.</p>
                    @error('uid_kartu')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('anggota.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-3 rounded-lg font-semibold">
                    Batal
                </a>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>