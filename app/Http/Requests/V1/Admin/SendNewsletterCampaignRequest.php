<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendNewsletterCampaignRequest extends FormRequest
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
            'subject' => ['required', 'string', 'max:200'],
            'post_id' => ['nullable', 'integer', 'exists:posts,id'],
            'body' => ['required', 'string', 'min:5', 'max:20000'],
            'scheduled_at' => ['nullable', 'date'],
        ];
    }
}
