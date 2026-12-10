@extends('layouts.app')

@section('title', 'Terms & Conditions | Nexteck Consulting Ltd')
@section('meta_description', 'Website terms and conditions for Nexteck Consulting Ltd.')
@section('canonical', route('terms-and-conditions'))

@section('content')
<section class="nx-page-banner py-5">
    <div class="container">
        @include('partials.breadcrumbs', ['items' => [['label' => 'Terms & Conditions', 'url' => route('terms-and-conditions')]]])
        <span class="nx-eyebrow mb-3">LEGAL TERMS</span>
        <h1 class="nx-page-title mb-2">Terms &amp; Conditions</h1>
        <p class="nx-lead mb-0" style="max-width:65ch;">
            General terms governing use of this website operated by {{ config('nexteck.legal_name') }}.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="nx-card p-4 p-md-5">
                    <h2 class="h4 fw-bold mb-2">1. About These Terms</h2>
                    <p class="text-secondary">
                        These Terms &amp; Conditions govern your access to and use of this website, operated by {{ config('nexteck.legal_name') }} ({{ config('nexteck.headquarters') }}). By browsing or submitting an enquiry through this website, you agree to comply with these terms.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">2. Website Information &amp; No Automatic Contract</h2>
                    <p class="text-secondary">
                        Information published on this website — including descriptions of outbound lead generation, inbound marketing, SEO/AEO/GEO practices, conversion consulting, and free technology audits — is provided for general business information. Submitting a contact form or technology audit request does not form a binding services contract; paid engagements are governed by a separate written statement of work agreed by both parties.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">3. No Guaranteed Search Rankings or Commercial Outcomes</h2>
                    <p class="text-secondary">
                        Search engine algorithms, third-party social platforms, and AI answer systems operate independently and change continuously. Accordingly, {{ config('nexteck.brand_name') }} does not warrant or guarantee specific search rankings, traffic volumes, AI citations, or revenue outcomes from website use or advisory discussions.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">4. Acceptable Use</h2>
                    <p class="text-secondary">
                        You must not use this website or its enquiry forms to transmit unlawful, misleading, automated spam, or malicious content, or attempt to gain unauthorised access to administrative endpoints or underlying systems.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">5. Intellectual Property</h2>
                    <p class="text-secondary">
                        All website copy, custom diagrams, branding, and layout materials on this site belong to or are licensed by {{ config('nexteck.legal_name') }}. You may view pages for normal business evaluation, but you may not republish or commercially redistribute site materials without prior written permission.
                    </p>

                    <h2 class="h4 fw-bold mt-4 mb-2">6. Governing Law &amp; Contact</h2>
                    <p class="text-secondary mb-0">
                        These terms are governed by the laws of England and Wales. Questions regarding these terms may be sent to <a href="mailto:{{ config('nexteck.contact_email') }}">{{ config('nexteck.contact_email') }}</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
