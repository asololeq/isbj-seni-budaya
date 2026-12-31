<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArtworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imageRule = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'title' => ['required', 'string', 'max:255'],
            'artist_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'medium' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:2100'],
            'description' => ['nullable', 'string'],
            'image' => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'in:published,draft'],
        ];
    }
}
