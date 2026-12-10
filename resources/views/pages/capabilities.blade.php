@extends('layouts.app')

@section('title', 'Rova — Features & Capabilities')
@section('meta_description', 'Every capability inside Rova pairs high-speed AI execution with a concrete Human Synergy control—so your outbound, social, and search engines compound without risking your brand.')
@section('canonical', route('capabilities'))

@section('content')
    <div id="capabilities-top">
        <!-- Hero Section -->
        <section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
                    <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                        <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">layers</span>
                            <span class="font-label text-label-sm" data-design-text-token="label-sm">CAPABILITIES · AI + HUMAN SYNERGY</span>
                        </div>

                        <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
                            Built for output. Guarded by human judgment.
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
                            Every capability inside Rova pairs high-speed AI execution with a concrete Human Synergy control—so your outbound, social, and search engines compound without risking your brand.
                        </p>
                    </div>

                    <div class="lg:col-span-4 grid grid-cols-2 gap-gutter-md">
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">5M+</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Verified corporate contacts</span>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-md text-light-secondary tabular-nums" data-design-text-token="headline-md">6 Gates</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Brand-safe human checkpoints</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Interactive Capability Matrix -->
        <section class="border-b border-light-outline-variant bg-light-surface">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
                    <div>
                        <span class="font-label text-label-md text-light-primary block mb-gutter-xs" data-design-text-token="label-md">SYNERGY MODULES</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Six core capabilities</h2>
                    </div>

                    <!-- Filter Tabs -->
                    <div role="tablist" aria-label="Filter capabilities" class="inline-flex flex-wrap gap-gutter-xs p-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant">
                        <button type="button" role="tab" aria-selected="true" data-filter="all" class="cap-filter px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">All</button>
                        <button type="button" role="tab" aria-selected="false" data-filter="outbound" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Outbound</button>
                        <button type="button" role="tab" aria-selected="false" data-filter="content" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Social &amp; Boost</button>
                        <button type="button" role="tab" aria-selected="false" data-filter="search" class="cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-label-lg transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">AEO, GEO &amp; Ops</button>
                    </div>
                </div>

                <div id="capabilities-grid" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    <!-- Capability 1 -->
                    <article data-category="outbound" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK A · CONTACT INTELLIGENCE</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">database</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">5M+ Contact Scoring &amp; Tiering</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                Rova searches 5M+ verified corporate records, exports ~300 decision-makers per campaign, and splits them into Tier 1 (1-to-1 personalisation) and Tier 2 (sector messaging).
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">You confirm ICP fit, verify data sourcing, and review Tier-1 hooks before export.</span>
                        </div>
                    </article>

                    <!-- Capability 2 -->
                    <article data-category="outbound" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK A · DELIVERABILITY</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">mark_email_read</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Warmed-Up 4-Touch Sequencing</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                Sends four concise touches over two weeks from a separate, warmed-up domain—keeping bounce rates under 3% and protecting your primary brand domain.
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Zero emails leave without human approval; opt-outs are honoured immediately.</span>
                        </div>
                    </article>

                    <!-- Capability 3 -->
                    <article data-category="content" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK B · ORGANIC AUTHORITY</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">campaign</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Audit-Backed Social Content Engine</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                Turns real audit findings and automation examples into 2 weekly posts—short videos/carousels for Instagram and document/text posts for LinkedIn.
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">You publish every post and handle all DMs manually—never auto-DMing prospects.</span>
                        </div>
                    </article>

                    <!-- Capability 4 -->
                    <article data-category="content" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK B · CAPITAL EFFICIENCY</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">paid</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">48–72h Proven-Winner Boost Guard</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                After 48–72 hours, Rova compares saves, comments, shares, and link clicks to isolate the single winning post worth promoting to UK business owners.
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">You set a hard daily spend cap for 5–7 days; unproven posts never get ad spend.</span>
                        </div>
                    </article>

                    <!-- Capability 5 -->
                    <article data-category="search" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">TRACK C · SEARCH &amp; AI CITATIONS</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">travel_explore</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Answer-First SEO, AEO &amp; GEO</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                Structures crawlable service/sector pages with schema markup and drafts 400–800 word daily blogs answering real buyer questions so search and AI assistants cite you.
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Mandatory accuracy review on every draft—never inventing stats, clients, or quotes.</span>
                        </div>
                    </article>

                    <!-- Capability 6 -->
                    <article data-category="search" data-component-id="card-elevated" data-component-type="card" data-component-variant="outlined" class="cap-card h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">CONVERT · COMPOUNDING OPS</span>
                                <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">bolt</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">5-Minute Call Brief &amp; Weekly Loop</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                                Summarises audit form answers into instant call notes for 30-minute reviews, then analyses weekly conversion numbers to rewrite the weakest messages.
                            </p>
                        </div>
                        <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">HUMAN SYNERGY CONTROL</span>
                            <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">You run the discovery call, quantify problem cost, and approve weekly rewrites.</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- AI Alone vs Rova Human + AI Comparison -->
        <section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="mb-gutter-lg">
                    <span class="font-label text-label-md text-light-primary block mb-gutter-xs" data-design-text-token="label-md">WHY SYNERGY MATTERS</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">AI that only speaks vs. Rova Human + AI</h2>
                </div>

                <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="w-full overflow-x-auto rounded border border-light-outline-variant bg-light-surface-container-lowest">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">DIMENSION</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">UNCHECKED AI (SPEAK ONLY)</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3">
                                    <span class="font-label text-label-md text-light-secondary" data-design-text-token="label-md">ROVA HUMAN + AI ENGINE</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Brand Reputation</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Generic blasts, hallucinated claims, and robotic auto-DMs.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Human-approved copy, zero auto-DMs, and fact-checked blogs.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Domain Health</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">High bounce rates on your main corporate domain.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Separate warmed-up domain with &lt; 3% bounce threshold.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Ad Spend</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Boosts unproven posts with uncapped daily budgets.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Boosts only 48–72h organic winners with human spend caps.</td>
                            </tr>
                            <tr>
                                <td class="px-gutter-md py-3.5 font-body text-label-lg text-light-on-surface whitespace-nowrap" data-design-text-token="label-lg">Conversion</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Disconnected vanity metrics with no feedback loop.</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Weekly Review Loop rewrites weak links to drive booked calls.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <section class="bg-light-surface">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
                <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                    <div class="max-w-2xl flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">START WITH ONE AUDIT</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                            See every capability running on your own pipeline.
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                            Book a 30-minute technology audit or inspect the step-by-step Human + AI workflow.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
                        <a href="{{ route('technology-audit') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg" data-design-text-token="label-lg">Book 30-min audit</span>
                        </a>
                        <a href="{{ route('how-it-works') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg" data-design-text-token="label-lg">View How It Works</span>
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
    var filters = document.querySelectorAll('.cap-filter');
    var cards = document.querySelectorAll('.cap-card');

    filters.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-filter');
            filters.forEach(function (b) {
                var active = b === btn;
                b.setAttribute('aria-selected', active ? 'true' : 'false');
                if (active) {
                    b.className = 'cap-filter px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-body text-label-lg transition-colors duration-state-change ease-state-change';
                } else {
                    b.className = 'cap-filter px-gutter-md py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-body text-label-lg transition-colors duration-state-change ease-state-change';
                }
            });

            cards.forEach(function (card) {
                var cat = card.getAttribute('data-category');
                if (filter === 'all' || cat === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });
})();
</script>
@endpush
