<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TracksUser;
use Illuminate\Notifications\Notifiable;

class Pelaksanaan extends Model
{
    use HasFactory, Notifiable, TracksUser;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'pelaksanaans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'dokumen_SOP',
        'laporan_pelaksanaan',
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
