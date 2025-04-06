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
            'tahun_pertama_kali_menerima_mahasiswa' => 'required|numeric|digits:4',
            'peringkat_terbaru' => 'required',
            'akreditasi_PS' => 'required',
            'nomor_SK_BAN_PT' => 'required',
        ];
    }

    public function messages()
    {
        return collect([
            'perguruan_tinggi' => 'Perguruan Tinggi',
            'unit_pengelola_program_studi' => 'Unit Pengelola Program Studi',
            'jenis_program' => 'Jenis Program',
            'nama_program_studi' => 'Nama Program Studi',
            'alamat' => 'Alamat',
            'nomor_telpon' => 'Nomor Telepon',
            'email' => 'Email',
            'website' => 'Website',
            'nomor_SK_pendirian_PT' => 'Nomor SK Pendirian PT',
            'tanggal_SK_pendirian_PT' => 'Tanggal SK Pendirian PT',
            'pejabat_penandatangan' => 'Pejabat Penandatangan',
            'nomor_SK_pembukaan_PS' => 'Nomor SK Pembukaan PS',
            'tanggal_SK_pembukaan_PS' => 'Tanggal SK Pembukaan PS',
            'pejabat_penandatangan_PS' => 'Pejabat Penandatangan PS',
            'tahun_pertama_kali_menerima_mahasiswa' => 'Tahun Pertama Kali Menerima Mahasiswa',
            'peringkat_terbaru' => 'Peringkat Terbaru',
            'akreditasi_PS' => 'Akreditasi PS',
            'nomor_SK_BAN_PT' => 'Nomor SK BAN PT',
        ])->mapWithKeys(function ($field, $key) {
            return [
                "{$key}.required" => "{$field} harus diisi.",
                "{$key}.date" => "{$field} harus berupa tanggal yang valid.",
                "{$key}.numeric" => "{$field} harus berupa angka.",
                "{$key}.digits" => "{$field} harus 4 digit.",
            ];
        })->toArray();
    }
}
