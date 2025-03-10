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
        return [
            'nama' => 'required|string|max:255',
            'NIP' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'NIP.required' => 'NIP harus diisi.',
            'NIP.max' => 'NIP tidak boleh lebih dari 255 karakter.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',
        ];
    }
}
