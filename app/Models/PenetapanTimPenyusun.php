<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PenetapanTimPenyusun extends Model
{
    use HasFactory, Notifiable;
    /**
     *
     * @var string
     */
    protected $table = 'penetapan_tim_penyusuns';


    /*
     * @var array
     */
    protected $fillable = [
        'nama_PIC',
        'surat_tugas',
        'kriteria',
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
