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
    'eyebrow' => 'INBOUND MARKETING',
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
    'badgeIcon' => 'bi-megaphone',
])

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">WHAT IS INBOUND MARKETING?</span>
                <h2 class="nx-section-title mb-3">Earn Attention by Being Genuinely Useful</h2>
                <p class="nx-lead mb-0">
                    Inbound marketing means publishing clear, honest answers to the exact problems your buyers are trying to solve — so instead of chasing everyone, interested business owners discover your expertise and come to you.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up">
            <img src="{{ asset('assets/images/illustrations/inbound-flywheel.svg') }}" alt="Inbound Marketing flow from helpful content to LinkedIn and Instagram to website traffic and audit enquiries" loading="lazy">
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-chat-square-text"></i></div>
                    <h3 class="nx-card-title mb-2">Customer-Focused Content</h3>
                    <p class="text-secondary mb-3">We do not post vague motivational quotes. Every post is built from practical audit findings, real process improvements, cost comparisons, and mistakes business owners want to avoid.</p>
                    <div class="nx-example-box small">
                        <strong>Example Topic:</strong> "3 simple reasons B2B website enquiries drop off before anyone books a call — and how to fix them in an afternoon."
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-calendar2-check"></i></div>
                    <h3 class="nx-card-title mb-2">Consistent Social Media Strategy</h3>
                    <p class="text-secondary mb-3">Consistency beats intensity. Publishing two strong, thoughtful posts each week builds steady visibility without burning out your team — and only posts that already earn real engagement are ever considered for paid boosting.</p>
                    <ul class="nx-check-list small mb-0">
                        <li><i class="bi bi-check2"></i> You approve every post before it goes live</li>
                        <li><i class="bi bi-check2"></i> Clear call-to-action pointing to your Technology Audit</li>
                        <li><i class="bi bi-check2"></i> No automated spam DMs — real human replies only</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-soft">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-linkedin"></i></div>
                    <h3 class="nx-card-title mb-2">LinkedIn Marketing</h3>
                    <p class="text-secondary mb-0">Document carousels, checklists, and clear written insights designed for company founders, directors, and operations leaders scrolling their daily feed.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-instagram"></i></div>
                    <h3 class="nx-card-title mb-2">Instagram Marketing</h3>
                    <p class="text-secondary mb-0">Clean visual carousels and short explainer videos that break down business growth concepts in 45–60 seconds with a clear bio link to your audit page.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-play-btn"></i></div>
                    <h3 class="nx-card-title mb-2">Educational Posts &amp; Videos</h3>
                    <p class="text-secondary mb-0">Short walkthroughs showing "before and after" workflow clarity so non-technical owners immediately grasp what working with Nexteck feels like.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2"><i class="bi bi-graph-up text-primary me-2"></i>Website Traffic</h3>
                    <p class="text-secondary small mb-0">Bio links, pinned posts, and article excerpts guide curious social media readers onto dedicated service and audit pages on your website.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2"><i class="bi bi-ui-checks text-primary me-2"></i>Lead Capture</h3>
                    <p class="text-secondary small mb-0">Instead of sending visitors to a generic homepage, every inbound link leads to a focused Free Technology Audit or Contact form with clear expectations.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2"><i class="bi bi-bar-chart-line text-primary me-2"></i>Performance Measurement</h3>
                    <p class="text-secondary small mb-0">After 48–72 hours we compare saves, comments, shares, and link clicks — identifying which topics resonate so future content keeps improving.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <h2 class="nx-section-title text-center mb-4">Inbound Marketing FAQ</h2>
                <div class="accordion nx-accordion" id="inboundFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ifaq1">
                                How quickly does inbound marketing bring leads?
                            </button>
                        </h3>
                        <div id="ifaq1" class="accordion-collapse collapse show" data-bs-parent="#inboundFaq">
                            <div class="accordion-body">
                                Inbound marketing takes longer to gain momentum than direct outbound outreach, typically building trust over weeks and months. That is why Nexteck pairs inbound content with outbound outreach for early conversations.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ifaq2">
                                Should we boost every social media post with paid ads?
                            </button>
                        </h3>
                        <div id="ifaq2" class="accordion-collapse collapse" data-bs-parent="#inboundFaq">
                            <div class="accordion-body">
                                No. We only recommend putting a small, capped budget behind posts that have already proven strong organic saves, shares, or link clicks — never behind untested content.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
