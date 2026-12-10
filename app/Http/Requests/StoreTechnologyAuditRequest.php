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
        $email = strtolower(trim((string) $this->input('email', '')));
        $domain = str_contains($email, '@') ? substr($email, strpos($email, '@') + 1) : '';
        $freeDomains = ['gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.co.uk', 'outlook.com', 'hotmail.com', 'hotmail.co.uk', 'icloud.com', 'live.com', 'aol.com'];
        $isBusinessDomain = $domain !== '' && ! in_array($domain, $freeDomains, true) && str_contains($domain, '.');

        $website = trim((string) $this->input('website', ''));
        if ($website !== '' && ! preg_match('#^https?://#i', $website)) {
            $website = 'https://' . $website;
        } elseif ($website === '') {
            $website = $isBusinessDomain ? 'https://' . $domain : 'https://pending-website-review.co.uk';
        }

        $companyName = trim((string) $this->input('company_name', ''));
        if ($companyName === '') {
            if ($isBusinessDomain) {
                $root = explode('.', $domain)[0];
                $companyName = ucwords(str_replace(['-', '_'], ' ', $root));
            } else {
                $companyName = 'UK SME Prospect';
            }
        }

        $sessionFocus = trim((string) $this->input('session_focus', ''));
        $industry = trim((string) $this->input('industry', ''));
        if ($industry === '') {
            $industry = $sessionFocus !== '' ? $sessionFocus : 'Free 30-min technology audit';
        }

        $mainChallenge = trim((string) $this->input('main_challenge', ''));
        if ($mainChallenge === '') {
            $mainChallenge = 'Requested ' . ($sessionFocus !== '' ? $sessionFocus : 'Free 30-min technology audit') . ' — bottlenecks to be mapped on discovery call.';
        }

        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'email' => $email,
            'company_name' => $companyName,
            'website' => $website,
            'industry' => $industry,
            'company_size' => trim((string) $this->input('company_size', '')),
            'session_focus' => $sessionFocus ?: null,
            'slot_day' => trim((string) $this->input('slot_day', '')) ?: null,
            'slot_time' => trim((string) $this->input('slot_time', '')) ?: null,
            'source_page' => trim((string) $this->input('source_page', '')) ?: null,
            'main_challenge' => $mainChallenge,
            'additional_message' => trim((string) $this->input('additional_message', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $allowedIndustries = array_merge(config('nexteck.industries', []), [
            'Free 30-min technology audit',
            'Rova 3-track engine demo',
            'Both audit + Rova walkthrough',
            'Pending Audit Review',
        ]);

        $allowedSizes = array_merge(config('nexteck.company_sizes', []), [
            '10–25 staff (UK SME)',
            '26–100 staff (UK SME)',
            'B2B Marketing Agency',
            'In-House Growth Team',
        ]);

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'website' => ['required', 'url', 'max:255'],
            'industry' => ['required', 'string', Rule::in($allowedIndustries)],
            'company_size' => ['required', 'string', Rule::in($allowedSizes)],
            'session_focus' => ['nullable', 'string', 'max:120'],
            'slot_day' => ['nullable', 'string', 'max:40'],
            'slot_time' => ['nullable', 'string', 'max:40'],
            'source_page' => ['nullable', 'string', 'max:40'],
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
