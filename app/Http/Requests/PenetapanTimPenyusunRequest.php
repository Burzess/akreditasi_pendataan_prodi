<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Redirect;

class PenetapanTimPenyusunRequest extends FormRequest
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
        return [
            'nama_PIC' => 'required|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
            'surat_tugas' => $this->isMethod('POST') ? 'required|file|mimes:pdf,doc,docx|max:2048' : 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'nama_PIC.required' => 'Nama PIC wajib diisi',
            'nama_PIC.string' => 'Nama PIC harus berupa teks',
            'nama_PIC.max' => 'Nama PIC maksimal 255 karakter',
            'kriteria_id.required' => 'Kriteria wajib dipilih',
            'kriteria_id.exists' => 'Kriteria yang dipilih tidak valid',
            'surat_tugas.required' => 'Surat tugas wajib diunggah',
            'surat_tugas.file' => 'Surat tugas harus berupa file',
            'surat_tugas.mimes' => 'Surat tugas harus berformat PDF, DOC, atau DOCX',
            'surat_tugas.max' => 'Ukuran surat tugas maksimal 2MB',
        ];
    }


    
    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        \Log::error($validator->errors());
        throw new HttpResponseException(
            Redirect::back()
                ->withErrors($validator)
                ->withInput()
                ->with('edit_user', $this->route('penetapanTimPenyusun')) // Jika perlu menyimpan data user yang diedit
        );
    }
}