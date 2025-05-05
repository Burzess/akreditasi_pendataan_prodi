<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IdentitasTimPenyusunRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('identitas_tim_penyusun') ?? $this->route('id');
        return [
            'nama' => 'required|string|max:255',
            'NIP' => [
                'required',
                'numeric',
                'digits:12',
                'unique:identitas_tim_penyusuns,NIP' . ($id ? ',' . $id : ''),
            ],
            'jabatan' => 'required|string|max:100',
        ];
    }

    public function messages()
    {
        return collect([
            'nama' => 'Nama',
            'NIP' => 'NIP',
            'jabatan' => 'Jabatan',
        ])->mapWithKeys(function ($field, $key) {
            return [
                "{$key}.required" => "{$field} harus diisi.",
                "{$key}.max" => "{$field} tidak boleh lebih dari " . ($key === 'nama' ? 255 : 100) . " karakter.",
                "{$key}.numeric" => "{$field} harus berupa angka.",
                "{$key}.digits" => "{$field} harus 12 digit.",
                "{$key}.unique" => "{$field} sudah terdaftar.",
            ];
        })->toArray();
    }
}
