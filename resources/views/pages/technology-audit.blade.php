@extends('layouts.app')

@section('title', "Free Technology Audit | Discover What's Holding Your Business Back — Nexteck")
@section('meta_description', 'Request a Free Technology Audit from Nexteck. Receive a plain-English review of your website performance, digital visibility, lead generation, and automation opportunities.')
@section('canonical', route('technology-audit'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Free Business Technology & Lead Generation Audit",
    "provider": { "@id": "{{ url('/') }}#organization" },
    "description": "Complimentary evaluation covering website performance, digital presence, lead generation, marketing opportunities, business processes, and automation opportunities.",
    "areaServed": ["United Kingdom", "United States", "United Arab Emirates"]
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "Is the Nexteck Technology Audit genuinely free?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. The initial website, search visibility, and lead-capture audit and 30-minute walkthrough call are complimentary with zero obligation."
            }
        },
        {
            "@type": "Question",
            "name": "What do I receive after submitting the Technology Audit form?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "You receive plain-English observations across website speed, search and AI readability, lead capture gaps, and automation opportunities, followed by a 30-minute walkthrough."
            }
        }
    ]
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'Technology Audit', 'url' => route('technology-audit')]],
    'eyebrow' => 'FREE TECHNOLOGY AUDIT',
    'title' => "Discover What's Holding Your Business Back.",
    'description' => 'Get a clear, plain-English assessment of your website, online visibility, lead capture process, and operational bottlenecks — before you spend another pound on tools or campaigns.',
    'primaryText' => 'Request My Free Technology Audit',
    'primaryUrl' => '#audit-form-section',
    'secondaryText' => 'See What We Check',
    'secondaryUrl' => '#audit-categories',
    'image' => 'assets/images/banners/technology-audit.webp',
    'imageAlt' => 'Nexteck technology advisor walking a business owner through a clear audit report',
    'badgeTitle' => 'No Technical Jargon',
    'badgeSubtitle' => 'Practical 30-minute walkthrough included',
    'badgeIcon' => 'bi-clipboard2-check',
])

{{-- What You Receive --}}
<section id="audit-categories" class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">WHAT A TECHNOLOGY AUDIT MEANS</span>
                <h2 class="nx-section-title mb-3">Six Areas We Review to Spot Hidden Growth Opportunities</h2>
                <p class="nx-lead mb-0">
                    You do not need to prepare technical diagrams. Simply share your website and main challenge — we review six practical areas and explain everything clearly.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-speedometer2"></i></div>
                    <h3 class="nx-card-title mb-2">1. Website Performance</h3>
                    <p class="text-secondary small mb-0">Speed, mobile responsiveness, navigation clarity, and whether a first-time visitor understands what you offer within five seconds.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-globe2"></i></div>
                    <h3 class="nx-card-title mb-2">2. Digital Presence</h3>
                    <p class="text-secondary small mb-0">How consistently your business appears across Google search, AI assistants, LinkedIn, and customer touchpoints.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-funnel"></i></div>
                    <h3 class="nx-card-title mb-2">3. Lead Generation</h3>
                    <p class="text-secondary small mb-0">Where potential enquiries are leaking — unclear calls to action, long forms, missing follow-up steps, or weak channel alignment.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-megaphone"></i></div>
                    <h3 class="nx-card-title mb-2">4. Marketing Opportunities</h3>
                    <p class="text-secondary small mb-0">Practical quick wins across targeted outbound outreach, LinkedIn/Instagram content, and buyer-focused search pages.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-diagram-3"></i></div>
                    <h3 class="nx-card-title mb-2">5. Business Processes</h3>
                    <p class="text-secondary small mb-0">How enquiries move from inbox to CRM, qualification, and proposal — identifying repetitive manual steps slowing your team down.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-cpu"></i></div>
                    <h3 class="nx-card-title mb-2">6. Automation Opportunities</h3>
                    <p class="text-secondary small mb-0">Where simple software integrations or practical AI workflows can save weekly team hours while keeping human review in place.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Audit Request Form --}}
<section id="audit-form-section" class="section-pad bg-soft">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="nx-eyebrow mb-3">WHAT YOU RECEIVE</span>
                <h2 class="nx-section-title mb-3">A Practical Roadmap — Not a Generic PDF</h2>
                <p class="nx-lead mb-4">
                    After reviewing your details, a senior Nexteck consultant prepares tailored observations specifically for your company.
                </p>

                <ul class="nx-check-list mb-4">
                    <li><i class="bi bi-check-circle-fill"></i><span><strong>Clear findings summary:</strong> What is working well and what is holding enquiries back.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span><strong>Priority action plan:</strong> What to fix first for the fastest business impact.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span><strong>30-minute walkthrough call:</strong> Plain-English Q&amp;A with zero pressure to buy.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span><strong>Mutual confidentiality:</strong> Handled strictly in line with our UK GDPR &amp; NDA standards.</span></li>
                </ul>

                <div class="nx-card bg-white">
                    <div class="small fw-bold text-primary text-uppercase mb-2">Prefer to speak directly?</div>
                    <p class="small text-secondary mb-2">Email us at <a href="mailto:{{ config('nexteck.contact_email') }}" class="fw-semibold">{{ config('nexteck.contact_email') }}</a> or call <a href="tel:{{ config('nexteck.phone_href') }}" class="fw-semibold">{{ config('nexteck.phone_display') }}</a>.</p>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="nx-form-card">
                    <h3 class="h4 fw-bold mb-1">Request Your Free Technology Audit</h3>
                    <p class="small text-secondary mb-4">Takes less than two minutes. We respond within one business day.</p>

                    @if (session('audit_success'))
                        <div class="alert alert-success border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('audit_success') }}
                        </div>
                    @endif
                    @if (session('audit_warning'))
                        <div class="alert alert-warning border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('audit_warning') }}
                        </div>
                    @endif
                    @if (session('audit_error'))
                        <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-x-circle-fill me-2"></i>{{ session('audit_error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" role="alert">
                            <strong>Please check the highlighted fields:</strong>
                            <ul class="mb-0 mt-1 small">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('technology-audit.store') }}" class="nx-validated-form needs-validation" novalidate>
                        @csrf
                        {{-- Honeypot anti-spam field --}}
                        <div class="nx-hp-field" aria-hidden="true">
                            <label for="company_fax_hp">Leave blank</label>
                            <input type="text" id="company_fax_hp" name="company_fax_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="audit_name" class="form-label fw-semibold small">Full name <span class="text-danger">*</span></label>
                                <input type="text" id="audit_name" name="name" value="{{ old('name') }}" class="form-control nx-form-control @error('name') is-invalid @enderror" placeholder="e.g. Sarah Patel" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="audit_email" class="form-label fw-semibold small">Business email <span class="text-danger">*</span></label>
                                <input type="email" id="audit_email" name="email" value="{{ old('email') }}" class="form-control nx-form-control @error('email') is-invalid @enderror" placeholder="name@company.co.uk" required>
                                <div class="invalid-feedback">Please enter a valid business email address.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="audit_company" class="form-label fw-semibold small">Company name <span class="text-danger">*</span></label>
                                <input type="text" id="audit_company" name="company_name" value="{{ old('company_name') }}" class="form-control nx-form-control @error('company_name') is-invalid @enderror" placeholder="Your company name" required>
                                <div class="invalid-feedback">Please enter your company name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="audit_website" class="form-label fw-semibold small">Website URL <span class="text-danger">*</span></label>
                                <input type="text" id="audit_website" name="website" value="{{ old('website') }}" class="form-control nx-form-control @error('website') is-invalid @enderror" placeholder="https://yourcompany.co.uk" required>
                                <div class="invalid-feedback">Please enter your company website URL.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="audit_industry" class="form-label fw-semibold small">Industry <span class="text-danger">*</span></label>
                                <select id="audit_industry" name="industry" class="form-select nx-form-select @error('industry') is-invalid @enderror" required>
                                    <option value="">Select industry...</option>
                                    @foreach (config('nexteck.industries') as $industry)
                                        <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please choose your industry.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="audit_size" class="form-label fw-semibold small">Company size <span class="text-danger">*</span></label>
                                <select id="audit_size" name="company_size" class="form-select nx-form-select @error('company_size') is-invalid @enderror" required>
                                    <option value="">Select company size...</option>
                                    @foreach (config('nexteck.company_sizes') as $size)
                                        <option value="{{ $size }}" @selected(old('company_size') === $size)>{{ $size }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select your company size.</div>
                            </div>

                            <div class="col-12">
                                <label for="audit_challenge" class="form-label fw-semibold small">Main challenge <span class="text-danger">*</span></label>
                                <textarea id="audit_challenge" name="main_challenge" rows="3" class="form-control nx-form-control @error('main_challenge') is-invalid @enderror" placeholder="What is currently holding back your leads, website conversions, or team processes?" required minlength="8">{{ old('main_challenge') }}</textarea>
                                <div class="invalid-feedback">Please describe your main business challenge.</div>
                            </div>

                            <div class="col-12">
                                <label for="audit_notes" class="form-label fw-semibold small">Additional message <span class="text-secondary fw-normal">(Optional)</span></label>
                                <textarea id="audit_notes" name="additional_message" rows="2" class="form-control nx-form-control @error('additional_message') is-invalid @enderror" placeholder="Any goals, timelines, or systems you would like us to note">{{ old('additional_message') }}</textarea>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn-nx-primary w-100 py-3" data-loading-text="Submitting Request...">
                                    Request My Free Technology Audit <i class="bi bi-arrow-right"></i>
                                </button>
                                <p class="text-secondary text-center mt-2 mb-0" style="font-size:0.78rem;">
                                    By submitting, you agree that {{ config('nexteck.legal_name') }} may review your details in accordance with our <a href="{{ route('privacy-policy') }}">Privacy Policy</a>.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
