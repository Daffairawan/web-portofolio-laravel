<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SkillRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'name'     => $this->name ? strip_tags(trim($this->name)) : null,
            'category' => $this->category ? strip_tags(trim($this->category)) : null,
            'level'    => $this->level ? strip_tags(trim($this->level)) : null,
            'icon'     => $this->icon ? strip_tags(trim(strtolower($this->icon))) : null,
        ]);
    }

    public function rules()
    {
        return [
            'name'     => 'required|string|min:2|max:80',
            'category' => 'required|string|in:Frontend,Backend,Tools,Mobile,Database,Other',
            'level'    => 'nullable|string|max:50',
            'icon'     => 'nullable|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'name.required'     => 'Nama keahlian wajib diisi.',
            'name.min'          => 'Nama keahlian minimal 2 karakter.',
            'category.required' => 'Kategori keahlian wajib dipilih.',
            'category.in'       => 'Kategori harus salah satu dari: Frontend, Backend, Tools, Mobile, Database, Other.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi data keahlian gagal.',
            'errors'  => $validator->errors(),
        ], 422, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
