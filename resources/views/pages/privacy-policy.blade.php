@extends('layouts.app')

@section('title', 'Privacy Policy & Data Security | Nexteck Consulting Ltd')
@section('meta_description', 'Privacy Policy for Nexteck Consulting Ltd explaining how we protect corporate client data under UK GDPR and bilateral NDAs.')
@section('canonical', route('privacy-policy'))

@section('content')
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        @include('partials.breadcrumbs', ['items' => [['label' => 'Privacy Policy', 'url' => route('privacy-policy')]]])
        <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">LEGAL &amp; DATA PROTECTION</span>
        <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface mb-gutter-sm">Privacy Policy &amp; Data Security</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant max-w-3xl">
            How {{ config('nexteck.legal_name') }} collects, processes, and safeguards corporate client data and enquiry inputs under UK GDPR.
        </p>
    </div>
</section>

<section class="bg-light-surface">
    <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <article class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant border-l-4 border-l-light-secondary font-body text-body-sm text-light-on-surface">
                <strong>Summary:</strong> Diagnostic assessments, enquiry details, process notes, and commercial metrics shared with {{ config('nexteck.brand_name') }} are treated under strict confidentiality. We never sell, licence, or monetise client data.
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">1. Company Identity &amp; Data Controller</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    This privacy notice applies to {{ config('nexteck.legal_name') }} (&#34;Nexteck&#34;, &#34;we&#34;, &#34;our&#34;, or &#34;us&#34;), {{ config('nexteck.registration_notice') }} We act as the Data Controller under the UK Data Protection Act 2018 and the UK General Data Protection Regulation (UK GDPR). For any enquiries regarding data protection or confidentiality, please contact our team at <a href="mailto:{{ config('nexteck.contact_email') }}" class="text-light-primary underline">{{ config('nexteck.contact_email') }}</a>.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">2. Information We Collect</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-xs">When you interact with our website, request a consultation, or submit a Free Technology Audit request, we collect:</p>
                <ul class="list-disc pl-5 flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                    <li><strong class="text-light-on-surface">Identity Data:</strong> Full name and company name.</li>
                    <li><strong class="text-light-on-surface">Contact Data:</strong> Business email address, telephone number (where provided), and website URL.</li>
                    <li><strong class="text-light-on-surface">Enquiry &amp; Operational Inputs:</strong> Industry, company size, service interest, main business challenge, and notes provided in our forms.</li>
                    <li><strong class="text-light-on-surface">Technical Data:</strong> Internet protocol (IP) address and request metadata collected strictly for security monitoring, rate limiting, and spam prevention.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">3. How We Use Your Information</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-xs">We process your information on the basis of legitimate commercial interest and pre-contractual requests:</p>
                <ul class="list-disc pl-5 flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                    <li>To prepare and deliver your Free Technology Audit observations and recommendations.</li>
                    <li>To respond to business enquiries and schedule discovery consultations.</li>
                    <li>To send confirmation emails acknowledging your request.</li>
                    <li>To uphold website security and prevent automated form abuse.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">4. Mutual Non-Disclosure &amp; Client Ownership</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    We recognise that reviewing internal business processes involves commercially sensitive details. Where required prior to sharing proprietary documentation or system access, we execute a mutual Non-Disclosure Agreement (NDA). Bespoke deliverables created for a client engagement remain the property of the client in accordance with the signed project agreement.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">5. Data Retention &amp; Deletion</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    We retain enquiry and engagement data only for as long as necessary to fulfil the purposes of the communication or advisory engagement, and to satisfy applicable statutory obligations.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">6. Your Statutory Rights</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Under UK GDPR, you have the right to request access to your personal data, rectify inaccuracies, request erasure, or object to processing. To exercise any of these rights, please email <a href="mailto:{{ config('nexteck.contact_email') }}" class="text-light-primary underline">{{ config('nexteck.contact_email') }}</a>.
                </p>
            </div>
        </article>
    </div>
</section>
@endsection
