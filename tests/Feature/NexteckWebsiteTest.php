<?php

namespace Tests\Feature;

use App\Mail\AuditRequestAcknowledgement;
use App\Mail\AuditRequestNotification;
use App\Mail\ContactEnquiryAcknowledgement;
use App\Mail\ContactEnquiryNotification;
use App\Models\Contact;
use App\Models\TechnologyAuditRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NexteckWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_and_sitemap_load_successfully(): void
    {
        $urls = [
            '/' => "AI that only speaks won't win your pipeline.",
            '/how-it-works' => 'AI does the heavy lifting. Humans hold the steering wheel.',
            '/capabilities' => 'Built for output. Guarded by human judgment.',
            '/outbound-lead-generation' => 'What Is Outbound Lead Generation?',
            '/inbound-marketing' => 'Earn Attention by Being Genuinely Useful',
            '/seo-ai-visibility' => 'SEO, AEO and GEO Explained Without Jargon',
            '/seo-geo-aeo-aio-sxo' => 'SEO, GEO, AEO, AIO & SXO Services',
            '/lead-conversion' => 'Turn Website Interest Into Meaningful Sales Conversations',
            '/technology-audit' => 'Book your 30-minute audit or Rova demo.',
            '/about' => 'Nexteck Consulting Ltd',
            '/contact' => 'Send a Business Enquiry',
            '/privacy-policy' => 'Privacy Policy & Data Security',
            '/terms-and-conditions' => 'Terms & Conditions',
        ];

        foreach ($urls as $url => $expectedText) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee($expectedText, ! str_contains($expectedText, "'"));
        }

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee('/technology-audit', false);
        $sitemap->assertSee('/seo-geo-aeo-aio-sxo', false);

        $this->assertFileExists(public_path('robots.txt'));
        $this->assertFileExists(public_path('llms.txt'));
    }

    public function test_database_setup_route_runs_directly_and_bootstraps_admin(): void
    {
        $response = $this->get('/setup-database');
        $response->assertOk();
        $response->assertSee('Database setup completed successfully', false);

        $this->assertDatabaseHas('users', [
            'email' => config('nexteck.admin_email'),
            'is_admin' => 1,
        ]);

        config(['nexteck.db_setup_enabled' => false]);
        $this->get('/setup-database')->assertStatus(403);
    }

    public function test_contact_form_validates_saves_sends_emails_and_blocks_duplicates_and_honeypot(): void
    {
        config(['nexteck.notification_email' => 'info@nexteck.co.uk,phil.andreson@nexteck.uk']);
        Mail::fake();

        $payload = [
            'name' => 'Alice Bennett',
            'email' => 'alice@example.co.uk',
            'company_name' => 'Bennett Logistics Ltd',
            'phone' => '+44 20 7946 0001',
            'website' => 'bennettlogistics.co.uk',
            'service' => 'Outbound Lead Generation',
            'message' => 'We want a structured outbound campaign for UK operations directors.',
            'website_hp' => '',
        ];

        $response = $this->post('/contact', $payload);
        $response->assertRedirect('/contact#contact-form-section');
        $response->assertSessionHas('enquiry_success');

        $this->assertDatabaseHas('contacts', [
            'email' => 'alice@example.co.uk',
            'company_name' => 'Bennett Logistics Ltd',
            'website' => 'https://bennettlogistics.co.uk',
            'status' => 'New',
        ]);

        Mail::assertSent(ContactEnquiryNotification::class, fn ($mail) => $mail->hasTo('info@nexteck.co.uk'));
        Mail::assertSent(ContactEnquiryNotification::class, fn ($mail) => $mail->hasTo('phil.andreson@nexteck.uk'));
        Mail::assertSent(ContactEnquiryAcknowledgement::class, fn ($mail) => $mail->hasTo('alice@example.co.uk'));

        // Duplicate submission within 10 minutes is blocked gracefully
        $dup = $this->post('/contact', $payload);
        $dup->assertSessionHas('enquiry_warning');
        $this->assertSame(1, Contact::count());

        // Honeypot rejection
        $spam = $this->post('/contact', array_merge($payload, [
            'email' => 'bot@spam.example',
            'website_hp' => 'http://spam.example',
        ]));
        $spam->assertSessionHasErrors('website_hp');
        $this->assertSame(1, Contact::count());
    }

    public function test_contact_form_still_saves_if_mail_transport_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP unreachable'));

        $response = $this->post('/contact', [
            'name' => 'Mark Taylor',
            'email' => 'mark@example.co.uk',
            'company_name' => 'Taylor Engineering',
            'service' => 'Inbound Marketing',
            'message' => 'Looking for support with LinkedIn and website conversion.',
        ]);

        $response->assertRedirect('/contact#contact-form-section');
        $response->assertSessionHas('enquiry_success');
        $this->assertDatabaseHas('contacts', ['email' => 'mark@example.co.uk']);
    }

    public function test_technology_audit_form_validates_and_stores_submission(): void
    {
        config(['nexteck.notification_email' => 'info@nexteck.co.uk,phil.andreson@nexteck.uk']);
        Mail::fake();

        $payload = [
            'name' => 'David Patel',
            'email' => 'david@patelmanufacturing.co.uk',
            'company_name' => 'Patel Manufacturing',
            'website' => 'patelmanufacturing.co.uk',
            'industry' => 'Manufacturing & Engineering',
            'company_size' => '26–50 employees',
            'main_challenge' => 'Our website gets visits but very few enquiry calls are booked.',
            'additional_message' => 'Looking to start this quarter.',
            'company_fax_hp' => '',
        ];

        $response = $this->post('/technology-audit', $payload);
        $response->assertRedirect('/technology-audit#audit-form-section');
        $response->assertSessionHas('audit_success');

        $this->assertDatabaseHas('technology_audit_requests', [
            'email' => 'david@patelmanufacturing.co.uk',
            'website' => 'https://patelmanufacturing.co.uk',
            'status' => 'New',
        ]);

        Mail::assertSent(AuditRequestNotification::class, fn ($mail) => $mail->hasTo('info@nexteck.co.uk'));
        Mail::assertSent(AuditRequestNotification::class, fn ($mail) => $mail->hasTo('phil.andreson@nexteck.uk'));
        Mail::assertSent(AuditRequestAcknowledgement::class, fn ($mail) => $mail->hasTo('david@patelmanufacturing.co.uk'));
    }

    public function test_rova_simplified_audit_booking_wizard_stores_slot_and_brief(): void
    {
        Mail::fake();

        $wizardPayload = [
            'name' => 'Alex Morgan',
            'email' => 'alex@hartwell-logistics.co.uk',
            'company_size' => '26–100 staff (UK SME)',
            'session_focus' => 'Free 30-min technology audit',
            'slot_day' => 'Fri 11 Dec',
            'slot_time' => '14:30 GMT',
            'main_challenge' => 'Outbound sequences feel generic and risk our brand tone.',
            'company_fax_hp' => '',
        ];

        $response = $this->followingRedirects()->post('/technology-audit', $wizardPayload);
        $response->assertOk();
        $response->assertSee('BOOKING CONFIRMED');
        $response->assertSee('Fri 11 Dec at 14:30 GMT');
        $response->assertSee('ROVA AI PRE-CALL BRIEF');

        $this->assertDatabaseHas('technology_audit_requests', [
            'email' => 'alex@hartwell-logistics.co.uk',
            'company_name' => 'Hartwell Logistics',
            'website' => 'https://hartwell-logistics.co.uk',
            'company_size' => '26–100 staff (UK SME)',
            'status' => 'New',
        ]);

        $homePayload = [
            'name' => 'Sarah Jones',
            'email' => 'sarah@thamesprecision.co.uk',
            'company_size' => '10–25 staff (UK SME)',
            'session_focus' => 'Rova 3-track engine demo',
            'source_page' => 'home',
            'main_challenge' => '',
            'company_fax_hp' => '',
        ];

        $homeResponse = $this->post('/technology-audit', $homePayload);
        $homeResponse->assertRedirect(route('home') . '#book-audit');
        $homeResponse->assertSessionHas('audit_success');
        $this->assertDatabaseHas('technology_audit_requests', [
            'email' => 'sarah@thamesprecision.co.uk',
            'company_name' => 'Thamesprecision',
            'status' => 'New',
        ]);
    }

    public function test_admin_routes_are_protected_and_support_management_and_csv_export(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/contacts')->assertRedirect('/admin/login');
        $this->get('/admin/audit-requests')->assertRedirect('/admin/login');

        $nonAdmin = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('secret123'),
            'is_admin' => false,
        ]);

        $this->actingAs($nonAdmin)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/login');

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@nexteck.co.uk',
            'password' => Hash::make('secret123'),
            'is_admin' => true,
        ]);

        $contact = Contact::create([
            'name' => 'Emma Green',
            'email' => 'emma@greenconsulting.co.uk',
            'company_name' => 'Green Consulting',
            'service' => 'Lead Conversion Optimisation',
            'message' => 'Interested in improving conversion rates.',
            'status' => 'New',
        ]);

        $audit = TechnologyAuditRequest::create([
            'name' => 'Oliver Hughes',
            'email' => 'oliver@hugheslogistics.co.uk',
            'company_name' => 'Hughes Logistics',
            'website' => 'https://hugheslogistics.co.uk',
            'industry' => 'Logistics & Supply Chain',
            'company_size' => '51–100 employees',
            'main_challenge' => 'Need clearer inbound and outbound pipeline.',
            'status' => 'New',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Lead Pipeline Breakdown')
            ->assertSee('Contact Enquiries')
            ->assertSee('Emma Green')
            ->assertSee('Hughes Logistics');

        $this->actingAs($admin)->get('/admin/contacts')->assertOk()->assertSee('Emma Green');
        $this->actingAs($admin)->get('/admin/audit-requests')->assertOk()->assertSee('Hughes Logistics');

        $this->actingAs($admin)->patch("/admin/contacts/{$contact->id}", [
            'status' => 'In Progress',
            'admin_notes' => 'Scheduled discovery call for Tuesday.',
        ])->assertRedirect("/admin/contacts/{$contact->id}");

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'status' => 'In Progress',
            'admin_notes' => 'Scheduled discovery call for Tuesday.',
        ]);

        $this->actingAs($admin)->patch("/admin/audit-requests/{$audit->id}", [
            'status' => 'Contacted',
            'admin_notes' => 'Sent preliminary website observations.',
        ])->assertRedirect("/admin/audit-requests/{$audit->id}");

        $this->assertDatabaseHas('technology_audit_requests', [
            'id' => $audit->id,
            'status' => 'Contacted',
        ]);

        // Dynamic AJAX status update from Dashboard Approval Queue
        $this->actingAs($admin)->patchJson("/admin/contacts/{$contact->id}", [
            'status' => 'Converted',
        ])->assertOk()->assertJson([
            'ok' => true,
            'id' => $contact->id,
            'status' => 'Converted',
        ]);

        $this->actingAs($admin)->patchJson("/admin/audit-requests/{$audit->id}", [
            'status' => 'Converted',
        ])->assertOk()->assertJson([
            'ok' => true,
            'id' => $audit->id,
            'status' => 'Converted',
        ]);

        $csvContacts = $this->actingAs($admin)->get('/admin/contacts/export');
        $csvContacts->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvContacts->headers->get('Content-Type'));

        $csvAudits = $this->actingAs($admin)->get('/admin/audit-requests/export');
        $csvAudits->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvAudits->headers->get('Content-Type'));
    }
}
