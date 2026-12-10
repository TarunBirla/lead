@extends('layouts.app')

@section('title', 'Nexteck — Human + AI Lead Generation Engine')
@section('meta_description', 'Turn your business into a consistent lead generation machine. Nexteck pairs result-oriented AI execution with mandatory Human Approval Gates across Outbound, Inbound, and SEO/AEO/GEO.')
@section('canonical', route('home'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "Do I need technical or marketing knowledge to work with Nexteck?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. We explain every step in plain English, agree on clear targets with you before anything goes live, and handle the technical setup across outreach, content, website pages, and tracking."
            }
        },
        {
            "@type": "Question",
            "name": "How is Nexteck different from a traditional marketing agency?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Instead of running disconnected social posts or isolated email blasts, Nexteck connects outbound outreach, helpful inbound content, search and AI visibility, and website conversion into one measurable system."
            }
        },
        {
            "@type": "Question",
            "name": "What happens during the Free Technology Audit?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "We review your website performance, digital presence, lead capture journey, marketing opportunities, and workflow bottlenecks, then walk you through practical improvements on a clear 30-minute call."
            }
        },
        {
            "@type": "Question",
            "name": "Who approves the emails and social media posts before they are sent?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "You do. Every outreach message, social post, and budget decision goes through your approval before publication or sending."
            }
        }
    ]
}
</script>
@endpush

@section('content')
{{-- 1. HERO SECTION (Exact Figma RovaLeadEngine Layout) --}}
<section id="thesis" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- Left Thesis Column --}}
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">verified_user</span>
                    <span class="font-label text-label-sm">BRAND-SAFE LEAD GENERATION · NEXTECK ARCHITECTURE</span>
                </div>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    Consistent Lead Generation. Built by Human + AI.
                </h1>

                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Generic AI tools flood inboxes with off-brand noise. Nexteck pairs result-oriented AI execution with mandatory Human Approval Gates—so every email, social post, and pound spent drives booked calls without ever spoiling your brand.
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a href="#engine" data-nx-cta
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="font-body text-label-lg">Explore the 3-track engine</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                    </a>

                    <a href="{{ route('technology-audit') }}" data-nx-cta
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="font-body text-label-lg">Book a 30-min audit</span>
                    </a>
                </div>

                {{-- Compact Proof Strip --}}
                <div class="grid grid-cols-3 gap-gutter-md pt-gutter-lg border-t border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-on-surface tabular-nums">3 Tracks</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Outbound, Social &amp; SEO/AEO/GEO</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-secondary tabular-nums">100%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Human-approved sends &amp; spend</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-primary tabular-nums">&lt; 5 min</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Target response to audit leads</span>
                    </div>
                </div>
            </div>

            {{-- Right Interactive Human + AI Gate Demo --}}
            <div class="lg:col-span-5">
                <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">hub</span>
                            <span class="font-label text-label-md text-light-on-surface">LIVE GATE PREVIEW</span>
                        </div>
                        <span id="hero-gate-badge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">AWAITING HUMAN GATE</span>
                    </div>

                    <div class="flex flex-col gap-gutter-sm bg-light-surface-container-lowest p-gutter-md rounded border border-light-outline-variant">
                        <div class="flex items-center justify-between gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-primary">TRACK A · TOP-TIER OUTBOUND DRAFT</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">Score: 94/100</span>
                        </div>
                        <p class="font-body text-label-lg text-light-on-surface">
                            &#34;Quick question on your Q2 tech stack audit, Sarah&#34;
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Noticed Hartwell Logistics expanded to 42 staff in Leeds. We mapped three manual handoffs in your dispatch workflow—happy to share the 30-minute audit checklist we use with UK SMEs.
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Brand tone &amp; corporate domain check</span>
                            <span class="font-label text-label-sm text-light-secondary">PASSED</span>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Opt-out &amp; warmed-up domain routing</span>
                            <span class="font-label text-label-sm text-light-secondary">VERIFIED</span>
                        </div>
                    </div>

                    <div class="pt-gutter-sm">
                        <button id="hero-approve-btn" type="button"
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                            <span id="hero-approve-label" class="font-body text-label-lg">Approve &amp; queue sequence</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 2. AUDIENCE PLAYBOOK SECTION (Who runs Nexteck) --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
            <div>
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">BUILT FOR THREE TEAMS</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Who runs Nexteck</h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                One Human + AI architecture tailored to how UK SMEs, agencies, and growth teams win qualified calls.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">UK SMES · 10–100 STAFF</span>
                        <span class="material-symbols-outlined text-light-on-surface-variant text-title-md" aria-hidden="true">storefront</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Founders &amp; Business Owners</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Turn a free 30-minute technology audit into booked discovery calls. You approve every message and pound spent in 15 minutes a week.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('technology-audit') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>Book SME audit</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">MULTI-CLIENT DELIVERY</span>
                        <span class="material-symbols-outlined text-light-on-surface-variant text-title-md" aria-hidden="true">workspaces</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">B2B Marketing Agencies</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Scale outbound, social, and GEO blogs across client accounts with strict brand guardrails, verified contact sourcing, and zero auto-DMs.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>Request agency demo</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">PIPELINE &amp; REVOPS</span>
                        <span class="material-symbols-outlined text-light-on-surface-variant text-title-md" aria-hidden="true">trending_up</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">In-House Growth Teams</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Connect 5M+ verified contacts, LinkedIn/Instagram winners, and AI-readable daily blogs into one conversion funnel with weekly telemetry.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="#engine" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>Inspect engine specs</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 3. UK SME SUCCESS STORIES SECTION (Exact Figma Layout) --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div>
                <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">REAL UK SME OUTCOMES</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Trusted by founders who protect their brand.
                </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                How UK procurement leaders, hospitality platforms, and engineering SMEs turn Human + AI discipline into booked calls.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            {{-- Story 1: Pearlcon --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/outbound-outreach.webp') }}"
                         alt="Industrial procurement director at Pearlcon in a UK office"
                         loading="lazy" width="720" height="440"
                         class="w-full h-44 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">PEARLCON.COM · INDUSTRIAL MRO</span>
                            <a href="{{ route('outbound') }}" class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm hover:opacity-90">TRACK A</a>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            &#34;Every EPC outreach email reads like our senior buyer wrote it.&#34;
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Pearlcon sources spare parts across 5,000+ global manufacturers. Nexteck tiered 300 UK &amp; EMEA plant directors for 1-to-1 procurement audits while keeping every send human-approved.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <span class="font-headline text-headline-sm text-light-primary tabular-nums">4.6x RFQ lift</span>
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">1.3% BOUNCE</span>
                </div>
            </article>

            {{-- Story 2: HYST --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/inbound-marketing.webp') }}"
                         alt="Independent restaurant partner using HYST in West London"
                         loading="lazy" width="720" height="440"
                         class="w-full h-44 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">HYST.UK · HOSPITALITY TECH</span>
                            <a href="{{ route('inbound') }}" class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm hover:opacity-90">TRACK B</a>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            &#34;We only boosted posts that independent owners already saved.&#34;
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            HYST helps West London restaurants keep 100% commission-free revenue. Nexteck turned merchant savings stories into LinkedIn &amp; Instagram winners, capping boosts at £20/day.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <span class="font-headline text-headline-sm text-light-primary tabular-nums">38 venues</span>
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">£20/DAY CAP</span>
                </div>
            </article>

            {{-- Story 3: Thames Valley Precision --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/seo-ai-visibility.webp') }}"
                         alt="Operations director at a UK precision engineering firm"
                         loading="lazy" width="720" height="440"
                         class="w-full h-44 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">THAMES VALLEY · ENGINEERING</span>
                            <a href="{{ route('seo-ai') }}" class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm hover:opacity-90">TRACK C</a>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            &#34;AI assistants now cite our technical guides in buyer searches.&#34;
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            A 35-staff UK manufacturer replaced cold agency blasts with Nexteck&#39;s fact-checked daily AEO/GEO blogs and 5-minute audit booking flow—winning steady inbound calls.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <span class="font-headline text-headline-sm text-light-primary tabular-nums">11 calls / mo</span>
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">&lt; 5 MIN REPLY</span>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 4. INTERACTIVE 3-TRACK ENGINE BLUEPRINT --}}
<section id="engine" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg mb-gutter-xl">
            <div class="max-w-2xl">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">INTERACTIVE ENGINE BLUEPRINT</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Three tracks feed one conversion page.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">
                    Select a track below and click any step to inspect what Nexteck AI executes versus what your team approves.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md p-gutter-sm rounded bg-light-surface border border-light-outline-variant self-start lg:self-auto">
                <div class="flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-sm bg-light-primary"></span>
                    <span class="font-label text-label-sm text-light-on-surface">NEXTECK AI EXECUTES</span>
                </div>
                <div class="flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-sm bg-light-secondary"></span>
                    <span class="font-label text-label-sm text-light-on-surface">HUMAN GATE (YOU APPROVE)</span>
                </div>
            </div>
        </div>

        {{-- Track Tabs --}}
        <div role="tablist" aria-label="Nexteck 3-track engine" class="grid grid-cols-2 sm:inline-flex flex-wrap gap-gutter-xs p-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant mb-gutter-lg">
            <button role="tab" type="button" id="tab-track-a" aria-selected="true" tabindex="0" data-track="a"
                    class="track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant transition-colors duration-state-change ease-state-change">
                <span class="font-body text-body-sm sm:text-label-lg">Track A · Outbound</span>
            </button>
            <button role="tab" type="button" id="tab-track-b" aria-selected="false" tabindex="-1" data-track="b"
                    class="track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                <span class="font-body text-body-sm sm:text-label-lg">Track B · Social &amp; Boost</span>
            </button>
            <button role="tab" type="button" id="tab-track-c" aria-selected="false" tabindex="-1" data-track="c"
                    class="track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                <span class="font-body text-body-sm sm:text-label-lg">Track C · SEO, AEO &amp; GEO</span>
            </button>
            <button role="tab" type="button" id="tab-track-d" aria-selected="false" tabindex="-1" data-track="d"
                    class="track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                <span class="font-body text-body-sm sm:text-label-lg">Convert &amp; Book</span>
            </button>
        </div>

        {{-- Track Steps Grid + Inspector Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8">
                <div id="track-steps-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch"></div>
            </div>

            <aside aria-label="Step inspector" class="lg:col-span-4 rounded bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                    <span id="inspector-code" class="font-label text-label-md text-light-primary">TRACK A · STEP 01</span>
                    <span id="inspector-gate" class="inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">AI + HUMAN</span>
                </div>

                <h3 id="inspector-title" class="font-headline text-headline-sm text-light-on-surface">
                    Define the target and offer
                </h3>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-primary">WHAT NEXTECK AI DOES</span>
                    <p id="inspector-ai" class="font-body text-body-sm text-light-on-surface-variant"></p>
                </div>

                <div class="flex flex-col gap-gutter-xs p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN APPROVAL GATE</span>
                    <p id="inspector-human" class="font-body text-body-sm text-light-on-surface"></p>
                </div>

                <div class="flex items-center justify-between pt-gutter-sm border-t border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-on-surface-variant">KEY METRIC</span>
                    <span id="inspector-metric" class="font-label text-label-md text-light-on-surface tabular-nums"></span>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- 5. WEEKLY REVIEW LOOP SECTION --}}
<section id="loop" class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">autorenew</span>
                        <span class="font-label text-label-sm">WEEKLY REVIEW LOOP</span>
                    </div>

                    <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">
                        Paste your weekly numbers. Nexteck rewrites the weakest links.
                    </h2>

                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Every week, feed your email, social, boost, and booking numbers into Nexteck. It isolates which message, post, audience, or boost produced the most booked calls—then rewrites the underperformers and feeds both outbound and content tracks.
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                        <button type="button" data-week="1" class="week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg transition-colors duration-state-change ease-state-change">
                            Week 1 Baseline
                        </button>
                        <button type="button" data-week="4" class="week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change">
                            Week 4 Compounded
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-gutter-sm sm:gap-gutter-md">
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">POSITIVE REPLY RATE</span>
                        <span id="loop-reply" class="font-headline text-headline-md sm:text-headline-lg text-light-primary tabular-nums">2.4%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">4-touch outbound</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">BOUNCE RATE</span>
                        <span id="loop-bounce" class="font-headline text-headline-md sm:text-headline-lg text-light-secondary tabular-nums">2.1%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Threshold: &lt; 3.0%</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">BOOKINGS / 10 FORMS</span>
                        <span id="loop-booking" class="font-headline text-headline-md sm:text-headline-lg text-light-on-surface tabular-nums">4.2</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">&lt; 5 min response</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">PROVEN BOOST ROAS</span>
                        <span id="loop-boost" class="font-headline text-headline-md sm:text-headline-lg text-light-secondary tabular-nums">1.8x</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Boost winners only</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. TELEMETRY & GUARDRAILS SPLIT --}}
<section id="telemetry" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- What to Track Table (7 cols) --}}
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-light-primary block mb-gutter-xs">OUTPUT TELEMETRY</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">What to track</h2>
                </div>

                <div class="w-full overflow-x-auto rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">STAGE</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">MEASURE</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Email</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Delivered, bounce rate (keep under 3%), replies, positive replies</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Posts</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Reach, saves, comments, link clicks</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Boost</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Spend, cost per click, forms completed</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Blogs &amp; AI</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Search Console impressions and clicks, posts published, AI mentions in monthly checks</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Landing page</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Visitors to forms completed</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Booking</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Bookings per 10 forms, calls held</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Sales</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Proposals sent, projects won, cost per win</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Brand-Safe Guardrails (5 cols) --}}
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">BRAND PROTECTION</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Non-negotiable guardrails</h2>
                </div>

                <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                    <ul class="flex flex-col gap-gutter-md">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Email corporate addresses only, include a clear opt-out, and honour it immediately.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Verify where contact databases source their data before relying on any export.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Never auto-send messages or DMs on Instagram or LinkedIn. Humans send them.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Boost only posts that already earned real organic engagement after 48–72 hours.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Set a hard daily spending cap for every boost before a single pound is spent.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Review every AI-drafted blog for accuracy—never invent statistics, clients, or testimonials.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 7. CONVERSION / AUDIT & DEMO BOOKING SECTION (Dynamic Laravel Form) --}}
<section id="book-audit" class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary">START WITH ONE CONVERSION PAGE</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Book your 30-minute audit or Nexteck demo.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Every Nexteck track points to a focused conversion page like this one. Share your team size and biggest bottleneck—Nexteck prepares the brief and our team reviews it with you live.
                </p>
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-light-secondary text-headline-md" aria-hidden="true">schedule</span>
                    <div>
                        <p class="font-body text-label-lg text-light-on-surface">5-minute response standard</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Instant confirmation &amp; 30-minute review booking.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <form method="POST" action="{{ route('technology-audit.store') }}" class="nx-validated-form p-gutter-lg lg:p-gutter-xl rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md" novalidate>
                    @csrf
                    <div class="nx-hp-field" aria-hidden="true">
                        <label for="home_company_fax_hp">Leave blank</label>
                        <input type="text" id="home_company_fax_hp" name="company_fax_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-name" class="font-body text-label-lg text-light-on-surface">Full name <span class="text-light-primary">*</span></label>
                            <input id="lead-name" name="name" type="text" required value="{{ old('name') }}" placeholder="Alex Morgan" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your full name.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-email" class="font-body text-label-lg text-light-on-surface">Work email <span class="text-light-primary">*</span></label>
                            <input id="lead-email" name="email" type="email" required value="{{ old('email') }}" placeholder="alex@company.co.uk" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter a valid work email.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-company" class="font-body text-label-lg text-light-on-surface">Company name <span class="text-light-primary">*</span></label>
                            <input id="lead-company" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Hartwell Logistics Ltd" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company name.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-website" class="font-body text-label-lg text-light-on-surface">Website URL <span class="text-light-primary">*</span></label>
                            <input id="lead-website" name="website" type="text" required value="{{ old('website') }}" placeholder="https://company.co.uk" class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your website URL.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-industry" class="font-body text-label-lg text-light-on-surface">Industry <span class="text-light-primary">*</span></label>
                            <select id="lead-industry" name="industry" required class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                <option value="">Select industry...</option>
                                @foreach (config('nexteck.industries') as $industry)
                                    <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                                @endforeach
                            </select>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please select your industry.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="lead-size" class="font-body text-label-lg text-light-on-surface">Company size <span class="text-light-primary">*</span></label>
                            <select id="lead-size" name="company_size" required class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                <option value="">Select company size...</option>
                                @foreach (config('nexteck.company_sizes') as $size)
                                    <option value="{{ $size }}" @selected(old('company_size') === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please select company size.</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="lead-bottleneck" class="font-body text-label-lg text-light-on-surface">Biggest lead generation bottleneck <span class="text-light-primary">*</span></label>
                        <textarea id="lead-bottleneck" name="main_challenge" rows="3" required minlength="8" placeholder="e.g., Outbound feels generic and risks our brand tone, or social posts aren't converting into booked calls..." class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">{{ old('main_challenge') }}</textarea>
                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please describe your bottleneck (at least 8 characters).</span>
                    </div>

                    <div class="pt-gutter-xs flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <button type="submit" data-loading-text="Submitting Brief..."
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg">Unlock 30-min booking link</span>
                        </button>
                        <span class="font-label text-label-sm text-light-on-surface-variant">NO SPAM · HUMAN REVIEWED</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    // Hero Live Gate toggle
    var heroApproveBtn = document.getElementById('hero-approve-btn');
    var heroGateBadge = document.getElementById('hero-gate-badge');
    var heroApproveLabel = document.getElementById('hero-approve-label');
    var heroApproved = false;

    if (heroApproveBtn) {
        heroApproveBtn.addEventListener('click', function () {
            heroApproved = !heroApproved;
            if (heroApproved) {
                heroGateBadge.textContent = 'APPROVED · QUEUED';
                heroGateBadge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm';
                heroApproveLabel.textContent = 'Approved — reset gate preview';
            } else {
                heroGateBadge.textContent = 'AWAITING HUMAN GATE';
                heroGateBadge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm';
                heroApproveLabel.textContent = 'Approve & queue sequence';
            }
        });
    }

    // 3-Track Engine Data (Exact Figma Structure + Nexteck Content)
    var trackData = {
        a: [
            {
                code: 'TRACK A · STEP 01',
                gate: 'AI + HUMAN',
                title: 'Define the target and offer',
                summary: 'UK SMEs, 10–100 staff, founders and directors in one sector. Offer: free technology audit.',
                ai: 'Nexteck maps sector pain points and structures the free 30-minute technology audit positioning.',
                human: 'You confirm the ICP criteria, sector focus, and offer framing before any list is pulled.',
                metric: '1 focused sector / campaign'
            },
            {
                code: 'TRACK A · STEP 02',
                gate: 'VERIFIED DATA',
                title: 'Pull verified contacts',
                summary: 'Search the 5M+ contacts database and export about 300 corporate contacts as CSV.',
                ai: 'Filters by headcount, UK geography, and decision-maker seniority; excludes personal emails.',
                human: 'Verify data sourcing compliance before relying on the export.',
                metric: '~300 corporate CSV contacts'
            },
            {
                code: 'TRACK A · STEP 03',
                gate: 'BRAND VOICE',
                title: 'Score, tier and personalise',
                summary: 'Top tier gets full personalisation, the rest get sector-level messages.',
                ai: 'Scores each account and drafts tailored hooks for Tier 1 plus clean sector copy for Tier 2.',
                human: 'You review tone, claims, and personalisation accuracy so nothing sounds robotic.',
                metric: 'Tier 1: 1-to-1 · Tier 2: Sector'
            },
            {
                code: 'TRACK A · STEP 04',
                gate: 'YOU APPROVE',
                title: 'Send the 4-touch sequence',
                summary: 'Four touches over about two weeks from a separate, warmed-up domain.',
                ai: 'Schedules four concise follow-ups with mandatory opt-out links and domain throttling.',
                human: 'Zero messages leave until you click Approve. Replies route straight to your inbox.',
                metric: 'Keep bounce rate < 3%'
            }
        ],
        b: [
            {
                code: 'TRACK B · STEP 01',
                gate: 'AI DRAFTS',
                title: 'Draft two posts a week',
                summary: 'Built from real audit findings, automation examples and common mistakes.',
                ai: 'Turns anonymised discovery call insights into Instagram scripts/carousels and LinkedIn documents.',
                human: 'You check that every example reflects real client work—zero invented stats.',
                metric: '2 high-signal posts / week'
            },
            {
                code: 'TRACK B · STEP 02',
                gate: 'YOU APPROVE',
                title: 'Publish to Instagram & LinkedIn',
                summary: 'Short videos and carousels on Instagram, document and text posts on LinkedIn.',
                ai: 'Formats aspect ratios, captions, and bio/link CTAs pointing to the audit landing page.',
                human: 'You publish and handle all comments/DMs manually—never auto-DM.',
                metric: '0 automated DMs'
            },
            {
                code: 'TRACK B · STEP 03',
                gate: 'DATA PICK',
                title: 'Pick the winner',
                summary: 'After 48–72 hours, compare saves, comments, shares and link clicks.',
                ai: 'Ranks posts by high-intent engagement (saves and clicks, not vanity impressions).',
                human: 'You confirm the winning post that best represents your brand.',
                metric: '48–72h evaluation window'
            },
            {
                code: 'TRACK B · STEP 04',
                gate: 'YOU APPROVE SPEND',
                title: 'Promote only the proven post',
                summary: 'Small daily budget for 5–7 days, aimed at UK business owners.',
                ai: 'Configures UK SME targeting and tracks cost per click to form completion.',
                human: 'You set a hard spending cap before the boost starts. Never boost unproven posts.',
                metric: '5–7 day capped boost'
            }
        ],
        c: [
            {
                code: 'TRACK C · STEP 01',
                gate: 'FOUNDATIONS',
                title: 'Fix the foundations',
                summary: 'Fast, crawlable pages with one dedicated page per service and sector.',
                ai: 'Audits page speed, internal links, and missing service/sector landing pages.',
                human: 'You approve site structure changes so brand positioning stays sharp.',
                metric: '1 page per service & sector'
            },
            {
                code: 'TRACK C · STEP 02',
                gate: 'AEO & GEO',
                title: 'Make pages readable by AI',
                summary: 'Structured data and plain-answer formatting that search and AI assistants parse.',
                ai: 'Generates schema markup and answer-first FAQ blocks for search engines and LLMs.',
                human: 'You verify technical accuracy before publishing.',
                metric: 'Structured schema + plain answers'
            },
            {
                code: 'TRACK C · STEP 03',
                gate: 'YOU APPROVE',
                title: 'Draft the daily blog',
                summary: 'One real buyer question per post, 400–800 words, answer first.',
                ai: 'Drafts concise, answer-first articles grounded in real buyer questions.',
                human: 'Mandatory accuracy review—never invent statistics, clients, or testimonials.',
                metric: '400–800 words · Answer first'
            },
            {
                code: 'TRACK C · STEP 04',
                gate: 'COMPOUNDING',
                title: 'Publish, share, measure',
                summary: 'Publish, submit to Search Console, share excerpts, then test in AI assistants.',
                ai: 'Tracks Search Console impressions, clicks, and monthly AI-assistant citation checks.',
                human: 'Reviews monthly AI visibility trends to guide next month’s topics.',
                metric: 'Monthly AI citation checks'
            }
        ],
        d: [
            {
                code: 'CONVERT · STEP 01',
                gate: 'SINGLE FUNNEL',
                title: 'Free technology audit page',
                summary: 'One short form: name, work email, company size and biggest bottleneck.',
                ai: 'Captures structured lead context from all three tracks on one focused page.',
                human: 'You control the offer and qualification fields.',
                metric: 'Visitors -> forms completed'
            },
            {
                code: 'CONVERT · STEP 02',
                gate: 'INSTANT BOOKING',
                title: 'Book a 30-minute review',
                summary: 'Booking link appears straight after the form, with confirmation and reminders.',
                ai: 'Triggers instant calendar routing and reminders; respond within 5 minutes for peak conversion.',
                human: 'Receives instant notification for high-fit SMEs.',
                metric: '< 5 min response target'
            },
            {
                code: 'CONVERT · STEP 03',
                gate: 'AI BRIEFING',
                title: 'Prepare the call',
                summary: 'Summarise the lead’s answers and draft the first reply and call notes.',
                ai: 'Produces a 1-page pre-call brief from the form answers and company context.',
                human: 'You review the brief in 2 minutes before stepping onto the call.',
                metric: 'Bookings per 10 forms'
            },
            {
                code: 'CONVERT · STEP 04',
                gate: 'HUMAN CLOSE',
                title: 'Discovery call and audit',
                summary: 'Quantify the cost of the problem, then offer the fixed-price next step.',
                ai: 'Logs call outcomes into the Weekly Review Loop to sharpen next week’s messaging.',
                human: 'You lead the human conversation, build trust, and close the engagement.',
                metric: 'Proposals sent & cost per win'
            }
        ]
    };

    var stepsGrid = document.getElementById('track-steps-grid');
    var tabButtons = document.querySelectorAll('.track-tab');
    var inspCode = document.getElementById('inspector-code');
    var inspGate = document.getElementById('inspector-gate');
    var inspTitle = document.getElementById('inspector-title');
    var inspAi = document.getElementById('inspector-ai');
    var inspHuman = document.getElementById('inspector-human');
    var inspMetric = document.getElementById('inspector-metric');

    var activeTrack = 'a';
    var activeStepIdx = 0;

    function updateInspector(step) {
        if (!inspCode) return;
        inspCode.textContent = step.code;
        inspGate.textContent = step.gate;
        inspTitle.textContent = step.title;
        inspAi.textContent = step.ai;
        inspHuman.textContent = step.human;
        inspMetric.textContent = step.metric;
    }

    function renderTrack(trackKey) {
        activeTrack = trackKey;
        var steps = trackData[trackKey];
        if (!steps || !stepsGrid) return;

        stepsGrid.innerHTML = steps.map(function (step, idx) {
            var isSelected = idx === activeStepIdx;
            var borderClass = isSelected
                ? 'border-light-primary bg-light-surface-container-low'
                : 'border-light-outline-variant bg-light-surface-container-lowest hover:border-light-primary';
            return (
                '<div role="button" tabindex="0" data-step-idx="' + idx + '" class="step-card h-full flex flex-col justify-between gap-gutter-sm p-gutter-md lg:p-gutter-lg rounded border ' + borderClass + ' focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary cursor-pointer transition-colors duration-state-change ease-state-change">' +
                    '<div class="flex flex-col gap-gutter-sm">' +
                        '<header class="flex items-center justify-between gap-gutter-sm">' +
                            '<span class="font-label text-label-sm text-light-primary">' + step.code + '</span>' +
                            '<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">' + step.gate + '</span>' +
                        '</header>' +
                        '<div>' +
                            '<h3 class="font-headline text-headline-sm text-light-on-surface mb-gutter-xs">' + step.title + '</h3>' +
                            '<p class="font-body text-body-sm text-light-on-surface-variant">' + step.summary + '</p>' +
                        '</div>' +
                    '</div>' +
                    '<div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">' +
                        '<span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">' + step.metric + '</span>' +
                        '<span class="material-symbols-outlined text-body-lg text-light-primary" aria-hidden="true">arrow_forward</span>' +
                    '</div>' +
                '</div>'
            );
        }).join('');

        updateInspector(steps[activeStepIdx]);

        stepsGrid.querySelectorAll('.step-card').forEach(function (card) {
            card.addEventListener('click', function () {
                activeStepIdx = parseInt(card.getAttribute('data-step-idx'), 10);
                renderTrack(activeTrack);
            });
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    activeStepIdx = parseInt(card.getAttribute('data-step-idx'), 10);
                    renderTrack(activeTrack);
                }
            });
        });
    }

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var track = btn.getAttribute('data-track');
            activeStepIdx = 0;
            tabButtons.forEach(function (b) {
                var selected = b === btn;
                b.setAttribute('aria-selected', selected ? 'true' : 'false');
                b.setAttribute('tabindex', selected ? '0' : '-1');
                if (selected) {
                    b.className = 'track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant transition-colors duration-state-change ease-state-change';
                } else {
                    b.className = 'track-tab px-2 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change';
                }
            });
            renderTrack(track);
        });
    });

    renderTrack('a');

    // Weekly Loop Simulator
    var weekButtons = document.querySelectorAll('.week-toggle');
    var loopReply = document.getElementById('loop-reply');
    var loopBounce = document.getElementById('loop-bounce');
    var loopBooking = document.getElementById('loop-booking');
    var loopBoost = document.getElementById('loop-boost');

    weekButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var week = btn.getAttribute('data-week');
            weekButtons.forEach(function (b) {
                if (b === btn) {
                    b.className = 'week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg transition-colors duration-state-change ease-state-change';
                } else {
                    b.className = 'week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change';
                }
            });
            if (week === '4') {
                loopReply.textContent = '5.8%';
                loopBounce.textContent = '1.4%';
                loopBooking.textContent = '6.5';
                loopBoost.textContent = '3.4x';
            } else {
                loopReply.textContent = '2.4%';
                loopBounce.textContent = '2.1%';
                loopBooking.textContent = '4.2';
                loopBoost.textContent = '1.8x';
            }
        });
    });
})();
</script>
@endpush
