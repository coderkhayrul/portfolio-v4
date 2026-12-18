<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendSubscriberNewsletterRequest extends FormRequest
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
            'recipient_mode' => ['required', 'string', Rule::in(['individual', 'all'])],
            'subscriber_id' => ['required_if:recipient_mode,individual', 'nullable', 'integer', 'exists:subscribers,id'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'url', 'max:255'],
        ];
    }
}
