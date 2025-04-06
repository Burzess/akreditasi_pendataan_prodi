<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendahuluanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dasar_penyusunan' => 'required|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'required|string',
            'mekanisme_kerja' => 'required|string',
        ];
    }

    public function messages(): array
    {
        $fields = [
            'dasar_penyusunan' => 'Dasar Penyusunan',
            'tim_penyusun_dan_tanggung_jawabnya' => 'Tim Penyusun dan Tanggung Jawabnya',
            'mekanisme_kerja' => 'Mekanisme Kerja',
        ];

        return collect($fields)->mapWithKeys(function ($field, $key) {
            return [
                "{$key}.required" => "{$field} harus diisi",
            ];
        })->toArray();
    }
}