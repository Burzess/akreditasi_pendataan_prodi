<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendahuluanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'dasar_penyusunan' => 'required|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'required|string',
            'mekanisme_kerja' => 'required|string',
        ];
    }

    public function messages(){
        return [
            'dasar_penyusunan.required' => 'Dasar Penyusunan harus diisi',
            'tim_penyusun_dan_tanggung_jawabnya.required' => 'Tim Penyusun dan Tanggung Jawabnya harus diisi',
            'mekanisme_kerja.required' => 'Mekanisme Kerja harus diisi',
        ];
    }
} 