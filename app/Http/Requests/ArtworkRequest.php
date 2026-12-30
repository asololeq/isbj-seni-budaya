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
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'medium' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'digits:4'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_featured' => ['boolean'],
            'status' => ['required', 'in:published,draft'],
        ];
    }
}
