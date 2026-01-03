<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        Prodi::create(['nama_prodi' => 'Teknik Informatika']);
        Prodi::create(['nama_prodi' => 'Sistem Informasi']);
        Prodi::create(['nama_prodi' => 'Manajemen Informatika']);
    }
}