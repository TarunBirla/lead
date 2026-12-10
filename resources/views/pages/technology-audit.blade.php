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
    'eyebrow' => 'FREE TECHNOLOGY AUDIT · 30-MIN REVIEW',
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
])

{{-- Six Areas We Review --}}
<section id="audit-categories" class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="max-w-2xl">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">WHAT A TECHNOLOGY AUDIT MEANS</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Six Areas We Review to Spot Hidden Growth Opportunities</h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Simply share your website and main challenge—we review six practical areas and explain everything clearly.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @php
                $areas = [
                    ['code' => '01 · SPEED & UX', 'icon' => 'speed', 'title' => '1. Website Performance', 'desc' => 'Speed, mobile responsiveness, navigation clarity, and whether a first-time visitor understands what you offer within five seconds.'],
                    ['code' => '02 · SEARCH & AI', 'icon' => 'public', 'title' => '2. Digital Presence', 'desc' => 'How consistently your business appears across Google search, AI assistants, LinkedIn, and customer touchpoints.'],
                    ['code' => '03 · CONVERSION', 'icon' => 'filter_alt', 'title' => '3. Lead Generation', 'desc' => 'Where potential enquiries are leaking — unclear calls to action, long forms, missing follow-up steps, or weak channel alignment.'],
                    ['code' => '04 · CHANNELS', 'icon' => 'campaign', 'title' => '4. Marketing Opportunities', 'desc' => 'Practical quick wins across targeted outbound outreach, LinkedIn/Instagram content, and buyer-focused search pages.'],
                    ['code' => '05 · OPERATIONS', 'icon' => 'account_tree', 'title' => '5. Business Processes', 'desc' => 'How enquiries move from inbox to CRM, qualification, and proposal — identifying repetitive manual steps slowing your team down.'],
                    ['code' => '06 · WORKFLOWS', 'icon' => 'memory', 'title' => '6. Automation Opportunities', 'desc' => 'Where simple software integrations or practical AI workflows can save weekly team hours while keeping human review in place.'],
                ];
            @endphp

            @foreach ($areas as $area)
                <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">{{ $area['code'] }}</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">{{ $area['icon'] }}</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $area['title'] }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $area['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Audit Request Form (BookAudit.html Architectural Split) --}}
<section id="audit-form-section" class="bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- Left Context Column (5 cols) --}}
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">schedule</span>
                    <span class="font-label text-label-sm">WHAT YOU RECEIVE · 1 BUSINESS DAY</span>
                </div>

                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    A Practical Roadmap — Not a Generic PDF.
                </h2>

                <p class="font-body text-body-md text-light-on-surface-variant">
                    After reviewing your details, a senior Nexteck consultant prepares tailored observations specifically for your company.
                </p>

                <div class="flex flex-col gap-gutter-sm">
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums">01</span>
                        <div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">Clear findings summary</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">What is working well and what is holding enquiries back.</p>
                        </div>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums">02</span>
                        <div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">Priority action plan</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">What to fix first for the fastest measurable business impact.</p>
                        </div>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums">03</span>
                        <div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">30-minute walkthrough call</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Plain-English Q&amp;A with zero obligation or pressure to buy.</p>
                        </div>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums">04</span>
                        <div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">Mutual confidentiality</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Handled strictly in line with our UK GDPR &amp; NDA standards.</p>
                        </div>
                    </div>
                </div>

                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-primary">PREFER TO SPEAK DIRECTLY?</span>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Email <a href="mailto:{{ config('nexteck.contact_email') }}" class="text-light-primary font-semibold hover:underline">{{ config('nexteck.contact_email') }}</a> or call <a href="tel:{{ config('nexteck.phone_href') }}" class="text-light-on-surface font-semibold hover:underline">{{ config('nexteck.phone_display') }}</a>.
                    </p>
                </div>
            </div>

            {{-- Right Form Card (7 cols) --}}
            <div class="lg:col-span-7">
                <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                        <div>
                            <h3 class="font-headline text-headline-md text-light-on-surface">Request Your Free Technology Audit</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Takes less than two minutes. We respond within one business day.</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">FREE AUDIT</span>
                    </div>

                    @if (session('audit_success'))
                        <div class="p-gutter-md rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm">{{ session('audit_success') }}</span>
                        </div>
                    @endif
                    @if (session('audit_warning'))
                        <div class="p-gutter-md rounded bg-light-surface-container-low text-light-on-surface border border-light-outline flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">warning</span>
                            <span class="font-body text-body-sm">{{ session('audit_warning') }}</span>
                        </div>
                    @endif
                    @if (session('audit_error'))
                        <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                            <span class="font-body text-body-sm">{{ session('audit_error') }}</span>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error" role="alert">
                            <strong class="font-body text-label-lg block mb-1">Please check the highlighted fields:</strong>
                            <ul class="list-disc pl-5 font-body text-body-sm">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('technology-audit.store') }}" class="nx-validated-form flex flex-col gap-gutter-md" novalidate>
                        @csrf
                        <div class="nx-hp-field" aria-hidden="true">
                            <label for="company_fax_hp">Leave blank</label>
                            <input type="text" id="company_fax_hp" name="company_fax_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_name" class="font-body text-label-lg text-light-on-surface">Full name <span class="text-light-primary">*</span></label>
                                <input type="text" id="audit_name" name="name" value="{{ old('name') }}" placeholder="e.g. Sarah Patel" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your full name.</span>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_email" class="font-body text-label-lg text-light-on-surface">Business email <span class="text-light-primary">*</span></label>
                                <input type="email" id="audit_email" name="email" value="{{ old('email') }}" placeholder="name@company.co.uk" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter a valid business email address.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_company" class="font-body text-label-lg text-light-on-surface">Company name <span class="text-light-primary">*</span></label>
                                <input type="text" id="audit_company" name="company_name" value="{{ old('company_name') }}" placeholder="Your company name" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('company_name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company name.</span>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_website" class="font-body text-label-lg text-light-on-surface">Website URL <span class="text-light-primary">*</span></label>
                                <input type="text" id="audit_website" name="website" value="{{ old('website') }}" placeholder="https://yourcompany.co.uk" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('website') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company website URL.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_industry" class="font-body text-label-lg text-light-on-surface">Industry <span class="text-light-primary">*</span></label>
                                <select id="audit_industry" name="industry" required
                                        class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('industry') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                    <option value="">Select industry...</option>
                                    @foreach (config('nexteck.industries') as $industry)
                                        <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                                    @endforeach
                                </select>
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please choose your industry.</span>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="audit_size" class="font-body text-label-lg text-light-on-surface">Company size <span class="text-light-primary">*</span></label>
                                <select id="audit_size" name="company_size" required
                                        class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('company_size') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                    <option value="">Select company size...</option>
                                    @foreach (config('nexteck.company_sizes') as $size)
                                        <option value="{{ $size }}" @selected(old('company_size') === $size)>{{ $size }}</option>
                                    @endforeach
                                </select>
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please select your company size.</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-gutter-xs">
                            <label for="audit_challenge" class="font-body text-label-lg text-light-on-surface">Main challenge <span class="text-light-primary">*</span></label>
                            <textarea id="audit_challenge" name="main_challenge" rows="3" required minlength="8"
                                      placeholder="What is currently holding back your leads, website conversions, or team processes?"
                                      class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('main_challenge') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('main_challenge') }}</textarea>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please describe your main business challenge (at least 8 characters).</span>
                        </div>

                        <div class="flex flex-col gap-gutter-xs">
                            <label for="audit_notes" class="font-body text-label-lg text-light-on-surface">Additional message <span class="text-light-on-surface-variant font-normal">(Optional)</span></label>
                            <textarea id="audit_notes" name="additional_message" rows="2"
                                      placeholder="Any goals, timelines, or systems you would like us to note"
                                      class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">{{ old('additional_message') }}</textarea>
                        </div>

                        <div class="pt-gutter-xs flex flex-col gap-gutter-sm">
                            <button type="submit" data-loading-text="Submitting Request..."
                                    class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                                <span class="font-body text-label-lg">Request My Free Technology Audit</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </button>
                            <p class="font-body text-body-sm text-light-on-surface-variant text-center">
                                By submitting, you agree that {{ config('nexteck.legal_name') }} may review your details in accordance with our <a href="{{ route('privacy-policy') }}" class="text-light-primary underline">Privacy Policy</a>.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
