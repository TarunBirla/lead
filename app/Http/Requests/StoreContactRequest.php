<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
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
            'phone' => trim((string) $this->input('phone', '')) ?: null,
            'website' => $website ?: null,
            'service' => trim((string) $this->input('service', '')),
            'message' => trim((string) $this->input('message', '')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:255'],
            'service' => ['required', 'string', Rule::in(config('nexteck.services'))],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            // Honeypot field must remain empty
            'website_hp' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'website_hp.max' => 'Your submission could not be verified. Please try again.',
            'website.url' => 'Please enter a valid website address (for example, https://yourcompany.co.uk).',
            'message.min' => 'Please share a brief overview of at least 10 characters so we can prepare a helpful reply.',
        ];
    }
}
