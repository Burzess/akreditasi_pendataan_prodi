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
        return [
            'semester.required' => 'Semester wajib diisi.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 14.',
            
            'nama_mata_kuliah.required' => 'Nama mata kuliah wajib diisi.',
            'nama_mata_kuliah.string' => 'Nama mata kuliah harus berupa teks.',
            'nama_mata_kuliah.max' => 'Nama mata kuliah maksimal 255 karakter.',
            
            'teori.required' => 'Jumlah SKS teori wajib diisi.',
            'teori.integer' => 'SKS teori harus berupa angka.',
            'teori.min' => 'SKS teori minimal 0.',
            
            'praktikum.required' => 'Jumlah SKS praktikum wajib diisi.',
            'praktikum.integer' => 'SKS praktikum harus berupa angka.',
            'praktikum.min' => 'SKS praktikum minimal 0.',
            
            'sks.required' => 'Total SKS wajib diisi.',
            'sks.integer' => 'Total SKS harus berupa angka.',
            'sks.min' => 'Total SKS minimal 1.',
            'sks.max' => 'Total SKS maksimal 10.',
            
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}
