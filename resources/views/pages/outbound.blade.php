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
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'Outbound Lead Generation', 'url' => route('outbound')],
    ],
    'eyebrow' => 'TRACK A · OUTBOUND LEAD GENERATION',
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
])

{{-- Plain-English Overview --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-lg">
        <div class="max-w-3xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-primary">PLAIN-ENGLISH OVERVIEW</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">What Is Outbound Lead Generation?</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                Instead of waiting for potential customers to stumble across your website, outbound lead generation means politely introducing your business directly to people who genuinely match your ideal client profile — with a clear, useful reason to reply.
            </p>
        </div>

        <div class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-light-primary">
            <span class="font-label text-label-sm text-light-primary block mb-gutter-xs">SIMPLE EXAMPLE</span>
            <p class="font-body text-body-md text-light-on-surface">
                Imagine you provide IT or operations consulting to UK manufacturing companies with 20 to 80 staff. Rather than hoping a factory director searches Google tonight, we find verified directors at suitable UK firms, check their public website for obvious technology friction, and send a short email offering a Free Technology Audit.
            </p>
        </div>
    </div>
</section>

{{-- 9 Outbound Stages --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="mb-gutter-xl">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">STEP-BY-STEP EXECUTION</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">Every Stage of a Responsible Outbound Campaign</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Quality and domain reputation come first. Here is how each step works in simple terms.</p>
        </div>

        @php
            $stages = [
                ['num' => '01', 'title' => 'Ideal Customer Profile (ICP)', 'desc' => 'We define the exact type of business you serve best — industry, employee count (10–100 staff), location, and key decision-maker titles.', 'noteLabel' => 'EXAMPLE', 'note' => 'Operations directors at UK logistics firms with 15–75 staff.'],
                ['num' => '02', 'title' => 'Business Research', 'desc' => 'We review candidate companies to make sure they are active, relevant, and likely to benefit from your services before adding them to an outreach list.', 'noteLabel' => 'WHY', 'note' => 'Stops you from emailing companies that are too small or irrelevant.'],
                ['num' => '03', 'title' => 'Contact Identification', 'desc' => 'We identify the right corporate contacts — such as Founders, Managing Directors, or Marketing Heads — rather than sending messages to generic info@ inboxes.', 'noteLabel' => 'RULE', 'note' => 'Corporate business addresses only; sole traders are excluded.'],
                ['num' => '04', 'title' => 'Contact Verification', 'desc' => 'We verify email deliverability before launching. If bounce rates approach 3% or data quality slips, we pause and clean the list immediately.', 'noteLabel' => 'WHY', 'note' => 'Protects your domain reputation so emails land in primary inboxes.'],
                ['num' => '05', 'title' => 'Lead Prioritisation', 'desc' => 'We score contacts so your highest-fit Tier-1 companies receive custom research, while wider groups receive tailored sector messaging.', 'noteLabel' => 'RESULT', 'note' => 'Better personalisation where it matters most.'],
                ['num' => '06', 'title' => 'Personalised Email Preparation', 'desc' => 'We write short, conversational emails focused on a problem the prospect recognises — linking to your Free Technology Audit rather than a brochure.', 'noteLabel' => 'HUMAN GATE', 'note' => 'Every email sequence is approved by you before sending.'],
                ['num' => '07', 'title' => 'Follow-Up Strategy', 'desc' => 'Busy directors rarely reply to the first email. We use a polite four-touch schedule spaced over roughly two weeks from a warmed-up domain.', 'noteLabel' => 'COMPLIANCE', 'note' => 'Every message includes a clear, immediate opt-out option.'],
                ['num' => '08', 'title' => 'Reply Management', 'desc' => 'When prospects reply with questions or interest, responses are categorised quickly and helpful replies are drafted so warm leads never wait.', 'noteLabel' => 'SPEED', 'note' => 'Faster replies drive significantly higher call-booking rates.'],
                ['num' => '09', 'title' => 'Campaign Measurement', 'desc' => 'We track emails delivered, bounce rate (under 3%), total replies, positive interest, audit requests, and discovery calls booked weekly.', 'noteLabel' => 'IMPROVEMENT', 'note' => 'Weak subject lines or angles are rewritten weekly.'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($stages as $s)
                <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface border border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">STEP {{ $s['num'] }}</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">TRACK A</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $s['title'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $s['desc'] }}</p>
                    </div>
                    <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <span class="font-label text-label-sm text-light-secondary block">{{ $s['noteLabel'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface">{{ $s['note'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Outbound FAQ --}}
<section class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-lg">Outbound Questions Answered Simply</h2>
            <div class="nx-faq-group flex flex-col gap-gutter-sm">
                <div class="rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="true" data-faq-target="ob-faq-1">
                            <span class="font-headline text-headline-sm text-light-on-surface">Will outbound emails harm my main company website domain?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="ob-faq-1" class="px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant">
                        <p class="font-body text-body-md text-light-on-surface-variant">No. Best practice is to send outreach campaigns from a separate, properly configured and warmed-up outreach domain so your primary company inbox and domain reputation stay protected.</p>
                    </div>
                </div>
                <div class="rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="false" data-faq-target="ob-faq-2">
                            <span class="font-headline text-headline-sm text-light-on-surface">Why offer a Free Technology Audit instead of asking for a sales call straight away?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="ob-faq-2" class="hidden px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant">
                        <p class="font-body text-body-md text-light-on-surface-variant">Decision-makers receive dozens of generic sales pitches every week. Offering a practical, zero-pressure Technology Audit gives them a concrete reason to engage and lets you demonstrate expertise before proposing any paid work.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
