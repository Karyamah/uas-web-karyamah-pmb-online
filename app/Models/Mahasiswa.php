<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama',
        'angkatan',
        'prodi_id',
        'dosen_id',
        'foto', // ✅ Kolom foto
    ];

    // Relasi ke Prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    // Relasi ke Dosen Pembimbing
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}