<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role->canManageContent() ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [
            'album_id' => ['required', 'integer', 'exists:albums,id'],
            'title' => ['nullable', 'string', 'max:200'],
            'caption' => ['nullable', 'string'],
            'taken_at' => ['nullable', 'date'],
            'sort_order' => ['integer', 'min:0'],
            'is_featured' => ['boolean'],
        ];

        if ($this->isMethod('post')) {
            $rules['photos'] = ['required', 'array', 'min:1'];
            $rules['photos.*'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        } else {
            $rules['file_path'] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_featured' => $this->boolean('is_featured')]);

        if ($this->filled('sort_order')) {
            $this->merge(['sort_order' => (int) $this->input('sort_order')]);
        }
    }
}
