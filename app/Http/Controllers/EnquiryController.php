<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\StoreTechnologyAuditRequest;
use App\Mail\AuditRequestAcknowledgement;
use App\Mail\AuditRequestNotification;
use App\Mail\ContactEnquiryAcknowledgement;
use App\Mail\ContactEnquiryNotification;
use App\Models\Contact;
use App\Models\TechnologyAuditRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function storeContact(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hash = hash('sha256', implode('|', [
            'contact',
            strtolower($data['email']),
            strtolower($data['company_name']),
            $data['service'],
            substr(trim($data['message']), 0, 200),
        ]));

        $duplicate = Contact::where('submission_hash', $hash)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('enquiry_warning', 'We already received this exact enquiry a moment ago. Our team will be in touch shortly.');
        }

        try {
            $contact = Contact::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'company_name' => $data['company_name'],
                'phone' => $data['phone'] ?? null,
                'website' => $data['website'] ?? null,
                'service' => $data['service'],
                'message' => $data['message'],
                'status' => 'New',
                'ip_address' => $request->ip(),
                'submission_hash' => $hash,
            ]);
        } catch (Throwable $e) {
            Log::error('Contact enquiry database save failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('enquiry_error', 'We could not save your enquiry right now due to a system issue. Please try again or email us directly at ' . config('nexteck.contact_email') . '.');
        }

        // Database record is saved; send notifications without blocking success if mail fails
        foreach ($this->adminRecipients() as $adminEmail) {
            $this->sendMailSafely(
                $adminEmail,
                new ContactEnquiryNotification($contact),
                'Contact notification email failed for ' . $adminEmail
            );
        }
        $this->sendMailSafely(
            $contact->email,
            new ContactEnquiryAcknowledgement($contact),
            'Contact acknowledgement email failed'
        );

        return redirect()
            ->to(route('contact') . '#contact-form-section')
            ->with('enquiry_success', 'Thank you, ' . $contact->name . '. Your enquiry has been saved and our team will respond within one business day.');
    }

    public function storeAudit(StoreTechnologyAuditRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hash = hash('sha256', implode('|', [
            'audit',
            strtolower($data['email']),
            strtolower($data['company_name']),
            strtolower($data['website']),
            substr(trim($data['main_challenge']), 0, 200),
        ]));

        $duplicate = TechnologyAuditRequest::where('submission_hash', $hash)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('audit_warning', 'We already received this technology audit request a few minutes ago. Our team is reviewing your details.');
        }

        try {
            $audit = TechnologyAuditRequest::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'company_name' => $data['company_name'],
                'website' => $data['website'],
                'industry' => $data['industry'],
                'company_size' => $data['company_size'],
                'main_challenge' => $data['main_challenge'],
                'additional_message' => $data['additional_message'] ?? null,
                'status' => 'New',
                'ip_address' => $request->ip(),
                'submission_hash' => $hash,
            ]);
        } catch (Throwable $e) {
            Log::error('Technology audit request database save failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('audit_error', 'We could not save your audit request right now due to a system issue. Please try again or email ' . config('nexteck.contact_email') . '.');
        }

        foreach ($this->adminRecipients() as $adminEmail) {
            $this->sendMailSafely(
                $adminEmail,
                new AuditRequestNotification($audit),
                'Audit notification email failed for ' . $adminEmail
            );
        }
        $this->sendMailSafely(
            $audit->email,
            new AuditRequestAcknowledgement($audit),
            'Audit acknowledgement email failed'
        );

        return redirect()
            ->to(route('technology-audit') . '#audit-form-section')
            ->with('audit_success', 'Thank you, ' . $audit->name . '. Your Free Technology Audit request for ' . $audit->company_name . ' has been received. We will review your website and follow up within one business day.')
            ->with('audit_booked_brief', [
                'name' => $audit->name,
                'company_name' => $audit->company_name,
                'company_size' => $audit->company_size,
                'industry' => $audit->industry,
                'main_challenge' => $audit->main_challenge,
                'additional_message' => $audit->additional_message,
            ]);
    }

    /**
     * Parse one or more comma-separated admin notification addresses.
     *
     * @return array<int, string>
     */
    private function adminRecipients(): array
    {
        $raw = (string) config('nexteck.notification_email', '');
        $parts = array_map('trim', explode(',', $raw));

        return array_values(array_unique(array_filter(
            $parts,
            fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        )));
    }

    private function sendMailSafely(string $recipient, object $mailable, string $logLabel): void
    {
        try {
            Mail::to($recipient)->send($mailable);
        } catch (Throwable $e) {
            Log::warning($logLabel . ': ' . $e->getMessage());
        }
    }
}
