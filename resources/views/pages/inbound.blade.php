@extends('layouts.app')

@section('title', 'Inbound Marketing | LinkedIn, Instagram & Educational Content — Nexteck')
@section('meta_description', 'Attract business owners organically with customer-focused LinkedIn and Instagram content, educational posts, and clear lead-capture paths.')
@section('canonical', route('inbound'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Inbound Marketing",
    "provider": { "@type": "Organization", "name": "{{ config('nexteck.legal_name') }}" },
    "description": "Customer-focused inbound marketing including LinkedIn marketing, Instagram marketing, educational content, website traffic growth, and lead capture.",
    "areaServed": "United Kingdom"
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'Inbound Marketing', 'url' => route('inbound')],
    ],
    'eyebrow' => 'TRACK B · INBOUND MARKETING',
    'title' => 'Attract Potential Customers Who Find and Trust You Naturally',
    'description' => 'Turn real business insights into LinkedIn posts, Instagram reels, and helpful guides that bring qualified decision-makers to your website week after week.',
    'primaryText' => 'Book Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Explore SEO & AI Visibility',
    'secondaryUrl' => route('seo-ai'),
    'image' => 'assets/images/services/inbound-marketing.webp',
    'imageAlt' => 'Marketing team planning social media content and reviewing engagement analytics',
    'badgeTitle' => 'Content That Compounds',
    'badgeSubtitle' => 'Built around real customer questions',
])

{{-- Overview + Core Principles --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">
        <div class="max-w-3xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-primary">WHAT IS INBOUND MARKETING?</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">Earn Attention by Being Genuinely Useful</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                Inbound marketing means publishing clear, honest answers to the exact problems your buyers are trying to solve — so instead of chasing everyone, interested business owners discover your expertise and come to you.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-primary">01 · REAL EXAMPLES</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Customer-Focused Content</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        We do not post vague motivational quotes. Every post is built from practical audit findings, real process improvements, cost comparisons, and mistakes business owners want to avoid.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-label text-label-sm text-light-primary block mb-1">EXAMPLE TOPIC</span>
                    <p class="font-body text-body-sm text-light-on-surface">&#34;3 simple reasons B2B website enquiries drop off before anyone books a call — and how to fix them in an afternoon.&#34;</p>
                </div>
            </article>

            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-secondary">02 · CONSISTENCY &amp; BOOST GUARD</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Consistent Social Media Strategy</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Publishing two strong, thoughtful posts each week builds steady visibility without burning out your team — and only posts that already earn real organic engagement are ever considered for paid boosting.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface">
                        <li>• You approve every post before it goes live</li>
                        <li>• Clear call-to-action pointing to your Technology Audit</li>
                        <li>• Zero automated spam DMs — real human replies only</li>
                    </ul>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 6 Inbound Capabilities --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="mb-gutter-xl">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">SYNERGY MODULES</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">Six Inbound &amp; Social Capabilities</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @php
                $caps = [
                    ['tag' => 'PLATFORM · B2B', 'title' => 'LinkedIn Marketing', 'desc' => 'Document carousels, checklists, and clear written insights designed for company founders, directors, and operations leaders scrolling their daily feed.'],
                    ['tag' => 'PLATFORM · VISUAL', 'title' => 'Instagram Marketing', 'desc' => 'Clean visual carousels and short explainer videos that break down business growth concepts in 45–60 seconds with a clear bio link to your audit page.'],
                    ['tag' => 'FORMAT · WALKTHROUGHS', 'title' => 'Educational Posts & Videos', 'desc' => 'Short walkthroughs showing "before and after" workflow clarity so non-technical owners immediately grasp what working with Nexteck feels like.'],
                    ['tag' => 'TRAFFIC · ROUTING', 'title' => 'Website Traffic', 'desc' => 'Bio links, pinned posts, and article excerpts guide curious social media readers onto dedicated service and audit pages on your website.'],
                    ['tag' => 'FUNNEL · CAPTURE', 'title' => 'Lead Capture', 'desc' => 'Instead of sending visitors to a generic homepage, every inbound link leads to a focused Free Technology Audit or Contact form with clear expectations.'],
                    ['tag' => '48–72H · MEASUREMENT', 'title' => 'Performance Measurement', 'desc' => 'After 48–72 hours we compare saves, comments, shares, and link clicks — identifying which topics resonate so future content keeps improving.'],
                ];
            @endphp
            @foreach ($caps as $c)
                <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-primary">{{ $c['tag'] }}</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $c['title'] }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $c['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Inbound FAQ --}}
<section class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-lg">Inbound Marketing FAQ</h2>
            <div class="nx-faq-group flex flex-col gap-gutter-sm">
                <div class="rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="true" data-faq-target="ib-faq-1">
                            <span class="font-headline text-headline-sm text-light-on-surface">How quickly does inbound marketing bring leads?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="ib-faq-1" class="px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant">
                        <p class="font-body text-body-md text-light-on-surface-variant">Inbound marketing takes longer to gain momentum than direct outbound outreach, typically building trust over weeks and months. That is why Nexteck pairs inbound content with outbound outreach for early conversations.</p>
                    </div>
                </div>
                <div class="rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="false" data-faq-target="ib-faq-2">
                            <span class="font-headline text-headline-sm text-light-on-surface">Should we boost every social media post with paid ads?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="ib-faq-2" class="hidden px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant">
                        <p class="font-body text-body-md text-light-on-surface-variant">No. We only recommend putting a small, capped budget behind posts that have already proven strong organic saves, shares, or link clicks — never behind untested content.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
