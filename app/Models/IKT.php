<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Model;

class IKT extends Model
{
    use TracksUser;
    protected $table = 'IKT';

    protected $fillable = [
        'periode_id',
        'keterangan',
        'target',
        'capaian',
        'created_by', 
        'updated_by',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function penetapan()
    {
        return $this->hasMany(Penetapan::class, 'IKT_id');
    }
}
