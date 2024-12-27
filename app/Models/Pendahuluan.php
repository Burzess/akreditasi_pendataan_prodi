<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendahuluan extends Model
{
    use HasFactory;

    protected $table = 'pendahuluans';

    protected $fillable = [
        'dasar_penyusunan',
        'tim_penyusun_dan_tanggung_jawabnya',
        'mekanisme_kerja',
    ];
}
