<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTechnologyAuditRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $website = trim((string) $this->input('website', ''));
        if ($website !== '' && ! preg_match('#^https?://#i', $website)) {
            $website = 'https://' . $website;
        }

        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
            'company_name' => trim((string) $this->input('company_name', '')),
            'website' => $website,
            'industry' => trim((string) $this->input('industry', '')),
            'company_size' => trim((string) $this->input('company_size', '')),
            'main_challenge' => trim((string) $this->input('main_challenge', '')),
            'additional_message' => trim((string) $this->input('additional_message', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'website' => ['required', 'url', 'max:255'],
            'industry' => ['required', 'string', Rule::in(config('nexteck.industries'))],
            'company_size' => ['required', 'string', Rule::in(config('nexteck.company_sizes'))],
            'main_challenge' => ['required', 'string', 'min:8', 'max:2500'],
            'additional_message' => ['nullable', 'string', 'max:3000'],
            // Honeypot field must remain empty
            'company_fax_hp' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'company_fax_hp.max' => 'Your submission could not be verified. Please try again.',
            'website.url' => 'Please enter a valid company website URL (for example, https://yourcompany.co.uk).',
            'main_challenge.min' => 'Please describe your main challenge in a few words so our team can review your setup properly.',
        ];
    }
}
