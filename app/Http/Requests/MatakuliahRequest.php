<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatakuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semester' => 'required|integer|min:1|max:14',
            'nama_mata_kuliah' => 'required|string|max:255',
            'teori' => 'required|integer|min:0',
            'praktikum' => 'required|integer|min:0',
            'sks' => 'required|integer|min:1|max:10',
            'keterangan' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        $fields = [
            'semester' => 'Semester',
            'nama_mata_kuliah' => 'Nama mata kuliah',
            'teori' => 'Jumlah SKS teori',
            'praktikum' => 'Jumlah SKS praktikum',
            'sks' => 'Total SKS',
            'keterangan' => 'Keterangan',
        ];

        return collect($fields)->mapWithKeys(function ($field, $key) {
            $messages = [
                "{$key}.required" => "{$field} wajib diisi.",
                "{$key}.integer" => "{$field} harus berupa angka.",
                "{$key}.string" => "{$field} harus berupa teks.",
                "{$key}.max" => "{$field} maksimal 255 karakter.",
            ];

            if (in_array($key, ['semester', 'teori', 'praktikum', 'sks'])) {
                $messages["{$key}.min"] = "{$field} minimal " . ($key === 'semester' ? 1 : 0) . ".";
            }

            if ($key === 'semester') {
                $messages["{$key}.max"] = "{$field} maksimal 14.";
            }

            if ($key === 'sks') {
                $messages["{$key}.max"] = "{$field} maksimal 10.";
            }

            return $messages;
        })->toArray();
    }
}
