<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Penetapan extends Model
{
    use HasFactory, Notifiable, TracksUser;
    
    protected $table = 'penetapans';

    protected $fillable = [
        'periode_id',
        'kriteria_id',
        'IKU_id',
        'IKT_id',
        'RENTRA',
        'RENOP',
        'SK',
        'standar_mutu',
        'created_by',
        'updated_by',
    ];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function iku()
    {
        return $this->belongsTo(IKU::class, 'IKU_id');
    }

    public function ikt()
    {
        return $this->belongsTo(IKT::class, 'IKT_id');
    }
}
