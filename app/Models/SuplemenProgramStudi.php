<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuplemenProgramStudi extends Model
{
    protected $table = 'suplemen_program_studis';

    protected $fillable = [
        'dokumen_MBKM',
        'periode_id',
    ];

    public function matakuliahs()
    {
        return $this->hasMany(Matakuliah::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
