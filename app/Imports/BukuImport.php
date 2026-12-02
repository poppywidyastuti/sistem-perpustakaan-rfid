<?php

namespace App\Imports;

use App\Models\Buku;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BukuImport implements ToCollection, WithHeadingRow
{
    public array $berhasil = [];
    public array $gagal = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $data = $row->toArray();

            // Nomor baris pada file, termasuk header.
            $nomorBaris = $index + 2;

            $validator = Validator::make($data, [
                'kode_buku'    => 'required|string|max:255',
                'judul'        => 'required|string|max:255',
                'penulis'      => 'required|string|max:255',
                'penerbit'     => 'required|string|max:255',
                'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
                'kategori'     => 'required|string|max:255',
                'sinopsis'     => 'nullable|string',
            ]);

            if ($validator->fails()) {
                $this->gagal[] = [
                    'baris' => $nomorBaris,
                    'kode_buku' => $data['kode_buku'] ?? '',
                    'alasan' => implode(
                        '; ',
                        $validator->errors()->all()
                    ),
                ];

                continue;
            }

            $kodeBuku = trim($data['kode_buku']);

            // Periksa kode yang sudah ada di database.
            if (Buku::where('kode_buku', $kodeBuku)->exists()) {
                $this->gagal[] = [
                    'baris' => $nomorBaris,
                    'kode_buku' => $kodeBuku,
                    'alasan' => 'Kode buku sudah terdaftar.',
                ];

                continue;
            }

            // Cegah kode buku berulang dalam file yang sama.
            if (in_array($kodeBuku, $this->kodeDiproses ?? [], true)) {
                $this->gagal[] = [
                    'baris' => $nomorBaris,
                    'kode_buku' => $kodeBuku,
                    'alasan' => 'Kode buku duplikat dalam file impor.',
                ];

                continue;
            }

            $this->kodeDiproses[] = $kodeBuku;

            try {
                $buku = Buku::create([
                    'kode_buku' => $kodeBuku,
                    'judul' => trim($data['judul']),
                    'penulis' => trim($data['penulis']),
                    'penerbit' => trim($data['penerbit']),
                    'tahun_terbit' => (int) $data['tahun_terbit'],
                    'kategori' => trim($data['kategori']),
                    'sinopsis' => $data['sinopsis'] ?? null,
                    'cover' => null,
                ]);

                $this->berhasil[] = [
                    'baris' => $nomorBaris,
                    'kode_buku' => $buku->kode_buku,
                ];
            } catch (\Throwable $e) {
                $this->gagal[] = [
                    'baris' => $nomorBaris,
                    'kode_buku' => $kodeBuku,
                    'alasan' => 'Gagal menyimpan data buku.',
                ];
            }
        }
    }

    private array $kodeDiproses = [];
}
