<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pendahuluan extends Model
{
    use HasFactory, Notifiable, TracksUser;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pendahuluans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'dasar_penyusunan',
        'tim_penyusun_dan_tanggung_jawabnya',
        'mekanisme_kerja',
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
}
