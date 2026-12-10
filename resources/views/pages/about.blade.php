@extends('layouts.app')

@section('title', 'About Nexteck | Business Growth & Technology Consulting')
@section('meta_description', 'Learn about Nexteck Consulting Ltd, our business growth philosophy, plain-English consulting approach, and focus on measurable improvement.')
@section('canonical', route('about'))

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'About Nexteck', 'url' => route('about')]],
    'eyebrow' => 'ABOUT NEXTECK',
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
    'badgeIcon' => 'bi-building',
])

<section class="section-pad">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-up">
                <span class="nx-eyebrow mb-3">WHO WE ARE</span>
                <h2 class="nx-section-title mb-3">Bridging the Gap Between Business Strategy, Marketing, and Technology</h2>
                <p class="nx-lead mb-3">
                    Many business owners are caught between two unhelpful extremes: marketing agencies that chase clicks without understanding operations, and software vendors who speak in technical jargon.
                </p>
                <p class="text-secondary mb-0">
                    Nexteck brings both sides together. Whether we are structuring an outbound outreach sequence, refining your website for search and AI clarity, or auditing operational bottlenecks, everything is explained in plain English and tied directly to business conversations.
                </p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="nx-card">
                            <div class="nx-icon-box"><i class="bi bi-bullseye"></i></div>
                            <h3 class="h5 fw-bold mb-2">Growth Philosophy</h3>
                            <p class="small text-secondary mb-0">Consistent growth comes from connected systems — clear positioning, reliable lead channels, and fast human follow-up.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="nx-card">
                            <div class="nx-icon-box accent"><i class="bi bi-cpu"></i></div>
                            <h3 class="h5 fw-bold mb-2">Technology + Marketing</h3>
                            <p class="small text-secondary mb-0">We align website engineering, structured data, CRM workflows, and outreach so nothing falls between departments.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="nx-card">
                            <div class="nx-icon-box"><i class="bi bi-graph-up-arrow"></i></div>
                            <h3 class="h5 fw-bold mb-2">Measurable Improvement</h3>
                            <p class="small text-secondary mb-0">Every week we measure real progress — delivery rates, meaningful replies, enquiries, and discovery calls booked.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="nx-card">
                            <div class="nx-icon-box accent"><i class="bi bi-people"></i></div>
                            <h3 class="h5 fw-bold mb-2">Customer-Centric</h3>
                            <p class="small text-secondary mb-0">You approve every email, post, and recommendation. Client intellectual property and confidentiality stay protected under mutual NDA.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-4" data-aos="fade-up">
            <div class="col-lg-8">
                <h2 class="nx-section-title mb-2">How We Work With Clients</h2>
                <p class="nx-lead mb-0">Clear expectations from day one.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2">Honest Advice</h3>
                    <p class="text-secondary small mb-0">We never make unrealistic promises about search rankings, overnight virality, or guaranteed AI mentions. We focus on solid engineering and clear buyer communication.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2">Start Small, Prove Value</h3>
                    <p class="text-secondary small mb-0">Every relationship can start with a Free Technology Audit so you can test our thinking and clarity before committing to wider implementation.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
                <div class="nx-card">
                    <h3 class="nx-card-title mb-2">Built for Decision-Makers</h3>
                    <p class="text-secondary small mb-0">We work directly with founders, directors, and marketing leads across the UK, US, and UAE — keeping reporting concise and actionable.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
