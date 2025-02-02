<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdentitasPengusul extends Model
{
    protected $table = 'identitas_pengusuls';

    protected $fillable = [
        'periode_id',
        'perguruan_tinggi',
        'unit_pengelola_program_studi',
        'jenis_program',
        'nama_program_studi',
        'alamat',
        'nomor_telpon',
        'email',
        'website',
        'nomor_SK_pendirian_PT',
        'tanggal_SK_pendirian_PT',
        'pejabat_penandatangan',
        'nomor_SK_pembukaan_PS',
        'tanggal_SK_pembukaan_PS',
        'pejabat_penandatangan_PS',
        'tahun_pertama_kali_menerima_mahasiswa',
        'peringkat_terbaru',
        'akreditasi_PS',
        'nomor_SK_BAN_PT',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
