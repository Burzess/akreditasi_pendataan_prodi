<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IdentitasPengusulRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'perguruan_tinggi' => 'required',
            'unit_pengelola_program_studi' => 'required',
            'jenis_program' => 'required',
            'nama_program_studi' => 'required',
            'alamat' => 'required',
            'nomor_telpon' => 'required',
            'email' => 'required|email',
            'website' => 'required',
            'nomor_SK_pendirian_PT' => 'required',
            'tanggal_SK_pendirian_PT' => 'required|date',
            'pejabat_penandatangan' => 'required',
            'nomor_SK_pembukaan_PS' => 'required',
            'tanggal_SK_pembukaan_PS' => 'required|date',
            'pejabat_penandatangan_PS' => 'required',
            'tahun_pertama_kali_menerima_mahasiswa' => 'required|integer',
            'peringkat_terbaru' => 'required',
            'akreditasi_PS' => 'required',
            'nomor_SK_BAN_PT' => 'required',
        ];
    }
}
