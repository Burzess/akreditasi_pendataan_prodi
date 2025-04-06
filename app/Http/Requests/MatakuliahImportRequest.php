<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatakuliahImportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        \Log::info("Rules import matakuliah");
        return [
            'matakuliah' => 'required|file|mimes:xls,xlsx',
        ];
    }

    /**
     * Custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'matakuliah.required' => 'Silahkan unggah file matakuliah.',
            'matakuliah.file' => 'File matakuliah tidak valid.',
            'matakuliah.mimes' => 'Format file matakuliah harus berupa .xls atau .xlsx.',
        ];
    }
}
