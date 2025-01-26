<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriterias';

    protected $fillable = [
        'nama_kriteria',
        'deskripsi',
    ];

    public function penetapans()
    {
        return $this->hasMany(Penetapan::class);
    }

    public function pelaksanaans()
    {
        return $this->hasMany(Pelaksanaan::class);
    }

    public function evaluasis()
    {
        return $this->hasMany(Evaluasi::class);
    }

    public function pengendalians()
    {
        return $this->hasMany(Pengendalian::class);
    }

    public function peningkatans()
    {
        return $this->hasMany(Peningkatan::class);
    }
}
