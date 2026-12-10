@extends('layouts.app')

@section('title', 'Lead Conversion | Turn Website Visitors Into Qualified Calls — Nexteck')
@section('meta_description', 'Convert visitors into enquiries and customers: landing pages, clear contact forms, call booking, qualification, and structured follow-up.')
@section('canonical', route('lead-conversion'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Lead Conversion Optimisation",
    "provider": { "@type": "Organization", "name": "{{ config('nexteck.legal_name') }}" },
    "description": "End-to-end conversion architecture including high-clarity landing pages, contact forms, call booking flows, lead qualification, and timely follow-up.",
    "areaServed": "United Kingdom"
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'Lead Conversion', 'url' => route('lead-conversion')],
    ],
    'eyebrow' => 'LEAD CONVERSION',
    'title' => 'Turn Website Interest Into Meaningful Sales Conversations',
    'description' => 'Attracting visitors is only half the job. We help you turn clicks into qualified enquiries, booked discovery calls, clear proposals, and long-term clients.',
    'primaryText' => 'Audit Your Conversion Flow',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Contact Our Team',
    'secondaryUrl' => route('contact'),
    'image' => 'assets/images/services/lead-conversion.webp',
    'imageAlt' => 'Company founder engaged in a productive discovery call in a bright office',
    'badgeTitle' => '7-Stage Conversion Path',
    'badgeSubtitle' => 'Visitor to Customer, clearly mapped',
    'badgeIcon' => 'bi-funnel',
])

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">THE CONVERSION FUNNEL</span>
                <h2 class="nx-section-title mb-3">Visitor &rarr; Interest &rarr; Enquiry &rarr; Qualification &rarr; Discovery Call &rarr; Proposal &rarr; Customer</h2>
                <p class="nx-lead mb-0">
                    When any link in this chain is slow or confusing, good prospects quietly leave. Here is how Nexteck strengthens every stage.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up">
            <img src="{{ asset('assets/images/illustrations/conversion-funnel.svg') }}" alt="7-stage lead conversion funnel diagram from Visitor to Customer" loading="lazy">
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-laptop"></i></div>
                    <h3 class="nx-card-title mb-2">Website Conversion</h3>
                    <p class="text-secondary small mb-0">Every page answers three immediate questions for a visitor: what you do, who you help, and what helpful step they can take right now.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-layout-text-window-reverse"></i></div>
                    <h3 class="nx-card-title mb-2">Focused Landing Pages</h3>
                    <p class="text-secondary small mb-0">Email links, social bio links, and search articles direct prospects to a focused Free Technology Audit page — without distracting menus or dead ends.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-card-checklist"></i></div>
                    <h3 class="nx-card-title mb-2">Friction-Free Contact Forms</h3>
                    <p class="text-secondary small mb-0">Short, clear forms collect only the details needed to prepare a great response — validated properly and acknowledged straight away by email.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-calendar-check"></i></div>
                    <h3 class="nx-card-title mb-2">Discovery Call Booking</h3>
                    <p class="text-secondary small mb-0">Smooth scheduling with clear pre-call context so a 30-minute discovery call focuses on solving the customer's bottleneck rather than repeating basics.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-filter-circle"></i></div>
                    <h3 class="nx-card-title mb-2">Lead Qualification</h3>
                    <p class="text-secondary small mb-0">Understanding company size, industry, and urgency upfront ensures your leadership team spends time on opportunities that genuinely fit.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-lightning-charge"></i></div>
                    <h3 class="nx-card-title mb-2">Fast Follow-Up &amp; Sales Process</h3>
                    <p class="text-secondary small mb-0">Responding quickly makes a dramatic difference to booking rates. After the call, we send a clear one-page proposal outlining scope, value, and fixed next steps.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Let Us Review Your Current Enquiry Journey for Free',
    'text' => 'We will check your landing pages, forms, mobile layout, and response flow — and show you practical ways to turn more visitors into conversations.',
])
@endsection
