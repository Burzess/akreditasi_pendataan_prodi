<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuplementProdiRequest extends FormRequest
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
        \Log::info("Rules SuplementProdi");
        $rules = [];

        if ($this->isMethod('post')) {
            $rules['dokumen_MBKM'] = 'required|mimes:pdf,doc,docx';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['dokumen_MBKM'] = 'nullable|mimes:pdf,doc,docx';
        }

        return $rules;
    }


    public function messages()
    {
        return [
            'dokumen_MBKM.required' => 'Silahkan mengunggah file MBKM',
            'dokumen_MBKM.mimes' => 'Format file harus pdf, doc, docx',
        ];
    }
}
