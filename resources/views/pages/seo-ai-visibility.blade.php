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
    'eyebrow' => 'SEO, AEO & GEO',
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
    'badgeIcon' => 'bi-search',
])

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">THREE WAYS PEOPLE SEARCH TODAY</span>
                <h2 class="nx-section-title mb-3">SEO, AEO and GEO Explained Without Jargon</h2>
                <p class="nx-lead mb-0">
                    All three share the same goal: making it crystal clear who you help, what problems you solve, and why a buyer can trust your business.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up">
            <img src="{{ asset('assets/images/illustrations/seo-aeo-geo-comparison.svg') }}" alt="Comparison showing SEO Google search results, AEO direct answer boxes, and GEO AI assistant answers" loading="lazy">
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">SEO</span>
                    <h3 class="nx-card-title mb-2">Search Engine Optimisation</h3>
                    <p class="text-secondary small">Helping your website appear when buyers type queries into Google or Bing — such as <em>"B2B technology audit for UK SMEs"</em>.</p>
                    <p class="small text-dark mb-0"><strong>In plain words:</strong> Making sure each service has a clear, fast page using the words real customers type.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#EEF2FF;color:#5B5CEB;">AEO</span>
                    <h3 class="nx-card-title mb-2">Answer Engine Optimisation</h3>
                    <p class="text-secondary small">Structuring clear 40–60 word direct answers beneath question headings so search engines can surface your answer immediately at the top.</p>
                    <p class="small text-dark mb-0"><strong>In plain words:</strong> Answering buyer questions clearly and first, without burying the point.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
                <div class="nx-card">
                    <span class="badge rounded-pill text-bg-dark px-3 py-2 mb-3">GEO</span>
                    <h3 class="nx-card-title mb-2">Generative Engine Optimisation</h3>
                    <p class="text-secondary small">Making pages readable by AI assistants such as ChatGPT, Claude, Gemini, and Perplexity through clean HTML, factual writing, and structured schema.</p>
                    <p class="small text-dark mb-0"><strong>In plain words:</strong> Helping AI tools read and reference accurate facts about your company.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-soft">
    <div class="container">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">THE BUILDING BLOCKS</span>
                <h2 class="nx-section-title mb-2">What We Actually Put in Place on Your Website</h2>
                <p class="nx-lead mb-0">Practical improvements you can see and understand — not mysterious tricks.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-key"></i></div>
                    <h3 class="nx-card-title mb-2">Keyword Research</h3>
                    <p class="text-secondary small mb-0">We identify the exact phrases real buyers type when comparing options, checking costs, or looking for help — avoiding vanity keywords that never bring enquiries.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-window-sidebar"></i></div>
                    <h3 class="nx-card-title mb-2">Website Optimisation</h3>
                    <p class="text-secondary small mb-0">Dedicated pages for each service with clear headings, scannable checklists, internal links, and helpful calls to action.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-code-square"></i></div>
                    <h3 class="nx-card-title mb-2">Technical SEO</h3>
                    <p class="text-secondary small mb-0">Server-rendered HTML (nothing hidden behind heavy scripts), clean canonical tags, XML sitemaps, mobile responsiveness, and fast page load speeds.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-journal-text"></i></div>
                    <h3 class="nx-card-title mb-2">Buyer-Focused Blog Content</h3>
                    <p class="text-secondary small mb-0">Helpful 400–800 word articles covering buyer questions, cost guides, checklists, and real workflow examples — quality over thin automated filler.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-diagram-2"></i></div>
                    <h3 class="nx-card-title mb-2">Structured Data (Schema)</h3>
                    <p class="text-secondary small mb-0">Machine-readable labels (Organization, Service, FAQPage) added in the background so Google and AI systems know your location, services, and answers with zero ambiguity.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-eye"></i></div>
                    <h3 class="nx-card-title mb-2">Google &amp; AI Visibility Checks</h3>
                    <p class="text-secondary small mb-0">We monitor Google Search Console impressions and clicks, and run monthly question checks across AI assistants to measure progress honestly.</p>
                </div>
            </div>
        </div>

        <div class="alert bg-white border border-primary-subtle rounded-4 p-4 mt-5 shadow-sm" data-aos="fade-up">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="nx-dropdown-icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <h3 class="h6 fw-bold mb-1">Our Honest Commitment on Search &amp; AI Visibility</h3>
                        <p class="small text-secondary mb-0">
                            Nexteck never guarantees specific Google search positions or guaranteed AI assistant mentions, because search algorithms and AI models are controlled independently by third parties. What we guarantee is clean technical foundations, transparent reporting, and high-clarity content built for real buyers.
                        </p>
                    </div>
                </div>
                <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="btn-nx-primary flex-shrink-0">
                    Full 5-Pillar Service <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
