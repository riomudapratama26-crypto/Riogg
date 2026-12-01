<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role->canManageContent() ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:200',
                Rule::unique('videos', 'slug')->ignore($this->route('video')),
            ],
            'description' => ['nullable', 'string'],
            'source_type' => ['required', Rule::in(['youtube', 'upload'])],
            'video_url' => ['required_if:source_type,youtube', 'nullable', 'url'],
            'video_file' => [
                'required_if:source_type,upload',
                'nullable',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'max:51200',
            ],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug') && $this->filled('title')) {
            $this->merge(['slug' => Str::slug($this->string('title')->toString())]);
        }

        $this->merge(['is_published' => $this->boolean('is_published')]);
    }
}
