@extends('layouts.app')

@section('title', 'How Rova Works — Human + AI Workflow')
@section('meta_description', 'Autonomous AI blasts ruin sender reputation and brand trust. Rova separates high-speed AI preparation from mandatory Human Approval Gates—so your team spends 15 minutes a week approving proven outputs while Rova runs the pipeline.')
@section('canonical', route('how-it-works'))

@section('content')
    <div id="workflow-top">
        <!-- Hero Section -->
        <section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
                    <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                        <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">account_tree</span>
                            <span class="font-label text-label-sm" data-design-text-token="label-sm">HOW ROVA WORKS · HUMAN + AI WORKFLOW</span>
                        </div>

                        <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
                            AI does the heavy lifting. Humans hold the steering wheel.
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
                            Autonomous AI blasts ruin sender reputation and brand trust. Rova separates high-speed AI preparation from mandatory Human Approval Gates—so your team spends 15 minutes a week approving proven outputs while Rova runs the pipeline.
                        </p>
                    </div>

                    <div class="lg:col-span-4">
                        <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">THE 15-MINUTE WEEKLY COMMITMENT</span>
                            <div class="flex items-baseline justify-between border-b border-light-outline-variant pb-gutter-sm">
                                <span class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">AI execution share</span>
                                <span class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">85%</span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <span class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">Human judgment &amp; sign-off</span>
                                <span class="font-headline text-headline-md text-light-secondary tabular-nums" data-design-text-token="headline-md">15%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4-Stage End-to-End Workflow -->
        <section class="border-b border-light-outline-variant bg-light-surface">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                    <div>
                        <span class="font-label text-label-md text-light-primary block mb-gutter-xs" data-design-text-token="label-md">FOUR DETERMINISTIC STAGES</span>
                        <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
                            From raw market data to booked discovery calls.
                        </h2>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md" data-design-text-token="body-md">
                        Every stage pairs an AI output with a concrete Human Gate before anything reaches a prospect.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    <!-- Stage 1 -->
                    <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">STAGE 1 · SOURCE</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">filter_alt</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Target &amp; Verify</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Rova defines the UK SME sector and pulls ~300 corporate contacts from the 5M+ database, filtering out personal emails.
                            </p>
                        </div>
                        <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                            <span class="font-label text-label-sm text-light-secondary block" data-design-text-token="label-sm">HUMAN GATE</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Verify ICP fit &amp; data source compliance.</span>
                        </div>
                    </article>

                    <!-- Stage 2 -->
                    <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">STAGE 2 · PRODUCE</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">edit_note</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Draft &amp; Score</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Rova tiers contacts, drafts 4-touch emails, turns audit findings into 2 weekly social posts, and writes daily AEO/GEO blogs.
                            </p>
                        </div>
                        <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                            <span class="font-label text-label-sm text-light-secondary block" data-design-text-token="label-sm">HUMAN GATE</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Fact-check claims; zero invented stats.</span>
                        </div>
                    </article>

                    <!-- Stage 3 -->
                    <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">STAGE 3 · APPROVE</span>
                                <span class="material-symbols-outlined text-light-secondary text-title-md" aria-hidden="true">verified_user</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Approve &amp; Cap</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Nothing sends or spends automatically. You approve outbound batches, publish social posts, and cap boosts on 48–72h winners.
                            </p>
                        </div>
                        <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                            <span class="font-label text-label-sm text-light-secondary block" data-design-text-token="label-sm">HUMAN GATE</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">100% sign-off on tone, DMs &amp; ad spend.</span>
                        </div>
                    </article>

                    <!-- Stage 4 -->
                    <article data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">STAGE 4 · CONVERT</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">autorenew</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Book &amp; Compound</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Leads land on one audit page, book a 30-min call, get an AI call brief, and weekly numbers feed Rova's rewrite loop.
                            </p>
                        </div>
                        <div class="p-gutter-sm rounded bg-light-surface border border-light-outline-variant">
                            <span class="font-label text-label-sm text-light-secondary block" data-design-text-token="label-sm">HUMAN GATE</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Human leads discovery call &amp; closes.</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Interactive Human Approval Queue Simulator -->
        <section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

                    <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary" data-design-text-token="label-md">INTERACTIVE APPROVAL QUEUE</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                            Try the Human Gate yourself.
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                            Before any Rova output goes live, it lands in a single review queue. Approve ready-to-ship drafts or hold items that need a human tweak.
                        </p>

                        <div class="p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">QUEUE STATUS</span>
                                <span id="queue-progress" class="font-label text-label-md text-light-secondary tabular-nums" data-design-text-token="label-md">0 / 3 APPROVED</span>
                            </div>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Click "Approve" or "Request edit" on each item to see how Rova enforces brand safety across all three tracks.
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                        <!-- Queue Item 1 -->
                        <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center gap-gutter-sm flex-wrap">
                                    <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK A · EMAIL SEQUENCE</span>
                                    <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm" data-design-text-token="label-sm">PENDING</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">28 Tier-1 UK Logistics Directors (4-touch)</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Warmed-up domain · Opt-out verified · Est. bounce &lt; 2.1%</p>
                            </div>
                            <div class="flex items-center gap-gutter-sm shrink-0">
                                <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Hold</button>
                                <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Approve</button>
                            </div>
                        </div>

                        <!-- Queue Item 2 -->
                        <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center gap-gutter-sm flex-wrap">
                                    <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK B · PROVEN POST BOOST</span>
                                    <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm" data-design-text-token="label-sm">PENDING</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">LinkedIn Carousel: "3 Audit Bottlenecks"</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">48h organic winner (41 saves) · Cap: £25/day for 5 days</p>
                            </div>
                            <div class="flex items-center gap-gutter-sm shrink-0">
                                <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Hold</button>
                                <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Approve</button>
                            </div>
                        </div>

                        <!-- Queue Item 3 -->
                        <div class="queue-item p-gutter-lg rounded bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center gap-gutter-sm flex-wrap">
                                    <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK C · DAILY AEO/GEO BLOG</span>
                                    <span class="queue-status inline-flex items-center px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm" data-design-text-token="label-sm">PENDING</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">"How UK SMEs automate quoting without losing margin"</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">620 words · Answer-first schema · Zero unverified stats</p>
                            </div>
                            <div class="flex items-center gap-gutter-sm shrink-0">
                                <button type="button" data-action="edit" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-light-outline font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Hold</button>
                                <button type="button" data-action="approve" class="queue-btn flex-1 sm:flex-initial px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary border border-light-secondary hover:bg-light-tertiary font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Approve</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Human vs AI Responsibility Matrix -->
        <section class="border-b border-light-outline-variant bg-light-surface">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
                <div class="mb-gutter-lg">
                    <span class="font-label text-label-md text-light-primary block mb-gutter-xs" data-design-text-token="label-md">DIVISION OF LABOUR</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">What Rova does vs. what you control</h2>
                </div>

                <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="w-full overflow-x-auto rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">TRACK</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">ROVA AI EXECUTES</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-secondary" data-design-text-token="label-md">HUMAN GATE APPROVES</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Track A · Outbound</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Scores 300 corporate contacts, tiers accounts, drafts personalised 4-touch sequences.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Verifies data source, approves copy &amp; tone, triggers sequence send.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Track B · Social &amp; Boost</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Drafts 2 posts/week from real audits; compares saves, comments &amp; clicks after 48–72h.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Publishes manually, handles DMs personally, sets hard boost spend caps.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Track C · SEO, AEO &amp; GEO</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Generates structured schema, answer-first formatting, and 400–800 word daily blogs.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Fact-checks every post for accuracy and ensures zero invented metrics.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Convert &amp; Weekly Loop</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Summarises audit form answers into call notes; isolates winning messages every week.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Leads the 30-min discovery call and approves weekly script rewrites.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Weekly Cadence & CTA -->
        <section class="bg-light-surface-container-lowest">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                    <div class="max-w-2xl flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">READY TO SEE IT LIVE?</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                            Put Rova's Human + AI engine to work on your pipeline.
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                            Book a 30-minute technology audit or walk through the interactive 3-track blueprint on the main page.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
                        <a href="{{ route('technology-audit') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg" data-design-text-token="label-lg">Book 30-min audit</span>
                        </a>
                        <a href="{{ route('home') }}#engine" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg" data-design-text-token="label-lg">Explore 3-track engine</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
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
        if (progress) {
            progress.textContent = approved + ' / ' + items.length + ' APPROVED';
        }
    }

    items.forEach(function (item) {
        var badge = item.querySelector('.queue-status');
        var buttons = item.querySelectorAll('.queue-btn');
        buttons.forEach(function (btn) {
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
