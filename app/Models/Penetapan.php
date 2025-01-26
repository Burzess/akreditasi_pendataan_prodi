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
        'RENTRA',
        'RENOP',
        'SK',
        'standar_mutu',
        'created_by',
        'updated_by',
        'kriteria_id',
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
}
