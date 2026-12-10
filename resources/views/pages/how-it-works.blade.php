@extends('layouts.app')

@section('title', 'How It Works — Nexteck Human + AI Lead Generation Engine')
@section('meta_description', 'See how Nexteck builds a predictable B2B lead generation system—combining 85% AI preparation with 15% mandatory Human Approval Gates across 9 clear stages.')
@section('canonical', route('how-it-works'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "HowTo",
    "name": "How the Nexteck B2B Lead Generation System Works",
    "description": "Nine practical steps connecting ideal customer profiling, outbound outreach, inbound content, search visibility, and website conversion.",
    "step": [
        {"@type": "HowToStep", "position": 1, "name": "Understanding the Business", "text": "Review your services, margins, sales cycle, and current bottlenecks."},
        {"@type": "HowToStep", "position": 2, "name": "Defining the Target Audience", "text": "Pinpoint ideal industries, company sizes, and corporate decision-makers."},
        {"@type": "HowToStep", "position": 3, "name": "Building the Growth Strategy", "text": "Align outbound outreach, inbound content, search pages, and the free technology audit offer."},
        {"@type": "HowToStep", "position": 4, "name": "Generating Potential Leads", "text": "Build verified corporate lists and run polite personalised outreach sequences."},
        {"@type": "HowToStep", "position": 5, "name": "Publishing Helpful Content", "text": "Share practical LinkedIn and Instagram posts answering real buyer questions."},
        {"@type": "HowToStep", "position": 6, "name": "Improving Search & AI Visibility", "text": "Apply SEO, GEO, AEO, AIO and SXO foundations across website pages."},
        {"@type": "HowToStep", "position": 7, "name": "Converting Visitors Into Enquiries", "text": "Guide prospects to a focused audit or contact form with prompt confirmation."},
        {"@type": "HowToStep", "position": 8, "name": "Measuring Performance", "text": "Track replies, engagement, search clicks, form submissions, and discovery calls."},
        {"@type": "HowToStep", "position": 9, "name": "Improving the Strategy Weekly", "text": "Refine messaging and focus resources on proven channels every week."}
    ]
}
</script>
@endpush

@section('content')
{{-- 1. HERO SECTION (Exact Figma HowItWorks Layout) --}}
<section id="workflow-top" class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        @include('partials.breadcrumbs', ['items' => [['label' => 'How It Works', 'url' => route('how-it-works')]]])

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">account_tree</span>
                    <span class="font-label text-label-sm">HOW NEXTECK WORKS · HUMAN + AI WORKFLOW</span>
                </div>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    How the Nexteck Growth System Works: AI lifts, humans steer.
                </h1>

                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Autonomous AI blasts ruin sender reputation and brand trust. Nexteck separates high-speed AI preparation from mandatory Human Approval Gates—so your team spends 15 minutes a week approving proven outputs while Nexteck runs the pipeline.
                </p>
            </div>

            <div class="lg:col-span-4">
                <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-primary">THE 15-MINUTE WEEKLY COMMITMENT</span>
                    <div class="flex items-baseline justify-between border-b border-light-outline-variant pb-gutter-sm">
                        <span class="font-body text-body-md text-light-on-surface">AI execution share</span>
                        <span class="font-headline text-headline-md text-light-primary tabular-nums">85%</span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-body text-body-md text-light-on-surface">Human judgment &amp; sign-off</span>
                        <span class="font-headline text-headline-md text-light-secondary tabular-nums">15%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. FOUR DETERMINISTIC STAGES --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div>
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">FOUR DETERMINISTIC STAGES</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    From raw market data to booked discovery calls.
                </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Every stage pairs an AI output with a concrete Human Gate before anything reaches a prospect.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">STAGE 1 · SOURCE</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">filter_alt</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Target &amp; Verify</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Nexteck defines the UK SME sector and pulls ~300 corporate contacts from the 5M+ database, filtering out personal emails.
                    </p>
                </div>
                <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-secondary block">HUMAN GATE</span>
                    <span class="font-body text-body-sm text-light-on-surface">Verify ICP fit &amp; data source compliance.</span>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">STAGE 2 · PRODUCE</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">edit_note</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Draft &amp; Score</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Nexteck tiers contacts, drafts 4-touch emails, turns audit findings into 2 weekly social posts, and writes daily AEO/GEO blogs.
                    </p>
                </div>
                <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-secondary block">HUMAN GATE</span>
                    <span class="font-body text-body-sm text-light-on-surface">Fact-check claims; zero invented stats.</span>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-secondary">STAGE 3 · APPROVE</span>
                        <span class="material-symbols-outlined text-light-secondary text-title-md" aria-hidden="true">verified_user</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Approve &amp; Cap</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Nothing sends or spends automatically. You approve outbound batches, publish social posts, and cap boosts on 48–72h winners.
                    </p>
                </div>
                <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-secondary block">HUMAN GATE</span>
                    <span class="font-body text-body-sm text-light-on-surface">100% sign-off on tone, DMs &amp; ad spend.</span>
                </div>
            </article>

            <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">STAGE 4 · CONVERT</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">autorenew</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Book &amp; Compound</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Leads land on one audit page, book a 30-min call, get an AI call brief, and weekly numbers feed Nexteck&#39;s rewrite loop.
                    </p>
                </div>
                <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                    <span class="font-label text-label-sm text-light-secondary block">HUMAN GATE</span>
                    <span class="font-body text-body-sm text-light-on-surface">Human leads discovery call &amp; closes.</span>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 3. INTERACTIVE HUMAN APPROVAL QUEUE SIMULATOR --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary">INTERACTIVE APPROVAL QUEUE</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">
                    Try the Human Gate yourself.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Before any Nexteck output goes live, it lands in a single review queue. Approve ready-to-ship drafts or hold items that need a human tweak.
                </p>

                <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-on-surface-variant">QUEUE STATUS</span>
                        <span id="queue-progress" class="font-label text-label-md text-light-secondary tabular-nums">0 / 3 APPROVED</span>
                    </div>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Click &#34;Approve&#34; or &#34;Hold&#34; on each item to see how Nexteck enforces brand safety across all three tracks.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">TRACK A · EMAIL SEQUENCE</span>
                            <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">PENDING</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">28 Tier-1 UK Logistics Directors (4-touch)</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Warmed-up domain · Opt-out verified · Est. bounce &lt; 2.1%</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change">Approve</button>
                    </div>
                </div>

                <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">TRACK B · PROVEN POST BOOST</span>
                            <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">PENDING</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">LinkedIn Carousel: &#34;3 Audit Bottlenecks&#34;</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">48h organic winner (41 saves) · Cap: £25/day for 5 days</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change">Approve</button>
                    </div>
                </div>

                <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">TRACK C · DAILY AEO/GEO BLOG</span>
                            <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">PENDING</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">&#34;How UK SMEs automate quoting without losing margin&#34;</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">620 words · Answer-first schema · Zero unverified stats</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change">Approve</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 4. INTERACTIVE CAPABILITY MATRIX (FeaturesCapabilities.html Parity) --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
            <div>
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">SYNERGY MODULES</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Six core capabilities</h2>
            </div>

            <div role="tablist" aria-label="Filter capabilities" class="grid grid-cols-2 sm:inline-flex flex-wrap gap-gutter-xs p-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant">
                <button type="button" role="tab" aria-selected="true" data-filter="all" class="cap-filter px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change">All</button>
                <button type="button" role="tab" aria-selected="false" data-filter="outbound" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change">Outbound</button>
                <button type="button" role="tab" aria-selected="false" data-filter="content" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change">Social &amp; Boost</button>
                <button type="button" role="tab" aria-selected="false" data-filter="search" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change">AEO, GEO &amp; Ops</button>
            </div>
        </div>

        <div id="capabilities-grid" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            <article data-category="outbound" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">TRACK A · CONTACT INTELLIGENCE</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">database</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">5M+ Contact Scoring &amp; Tiering</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Nexteck searches 5M+ verified corporate records, exports ~300 decision-makers per campaign, and splits them into Tier 1 (1-to-1 personalisation) and Tier 2 (sector messaging).
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">You confirm ICP fit, verify data sourcing, and review Tier-1 hooks before export.</span>
                </div>
            </article>

            <article data-category="outbound" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">TRACK A · DELIVERABILITY</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">mark_email_read</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Warmed-Up 4-Touch Sequencing</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Sends four concise touches over two weeks from a separate, warmed-up domain—keeping bounce rates under 3% and protecting your primary brand domain.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">Zero emails leave without human approval; opt-outs are honoured immediately.</span>
                </div>
            </article>

            <article data-category="content" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">TRACK B · ORGANIC AUTHORITY</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">campaign</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Audit-Backed Social Content Engine</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Turns real audit findings and automation examples into 2 weekly posts—short videos/carousels for Instagram and document/text posts for LinkedIn.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">You publish every post and handle all DMs manually—never auto-DMing prospects.</span>
                </div>
            </article>

            <article data-category="content" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">TRACK B · CAPITAL EFFICIENCY</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">paid</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">48–72h Proven-Winner Boost Guard</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        After 48–72 hours, Nexteck compares saves, comments, shares, and link clicks to isolate the single winning post worth promoting to UK business owners.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">You set a hard daily spend cap for 5–7 days; unproven posts never get ad spend.</span>
                </div>
            </article>

            <article data-category="search" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">TRACK C · SEARCH &amp; AI CITATIONS</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">travel_explore</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Answer-First SEO, AEO &amp; GEO</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Structures crawlable service/sector pages with schema markup and drafts 400–800 word daily blogs answering real buyer questions so search and AI assistants cite you.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">Mandatory accuracy review on every draft—never inventing stats, clients, or quotes.</span>
                </div>
            </article>

            <article data-category="search" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-primary">CONVERT · COMPOUNDING OPS</span>
                        <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">bolt</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">5-Minute Call Brief &amp; Weekly Loop</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Summarises audit form answers into instant call notes for 30-minute reviews, then analyses weekly conversion numbers to rewrite the weakest messages.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-secondary">HUMAN SYNERGY CONTROL</span>
                    <span class="font-body text-body-sm text-light-on-surface">You run the discovery call, quantify problem cost, and approve weekly rewrites.</span>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 5. HUMAN VS AI RESPONSIBILITY MATRIX --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="mb-gutter-lg">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">DIVISION OF LABOUR</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">What Nexteck does vs. what you control</h2>
        </div>

        <div class="w-full overflow-x-auto rounded border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">TRACK</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-primary">NEXTECK AI EXECUTES</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-secondary">HUMAN GATE APPROVES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    <tr>
                        <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap">Track A · Outbound</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Scores 300 corporate contacts, tiers accounts, drafts personalised 4-touch sequences.</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Verifies data source, approves copy &amp; tone, triggers sequence send.</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap">Track B · Social &amp; Boost</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Drafts 2 posts/week from real audits; compares saves, comments &amp; clicks after 48–72h.</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Publishes manually, handles DMs personally, sets hard boost spend caps.</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap">Track C · SEO, AEO &amp; GEO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Generates structured schema, answer-first formatting, and 400–800 word daily blogs.</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Fact-checks every post for accuracy and ensures zero invented metrics.</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap">Convert &amp; Weekly Loop</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Summarises audit form answers into call notes; isolates winning messages every week.</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Leads the 30-min discovery call and approves weekly script rewrites.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- 6. COMPLETE 9-STEP BLUEPRINT --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="mb-gutter-lg">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">THE BIG PICTURE</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">Complete 9-Step Lead Generation Blueprint</h2>
        </div>

        @php
            $steps = [
                ['num' => '01', 'title' => 'Understanding the Business', 'what' => 'We learn what you sell, which services are most profitable, and where bottlenecks slow you down.', 'provide' => 'A 30-minute discovery review of your best services and website.'],
                ['num' => '02', 'title' => 'Defining the Target Audience', 'what' => 'We pinpoint industries, company sizes, locations, and decision-maker job titles.', 'provide' => 'Examples of your favourite clients and the problems you solved.'],
                ['num' => '03', 'title' => 'Building the Growth Strategy', 'what' => 'We align outbound, social topics, search pages, and the Free Technology Audit offer.', 'provide' => 'Approval of the target offer, tone of voice, and priority channels.'],
                ['num' => '04', 'title' => 'Generating Potential Leads (Outbound)', 'what' => 'We build verified corporate decision-maker lists and send polite 4-step emails.', 'provide' => 'Sign-off on email copy and target lists before any message sends.'],
                ['num' => '05', 'title' => 'Publishing Helpful Content (Inbound)', 'what' => 'We draft practical LinkedIn and Instagram posts from real audit findings.', 'provide' => 'Approval of weekly drafts and 5-minute project insights.'],
                ['num' => '06', 'title' => 'Improving Search & AI Visibility', 'what' => 'We structure headings, FAQs, and JSON-LD schema for Google and AI assistants.', 'provide' => 'Verification of factual service and company details.'],
                ['num' => '07', 'title' => 'Converting Visitors Into Enquiries', 'what' => 'Every link points to a focused audit or contact form with instant confirmation.', 'provide' => 'Prompt availability for discovery calls when leads book.'],
                ['num' => '08', 'title' => 'Measuring Performance', 'what' => 'We track delivered emails, bounce rate, post saves, search clicks, and booked calls.', 'provide' => 'Quick feedback on which enquiries turned into strong sales calls.'],
                ['num' => '09', 'title' => 'Improving the Strategy Every Week', 'what' => 'We keep winners, rewrite weak links, and cap boosts on proven posts.', 'provide' => 'A 15-minute weekly check-in to approve next-week priorities.'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            @foreach ($steps as $s)
                <article class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-sm">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-primary tabular-nums">STEP {{ $s['num'] }}</span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $s['title'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $s['what'] }}</p>
                    </div>
                    <div class="pt-gutter-xs border-t border-light-outline-variant font-body text-body-sm text-light-on-surface">
                        <span class="font-label text-label-sm text-light-secondary block">YOU PROVIDE</span>
                        {{ $s['provide'] }}
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', [
    'eyebrow' => 'READY TO SEE IT LIVE?',
    'heading' => "Put Nexteck's Human + AI engine to work on your pipeline.",
    'text' => 'Book a 30-minute technology audit or walk through the interactive 3-track blueprint on the main page.',
    'primaryText' => 'Book 30-min audit',
    'secondaryText' => 'Explore 3-track engine',
    'secondaryUrl' => route('home') . '#engine',
])
@endsection

@push('scripts')
<script>
(function () {
    // Interactive Queue Simulator
    var items = document.querySelectorAll('.queue-item');
    var progress = document.getElementById('queue-progress');

    function updateProgress() {
        var approved = 0;
        items.forEach(function (item) {
            if (item.getAttribute('data-state') === 'approved') approved += 1;
        });
        if (progress) progress.textContent = approved + ' / ' + items.length + ' APPROVED';
    }

    items.forEach(function (item) {
        var badge = item.querySelector('.queue-status');
        item.querySelectorAll('.queue-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var action = btn.getAttribute('data-action');
                if (action === 'approve') {
                    item.setAttribute('data-state', 'approved');
                    badge.textContent = 'APPROVED';
                    badge.className = 'queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm';
                } else {
                    item.setAttribute('data-state', 'held');
                    badge.textContent = 'HELD FOR EDIT';
                    badge.className = 'queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm';
                }
                updateProgress();
            });
        });
    });

    // Capabilities Filter Tabs
    var filters = document.querySelectorAll('.cap-filter');
    var cards = document.querySelectorAll('.cap-card');
    filters.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-filter');
            filters.forEach(function (b) {
                var active = b === btn;
                b.setAttribute('aria-selected', active ? 'true' : 'false');
                b.className = active
                    ? 'cap-filter px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change'
                    : 'cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-body-sm sm:text-label-lg transition-colors duration-state-change ease-state-change';
            });
            cards.forEach(function (card) {
                var cat = card.getAttribute('data-category');
                if (filter === 'all' || cat === filter) card.classList.remove('hidden');
                else card.classList.add('hidden');
            });
        });
    });
})();
</script>
@endpush
