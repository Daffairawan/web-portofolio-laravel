<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $title = $this->title ? strip_tags(trim($this->title)) : null;
        $slugSource = $this->slug ? trim($this->slug) : $title;

        $this->merge([
            'title'         => $title,
            'slug'          => $slugSource ? Str::slug($slugSource) : null,
            'summary'       => $this->summary ? strip_tags(trim($this->summary)) : null,
            'description'   => $this->description ? strip_tags(trim($this->description)) : null,
            'thumbnail_url' => $this->thumbnail_url ? trim($this->thumbnail_url) : null,
            'demo_url'      => $this->demo_url ? trim($this->demo_url) : null,
            'github_url'    => $this->github_url ? trim($this->github_url) : null,
            'is_featured'   => filter_var($this->is_featured, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules()
    {
        $projectId = $this->route('id') ?? $this->route('project');

        return [
            'title'         => 'required|string|min:3|max:150',
            'slug'          => [
                'required',
                'string',
                'max:170',
                Rule::unique('projects', 'slug')->ignore($projectId),
            ],
            'summary'       => 'nullable|string|max:500',
            'description'   => 'required|string|min:10',
            'thumbnail_url' => 'nullable|url|max:500',
            'demo_url'      => 'nullable|url|max:500',
            'github_url'    => 'nullable|url|max:500',
            'is_featured'   => 'boolean',
            'skill_ids'     => 'nullable|array',
            'skill_ids.*'   => 'integer|exists:skills,id',
        ];
    }

    public function messages()
    {
        return [
            'title.required'       => 'Judul proyek wajib diisi.',
            'title.min'            => 'Judul proyek minimal 3 karakter.',
            'slug.required'        => 'Slug proyek tidak valid.',
            'slug.unique'          => 'Slug proyek sudah digunakan, gunakan judul atau slug lain.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.min'      => 'Deskripsi proyek minimal 10 karakter.',
            'thumbnail_url.url'    => 'URL thumbnail harus berupa alamat URL yang valid (http/https).',
            'demo_url.url'         => 'URL demo harus berupa alamat URL yang valid.',
            'github_url.url'       => 'URL GitHub harus berupa alamat URL yang valid.',
            'skill_ids.array'      => 'Format pilihan keahlian tidak valid.',
            'skill_ids.*.exists'   => 'Salah satu keahlian yang dipilih tidak ditemukan.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi data proyek gagal.',
            'errors'  => $validator->errors(),
        ], 422, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
