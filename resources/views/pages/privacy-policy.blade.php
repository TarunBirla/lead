@extends('layouts.app')

@section('title', 'Privacy Policy & Data Security | Nexteck Consulting Ltd')
@section('meta_description', 'Privacy Policy for Nexteck Consulting Ltd explaining how we protect corporate client data under UK GDPR and bilateral NDAs.')
@section('canonical', route('privacy-policy'))

@section('content')
<section class="nx-page-banner py-5">
    <div class="container">
        @include('partials.breadcrumbs', ['items' => [['label' => 'Privacy Policy', 'url' => route('privacy-policy')]]])
        <span class="nx-eyebrow mb-3">LEGAL &amp; DATA PROTECTION</span>
        <h1 class="nx-page-title mb-2">Privacy Policy &amp; Data Security</h1>
        <p class="nx-lead mb-0" style="max-width:65ch;">
            How {{ config('nexteck.legal_name') }} collects, processes, and safeguards corporate client data and enquiry inputs under UK GDPR.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="nx-card p-4 p-md-5">
                    <div class="nx-example-box mb-4">
                        <strong>Summary:</strong> Diagnostic assessments, enquiry details, process notes, and commercial metrics shared with {{ config('nexteck.brand_name') }} are treated under strict confidentiality. We never sell, licence, or monetise client data.
                    </div>

                    <h2 class="h4 fw-bold mt-4 mb-2">1. Company Identity &amp; Data Controller</h2>
                    <p class="text-secondary">
                        This privacy notice applies to {{ config('nexteck.legal_name') }} ("Nexteck", "we", "our", or "us"), {{ config('nexteck.registration_notice') }} We act as the Data Controller under the UK Data Protection Act 2018 and the UK General Data Protection Regulation (UK GDPR). For any enquiries regarding data protection or confidentiality, please contact our team at <a href="mailto:{{ config('nexteck.contact_email') }}">{{ config('nexteck.contact_email') }}</a>.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">2. Information We Collect</h2>
                    <p class="text-secondary mb-2">When you interact with our website, request a consultation, or submit a Free Technology Audit request, we collect:</p>
                    <ul class="text-secondary">
                        <li><strong>Identity Data:</strong> Full name and company name.</li>
                        <li><strong>Contact Data:</strong> Business email address, telephone number (where provided), and website URL.</li>
                        <li><strong>Enquiry &amp; Operational Inputs:</strong> Industry, company size, service interest, main business challenge, and notes provided in our forms.</li>
                        <li><strong>Technical Data:</strong> Internet protocol (IP) address and request metadata collected strictly for security monitoring, rate limiting, and spam prevention.</li>
                    </ul>

                    <h2 class="h4 fw-bold mt-4 mb-2">3. How We Use Your Information</h2>
                    <p class="text-secondary mb-2">We process your information on the basis of legitimate commercial interest and pre-contractual requests:</p>
                    <ul class="text-secondary">
                        <li>To prepare and deliver your Free Technology Audit observations and recommendations.</li>
                        <li>To respond to business enquiries and schedule discovery consultations.</li>
                        <li>To send confirmation emails acknowledging your request.</li>
                        <li>To uphold website security and prevent automated form abuse.</li>
                    </ul>

                    <h2 class="h4 fw-bold mt-4 mb-2">4. Mutual Non-Disclosure &amp; Client Ownership</h2>
                    <p class="text-secondary">
                        We recognise that reviewing internal business processes involves commercially sensitive details. Where required prior to sharing proprietary documentation or system access, we execute a mutual Non-Disclosure Agreement (NDA). Bespoke deliverables created for a client engagement remain the property of the client in accordance with the signed project agreement.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">5. Data Retention &amp; Deletion</h2>
                    <p class="text-secondary">
                        We retain enquiry and engagement data only for as long as necessary to fulfil the purposes of the communication or advisory engagement, and to satisfy applicable statutory obligations.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">6. Your Statutory Rights</h2>
                    <p class="text-secondary mb-0">
                        Under UK GDPR, you have the right to request access to your personal data, rectify inaccuracies, request erasure, or object to processing. To exercise any of these rights, please email <a href="mailto:{{ config('nexteck.contact_email') }}">{{ config('nexteck.contact_email') }}</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
