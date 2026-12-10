@extends('layouts.app')

@section('title', 'How It Works | Nexteck 9-Step B2B Lead Generation & Growth Strategy')
@section('meta_description', 'See how Nexteck builds a predictable B2B lead generation system in 9 clear steps — from defining your ideal audience to converting visitors into booked calls.')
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
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'How It Works', 'url' => route('how-it-works')]],
    'eyebrow' => 'HOW NEXTECK WORKS · HUMAN + AI WORKFLOW',
    'title' => 'How the Nexteck Growth System Works From Start to Finish',
    'description' => 'No black-box retainers or confusing jargon. Every stage pairs AI-assisted preparation with mandatory Human Approval Gates—so your team stays in control in 15 minutes a week.',
    'primaryText' => 'Book Your Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Speak With Us',
    'secondaryUrl' => route('contact'),
    'image' => 'assets/images/banners/how-it-works.webp',
    'imageAlt' => 'Nexteck advisor and business owner mapping out a growth journey on a glass whiteboard',
    'badgeTitle' => '9 Clear Stages',
    'badgeSubtitle' => 'Built for non-technical founders & directors',
])

{{-- 4 Deterministic Stages Summary (HowItWorks.html Pattern) --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="max-w-2xl">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">FOUR DETERMINISTIC STAGES</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    From raw market data to booked discovery calls.
                </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Every stage pairs an execution output with a concrete Human Gate before anything reaches a prospect.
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
                        Define your ideal UK/global sector and pull verified corporate contacts, filtering out personal emails.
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
                        Tier accounts, prepare 4-touch emails, turn audit findings into social posts, and structure AEO/GEO pages.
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
                        Nothing sends or spends automatically. You approve outbound batches, publish social posts, and cap boosts.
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
                        Leads land on one audit page, get a 30-min review, and weekly numbers feed Nexteck&#39;s refinement loop.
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

{{-- Interactive Human Approval Queue Simulator --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary">INTERACTIVE APPROVAL QUEUE</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">
                    Try the Human Gate yourself.
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Before any output goes live, it lands in a single review queue. Approve ready-to-ship drafts or hold items that need a tweak.
                </p>

                <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-sm text-light-on-surface-variant">QUEUE STATUS</span>
                        <span id="queue-progress" class="font-label text-label-md text-light-secondary tabular-nums">0 / 3 APPROVED</span>
                    </div>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Click &#34;Approve&#34; or &#34;Hold&#34; on each item to see how Nexteck enforces brand safety across all three channels.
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
                        <h3 class="font-headline text-headline-sm text-light-on-surface">UK Logistics Directors (4-touch audit invite)</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Warmed-up domain · Opt-out verified · Est. bounce &lt; 2.1%</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg">Approve</button>
                    </div>
                </div>

                <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">TRACK B · PROVEN POST BOOST</span>
                            <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">PENDING</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">LinkedIn Carousel: &#34;3 Audit Bottlenecks&#34;</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">48h organic winner · Cap: £25/day for 5 days</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg">Approve</button>
                    </div>
                </div>

                <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">TRACK C · DAILY AEO/GEO GUIDE</span>
                            <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm">PENDING</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">&#34;How UK SMEs automate quoting without losing margin&#34;</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">620 words · Answer-first schema · Zero unverified stats</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg">Hold</button>
                        <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-none px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg">Approve</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Complete 9-Step Blueprint --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="max-w-2xl">
                <span class="font-label text-label-md text-light-primary block mb-gutter-xs">THE BIG PICTURE</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Your Complete 9-Step Lead Generation Blueprint</h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                Each step connects into the next so outreach, social media, website pages, and sales calls pull in the same direction.
            </p>
        </div>

        @php
            $steps = [
                [
                    'num' => '01',
                    'title' => 'Understanding the Business',
                    'what' => 'We learn what you sell, which services are most profitable, how your sales process currently works, and where bottlenecks slow you down.',
                    'why' => 'Marketing only works when it brings the right type of enquiry — not just any click or conversation.',
                    'provide' => 'A 30-minute conversation plus an overview of your best services and current website.',
                    'next' => 'We summarise your positioning and move to defining your ideal buyer profile.',
                ],
                [
                    'num' => '02',
                    'title' => 'Defining the Target Audience',
                    'what' => 'We pinpoint the industries, company sizes, locations, and decision-maker job titles most likely to need your help.',
                    'why' => 'Focused outreach and messaging get far more replies than speaking vaguely to everyone.',
                    'provide' => 'Examples of your favourite existing clients and the problems you solved for them.',
                    'next' => 'We document your Ideal Customer Profile and pain points to guide all messaging.',
                ],
                [
                    'num' => '03',
                    'title' => 'Building the Growth Strategy',
                    'what' => 'We align your outbound outreach, social media topics, search pages, and Free Technology Audit offer into one coordinated plan.',
                    'why' => 'When every channel promotes one clear, helpful first step, prospects convert much more easily.',
                    'provide' => 'Approval of the target offer, tone of voice, and priority channels.',
                    'next' => 'We begin preparing verified prospect lists, content drafts, and landing pages.',
                ],
                [
                    'num' => '04',
                    'title' => 'Generating Potential Leads (Outbound)',
                    'what' => 'We build and verify a clean list of relevant corporate decision-makers and send polite, tailored emails offering real value.',
                    'why' => 'Outbound creates direct conversations with ideal buyers without waiting months for organic traffic.',
                    'provide' => 'Quick sign-off on email copy and target company lists before sending.',
                    'next' => 'Interested recipients click through to your audit page or reply directly for a chat.',
                ],
                [
                    'num' => '05',
                    'title' => 'Publishing Helpful Content (Inbound)',
                    'what' => 'We draft practical LinkedIn and Instagram posts based on real audit findings, customer questions, and common business mistakes.',
                    'why' => 'Decision-makers often research quietly before enquiring; helpful posts build credibility and familiarity.',
                    'provide' => 'Approval of weekly drafts and occasional 5-minute insights from your real projects.',
                    'next' => 'Top-performing posts drive profile visits and clicks to your Technology Audit page.',
                ],
                [
                    'num' => '06',
                    'title' => 'Improving Search & AI Visibility',
                    'what' => 'We structure your website pages, headings, FAQs, and schema data so Google and AI assistants clearly understand what you do.',
                    'why' => 'Buyers increasingly search both Google and AI tools when shortlisting B2B partners.',
                    'provide' => 'Review of service descriptions and verification of factual business details.',
                    'next' => 'Your pages become easier to crawl, index, and understand across search and AI tools.',
                ],
                [
                    'num' => '07',
                    'title' => 'Converting Visitors Into Enquiries',
                    'what' => 'Every email, social post, and search page points to a clear, distraction-free enquiry or audit form with fast confirmation.',
                    'why' => 'Even strong traffic is wasted if visitors are unsure what to do next or face long, confusing forms.',
                    'provide' => 'Prompt availability for discovery calls when qualified leads submit a request.',
                    'next' => 'Enquiries are logged, acknowledged immediately, and prepared for a discovery call.',
                ],
                [
                    'num' => '08',
                    'title' => 'Measuring Performance',
                    'what' => 'We track delivered emails, reply rates, post engagement, search clicks, form completions, and booked discovery calls.',
                    'why' => 'Clear numbers remove guesswork and show exactly which channel produces real business conversations.',
                    'provide' => 'Simple feedback on which enquiries turned into good sales conversations.',
                    'next' => 'We bring all metrics into a clear weekly review.',
                ],
                [
                    'num' => '09',
                    'title' => 'Improving the Strategy Every Week',
                    'what' => 'We keep what works, rewrite weaker emails or pages, and focus budget and effort on proven winners.',
                    'why' => 'Consistent small improvements compound into steady, dependable lead generation over time.',
                    'provide' => 'A short weekly check-in to approve refinements and next-week priorities.',
                    'next' => 'The cycle continues — smarter, clearer, and more effective each month.',
                ],
            ];
        @endphp

        <div class="flex flex-col gap-gutter-md">
            @foreach ($steps as $step)
                <article class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm pb-gutter-md mb-gutter-md border-b border-light-outline-variant">
                        <span class="px-2.5 py-1 rounded bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">{{ $step['num'] }}</span>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $step['title'] }}</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
                        <div>
                            <div class="font-label text-label-sm text-light-primary mb-gutter-xs">WHAT HAPPENS?</div>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $step['what'] }}</p>
                        </div>
                        <div>
                            <div class="font-label text-label-sm text-light-primary mb-gutter-xs">WHY DOES IT MATTER?</div>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $step['why'] }}</p>
                        </div>
                        <div>
                            <div class="font-label text-label-sm text-light-secondary mb-gutter-xs">WHAT DO YOU PROVIDE?</div>
                            <p class="font-body text-body-sm text-light-on-surface">{{ $step['provide'] }}</p>
                        </div>
                        <div>
                            <div class="font-label text-label-sm text-light-secondary mb-gutter-xs">WHAT HAPPENS NEXT?</div>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $step['next'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Want to See Where Your Own Funnel Has Gaps Today?',
    'text' => 'Request a Free Technology Audit and we will walk through your website, visibility, and lead capture step by step.',
])
@endsection

@push('scripts')
<script>
(function () {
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
})();
</script>
@endpush
