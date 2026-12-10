@extends('layouts.app')

@section('title', 'Terms & Conditions | Nexteck Consulting Ltd')
@section('meta_description', 'Website terms and conditions for Nexteck Consulting Ltd.')
@section('canonical', route('terms-and-conditions'))

@section('content')
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        @include('partials.breadcrumbs', ['items' => [['label' => 'Terms & Conditions', 'url' => route('terms-and-conditions')]]])
        <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">LEGAL TERMS</span>
        <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface mb-gutter-sm">Terms &amp; Conditions</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant max-w-3xl">
            General terms governing use of this website operated by {{ config('nexteck.legal_name') }}.
        </p>
    </div>
</section>

<section class="bg-light-surface">
    <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <article class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">1. About These Terms</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    These Terms &amp; Conditions govern your access to and use of this website, operated by {{ config('nexteck.legal_name') }} ({{ config('nexteck.headquarters') }}). By browsing or submitting an enquiry through this website, you agree to comply with these terms.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">2. Website Information &amp; No Automatic Contract</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Information published on this website — including descriptions of outbound lead generation, inbound marketing, SEO/AEO/GEO practices, conversion consulting, and free technology audits — is provided for general business information. Submitting a contact form or technology audit request does not form a binding services contract; paid engagements are governed by a separate written statement of work agreed by both parties.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">3. No Guaranteed Search Rankings or Commercial Outcomes</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Search engine algorithms, third-party social platforms, and AI answer systems operate independently and change continuously. Accordingly, {{ config('nexteck.brand_name') }} does not warrant or guarantee specific search rankings, traffic volumes, AI citations, or revenue outcomes from website use or advisory discussions.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">4. Acceptable Use</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    You must not use this website or its enquiry forms to transmit unlawful, misleading, automated spam, or malicious content, or attempt to gain unauthorised access to administrative endpoints or underlying systems.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">5. Intellectual Property</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    All website copy, custom diagrams, branding, and layout materials on this site belong to or are licensed by {{ config('nexteck.legal_name') }}. You may view pages for normal business evaluation, but you may not republish or commercially redistribute site materials without prior written permission.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">6. Governing Law &amp; Contact</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    These terms are governed by the laws of England and Wales. Questions regarding these terms may be sent to <a href="mailto:{{ config('nexteck.contact_email') }}" class="text-light-primary underline">{{ config('nexteck.contact_email') }}</a>.
                </p>
            </div>
        </article>
    </div>
</section>
@endsection
