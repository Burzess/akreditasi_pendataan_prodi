<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PembagianTugas extends Model
{
    use HasFactory, Notifiable, TracksUser;
    /**
     *
     * @var string
     */
    protected $table = 'pembagian_tugas';


    /*
     * @var array
     */
    protected $fillable = [
        'periode_id',
        'nama_PIC',
        'nama_anggota',
        'kriteria_id',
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
}
