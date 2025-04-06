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
        $method = $this->getMethod();
        $isPost = $method === 'POST';
        $isPutOrPatch = $method === 'PUT' || $method === 'PATCH';

        return [
            'dokumen_MBKM' => ($isPost ? 'required' : 'nullable') . '|mimes:pdf,doc,docx',
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen_MBKM.required' => 'Silahkan mengunggah file MBKM',
            'dokumen_MBKM.mimes' => 'Format file harus pdf, doc, docx',
        ];
    }
}
