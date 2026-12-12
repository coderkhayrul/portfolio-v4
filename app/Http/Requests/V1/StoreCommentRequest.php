<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'body' => ['required', 'string', 'min:3', 'max:3000'],
            'website' => ['nullable', 'max:0'],
        ];
    }
}
