<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliahs';

    protected $fillable = [
        'semester',
        'nama_mata_kuliah',
        'teori',
        'praktikum',
        'sks',
        'keterangan',
        'suplemen_program_studi_id',
    ];

    public function suplemenProgramStudi()
    {
        return $this->belongsTo(SuplemenProgramStudi::class);
    }
}
