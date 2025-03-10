<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Periode;

class IdentitasTimPenyusun extends Model
{
    use TracksUser, HasFactory;
    protected $table = 'identitas_tim_penyusuns';

    protected $fillable = [
        'periode_id',
        'identitas_tim_penyusuns',
        'nama',
        'NIP',
        'jabatan',
        'created_by', 
        'updated_by',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
