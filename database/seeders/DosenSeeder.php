<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        Dosen::create(['nama_dosen' => 'Dr. Andi', 'nip' => '123456']);
        Dosen::create(['nama_dosen' => 'Prof. Budi', 'nip' => '654321']);
        Dosen::create(['nama_dosen' => 'Ir. Sari', 'nip' => '789012']);
    }
}