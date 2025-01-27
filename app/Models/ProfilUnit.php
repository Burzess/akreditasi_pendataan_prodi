<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilUnit extends Model
{
    protected $fillable = [
        'sejarah',
        'visi_misi',
        'organisasi',
        'mahasiswa_lulusan',
        'dosen_tenaga',
        'keuangan_sarana',
        'sistem_mutu',
        'kinerja_unit'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
