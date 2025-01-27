<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Peningkatan extends Model
{
    use HasFactory, Notifiable, TracksUser;
    protected $table = 'peningkatans';

    protected $fillable = [
        'laporan_rapat_tindak_lanjut',
        'RENOP',
        'created_by',
        'updated_by',
        'kriteria_id',
        'penetapan_id',
    ];

    public function penetapan()
    {
        return $this->belongsTo(Penetapan::class, 'penetapan_id');
    }

    public function iku()
    {
        return $this->penetapan()->with('iku');
    }

    public function ikt()
    {
        return $this->penetapan()->with('ikt');
    }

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
