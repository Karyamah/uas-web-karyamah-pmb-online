<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Mahasiswa([
            'nim'       => $row['nim'] ?? null,
            'nama'      => $row['nama'] ?? null,
            'angkatan'  => $row['angkatan'] ?? null,
            'prodi_id'  => $row['prodi_id'] ?? null,
            'dosen_id'  => $row['dosen_id'] ?? null,
        ]);
    }
}