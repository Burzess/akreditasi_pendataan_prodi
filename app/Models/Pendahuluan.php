<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendahuluan extends Model
{
    use HasFactory;

<<<<<<< HEAD
<<<<<<< Updated upstream
=======
>>>>>>> f09bb778e334c51c7dd2e25fdb8d86b737fcc487
    protected $table = 'pendahuluans';

    protected $fillable = [
        'dasar_penyusunan',
        'tim_penyusun_dan_tanggung_jawabnya',
<<<<<<< HEAD
=======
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
        'tim_penyusunan_tanggungjawab',
>>>>>>> Stashed changes
=======
>>>>>>> f09bb778e334c51c7dd2e25fdb8d86b737fcc487
        'mekanisme_kerja',
    ];
}
