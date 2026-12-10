@extends('layouts.app')

@section('title', "Book 30-Minute Audit — Nexteck Human + AI Lead Generation Engine")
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

@php
    $isBooked = session()->has('audit_success');
    $brief = session('audit_booked_brief');
@endphp

@section('content')
{{-- Primary Booking Flow (Exact Figma BookAudit.html + BookAuditMobile.html Layout + Real Laravel DB Submit) --}}
<section id="audit-form-section" class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        @include('partials.breadcrumbs', ['items' => [['label' => 'Technology Audit', 'url' => route('technology-audit')]]])

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- Left Context Column (5 cols) --}}
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">schedule</span>
                    <span class="font-label text-label-sm">CONVERT · 5-MINUTE RESPONSE STANDARD</span>
                </div>

                <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    {{ "Discover What's Holding Your Business Back." }}
                </h1>

                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Respond within five minutes and the booking rate rises sharply. Complete the short brief to unlock your 30-minute Free Technology Audit slot immediately.
                </p>

                {{-- 4-Step Conversion Process --}}
                <div class="flex flex-col gap-gutter-md pt-gutter-sm">
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums">01</span>
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">One short form</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Name, work email, company size, and your biggest lead bottleneck.</p>
                        </div>
                    </div>

                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums">02</span>
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Book a 30-minute review</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Calendar slots appear straight after the form, with confirmation and reminders.</p>
                        </div>
                    </div>

                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums">03</span>
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Nexteck prepares the call</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Summarises your answers and prepares tailored findings and structured call notes.</p>
                        </div>
                    </div>

                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums">04</span>
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Discovery call &amp; fixed-price next step</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">We quantify the cost of the problem and map a clear, fixed-price rollout.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Interactive 3-Step Booking Card (7 cols) --}}
            <div class="lg:col-span-7">
                <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">

                    {{-- Step Indicator --}}
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs sm:gap-gutter-sm">
                            <span id="step-badge-1" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isBooked ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-primary text-light-on-primary' }}">1. BRIEF</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">/</span>
                            <span id="step-badge-2" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isBooked ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">2. 30-MIN SLOT</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">/</span>
                            <span id="step-badge-3" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isBooked ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">3. CONFIRMED</span>
                        </div>
                        <span class="font-label text-label-sm text-light-secondary">FREE AUDIT</span>
                    </div>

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

                    @if ($isBooked)
                        {{-- Step 3: Real DB Confirmation + Pre-Call Brief --}}
                        <div id="step-3-confirmed" class="flex flex-col gap-gutter-lg" role="alert">
                            <div class="p-gutter-lg rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary flex flex-col gap-gutter-xs">
                                <div class="flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                    <span class="font-label text-label-sm">BOOKING &amp; AUDIT CONFIRMED</span>
                                </div>
                                <h2 class="font-headline text-headline-md">
                                    {{ $brief['company_name'] ?? 'Your Technology Audit' }}
                                </h2>
                                <p class="font-body text-body-sm">{{ session('audit_success') }}</p>
                            </div>

                            @if (is_array($brief))
                                <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                                    <span class="font-label text-label-sm text-light-primary">NEXTECK AI PRE-CALL BRIEF</span>
                                    <p class="font-body text-body-md text-light-on-surface">
                                        <strong>{{ $brief['name'] }}</strong> ({{ $brief['company_name'] }} · {{ $brief['industry'] }} · {{ $brief['company_size'] }}) — Bottleneck noted: &#34;{{ $brief['main_challenge'] }}&#34;
                                    </p>
                                    @if (! empty($brief['additional_message']))
                                        <p class="font-label text-label-sm text-light-secondary">{{ $brief['additional_message'] }}</p>
                                    @endif
                                    <p class="font-body text-body-sm text-light-on-surface-variant">
                                        Agenda: (1) Quantify website &amp; conversion bottlenecks, (2) Walk through Human Approval Gates, (3) Map a practical fixed-price next step.
                                    </p>
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <a href="{{ route('technology-audit') }}" class="px-gutter-md py-2 rounded border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low">Submit another audit</a>
                                <a href="{{ route('home') }}" class="font-body text-label-lg text-light-primary hover:text-light-primary-container">Return to Nexteck overview &rarr;</a>
                            </div>
                        </div>
                    @else
                        {{-- Real Laravel POST Form spanning Step 1 (Brief) & Step 2 (Slot Picker) --}}
                        <form id="audit-booking-form" method="POST" action="{{ route('technology-audit.store') }}" class="nx-validated-form flex flex-col gap-gutter-md" novalidate>
                            @csrf
                            <div class="nx-hp-field" aria-hidden="true">
                                <label for="company_fax_hp">Leave blank</label>
                                <input type="text" id="company_fax_hp" name="company_fax_hp" tabindex="-1" autocomplete="off">
                            </div>

                            {{-- Step 1: Qualification Form --}}
                            <div id="step-1-panel" class="flex flex-col gap-gutter-md">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit_name" class="font-body text-label-lg text-light-on-surface">Full name <span class="text-light-primary">*</span></label>
                                        <input id="audit_name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Sarah Patel"
                                               class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your full name.</span>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit_email" class="font-body text-label-lg text-light-on-surface">Work email <span class="text-light-primary">*</span></label>
                                        <input id="audit_email" name="email" type="email" required value="{{ old('email') }}" placeholder="name@company.co.uk"
                                               class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter a valid business email.</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit_company" class="font-body text-label-lg text-light-on-surface">Company name <span class="text-light-primary">*</span></label>
                                        <input id="audit_company" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Your company name"
                                               class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('company_name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company name.</span>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit_website" class="font-body text-label-lg text-light-on-surface">Website URL <span class="text-light-primary">*</span></label>
                                        <input id="audit_website" name="website" type="text" required value="{{ old('website') }}" placeholder="https://yourcompany.co.uk"
                                               class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('website') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your website URL.</span>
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
                                    <label for="audit_challenge" class="font-body text-label-lg text-light-on-surface">Biggest lead generation bottleneck <span class="text-light-primary">*</span></label>
                                    <textarea id="audit_challenge" name="main_challenge" rows="3" required minlength="8"
                                              placeholder="What is currently holding back your leads, website conversions, or team processes?"
                                              class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('main_challenge') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('main_challenge') }}</textarea>
                                    <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please describe your bottleneck (at least 8 characters).</span>
                                </div>

                                <div class="flex flex-col gap-gutter-xs">
                                    <label for="audit_notes" class="font-body text-label-lg text-light-on-surface">Additional notes <span class="text-light-on-surface-variant font-normal">(Optional)</span></label>
                                    <textarea id="audit_notes" name="additional_message" rows="2"
                                              placeholder="Any goals, timelines, or systems you would like us to note"
                                              class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">{{ old('additional_message') }}</textarea>
                                </div>

                                <div class="pt-gutter-sm flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                                    <button id="to-step-2-btn" type="button"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                                        <span class="font-body text-label-lg">Continue to pick a 30-min slot</span>
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </button>
                                    <span class="font-label text-label-sm text-light-on-surface-variant">CORPORATE EMAILS ONLY</span>
                                </div>
                            </div>

                            {{-- Step 2: Calendar Slot Picker --}}
                            <div id="step-2-panel" class="hidden flex flex-col gap-gutter-lg">
                                <div>
                                    <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-xs">Choose your 30-minute review slot</h2>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">All times in GMT (London). Calendar invite and reminders are sent after confirmation.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                                    <button type="button" data-day="Next Available Day" class="day-btn p-gutter-md rounded border border-light-primary bg-light-surface-container-low text-left">
                                        <span class="font-label text-label-sm text-light-primary block">PRIORITY</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface">Next Business Day</span>
                                    </button>
                                    <button type="button" data-day="This Week" class="day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary">
                                        <span class="font-label text-label-sm text-light-on-surface-variant block">FLEXIBLE</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface">This Week</span>
                                    </button>
                                    <button type="button" data-day="Next Week" class="day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary">
                                        <span class="font-label text-label-sm text-light-on-surface-variant block">PLANNING</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface">Next Week</span>
                                    </button>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
                                    <button type="button" data-time="09:30 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-primary bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">09:30 GMT</button>
                                    <button type="button" data-time="11:00 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">11:00 GMT</button>
                                    <button type="button" data-time="14:30 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">14:30 GMT</button>
                                    <button type="button" data-time="16:00 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">16:00 GMT</button>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                                    <button id="back-to-step-1" type="button" class="px-gutter-md py-2.5 rounded border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low">Back</button>
                                    <button type="submit" data-loading-text="Confirming Audit..."
                                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                                        <span>Confirm 30-min booking</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>

{{-- Six Areas We Review --}}
<section id="audit-categories" class="bg-light-surface-container-lowest">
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
                <article class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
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
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('audit-booking-form');
    var step1 = document.getElementById('step-1-panel');
    var step2 = document.getElementById('step-2-panel');
    var badge1 = document.getElementById('step-badge-1');
    var badge2 = document.getElementById('step-badge-2');
    var toStep2Btn = document.getElementById('to-step-2-btn');
    var backBtn = document.getElementById('back-to-step-1');
    var notesField = document.getElementById('audit_notes');

    if (!form || !step1 || !step2) return;

    var selectedDay = 'Next Business Day';
    var selectedTime = '09:30 GMT';

    function setStep(num) {
        if (num === 2) {
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
            badge1.className = 'px-2.5 py-0.5 rounded-full font-label text-label-sm bg-light-secondary-container text-light-on-secondary-container';
            badge2.className = 'px-2.5 py-0.5 rounded-full font-label text-label-sm bg-light-primary text-light-on-primary';
        } else {
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            badge1.className = 'px-2.5 py-0.5 rounded-full font-label text-label-sm bg-light-primary text-light-on-primary';
            badge2.className = 'px-2.5 py-0.5 rounded-full font-label text-label-sm bg-light-surface-container-low text-light-on-surface-variant';
        }
    }

    if (toStep2Btn) {
        toStep2Btn.addEventListener('click', function () {
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                var firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }
            setStep(2);
        });
    }

    if (backBtn) {
        backBtn.addEventListener('click', function () {
            setStep(1);
        });
    }

    document.querySelectorAll('.day-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectedDay = btn.getAttribute('data-day');
            document.querySelectorAll('.day-btn').forEach(function (b) {
                b.className = b === btn
                    ? 'day-btn p-gutter-md rounded border border-light-primary bg-light-surface-container-low text-left'
                    : 'day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary';
            });
        });
    });

    document.querySelectorAll('.time-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectedTime = btn.getAttribute('data-time');
            document.querySelectorAll('.time-btn').forEach(function (b) {
                b.className = b === btn
                    ? 'time-btn py-2.5 px-gutter-md rounded border border-light-primary bg-light-primary text-light-on-primary font-label text-label-md tabular-nums'
                    : 'time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums';
            });
        });
    });

    // Attach chosen slot into additional_message cleanly right before submitting
    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;
        if (notesField) {
            var cleanNote = notesField.value.replace(/\n?\[Preferred 30-min Slot:[^\]]+\]/g, '').trim();
            var slotTag = '[Preferred 30-min Slot: ' + selectedDay + ' · ' + selectedTime + ']';
            notesField.value = cleanNote ? (cleanNote + '\n' + slotTag) : slotTag;
        }
    });
})();
</script>
@endpush
