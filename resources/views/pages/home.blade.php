@extends('layouts.app')

@section('title', 'Nexteck Business Growth System | Consistent B2B Lead Generation')
@section('meta_description', 'Turn your business into a consistent lead generation machine. Nexteck combines outbound outreach, inbound marketing, SEO & AI visibility, and free technology audits.')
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
            "name": "Does Nexteck guarantee top Google rankings or AI search mentions?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Nobody can honestly guarantee search rankings or AI citations. What we do is put strong technical foundations, helpful buyer-focused answers, and structured data in place so search engines and AI assistants can understand your business clearly."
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
{{-- 1. HERO SECTION --}}
<section id="thesis" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- Left Thesis Column --}}
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">verified_user</span>
                    <span class="font-label text-label-sm">NEXTECK BUSINESS GROWTH SYSTEM · HUMAN + AI</span>
                </div>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    Turn Your Business Into a <span class="text-light-primary">Consistent Lead Generation</span> Machine.
                </h1>

                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Discover a smarter way to attract potential customers, improve your online visibility, and turn business opportunities into meaningful conversations—with mandatory Human Approval Gates so nothing ever spoils your brand.
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a href="{{ route('technology-audit') }}" data-nx-cta
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="font-body text-label-lg">Get Your Free Technology Audit</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>

                    <a href="{{ route('how-it-works') }}" data-nx-cta
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="font-body text-label-lg">Explore Our Strategy</span>
                    </a>
                </div>

                {{-- Compact Proof Strip --}}
                <div class="grid grid-cols-3 gap-gutter-md pt-gutter-lg border-t border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-on-surface tabular-nums">3 Channels</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Outbound, Inbound &amp; SEO/AEO/GEO</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-secondary tabular-nums">100%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Human-approved sends &amp; spend</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-sm sm:text-headline-md text-light-primary tabular-nums">30 Min</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Free plain-English tech audit</span>
                    </div>
                </div>
            </div>

            {{-- Right Interactive Live Gate Preview --}}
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
                            <span class="font-label text-label-sm text-light-primary">OUTBOUND · TIER-1 AUDIT INVITE</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">Fit: 94/100</span>
                        </div>
                        <p class="font-body text-label-lg text-light-on-surface">
                            &#34;Quick question on your website &amp; lead flow, Sarah&#34;
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Reviewed your UK logistics site—spotted three manual handoffs between enquiry forms and follow-up. Happy to share a 30-minute Free Technology Audit checklist.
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

                    <div class="pt-gutter-xs">
                        <button id="hero-approve-btn" type="button"
                                class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                            <span id="hero-approve-label" class="font-body text-label-lg">Approve &amp; queue 4-step sequence</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 2. CLARITY BEFORE COMPLEXITY / THREE PILLARS --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
            <div>
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">CLARITY BEFORE COMPLEXITY</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">A Practical System Built for Business Owners</h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Nexteck builds one clear journey where every marketing and technology activity supports the next—from first impression to booked sales conversation.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">01 · IDEAL BUYERS</span>
                        <span class="material-symbols-outlined text-light-on-surface-variant text-title-md" aria-hidden="true">explore</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Built Around Real Buyers</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        We start by defining exactly who your best customers are, what problems keep them awake, and why they choose to speak with you.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('technology-audit') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>Book Free Audit</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">02 · CONNECTED SYSTEM</span>
                        <span class="material-symbols-outlined text-light-on-surface-variant text-title-md" aria-hidden="true">layers</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Every Channel Connected</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Direct emails, LinkedIn and Instagram posts, and search articles all guide interested decision-makers to one high-clarity audit page.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('how-it-works') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>See 9-Step System</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-secondary">03 · HUMAN CONTROL</span>
                        <span class="material-symbols-outlined text-light-secondary text-title-md" aria-hidden="true">verified_user</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">You Stay in Control</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Nothing is sent or published without your review. Every step is measured weekly so you see what brings real enquiries—not vanity numbers.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="#engine" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:text-light-primary-container">
                        <span>Inspect 3-Track Engine</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 3. THREE LEAD-GENERATION CHANNELS SHOWCASE --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div>
                <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">THREE WAYS CUSTOMERS FIND YOU</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Three Lead-Generation Channels Working Together.
                </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Fast direct outreach, trust-building social content, and compounding search &amp; AI visibility—all pointing to one clear conversion flow.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            {{-- Channel 1: Outbound --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/outbound-outreach.webp') }}"
                         alt="Growth strategist and business director reviewing verified outbound contact lists"
                         loading="lazy" width="720" height="440"
                         class="w-full h-52 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">CHANNEL 01 · OUTBOUND</span>
                            <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">FASTEST START</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            1. Outbound Lead Generation
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            We identify and verify corporate decision-makers matching your ideal profile, then send polite, personalised 4-step emails introducing your Free Technology Audit.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <a href="{{ route('outbound') }}" class="font-body text-label-lg text-light-primary hover:text-light-primary-container inline-flex items-center gap-1">
                        <span>Explore Outbound</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">&lt; 3% BOUNCE</span>
                </div>
            </article>

            {{-- Channel 2: Inbound --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/inbound-marketing.webp') }}"
                         alt="Marketing professionals planning LinkedIn and Instagram business growth content"
                         loading="lazy" width="720" height="440"
                         class="w-full h-52 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">CHANNEL 02 · INBOUND</span>
                            <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">BUILDS TRUST</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            2. Inbound Marketing
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            We turn real audit lessons and customer questions into clear LinkedIn posts, Instagram carousels, and short explainer videos—boosting only proven winners.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <a href="{{ route('inbound') }}" class="font-body text-label-lg text-light-primary hover:text-light-primary-container inline-flex items-center gap-1">
                        <span>Explore Inbound</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                    <span class="font-label text-label-sm text-light-secondary tabular-nums">0 AUTO-DMS</span>
                </div>
            </article>

            {{-- Channel 3: SEO, AEO & GEO --}}
            <article class="h-full flex flex-col justify-between rounded bg-light-surface border border-light-outline-variant overflow-hidden">
                <div>
                    <img src="{{ asset('assets/images/services/seo-ai-visibility.webp') }}"
                         alt="Consultant and business leader reviewing Google search and AI visibility performance"
                         loading="lazy" width="720" height="440"
                         class="w-full h-52 sm:h-56 object-cover border-b border-light-outline-variant">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">CHANNEL 03 · SEARCH &amp; AI</span>
                            <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">COMPOUNDS</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">
                            3. SEO, AEO &amp; GEO Visibility
                        </h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            We structure your site with clean HTML, answer-first buyer guides, and technical schema so Google and AI assistants understand your services accurately.
                        </p>
                    </div>
                </div>
                <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-between">
                    <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="font-body text-label-lg text-light-primary hover:text-light-primary-container inline-flex items-center gap-1">
                        <span>Explore 5-Pillar SEO</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                    <span class="font-label text-label-sm text-light-secondary">SCHEMA READY</span>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 4. INTERACTIVE 3-TRACK ENGINE BLUEPRINT --}}
<section id="engine" class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg mb-gutter-xl">
            <div class="max-w-2xl">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">INTERACTIVE SYSTEM BLUEPRINT</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Three tracks feed one conversion page.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">
                    Select a track below and click any step to inspect what Nexteck executes versus what your team approves.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant self-start lg:self-auto">
                <div class="flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-sm bg-light-primary"></span>
                    <span class="font-label text-label-sm text-light-on-surface">NEXTECK PREPARES</span>
                </div>
                <div class="flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-sm bg-light-secondary"></span>
                    <span class="font-label text-label-sm text-light-on-surface">HUMAN GATE (YOU APPROVE)</span>
                </div>
            </div>
        </div>

        {{-- Track Tabs --}}
        <div role="tablist" aria-label="Nexteck 3-track engine" class="grid grid-cols-2 sm:inline-flex flex-wrap gap-gutter-xs p-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant mb-gutter-lg">
            <button role="tab" type="button" id="tab-track-a" aria-selected="true" data-track="a"
                    class="track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant transition-colors duration-state-change ease-state-change text-left sm:text-center">
                <span class="font-body text-body-sm sm:text-label-lg">Track A · Outbound</span>
            </button>
            <button role="tab" type="button" id="tab-track-b" aria-selected="false" data-track="b"
                    class="track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change text-left sm:text-center">
                <span class="font-body text-body-sm sm:text-label-lg">Track B · Inbound</span>
            </button>
            <button role="tab" type="button" id="tab-track-c" aria-selected="false" data-track="c"
                    class="track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change text-left sm:text-center">
                <span class="font-body text-body-sm sm:text-label-lg">Track C · SEO/AEO/GEO</span>
            </button>
            <button role="tab" type="button" id="tab-track-d" aria-selected="false" data-track="d"
                    class="track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change text-left sm:text-center">
                <span class="font-body text-body-sm sm:text-label-lg">Lead Conversion</span>
            </button>
        </div>

        {{-- 4-Step Pipeline Grid + Step Inspector --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8">
                <div id="track-steps-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch"></div>
            </div>

            <aside aria-label="Step inspector" class="lg:col-span-4 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                    <span id="inspector-code" class="font-label text-label-md text-light-primary">TRACK A · STEP 01</span>
                    <span id="inspector-gate" class="inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">AI + HUMAN</span>
                </div>

                <h3 id="inspector-title" class="font-headline text-headline-sm text-light-on-surface">
                    Define the target and offer
                </h3>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-primary">WHAT NEXTECK EXECUTES</span>
                    <p id="inspector-ai" class="font-body text-body-sm text-light-on-surface-variant"></p>
                </div>

                <div class="flex flex-col gap-gutter-xs p-gutter-md rounded bg-light-surface border border-light-outline-variant">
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

{{-- 5. WEEKLY REVIEW LOOP --}}
<section id="loop" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-lg lg:p-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">autorenew</span>
                        <span class="font-label text-label-sm">WEEKLY REVIEW LOOP</span>
                    </div>

                    <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">
                        Review weekly numbers. Refine the weakest links.
                    </h2>

                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Every week, we track email delivery, social engagement, search clicks, and audit bookings—isolating which messages produce real calls and rewriting underperformers quickly.
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                        <button type="button" data-week="1" class="week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg transition-colors duration-state-change ease-state-change">
                            Week 1 Baseline
                        </button>
                        <button type="button" data-week="4" class="week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change">
                            Week 4 Compounded
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-gutter-sm sm:gap-gutter-md">
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">POSITIVE REPLY RATE</span>
                        <span id="loop-reply" class="font-headline text-headline-md sm:text-headline-lg text-light-primary tabular-nums">2.4%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">4-touch outbound</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">BOUNCE RATE</span>
                        <span id="loop-bounce" class="font-headline text-headline-md sm:text-headline-lg text-light-secondary tabular-nums">2.1%</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Threshold: &lt; 3.0%</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">BOOKINGS / 10 FORMS</span>
                        <span id="loop-booking" class="font-headline text-headline-md sm:text-headline-lg text-light-on-surface tabular-nums">4.2</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">&lt; 5 min response</span>
                    </div>
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">PROVEN BOOST ROAS</span>
                        <span id="loop-boost" class="font-headline text-headline-md sm:text-headline-lg text-light-secondary tabular-nums">1.8x</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Boost winners only</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. WHY STRUCTURE WINS + TELEMETRY & GUARDRAILS --}}
<section id="telemetry" class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">

        {{-- Without vs With Nexteck System --}}
        <div>
            <div class="mb-gutter-lg">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">WHY STRUCTURE WINS</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Why Random Marketing Fails — and a Structured System Succeeds</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
                <div class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <span class="self-start px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">WITHOUT A SYSTEM</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Disconnected Effort &amp; Unpredictable Months</h3>
                    <ul class="flex flex-col gap-gutter-sm">
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-light-error text-title-md shrink-0" aria-hidden="true">cancel</span>
                            <span>Occasional social posts with no clear next step for readers</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-light-error text-title-md shrink-0" aria-hidden="true">cancel</span>
                            <span>Generic cold emails sent without checking if contacts fit</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-light-error text-title-md shrink-0" aria-hidden="true">cancel</span>
                            <span>A website that explains features instead of customer outcomes</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-light-error text-title-md shrink-0" aria-hidden="true">cancel</span>
                            <span>Slow responses that let warm enquiries go cold</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-light-error text-title-md shrink-0" aria-hidden="true">cancel</span>
                            <span>No simple scorecard showing which channel actually works</span>
                        </li>
                    </ul>
                </div>

                <div class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-secondary flex flex-col gap-gutter-md">
                    <span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">WITH THE NEXTECK SYSTEM</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">One Connected Lead-Generation Engine</h3>
                    <ul class="flex flex-col gap-gutter-sm">
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span>Clear target customer profile shared across every channel</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span>Verified outreach paired with helpful LinkedIn &amp; search content</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span>Every link directs prospects to a high-value Free Technology Audit</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span>Prompt, structured follow-up turning enquiries into booked calls</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span>Weekly performance review so weak messages are refined quickly</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Telemetry Table & Guardrails Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-light-primary block mb-gutter-xs">OUTPUT TELEMETRY</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">What we track weekly</h2>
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
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Email</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Delivered, bounce rate (keep under 3%), replies, positive replies</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Posts</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Reach, saves, comments, link clicks</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Boost</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Spend, cost per click, forms completed</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Blogs &amp; AI</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Search Console impressions &amp; clicks, AI visibility checks</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Landing page</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Visitors to forms completed</td>
                            </tr>
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">Booking &amp; Sales</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">Bookings per 10 forms, calls held, proposals sent, projects won</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-light-secondary block mb-gutter-xs">BRAND PROTECTION</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Non-negotiable guardrails</h2>
                </div>

                <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg">
                    <ul class="flex flex-col gap-gutter-md">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Email corporate addresses only, include a clear opt-out, and honour it immediately.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Verify contact data sourcing compliance before relying on any outreach list.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Never auto-send messages or DMs on Instagram or LinkedIn. Real humans reply.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Boost only posts that earned organic engagement after 48–72 hours with hard daily caps.</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface">Review every article for factual accuracy—never invent statistics or client claims.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. FREQUENTLY ASKED QUESTIONS --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="max-w-3xl mx-auto">
            <div class="mb-gutter-lg">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">COMMON QUESTIONS</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Frequently Asked Questions</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Straightforward answers for business owners and decision-makers.</p>
            </div>

            @php
                $faqs = [
                    [
                        'q' => 'Do I need technical or marketing knowledge to work with Nexteck?',
                        'a' => 'No. We explain every recommendation in plain English, agree on priorities with you upfront, and handle the technical setup across outreach, website structure, forms, and performance tracking.',
                        'open' => true,
                    ],
                    [
                        'q' => 'How is Nexteck different from a traditional marketing agency?',
                        'a' => 'Instead of running disconnected social posts or isolated email blasts, Nexteck connects outbound outreach, helpful inbound content, search and AI visibility, and website conversion into one measurable business growth system.',
                        'open' => false,
                    ],
                    [
                        'q' => 'What happens during the Free Technology Audit?',
                        'a' => 'We review your website speed, search and AI readability, lead capture forms, marketing opportunities, and manual workflow bottlenecks. You receive clear, practical takeaways on a 30-minute walkthrough call — with zero obligation.',
                        'open' => false,
                    ],
                    [
                        'q' => 'Does Nexteck guarantee top Google rankings or AI search mentions?',
                        'a' => 'No. Nobody can honestly guarantee search rankings or AI citations. What we do is put strong technical foundations, clear buyer-focused answers, and structured data in place so search engines and AI assistants can understand your business accurately.',
                        'open' => false,
                    ],
                    [
                        'q' => 'Who approves emails and social media posts before they go live?',
                        'a' => 'You do. Every outreach message, social post, article, and promotional budget goes through your review and approval before anything is sent or published.',
                        'open' => false,
                    ],
                ];
            @endphp

            <div class="nx-faq-group flex flex-col gap-gutter-sm">
                @foreach ($faqs as $idx => $faq)
                    <div class="rounded border border-light-outline-variant bg-light-surface">
                        <h3>
                            <button type="button"
                                    class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left"
                                    aria-expanded="{{ $faq['open'] ? 'true' : 'false' }}"
                                    data-faq-target="home-faq-{{ $idx }}">
                                <span class="font-headline text-headline-sm text-light-on-surface">{{ $faq['q'] }}</span>
                                <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0 transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </button>
                        </h3>
                        <div id="home-faq-{{ $idx }}" class="{{ $faq['open'] ? '' : 'hidden' }} px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant bg-light-surface-container-lowest">
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 8. CONVERSION / AUDIT BOOKING SECTION --}}
<section id="book-audit" class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary">START WITH CLARITY</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Request your Free Technology Audit.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Before investing in ads or complex software, get a plain-English review of your website, digital presence, lead flow, and automation opportunities—followed by a 30-minute walkthrough.
                </p>

                <div class="grid grid-cols-2 gap-gutter-sm">
                    <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">speed</span>
                        <span>Website Performance</span>
                    </div>
                    <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">public</span>
                        <span>Search &amp; AI Visibility</span>
                    </div>
                    <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">filter_alt</span>
                        <span>Lead Capture Gaps</span>
                    </div>
                    <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">memory</span>
                        <span>Automation Ops</span>
                    </div>
                </div>

                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-light-secondary text-headline-md" aria-hidden="true">schedule</span>
                    <div>
                        <p class="font-body text-label-lg text-light-on-surface">1-business-day turnaround</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Covered by mutual UK GDPR &amp; NDA standards.</p>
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
                            <label for="home_audit_name" class="font-body text-label-lg text-light-on-surface">Full name <span class="text-light-primary">*</span></label>
                            <input id="home_audit_name" name="name" type="text" required value="{{ old('name') }}" placeholder="Alex Morgan"
                                   class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your full name.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="home_audit_email" class="font-body text-label-lg text-light-on-surface">Business email <span class="text-light-primary">*</span></label>
                            <input id="home_audit_email" name="email" type="email" required value="{{ old('email') }}" placeholder="alex@company.co.uk"
                                   class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter a valid business email.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="home_audit_company" class="font-body text-label-lg text-light-on-surface">Company name <span class="text-light-primary">*</span></label>
                            <input id="home_audit_company" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Your company Ltd"
                                   class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company name.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="home_audit_website" class="font-body text-label-lg text-light-on-surface">Website URL <span class="text-light-primary">*</span></label>
                            <input id="home_audit_website" name="website" type="text" required value="{{ old('website') }}" placeholder="https://yourcompany.co.uk"
                                   class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your website URL.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="home_audit_industry" class="font-body text-label-lg text-light-on-surface">Industry <span class="text-light-primary">*</span></label>
                            <select id="home_audit_industry" name="industry" required
                                    class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                <option value="">Select industry...</option>
                                @foreach (config('nexteck.industries') as $industry)
                                    <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                                @endforeach
                            </select>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please choose your industry.</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="home_audit_size" class="font-body text-label-lg text-light-on-surface">Company size <span class="text-light-primary">*</span></label>
                            <select id="home_audit_size" name="company_size" required
                                    class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                                <option value="">Select company size...</option>
                                @foreach (config('nexteck.company_sizes') as $size)
                                    <option value="{{ $size }}" @selected(old('company_size') === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please select company size.</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="home_audit_challenge" class="font-body text-label-lg text-light-on-surface">Biggest lead or technology bottleneck <span class="text-light-primary">*</span></label>
                        <textarea id="home_audit_challenge" name="main_challenge" rows="3" required minlength="8"
                                  placeholder="What is holding back your leads, website conversions, or team workflows?"
                                  class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">{{ old('main_challenge') }}</textarea>
                        <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please describe your main challenge (at least 8 characters).</span>
                    </div>

                    <div class="pt-gutter-xs flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <button type="submit" data-loading-text="Submitting Request..."
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg">Request My Free Technology Audit</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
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
    // Hero Live Gate Preview toggle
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
                heroApproveLabel.textContent = 'Approve & queue 4-step sequence';
            }
        });
    }

    // 3-Track Engine Interactive Blueprint
    var trackData = {
        a: [
            {
                code: 'TRACK A · STEP 01',
                gate: 'AI + HUMAN',
                title: 'Define the target and offer',
                summary: 'Profile ideal UK/international SMEs, decision-maker titles, and frame your Free Technology Audit offer.',
                ai: 'Maps industry pain points, company headcount bands, and structures the audit positioning.',
                human: 'You confirm the Ideal Customer Profile criteria and offer angle before any list is pulled.',
                metric: '1 focused sector / campaign'
            },
            {
                code: 'TRACK A · STEP 02',
                gate: 'VERIFIED DATA',
                title: 'Pull verified corporate contacts',
                summary: 'Build clean corporate decision-maker lists (never generic info@ inboxes) and verify deliverability.',
                ai: 'Filters by seniority and verifies email syntax/MX records; pauses immediately if bounce approaches 3%.',
                human: 'You verify data compliance and approve the target company list before outreach starts.',
                metric: 'Keep bounce rate < 3%'
            },
            {
                code: 'TRACK A · STEP 03',
                gate: 'BRAND VOICE',
                title: 'Score, tier and personalise',
                summary: 'Top-fit Tier-1 accounts receive custom research; wider groups receive tailored sector messaging.',
                ai: 'Reviews public websites for obvious technology friction and drafts concise, polite audit invitations.',
                human: 'You review tone, claims, and personalisation accuracy so nothing sounds automated or generic.',
                metric: 'Tier 1: 1-to-1 · Tier 2: Sector'
            },
            {
                code: 'TRACK A · STEP 04',
                gate: 'YOU APPROVE',
                title: 'Send the 4-touch sequence',
                summary: 'Four polite touches over two weeks from a separate warmed-up domain with instant opt-out.',
                ai: 'Schedules throttled follow-ups and categorises replies immediately so warm leads never wait.',
                human: 'Zero messages leave until you click Approve. Replies route directly to your team.',
                metric: '4 touches · 14-day cadence'
            }
        ],
        b: [
            {
                code: 'TRACK B · STEP 01',
                gate: 'REAL INSIGHTS',
                title: 'Draft two posts per week',
                summary: 'Built from genuine audit findings, automation examples, and everyday buyer questions.',
                ai: 'Turns anonymised discovery insights into LinkedIn document carousels and Instagram scripts.',
                human: 'You confirm every example reflects real work—never fabricated claims or generic fluff.',
                metric: '2 high-signal posts / week'
            },
            {
                code: 'TRACK B · STEP 02',
                gate: 'YOU APPROVE',
                title: 'Publish to LinkedIn & Instagram',
                summary: 'Consistent weekly publishing with clear CTAs pointing to your Free Technology Audit page.',
                ai: 'Formats captions, carousel slides, and tracking links cleanly across both platforms.',
                human: 'You approve and publish; real humans handle comments and DMs—zero automated spam DMs.',
                metric: '0 automated DMs'
            },
            {
                code: 'TRACK B · STEP 03',
                gate: '48–72H PICK',
                title: 'Isolate organic winners',
                summary: 'After 48–72 hours, compare saves, comments, shares, and link clicks to find the winner.',
                ai: 'Scores posts by high-intent saves and clicks rather than vanity impressions.',
                human: 'You confirm the winning post that best represents your brand voice.',
                metric: '48–72h evaluation window'
            },
            {
                code: 'TRACK B · STEP 04',
                gate: 'CAPPED SPEND',
                title: 'Boost only proven posts',
                summary: 'Put a small, human-capped daily budget behind proven winners aimed at business owners.',
                ai: 'Tracks cost per click and audit form completions back to the boosted post.',
                human: 'You set a hard spending cap before any boost runs. Unproven posts never get ad spend.',
                metric: '5–7 day capped boost'
            }
        ],
        c: [
            {
                code: 'TRACK C · STEP 01',
                gate: 'FOUNDATIONS',
                title: 'Fix technical SEO foundations',
                summary: 'Fast, mobile-friendly server-rendered pages with one dedicated page per service and intent.',
                ai: 'Audits canonical tags, XML sitemap, page speed, and internal topic links.',
                human: 'You approve service positioning and factual business claims.',
                metric: '1 page per service & intent'
            },
            {
                code: 'TRACK C · STEP 02',
                gate: 'AEO & GEO',
                title: 'Make pages AI-readable',
                summary: '40–60 word direct answers and Organization, Service, FAQPage, and HowTo JSON-LD schema.',
                ai: 'Generates structured schema graphs and answer-first summaries for Google and AI assistants.',
                human: 'You verify technical and commercial accuracy before publishing.',
                metric: 'Unified JSON-LD entity graph'
            },
            {
                code: 'TRACK C · STEP 03',
                gate: 'YOU APPROVE',
                title: 'Publish buyer-focused guides',
                summary: 'Helpful 400–800 word articles answering real buyer questions, cost guides, and checklists.',
                ai: 'Drafts clear, plain-English guides structured for Search Experience Optimization (SXO).',
                human: 'Mandatory accuracy review—zero keyword stuffing and zero invented statistics.',
                metric: '400–800 words · Answer first'
            },
            {
                code: 'TRACK C · STEP 04',
                gate: 'HONEST TRACKING',
                title: 'Monitor Search & AI visibility',
                summary: 'Track Search Console impressions/clicks, GA4 conversions, and monthly AI mention checks.',
                ai: 'Compiles Search Console and conversion telemetry without unrealistic ranking promises.',
                human: 'Reviews monthly visibility trends to prioritise next month’s buyer guides.',
                metric: 'GSC + Bing + GA4 ready'
            }
        ],
        d: [
            {
                code: 'CONVERT · STEP 01',
                gate: 'SINGLE FUNNEL',
                title: 'Focused audit landing page',
                summary: 'Every channel points to one distraction-free Technology Audit or Contact form.',
                ai: 'Captures company size, industry, website URL, and main bottleneck with instant validation.',
                human: 'You control qualification fields and service offerings.',
                metric: 'Visitors -> forms completed'
            },
            {
                code: 'CONVERT · STEP 02',
                gate: 'FAST RESPONSE',
                title: 'Instant acknowledgement & alert',
                summary: 'Immediate confirmation email to the lead and structured alert to your consulting inbox.',
                ai: 'Logs submission securely, prevents duplicates, and prepares a pre-call diagnostic summary.',
                human: 'Your team follows up promptly within one business day (or < 5 minutes for priority leads).',
                metric: 'Immediate acknowledgement'
            },
            {
                code: 'CONVERT · STEP 03',
                gate: 'PRE-CALL BRIEF',
                title: '30-minute audit walkthrough',
                summary: 'Plain-English review of website speed, search clarity, lead leaks, and workflow bottlenecks.',
                ai: 'Organises website observations and call notes into a structured discussion agenda.',
                human: 'You lead the conversation, build trust, and quantify the cost of bottlenecks.',
                metric: '30-min structured walkthrough'
            },
            {
                code: 'CONVERT · STEP 04',
                gate: 'WEEKLY LOOP',
                title: 'Clear proposal & weekly tuning',
                summary: 'Deliver a clear one-page next step and feed call outcomes back into weekly channel reviews.',
                ai: 'Highlights which outreach angles, posts, and search pages drove qualified calls.',
                human: 'Approves fixed-scope proposals and weekly messaging refinements.',
                metric: 'Proposals sent & won'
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
                if (selected) {
                    b.className = 'track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant transition-colors duration-state-change ease-state-change text-left sm:text-center';
                } else {
                    b.className = 'track-tab px-3 sm:px-gutter-md py-2 sm:py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change text-left sm:text-center';
                }
            });
            renderTrack(track);
        });
    });

    renderTrack('a');

    // Weekly Review Loop toggle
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
                    b.className = 'week-toggle flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change';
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
