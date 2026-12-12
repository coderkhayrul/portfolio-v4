<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveRepositoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'language' => ['nullable', 'string', 'max:60'],
            'language_color' => ['nullable', 'string', 'max:20'],
            'stars' => ['nullable', 'integer', 'min:0'],
            'forks' => ['nullable', 'integer', 'min:0'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_visible' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'repo_updated_at' => ['nullable', 'date'],
        ];
    }
}
