<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'seo_default_title' => ['nullable', 'string', 'max:180'],
            'seo_default_description' => ['nullable', 'string', 'max:500'],
            'pages' => ['nullable', 'array'],
            'pages.*.slug' => ['required_with:pages', 'string', 'exists:pages,slug'],
            'pages.*.meta_title' => ['nullable', 'string', 'max:180'],
            'pages.*.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
