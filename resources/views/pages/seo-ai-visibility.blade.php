@extends('layouts.app')

@section('title', 'SEO, AEO & AI Search Visibility (GEO) | Nexteck')
@section('meta_description', 'Understand SEO, AEO, and GEO in plain English. Build clean, crawlable websites with structured data and buyer-focused answers for Google and AI assistants.')
@section('canonical', route('seo-ai'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "SEO, AEO and GEO Visibility",
    "provider": { "@type": "Organization", "name": "{{ config('nexteck.legal_name') }}" },
    "description": "Search Engine Optimisation (SEO), Answer Engine Optimisation (AEO), and Generative Engine Optimisation (GEO) foundations including technical SEO, structured data, and helpful buyer content.",
    "areaServed": "United Kingdom"
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'SEO & AI Visibility', 'url' => route('seo-ai')],
    ],
    'eyebrow' => 'TRACK C · SEO, AEO & GEO',
    'title' => 'Make Your Business Easy to Understand on Google and AI Search',
    'description' => 'Customers do not just scroll search results anymore — they read direct answer boxes and ask AI assistants for recommendations. We build the clarity both look for.',
    'primaryText' => 'Explore Full SEO, GEO, AEO, AIO & SXO Services',
    'primaryUrl' => route('seo-geo-aeo-aio-sxo'),
    'secondaryText' => 'Book Free Technology Audit',
    'secondaryUrl' => route('technology-audit'),
    'image' => 'assets/images/services/seo-ai-visibility.webp',
    'imageAlt' => 'Digital strategy advisor and business owner reviewing search and AI visibility metrics',
    'badgeTitle' => 'Honest Foundations',
    'badgeSubtitle' => 'No false ranking guarantees — real clarity',
])

<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="max-w-3xl mb-gutter-xl">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">THREE WAYS PEOPLE SEARCH TODAY</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-sm">SEO, AEO and GEO Explained Without Jargon</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                All three share the same goal: making it crystal clear who you help, what problems you solve, and why a buyer can trust your business.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="self-start px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">SEO</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Search Engine Optimisation</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Helping your website appear when buyers type queries into Google or Bing — such as <em>&#34;B2B technology audit for UK SMEs&#34;</em>.</p>
                </div>
                <p class="font-body text-body-sm text-light-on-surface pt-gutter-sm border-t border-light-outline-variant"><strong>In plain words:</strong> Making sure each service has a clear, fast page using the words real customers type.</p>
            </article>

            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">AEO</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Answer Engine Optimisation</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Structuring clear 40–60 word direct answers beneath question headings so search engines can surface your answer immediately at the top.</p>
                </div>
                <p class="font-body text-body-sm text-light-on-surface pt-gutter-sm border-t border-light-outline-variant"><strong>In plain words:</strong> Answering buyer questions clearly and first, without burying the point.</p>
            </article>

            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="self-start px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">GEO</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Generative Engine Optimisation</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Making pages readable by AI assistants such as ChatGPT, Claude, Gemini, and Perplexity through clean HTML, factual writing, and structured schema.</p>
                </div>
                <p class="font-body text-body-sm text-light-on-surface pt-gutter-sm border-t border-light-outline-variant"><strong>In plain words:</strong> Helping AI tools read and reference accurate facts about your company.</p>
            </article>
        </div>
    </div>
</section>

<section class="bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">
        <div>
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">THE BUILDING BLOCKS</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">What We Actually Put in Place on Your Website</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Practical improvements you can see and understand — not mysterious tricks.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @php
                $blocks = [
                    ['icon' => 'key', 'title' => 'Keyword Research', 'desc' => 'We identify the exact phrases real buyers type when comparing options, checking costs, or looking for help — avoiding vanity keywords.'],
                    ['icon' => 'web', 'title' => 'Website Optimisation', 'desc' => 'Dedicated pages for each service with clear headings, scannable checklists, internal links, and helpful calls to action.'],
                    ['icon' => 'code', 'title' => 'Technical SEO', 'desc' => 'Server-rendered HTML, clean canonical tags, XML sitemaps, mobile responsiveness, and fast page load speeds.'],
                    ['icon' => 'article', 'title' => 'Buyer-Focused Blog Content', 'desc' => 'Helpful 400–800 word articles covering buyer questions, cost guides, checklists, and real workflow examples — quality over filler.'],
                    ['icon' => 'schema', 'title' => 'Structured Data (Schema)', 'desc' => 'Machine-readable labels (Organization, Service, FAQPage) so Google and AI systems know your location, services, and answers.'],
                    ['icon' => 'visibility', 'title' => 'Google & AI Visibility Checks', 'desc' => 'We monitor Google Search Console impressions and clicks, and run monthly question checks across AI assistants honestly.'],
                ];
            @endphp
            @foreach ($blocks as $b)
                <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-headline-sm" aria-hidden="true">{{ $b['icon'] }}</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $b['title'] }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $b['desc'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="p-gutter-lg rounded bg-light-surface border border-light-secondary flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg">
            <div class="flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-light-secondary text-headline-md shrink-0" aria-hidden="true">verified_user</span>
                <div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface mb-1">Our Honest Commitment on Search &amp; AI Visibility</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Nexteck never guarantees specific Google search positions or guaranteed AI assistant mentions, because search algorithms and AI models are controlled independently by third parties. What we guarantee is clean technical foundations, transparent reporting, and high-clarity content built for real buyers.
                    </p>
                </div>
            </div>
            <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg shrink-0 hover:bg-light-primary-container transition-colors duration-state-change">
                <span>Full 5-Pillar Service</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
