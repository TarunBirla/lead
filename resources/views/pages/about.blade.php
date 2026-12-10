@extends('layouts.app')

@section('title', 'About Nexteck | Business Growth & Technology Consulting')
@section('meta_description', 'Learn about Nexteck Consulting Ltd, our business growth philosophy, plain-English consulting approach, and focus on measurable improvement.')
@section('canonical', route('about'))

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'About Nexteck', 'url' => route('about')]],
    'eyebrow' => 'ABOUT NEXTECK · CONSULTING ARCHITECTURE',
    'title' => 'Practical Technology and Growth Strategy Built for Real Businesses',
    'description' => config('nexteck.legal_name') . ' is a London-based technology and business growth consultancy helping companies attract better leads, modernise workflows, and convert opportunities cleanly.',
    'primaryText' => 'Book Your Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Contact Our Team',
    'secondaryUrl' => route('contact'),
    'image' => 'assets/images/services/about-team.webp',
    'imageAlt' => 'Nexteck technology and growth consultants collaborating in a bright London office',
    'badgeTitle' => 'London, United Kingdom',
    'badgeSubtitle' => 'Serving UK, US & UAE businesses',
])

<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary">WHO WE ARE</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">
                    Bridging the Gap Between Business Strategy, Marketing, and Technology
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant">
                    Many business owners are caught between two unhelpful extremes: marketing agencies that chase clicks without understanding operations, and software vendors who speak in technical jargon.
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Nexteck brings both sides together. Whether we are structuring an outbound outreach sequence, refining your website for search and AI clarity, or auditing operational bottlenecks, everything is explained in plain English and tied directly to business conversations.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">track_changes</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Growth Philosophy</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Consistent growth comes from connected systems — clear positioning, reliable lead channels, and fast human follow-up.</p>
                </article>
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">memory</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Technology + Marketing</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">We align website engineering, structured data, CRM workflows, and outreach so nothing falls between departments.</p>
                </article>
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-secondary text-title-md" aria-hidden="true">trending_up</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Measurable Improvement</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Every week we measure real progress — delivery rates, meaningful replies, enquiries, and discovery calls booked.</p>
                </article>
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-secondary text-title-md" aria-hidden="true">verified_user</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Customer-Centric</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">You approve every email, post, and recommendation. Client intellectual property and confidentiality stay protected under mutual NDA.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="mb-gutter-lg">
            <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">WORKING STANDARDS</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">How We Work With Clients</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
            <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-headline-sm text-light-on-surface">Honest Advice</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">We never make unrealistic promises about search rankings, overnight virality, or guaranteed AI mentions. We focus on solid engineering and clear buyer communication.</p>
            </article>
            <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-headline-sm text-light-on-surface">Start Small, Prove Value</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Every relationship can start with a Free Technology Audit so you can test our thinking and clarity before committing to wider implementation.</p>
            </article>
            <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-headline-sm text-light-on-surface">Built for Decision-Makers</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">We work directly with founders, directors, and marketing leads across the UK, US, and UAE — keeping reporting concise and actionable.</p>
            </article>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
