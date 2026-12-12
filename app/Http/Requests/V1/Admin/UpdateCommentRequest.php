<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'is_approved' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', Rule::in(['pending', 'approved', 'spam', 'trash'])],
            'body' => ['sometimes', 'string', 'min:3', 'max:3000'],
        ];
    }
}
