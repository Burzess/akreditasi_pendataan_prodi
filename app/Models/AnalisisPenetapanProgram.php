<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalisisPenetapanProgram extends Model
{
    protected $table = 'analisis_penetapan_programs';

    protected $fillable = [
        'dokumen_SWOT',
        'periode_id',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
