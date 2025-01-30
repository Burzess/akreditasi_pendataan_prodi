<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    use HasFactory, TracksUser;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'jadwal_kegiatan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'periode_id',
        'judul',
        'periode',
        'file_jadwal',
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

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
