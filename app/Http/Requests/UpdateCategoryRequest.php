<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // ignore unique untuk record yang sedang diedit
        $id = $this->route('category')->id;

        return [
            'name'        => "required|string|min:3|max:100|unique:categories,name,{$id}",
            'slug'        => "required|string|unique:categories,slug,{$id}",
            'description' => 'nullable|string|max:1000',
            'is_active'   => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
            'slug.unique'   => 'Slug sudah digunakan.',
        ];
    }
}
