<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenetapanTimPenyusun extends Model
{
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
    ];
}
