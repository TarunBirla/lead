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
    'eyebrow' => 'CONVERT · LEAD CONVERSION',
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
])

<section class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">
        <div class="max-w-4xl">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">THE CONVERSION FUNNEL</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-sm">
                Visitor &rarr; Interest &rarr; Enquiry &rarr; Qualification &rarr; Discovery Call &rarr; Proposal &rarr; Customer
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                When any link in this chain is slow or confusing, good prospects quietly leave. Here is how Nexteck strengthens every stage.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @php
                $stages = [
                    ['code' => '01 · CLARITY', 'icon' => 'laptop_mac', 'title' => 'Website Conversion', 'desc' => 'Every page answers three immediate questions for a visitor: what you do, who you help, and what helpful step they can take right now.'],
                    ['code' => '02 · SINGLE FOCUS', 'icon' => 'web', 'title' => 'Focused Landing Pages', 'desc' => 'Email links, social bio links, and search articles direct prospects to a focused Free Technology Audit page — without distracting menus or dead ends.'],
                    ['code' => '03 · FRICTION-FREE', 'icon' => 'fact_check', 'title' => 'Friction-Free Contact Forms', 'desc' => 'Short, clear forms collect only the details needed to prepare a great response — validated properly and acknowledged straight away by email.'],
                    ['code' => '04 · SCHEDULING', 'icon' => 'event_available', 'title' => 'Discovery Call Booking', 'desc' => 'Smooth scheduling with clear pre-call context so a 30-minute discovery call focuses on solving the customer\'s bottleneck rather than repeating basics.'],
                    ['code' => '05 · FIT CHECK', 'icon' => 'filter_alt', 'title' => 'Lead Qualification', 'desc' => 'Understanding company size, industry, and urgency upfront ensures your leadership team spends time on opportunities that genuinely fit.'],
                    ['code' => '06 · CLOSE', 'icon' => 'bolt', 'title' => 'Fast Follow-Up & Sales Process', 'desc' => 'Responding quickly makes a dramatic difference to booking rates. After the call, we send a clear one-page proposal outlining scope, value, and fixed next steps.'],
                ];
            @endphp
            @foreach ($stages as $s)
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">{{ $s['code'] }}</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">{{ $s['icon'] }}</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $s['title'] }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $s['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Let Us Review Your Current Enquiry Journey for Free',
    'text' => 'We will check your landing pages, forms, mobile layout, and response flow — and show you practical ways to turn more visitors into conversations.',
])
@endsection
