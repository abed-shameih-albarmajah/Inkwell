<?php

namespace App\Http\Requests;

use App\Rules\UniqueCaseInsensitive;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize input before validation runs.
     * Trimming here means both validation and the controller see the clean value.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim($this->input('title', '')),
        ]);
    }

    public function rules(): array
    {
        // On update, $this->route('post') is the bound Post model.
        // On create, it is null — ignoreId: null is a no-op in the rule.
        $post = $this->route('post');

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('posts', 'title')->ignore($post?->id),
            ],
            'description'  => ['required', 'string'],
            'image'        => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.file'  => 'Please choose a valid image file to upload.',
            'image.mimes' => 'This file type is not supported. Please upload a PNG, JPG, JPEG, or WEBP image.',
            'image.max'   => 'The image must be 2 MB or smaller.',
        ];
    }
}
