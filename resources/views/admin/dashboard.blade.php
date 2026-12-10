@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Enquiry & Weekly Review Dashboard')
@section('page_subtitle', 'Real-time overview of incoming business enquiries and Technology Audit requests')

@section('content')
{{-- 1. KPI STRIP (2x2 on mobile like WeeklyReviewDashboardMobile.html, 4-col on desktop like WeeklyReviewDashboard.html) --}}
<section aria-label="Weekly metrics" class="grid grid-cols-2 xl:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">TOTAL ENQUIRIES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-total" class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums">{{ $metrics['total_enquiries'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-secondary tabular-nums">{{ $metrics['contact_count'] }}C / {{ $metrics['audit_requests'] }}A</span>
        </div>
        <span class="hidden sm:inline font-body text-body-sm text-light-on-surface-variant">{{ $metrics['contact_count'] }} contacts · {{ $metrics['audit_requests'] }} audits</span>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">NEW / PENDING GATES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-pending" class="font-headline text-headline-md lg:text-headline-lg text-light-secondary tabular-nums">{{ $metrics['new_enquiries'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-secondary">Awaiting sign-off</span>
        </div>
        <a href="{{ route('admin.contacts.index', ['status' => 'New']) }}" class="hidden sm:inline font-body text-body-sm text-light-primary hover:underline">Review new leads &rarr;</a>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">AUDIT REQUESTS</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface tabular-nums">{{ $metrics['audit_requests'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-on-surface-variant">30-min reviews</span>
        </div>
        <a href="{{ route('admin.audits.index') }}" class="hidden sm:inline font-body text-body-sm text-light-primary hover:underline">Manage audit queue &rarr;</a>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">PENDING FOLLOW-UPS</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-followups" class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums">{{ $metrics['pending_follow_ups'] }}</span>
            <span id="kpi-converted" class="hidden sm:inline font-label text-label-sm text-light-secondary tabular-nums">{{ $metrics['converted_count'] }} won</span>
        </div>
        <span class="hidden sm:inline font-body text-body-sm text-light-on-surface-variant">{{ $metrics['converted_count'] }} converted to date</span>
    </div>
</section>

{{-- 2. TWO-COLUMN FIGMA WORKSPACE (Left 5: Pipeline & Telemetry, Right 7: Live Human Approval Queue) --}}
<div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">

    {{-- Left 5 Columns: Lead Pipeline Breakdown + Weekly Loop + Demand Mix --}}
    <div class="xl:col-span-5 flex flex-col gap-gutter-lg">

        {{-- Lead Pipeline Breakdown (Real DB Distribution) --}}
        <section class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm">
                <span class="font-label text-label-sm text-light-primary block">STEP 1 · LIVE PIPELINE TELEMETRY</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Lead Pipeline Breakdown</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Combined distribution across Contact &amp; Audit workflows</p>
            </div>

            <div class="flex flex-col gap-gutter-md">
                @foreach ($pipeline as $item)
                    @php
                        $barColor = match ($item['status']) {
                            'New' => 'bg-light-primary',
                            'Contacted' => 'bg-light-primary-container',
                            'In Progress' => 'bg-light-inverse-surface',
                            'Converted' => 'bg-light-secondary',
                            'Closed' => 'bg-light-outline',
                            default => 'bg-light-primary',
                        };
                    @endphp
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                            <span class="font-body text-label-lg text-light-on-surface">{{ $item['status'] }}</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                <strong class="text-light-on-surface">{{ $item['total'] }}</strong> total ({{ $item['contacts'] }} contacts, {{ $item['audits'] }} audits) · {{ $item['percent'] }}%
                            </span>
                        </div>
                        <div class="w-full h-2 rounded-sm bg-light-surface-container-low border border-light-outline-variant overflow-hidden">
                            <div class="h-full {{ $barColor }}" style="width: {{ $item['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-secondary">NEXTECK DIAGNOSIS</span>
                <p class="font-body text-body-sm text-light-on-surface">
                    @if ($metrics['new_enquiries'] > 0)
                        <strong>Action ready:</strong> {{ $metrics['new_enquiries'] }} new {{ $metrics['new_enquiries'] === 1 ? 'enquiry is' : 'enquiries are' }} awaiting your Human Gate review in the queue.
                    @else
                        <strong>Queue clear:</strong> All incoming contacts and audit requests have been reviewed. Export CSV reports or inspect historical records anytime.
                    @endif
                </p>
            </div>
        </section>

        {{-- Top Requested Services & Industries --}}
        <section class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm">
                <span class="font-label text-label-sm text-light-secondary block">DEMAND MIX</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Top Requested Services &amp; Industries</h2>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-primary">CONTACT SERVICES</span>
                @forelse ($topServices as $srv)
                    <div class="flex items-center justify-between gap-gutter-sm py-1.5 border-b border-light-outline-variant last:border-b-0">
                        <span class="font-body text-body-sm text-light-on-surface truncate">{{ $srv->service }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface tabular-nums">{{ $srv->total }}</span>
                    </div>
                @empty
                    <p class="font-body text-body-sm text-light-on-surface-variant">No service enquiries yet.</p>
                @endforelse
            </div>

            <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
                <span class="font-label text-label-sm text-light-secondary">AUDIT INDUSTRIES</span>
                @forelse ($topIndustries as $ind)
                    <div class="flex items-center justify-between gap-gutter-sm py-1.5 border-b border-light-outline-variant last:border-b-0">
                        <span class="font-body text-body-sm text-light-on-surface truncate">{{ $ind->industry }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-light-secondary-container font-label text-label-sm text-light-on-secondary-container tabular-nums">{{ $ind->total }}</span>
                    </div>
                @empty
                    <p class="font-body text-body-sm text-light-on-surface-variant">No audit industry records yet.</p>
                @endforelse
            </div>
        </section>

    </div>

    {{-- Right 7 Columns: Dynamic Approval & Enquiry Queue (Exact WeeklyReviewDashboard.html Card Pattern) --}}
    <section id="approval-queue" class="xl:col-span-7 flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <span class="font-label text-label-sm text-light-secondary block">STEP 2 · HUMAN APPROVAL GATES</span>
                <h2 class="font-headline text-headline-md text-light-on-surface">Approve incoming enquiries &amp; audits</h2>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-xs">
                <button type="button" data-q-filter="all" class="q-filter-btn px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-primary text-light-primary font-body text-body-sm">All ({{ $approvalQueue->count() }})</button>
                <button type="button" data-q-filter="contact" class="q-filter-btn px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant font-body text-body-sm hover:text-light-on-surface">Contacts</button>
                <button type="button" data-q-filter="audit" class="q-filter-btn px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant font-body text-body-sm hover:text-light-on-surface">Audits</button>
            </div>
        </div>

        @if ($approvalQueue->isEmpty())
            <div class="p-gutter-xl rounded bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-on-surface-variant">QUEUE EMPTY</span>
                <p class="font-body text-body-md text-light-on-surface">No contact enquiries or audit requests have been submitted yet.</p>
            </div>
        @else
            <div id="queue-list" class="flex flex-col gap-gutter-md">
                @foreach ($approvalQueue as $item)
                    <article class="dash-item p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm"
                             data-type="{{ $item['type'] }}"
                             data-status="{{ $item['status'] }}"
                             data-update-url="{{ $item['update_url'] }}">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary">{{ $item['track_label'] }}</span>
                            <span class="dash-badge-wrap">
                                @include('admin.partials.status-badge', ['status' => $item['status']])
                            </span>
                        </div>

                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $item['title'] }}</h3>

                        <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">
                            {{ $item['summary'] }}
                        </p>

                        <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-on-surface-variant truncate">{{ $item['meta_right'] }}</span>

                            <div class="flex flex-wrap items-center gap-gutter-xs sm:gap-gutter-sm shrink-0">
                                <a href="{{ $item['show_url'] }}"
                                   class="px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface font-body text-body-sm hover:border-light-primary transition-colors duration-state-change">
                                    Details
                                </a>
                                <button type="button" data-next-status="In Progress"
                                        class="dash-btn flex-1 sm:flex-none px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface font-body text-body-sm hover:bg-light-surface transition-colors duration-state-change">
                                    Hold
                                </button>
                                <button type="button" data-next-status="Converted"
                                        class="dash-btn flex-1 sm:flex-none px-3 py-1.5 rounded bg-light-secondary text-light-on-secondary font-body text-body-sm hover:bg-light-tertiary transition-colors duration-state-change">
                                    Approve
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Direct Links to Full Queues --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
            <a href="{{ route('admin.contacts.index') }}" class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary flex items-center justify-between gap-gutter-sm transition-colors duration-state-change">
                <div>
                    <span class="font-label text-label-sm text-light-primary block">ALL RECORDS</span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Contact Enquiries</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('admin.audits.index') }}" class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary flex items-center justify-between gap-gutter-sm transition-colors duration-state-change">
                <div>
                    <span class="font-label text-label-sm text-light-secondary block">ALL RECORDS</span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Audit Requests</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-light-secondary" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
(function () {
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    var items = document.querySelectorAll('.dash-item');
    var kpiPending = document.getElementById('kpi-pending');

    function renderBadge(wrap, status) {
        var cls = 'bg-light-surface text-light-on-surface border border-light-outline-variant';
        if (status === 'New') cls = 'bg-light-primary text-light-on-primary';
        else if (status === 'Contacted') cls = 'bg-light-surface-container text-light-on-surface border border-light-outline-variant';
        else if (status === 'In Progress') cls = 'bg-light-surface-variant text-light-on-surface-variant';
        else if (status === 'Converted') cls = 'bg-light-secondary-container text-light-on-secondary-container';
        else if (status === 'Closed') cls = 'bg-light-surface-container-low text-light-on-surface-variant border border-light-outline-variant';

        wrap.innerHTML = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap ' + cls + '">' + status.toUpperCase() + '</span>';
    }

    function refreshPendingCount() {
        if (!kpiPending) return;
        var count = 0;
        items.forEach(function (item) {
            if (item.getAttribute('data-status') === 'New') count += 1;
        });
        kpiPending.textContent = String(count);
    }

    // Live DB status update via AJAX PATCH
    items.forEach(function (item) {
        var wrap = item.querySelector('.dash-badge-wrap');
        var updateUrl = item.getAttribute('data-update-url');

        item.querySelectorAll('.dash-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var nextStatus = btn.getAttribute('data-next-status');
                if (!updateUrl || !nextStatus) return;

                btn.disabled = true;
                btn.classList.add('opacity-60');

                fetch(updateUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: nextStatus })
                })
                .then(function (res) {
                    if (!res.ok) throw new Error('Update failed');
                    return res.json();
                })
                .then(function (data) {
                    var finalStatus = data.status || nextStatus;
                    item.setAttribute('data-status', finalStatus);
                    if (wrap) renderBadge(wrap, finalStatus);
                    refreshPendingCount();
                })
                .catch(function () {
                    // Fallback: navigate to detail page if AJAX fails
                    var detailLink = item.querySelector('a[href]');
                    if (detailLink) window.location.href = detailLink.getAttribute('href');
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.classList.remove('opacity-60');
                });
            });
        });
    });

    // Queue filter tabs (All / Contacts / Audits)
    var filterBtns = document.querySelectorAll('.q-filter-btn');
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-q-filter');
            filterBtns.forEach(function (b) {
                b.className = b === btn
                    ? 'q-filter-btn px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-primary text-light-primary font-body text-body-sm'
                    : 'q-filter-btn px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant font-body text-body-sm hover:text-light-on-surface';
            });
            items.forEach(function (item) {
                if (filter === 'all' || item.getAttribute('data-type') === filter) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });
})();
</script>
@endpush
