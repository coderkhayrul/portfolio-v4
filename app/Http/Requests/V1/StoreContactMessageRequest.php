<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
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
            'source' => ['nullable', 'string', 'in:home_contact,contact,hire'],
            'source_page' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'service' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:180'],
            'budget' => ['nullable', 'string', 'max:60'],
            'message' => ['required_without:description', 'nullable', 'string', 'min:5', 'max:5000'],
            'description' => ['required_without:message', 'nullable', 'string', 'min:5', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip', 'max:5120'],
            'brief' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip', 'max:5120'],
            // Hire-me structured fields
            'engagement' => ['nullable', 'string', 'in:project,retainer,contract'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'max:100'],
            'project_name' => ['nullable', 'string', 'max:180'],
            'project_type' => ['nullable', 'string', 'max:120'],
            'have' => ['nullable', 'array'],
            'have.*' => ['string', 'max:100'],
            'reference' => ['nullable', 'url', 'max:255'],
            'timeline' => ['nullable', 'string', 'max:80'],
            'start_date' => ['nullable', 'date'],
            'company' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:100'],
            'referral_source' => ['nullable', 'string', 'max:100'],
            'contact_pref' => ['nullable', 'string', 'max:60'],
            'consent' => ['sometimes', 'boolean'],
            'website' => ['nullable', 'max:0'],
        ];
    }
}
