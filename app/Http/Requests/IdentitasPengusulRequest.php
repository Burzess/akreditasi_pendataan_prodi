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
        return [
            'perguruan_tinggi.required' => 'Perguruan Tinggi harus diisi.',
            'unit_pengelola_program_studi.required' => 'Unit Pengelola Program Studi harus diisi.',
            'jenis_program.required' => 'Jenis Program harus diisi.',
            'nama_program_studi.required' => 'Nama Program Studi harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'nomor_telpon.required' => 'Nomor Telepon harus diisi.',
            'email.required' => 'Email harus diisi.',
            'website.required' => 'Website harus diisi.',
            'nomor_SK_pendirian_PT.required' => 'Nomor SK Pendirian PT harus diisi.',
            'tanggal_SK_pendirian_PT.required' => 'Tanggal SK Pendirian PT harus diisi.',
            'tanggal_SK_pendirian_PT.date' => 'Tanggal SK Pendirian PT harus berupa tanggal yang valid.',
            'pejabat_penandatangan.required' => 'Pejabat Penandatangan harus diisi.',
            'nomor_SK_pembukaan_PS.required' => 'Nomor SK Pembukaan PS harus diisi.',
            'tanggal_SK_pembukaan_PS.required' => 'Tanggal SK Pembukaan PS harus diisi.',
            'tanggal_SK_pembukaan_PS.date' => 'Tanggal SK Pembukaan PS harus berupa tanggal yang valid.',
            'pejabat_penandatangan_PS.required' => 'Pejabat Penandatangan PS harus diisi.',
            'tahun_pertama_kali_menerima_mahasiswa.required' => 'Tahun Pertama Kali Menerima Mahasiswa harus diisi.',
            'tahun_pertama_kali_menerima_mahasiswa.numeric' => 'Tahun Pertama Kali Menerima Mahasiswa harus berupa angka.',
            'tahun_pertama_kali_menerima_mahasiswa.digits' => 'Tahun Pertama Kali Menerima Mahasiswa harus 4 digit.',
            'peringkat_terbaru.required' => 'Peringkat Terbaru harus diisi.',
            'akreditasi_PS.required' => 'Akreditasi PS harus diisi.',
            'nomor_SK_BAN_PT.required' => 'Nomor SK BAN PT harus diisi.',
        ];
    }
}
