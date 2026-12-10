@extends('layouts.app')

@section('title', 'Outbound Lead Generation | Nexteck B2B Outreach System')
@section('meta_description', 'Reach verified B2B decision-makers directly with polite, personalised outbound outreach. Ideal customer profiling, contact verification, and reply management.')
@section('canonical', route('outbound'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Outbound Lead Generation",
    "provider": { "@type": "Organization", "name": "{{ config('nexteck.legal_name') }}" },
    "description": "Targeted B2B outbound lead generation including ideal customer profiling, contact verification, lead prioritisation, personalised email sequences, and reply management.",
    "areaServed": "United Kingdom"
}
</script>
@endpush

@section('content')
{{-- 1. HERO --}}
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'Outbound Lead Generation', 'url' => route('outbound')],
    ],
    'eyebrow' => 'OUTBOUND LEAD GENERATION',
    'title' => 'Start Direct Conversations With Ideal Business Decision-Makers',
    'description' => 'Reach founders, directors, and managers at the exact companies you want to work with — using verified corporate contacts and helpful, respectful messages.',
    'primaryText' => 'Book Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'See How It Works',
    'secondaryUrl' => route('how-it-works'),
    'image' => 'assets/images/services/outbound-outreach.webp',
    'imageAlt' => 'Nexteck strategist and client reviewing outbound B2B lead list and personalised email outreach',
    'badgeTitle' => 'Verified Corporate Contacts',
    'badgeSubtitle' => 'No spam, clear opt-out on every email',
    'badgeIcon' => 'bi-send-check',
])

{{-- 2. WHAT IS OUTBOUND + PROCESS DIAGRAM --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">PLAIN-ENGLISH OVERVIEW</span>
                <h2 class="nx-section-title mb-3">What Is Outbound Lead Generation?</h2>
                <p class="nx-lead mb-0">
                    Instead of waiting for potential customers to stumble across your website, outbound lead generation means politely introducing your business directly to people who genuinely match your ideal client profile — with a clear, useful reason to reply.
                </p>
            </div>
        </div>

        <div class="nx-example-box mb-5" data-aos="fade-up">
            <strong>Simple Example:</strong> Imagine you provide IT or operations consulting to UK manufacturing companies with 20 to 80 staff. Rather than hoping a factory director searches Google tonight, we find verified directors at suitable UK firms, check their public website for obvious technology friction, and send a short email offering a Free Technology Audit.
        </div>

        <div class="nx-diagram-frame" data-aos="fade-up" data-aos-delay="80">
            <img src="{{ asset('assets/images/illustrations/outbound-workflow.svg') }}" alt="Six-step outbound workflow from Ideal Customer Profile to Booked Audit Calls" loading="lazy">
        </div>
    </div>
</section>

{{-- 3-10. STRUCTURED OUTBOUND STAGES --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">STEP-BY-STEP EXECUTION</span>
                <h2 class="nx-section-title mb-2">Every Stage of a Responsible Outbound Campaign</h2>
                <p class="nx-lead mb-0">Quality and reputation come first. Here is how each step works in simple terms.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">01</div>
                    <h3 class="nx-card-title mb-2">Ideal Customer Profile (ICP)</h3>
                    <p class="text-secondary small mb-2">We define the exact type of business you serve best — industry, employee count (for example, 10–100 staff), location, and key decision-maker titles.</p>
                    <p class="small text-primary mb-0"><strong>Example:</strong> Operations directors at UK logistics firms with 15–75 staff.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">02</div>
                    <h3 class="nx-card-title mb-2">Business Research</h3>
                    <p class="text-secondary small mb-2">We review candidate companies to make sure they are active, relevant, and likely to benefit from your services before adding them to an outreach list.</p>
                    <p class="small text-primary mb-0"><strong>Why:</strong> Research stops you from emailing companies that are too small, inactive, or irrelevant.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">03</div>
                    <h3 class="nx-card-title mb-2">Contact Identification</h3>
                    <p class="text-secondary small mb-2">We identify the right corporate contacts — such as Founders, Managing Directors, or Marketing Heads — rather than sending messages to generic <code>info@</code> inboxes.</p>
                    <p class="small text-primary mb-0"><strong>Rule:</strong> Corporate business addresses only; sole traders are excluded.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">04</div>
                    <h3 class="nx-card-title mb-2">Contact Verification</h3>
                    <p class="text-secondary small mb-2">We check a sample and verify email deliverability before launching. If bounce rates approach 3% or data quality slips, we pause and clean the list immediately.</p>
                    <p class="small text-primary mb-0"><strong>Why:</strong> Protects your domain reputation so genuine emails land in primary inboxes.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">05</div>
                    <h3 class="nx-card-title mb-2">Lead Prioritisation</h3>
                    <p class="text-secondary small mb-2">Not every prospect gets the same effort. We score contacts so your highest-fit companies receive custom research, while wider groups get tailored sector messaging.</p>
                    <p class="small text-primary mb-0"><strong>Result:</strong> Better personalisation where it matters most.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">06</div>
                    <h3 class="nx-card-title mb-2">Personalised Email Preparation</h3>
                    <p class="text-secondary small mb-2">We write short, conversational emails focused on a problem the prospect recognises — linking to your Free Technology Audit rather than sending a brochure.</p>
                    <p class="small text-primary mb-0"><strong>Control:</strong> Every email sequence is approved by you before sending.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">07</div>
                    <h3 class="nx-card-title mb-2">Follow-Up Strategy</h3>
                    <p class="text-secondary small mb-2">Busy directors rarely reply to the first email. We use a polite four-touch schedule spaced over roughly two weeks, sent from a dedicated, warmed-up outreach domain.</p>
                    <p class="small text-primary mb-0"><strong>Compliance:</strong> Every message includes a clear, immediate opt-out option.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">08</div>
                    <h3 class="nx-card-title mb-2">Reply Management</h3>
                    <p class="text-secondary small mb-2">When prospects reply with questions, interest, or "not right now", responses are categorised quickly and helpful replies are drafted so warm leads never wait.</p>
                    <p class="small text-primary mb-0"><strong>Speed:</strong> Faster replies mean significantly higher call-booking rates.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-step-badge mb-3">09</div>
                    <h3 class="nx-card-title mb-2">Campaign Measurement</h3>
                    <p class="text-secondary small mb-2">We track emails delivered, bounce rate (kept under 3%), total replies, positive interest, audit requests, and discovery calls booked every week.</p>
                    <p class="small text-primary mb-0"><strong>Improvement:</strong> Weak subject lines or angles are rewritten weekly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 12. OUTBOUND FAQ + CTA --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <h2 class="nx-section-title text-center mb-4">Outbound Questions Answered Simply</h2>
                <div class="accordion nx-accordion" id="outboundFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ofaq1">
                                Will outbound emails harm my main company website domain?
                            </button>
                        </h3>
                        <div id="ofaq1" class="accordion-collapse collapse show" data-bs-parent="#outboundFaq">
                            <div class="accordion-body">
                                No. Best practice is to send outreach campaigns from a separate, properly configured and warmed-up outreach domain so your primary company inbox and domain reputation stay protected.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ofaq2">
                                Why offer a Free Technology Audit instead of asking for a sales call straight away?
                            </button>
                        </h3>
                        <div id="ofaq2" class="accordion-collapse collapse" data-bs-parent="#outboundFaq">
                            <div class="accordion-body">
                                Decision-makers receive dozens of generic sales pitches every week. Offering a practical, zero-pressure Technology Audit gives them a concrete reason to engage and lets you demonstrate expertise before proposing any paid work.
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
