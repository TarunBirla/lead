@extends('layouts.app')

@section('title', 'Rova — Book 30-Minute Audit or Demo')
@section('meta_description', 'Respond within five minutes and the booking rate rises sharply. Complete the short brief to unlock your 30-minute slot immediately.')
@section('canonical', route('technology-audit'))

@section('content')
    @php
        $brief = session('audit_booked_brief');
        $isConfirmed = is_array($brief);
    @endphp

    <div id="booking-flow" class="bg-light-surface">
        <div id="audit-form-section" class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

                <!-- Left Context Column (5 cols) -->
                <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">schedule</span>
                        <span class="font-label text-label-sm" data-design-text-token="label-sm">CONVERT · 5-MINUTE RESPONSE STANDARD</span>
                    </div>

                    <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
                        Book your 30-minute audit or Rova demo.
                    </h1>

                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                        Respond within five minutes and the booking rate rises sharply. Complete the short brief to unlock your 30-minute slot immediately.
                    </p>

                    <!-- 4-Step Conversion Process -->
                    <div class="flex flex-col gap-gutter-md pt-gutter-sm">
                        <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                            <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums" data-design-text-token="label-md">01</span>
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">One short form</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Name, work email, company size, and your biggest lead bottleneck.</p>
                            </div>
                        </div>

                        <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                            <span class="font-label text-label-md text-light-primary pt-0.5 tabular-nums" data-design-text-token="label-md">02</span>
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Book a 30-minute review</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Calendar slots appear straight after the form, with confirmation and reminders.</p>
                            </div>
                        </div>

                        <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                            <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums" data-design-text-token="label-md">03</span>
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Rova prepares the call</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Summarises your answers and drafts the first reply and structured call notes.</p>
                            </div>
                        </div>

                        <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-gutter-md">
                            <span class="font-label text-label-md text-light-secondary pt-0.5 tabular-nums" data-design-text-token="label-md">04</span>
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Discovery call &amp; fixed-price next step</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">We quantify the cost of the problem and map a clear, fixed-price rollout.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Interactive Booking Card (7 cols) -->
                <div class="lg:col-span-7">
                    <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">

                        <!-- Step Indicator -->
                        <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-md flex-wrap gap-gutter-sm">
                            <div class="flex items-center gap-gutter-xs sm:gap-gutter-sm flex-wrap">
                                <span id="step-badge-1" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isConfirmed ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-primary text-light-on-primary' }}" data-design-text-token="label-sm">1. BRIEF</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">/</span>
                                <span id="step-badge-2" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isConfirmed ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-low text-light-on-surface-variant' }}" data-design-text-token="label-sm">2. 30-MIN SLOT</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">/</span>
                                <span id="step-badge-3" class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isConfirmed ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}" data-design-text-token="label-sm">3. CONFIRMED</span>
                            </div>
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">FREE AUDIT</span>
                        </div>

                        @if (session('audit_warning'))
                            <div class="p-gutter-md rounded bg-light-surface-variant text-light-on-surface border border-light-outline font-body text-body-sm">
                                {{ session('audit_warning') }}
                            </div>
                        @endif

                        @if (session('audit_error'))
                            <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error font-body text-body-sm">
                                {{ session('audit_error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error">
                                <ul class="list-disc pl-5 font-body text-body-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Dynamic Laravel Form wrapping Step 1 & Step 2 -->
                        <form id="booking-wizard-form" action="{{ route('technology-audit.store') }}" method="POST" data-nx-form="audit">
                            @csrf
                            <input type="hidden" id="input-slot-day" name="slot_day" value="{{ old('slot_day', 'Thu 10 Dec') }}">
                            <input type="hidden" id="input-slot-time" name="slot_time" value="{{ old('slot_time', '09:30 GMT') }}">
                            <div class="nx-hp-field" aria-hidden="true">
                                <label for="company_fax_hp">Company Fax</label>
                                <input type="text" id="company_fax_hp" name="company_fax_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <!-- Step 1: Qualification Form -->
                            <div id="step-1-form" class="{{ $isConfirmed ? 'hidden ' : '' }}flex flex-col gap-gutter-md">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit-name" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Full name</label>
                                        <input id="audit-name" name="name" type="text" required value="{{ old('name') }}" placeholder="Alex Morgan" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit-email" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Work email</label>
                                        <input id="audit-email" name="email" type="email" required value="{{ old('email') }}" placeholder="alex@hartwell-logistics.co.uk" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit-size" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Company size</label>
                                        <select id="audit-size" name="company_size" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                            @foreach (['10–25 staff (UK SME)', '26–100 staff (UK SME)', 'B2B Marketing Agency', 'In-House Growth Team'] as $sizeOpt)
                                                <option value="{{ $sizeOpt }}" @selected(old('company_size', '26–100 staff (UK SME)') === $sizeOpt)>{{ $sizeOpt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="audit-focus" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Session focus</label>
                                        <select id="audit-focus" name="session_focus" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                            @foreach (['Free 30-min technology audit', 'Rova 3-track engine demo', 'Both audit + Rova walkthrough'] as $focusOpt)
                                                <option value="{{ $focusOpt }}" @selected(old('session_focus') === $focusOpt)>{{ $focusOpt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-gutter-xs">
                                    <label for="audit-bottleneck" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Biggest lead generation bottleneck</label>
                                    <textarea id="audit-bottleneck" name="main_challenge" rows="3" placeholder="Outbound sequences feel generic and risk our brand tone; we need a human-approved workflow that turns audits into booked calls." class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">{{ old('main_challenge') }}</textarea>
                                </div>

                                <div class="pt-gutter-sm flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                                    <button id="continue-to-slot-btn" type="button" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                                        <span class="font-body text-label-lg" data-design-text-token="label-lg">Continue to pick a 30-min slot</span>
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </button>
                                    <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">CORPORATE EMAILS ONLY</span>
                                </div>
                            </div>

                            <!-- Step 2: Calendar Slot Picker (Hidden initially) -->
                            <div id="step-2-calendar" class="hidden flex flex-col gap-gutter-lg">
                                <div>
                                    <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-xs" data-design-text-token="headline-md">Choose your 30-minute review slot</h2>
                                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">All times in GMT (London). Calendar invite and reminders are sent immediately.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                                    <button type="button" data-day="Thu 10 Dec" class="day-btn p-gutter-md rounded border border-light-primary bg-light-surface-container-low text-left">
                                        <span class="font-label text-label-sm text-light-primary block" data-design-text-token="label-sm">THURSDAY</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">10 Dec</span>
                                    </button>
                                    <button type="button" data-day="Fri 11 Dec" class="day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary">
                                        <span class="font-label text-label-sm text-light-on-surface-variant block" data-design-text-token="label-sm">FRIDAY</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">11 Dec</span>
                                    </button>
                                    <button type="button" data-day="Mon 14 Dec" class="day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary">
                                        <span class="font-label text-label-sm text-light-on-surface-variant block" data-design-text-token="label-sm">MONDAY</span>
                                        <span class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">14 Dec</span>
                                    </button>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
                                    <button type="button" data-time="09:30 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-primary bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">09:30 GMT</button>
                                    <button type="button" data-time="11:00 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">11:00 GMT</button>
                                    <button type="button" data-time="14:30 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">14:30 GMT</button>
                                    <button type="button" data-time="16:00 GMT" class="time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums">16:00 GMT</button>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                                    <button id="back-to-step-1" type="button" class="px-gutter-md py-2.5 rounded border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low" data-design-text-token="label-lg">Back</button>
                                    <button id="confirm-booking-btn" type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg" data-design-text-token="label-lg">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                                        <span>Confirm 30-min booking</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Step 3: Confirmation + AI Pre-Call Brief (Shown dynamically from Laravel session) -->
                        <div id="step-3-confirmed" class="{{ $isConfirmed ? '' : 'hidden ' }}flex flex-col gap-gutter-lg">
                            <div class="p-gutter-lg rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary flex flex-col gap-gutter-xs">
                                <div class="flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                    <span class="font-label text-label-sm" data-design-text-token="label-sm">BOOKING CONFIRMED</span>
                                </div>
                                <h2 id="confirmed-slot-heading" class="font-headline text-headline-md" data-design-text-token="headline-md">
                                    {{ $isConfirmed ? (($brief['slot_day'] ?? 'Thu 10 Dec') . ' at ' . ($brief['slot_time'] ?? '09:30 GMT')) : 'Thu 10 Dec at 09:30 GMT' }}
                                </h2>
                                <p class="font-body text-body-sm" data-design-text-token="body-sm">Calendar invite and reminders sent. Below is the pre-call brief Rova generated for your session.</p>
                            </div>

                            <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">ROVA AI PRE-CALL BRIEF</span>
                                <p id="brief-summary" class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">
                                    @if ($isConfirmed)
                                        {{ $brief['name'] }} ({{ $brief['company_size'] }}) booked a {{ $brief['session_focus'] ?? $brief['industry'] }}. Bottleneck noted: "{{ $brief['main_challenge'] }}"
                                    @endif
                                </p>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                    Agenda: (1) Quantify current outbound &amp; conversion bottlenecks, (2) Walk through Human Approval Gates, (3) Scope fixed-price rollout.
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <button id="reset-booking-btn" type="button" class="px-gutter-md py-2 rounded border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low" data-design-text-token="label-lg">Book another slot</button>
                                <a href="{{ route('home') }}" class="font-body text-label-lg text-light-primary hover:text-light-primary-container" data-design-text-token="label-lg">Return to Rova overview →</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var wizardForm = document.getElementById('booking-wizard-form');
    var step1 = document.getElementById('step-1-form');
    var step2 = document.getElementById('step-2-calendar');
    var step3 = document.getElementById('step-3-confirmed');
    var badge1 = document.getElementById('step-badge-1');
    var badge2 = document.getElementById('step-badge-2');
    var badge3 = document.getElementById('step-badge-3');
    var inputDay = document.getElementById('input-slot-day');
    var inputTime = document.getElementById('input-slot-time');
    var continueBtn = document.getElementById('continue-to-slot-btn');

    function setBadges(activeStep) {
        [badge1, badge2, badge3].forEach(function (b, idx) {
            if (!b) return;
            if (idx + 1 === activeStep) {
                b.className = 'px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm';
            } else if (idx + 1 < activeStep) {
                b.className = 'px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm';
            } else {
                b.className = 'px-2.5 py-0.5 rounded-full bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm';
            }
        });
    }

    if (continueBtn) {
        continueBtn.addEventListener('click', function () {
            var nameEl = document.getElementById('audit-name');
            var emailEl = document.getElementById('audit-email');
            if (nameEl && !nameEl.checkValidity()) { nameEl.reportValidity(); return; }
            if (emailEl && !emailEl.checkValidity()) { emailEl.reportValidity(); return; }
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
            setBadges(2);
        });
    }

    document.querySelectorAll('.day-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var day = btn.getAttribute('data-day');
            if (inputDay) inputDay.value = day;
            document.querySelectorAll('.day-btn').forEach(function (b) {
                if (b === btn) {
                    b.className = 'day-btn p-gutter-md rounded border border-light-primary bg-light-surface-container-low text-left';
                } else {
                    b.className = 'day-btn p-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-left hover:border-light-primary';
                }
            });
        });
    });

    document.querySelectorAll('.time-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var time = btn.getAttribute('data-time');
            if (inputTime) inputTime.value = time;
            document.querySelectorAll('.time-btn').forEach(function (b) {
                if (b === btn) {
                    b.className = 'time-btn py-2.5 px-gutter-md rounded border border-light-primary bg-light-primary text-light-on-primary font-label text-label-md tabular-nums';
                } else {
                    b.className = 'time-btn py-2.5 px-gutter-md rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-md tabular-nums';
                }
            });
        });
    });

    var backBtn = document.getElementById('back-to-step-1');
    if (backBtn) {
        backBtn.addEventListener('click', function () {
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            setBadges(1);
        });
    }

    var resetBtn = document.getElementById('reset-booking-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            step3.classList.add('hidden');
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            setBadges(1);
        });
    }
})();
</script>
@endpush
