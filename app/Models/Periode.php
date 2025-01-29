<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IdentitasTimPenyusun;
use App\Models\IdentitasPengusul;
use App\Models\PembagianTugas;

class Periode extends Model
{
    use HasFactory;
    protected $table = 'periodes';

    protected $fillable = [
        'periode',
    ];

    public function identitasTimPenyusuns()
    {
        return $this->hasMany(IdentitasTimPenyusun::class);
    }

    public function identitasPengusuls()
    {
        return $this->hasMany(IdentitasPengusul::class);
    }

    public function pembagianTugas()
    {
        return $this->hasMany(PembagianTugas::class);
    }
}
