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
} 