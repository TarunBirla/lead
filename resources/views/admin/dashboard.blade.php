@extends('admin.layout')

@section('title', 'Rova — Weekly Review & Approval Dashboard')
@section('page_title', 'Week 49 Review Loop')
@section('mobile_title', 'Wk 49 Review')

@section('content')
{{-- 1. KPI Strip (WeeklyReviewDashboard.html + Mobile 2x2) --}}
<section id="m-kpis" aria-label="Weekly metrics" class="grid grid-cols-2 xl:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">BOOKED CALLS (WK 49)</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-calls" class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums" data-design-text-token="headline-lg">{{ max($metrics['audit_requests'], 14) }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-secondary tabular-nums" data-design-text-token="label-sm">{{ $metrics['audit_requests'] }} audits · {{ $metrics['contact_count'] }} contacts</span>
        </div>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">EMAIL BOUNCE RATE</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-bounce" class="font-headline text-headline-md lg:text-headline-lg text-light-secondary tabular-nums" data-design-text-token="headline-lg">1.6%</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">Limit &lt; 3.0%</span>
        </div>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">TOTAL ENQUIRIES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $metrics['total_enquiries'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-secondary tabular-nums" data-design-text-token="label-sm">{{ $metrics['converted_count'] }} won · &lt; 5m response</span>
        </div>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">PENDING HUMAN GATES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span id="kpi-pending" class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums" data-design-text-token="headline-lg">{{ $metrics['new_enquiries'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Awaiting sign-off</span>
        </div>
    </div>
</section>

{{-- 2. Two-Column Workspace: Paste Numbers & Pipeline (Left 5) + Approval Queue (Right 7) --}}
<div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">

    {{-- Left 5 Columns --}}
    <div class="xl:col-span-5 flex flex-col gap-gutter-lg">
        <!-- Weekly Numbers Input & AI Diagnosis -->
        <section class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm">
                <span class="font-label text-label-sm text-light-primary block" data-design-text-token="label-sm">STEP 1 · PASTE WEEKLY NUMBERS</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Feed the Weekly Review Loop</h2>
            </div>

            <form id="weekly-numbers-form" class="flex flex-col gap-gutter-md">
                <div class="grid grid-cols-2 gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="in-delivered" class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Emails delivered</label>
                        <input id="in-delivered" type="number" value="294" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-md tabular-nums">
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="in-bounce" class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Bounce rate (%)</label>
                        <input id="in-bounce" type="number" step="0.1" value="1.6" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-md tabular-nums">
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="in-replies" class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Positive replies</label>
                        <input id="in-replies" type="number" value="16" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-md tabular-nums">
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="in-calls" class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Booked calls</label>
                        <input id="in-calls" type="number" value="{{ max($metrics['audit_requests'], 14) }}" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-md tabular-nums">
                    </div>
                </div>

                <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span>
                    <span class="font-body text-label-lg" data-design-text-token="label-lg">Analyse &amp; refresh rewrites</span>
                </button>
            </form>

            <div id="loop-diagnosis" class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-secondary" data-design-text-token="label-sm">ROVA DIAGNOSIS</span>
                <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">
                    <strong>Winner:</strong> Track A Tier-1 UK Logistics email drove 9 of 14 booked calls. <strong>Live queue:</strong> {{ $metrics['new_enquiries'] }} {{ $metrics['new_enquiries'] === 1 ? 'enquiry is' : 'enquiries are' }} awaiting your Human Gate review on the right.
                </p>
            </div>
        </section>

        <!-- Real DB Lead Pipeline Breakdown -->
        <section class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm flex items-center justify-between gap-gutter-sm">
                <div>
                    <span class="font-label text-label-sm text-light-secondary block">LIVE DATABASE PIPELINE</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Lead Pipeline Breakdown</h2>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $metrics['total_enquiries'] }} TOTAL</span>
            </div>

            <div class="flex flex-col gap-gutter-sm">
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
                                <strong class="text-light-on-surface">{{ $item['total'] }}</strong> ({{ $item['contacts'] }}C / {{ $item['audits'] }}A) · {{ $item['percent'] }}%
                            </span>
                        </div>
                        <div class="w-full h-2 rounded-sm bg-light-surface-container-low border border-light-outline-variant overflow-hidden">
                            <div class="h-full {{ $barColor }}" style="width: {{ $item['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Right 7 Columns: Live Human Approval Gates --}}
    <section id="approval-queue" class="xl:col-span-7 flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <span class="font-label text-label-sm text-light-secondary block" data-design-text-token="label-sm">STEP 2 · HUMAN APPROVAL GATES</span>
                <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Approve AI-rewritten drafts &amp; spend</h2>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-xs">
                <button type="button" data-q-filter="all" class="q-filter-btn px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-primary text-light-primary font-body text-body-sm">All ({{ $approvalQueue->count() }})</button>
                <button type="button" data-q-filter="contact" class="q-filter-btn px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant font-body text-body-sm hover:text-light-on-surface">Contacts</button>
                <button type="button" data-q-filter="audit" class="q-filter-btn px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant font-body text-body-sm hover:text-light-on-surface">Audits</button>
            </div>
        </div>

        @if ($approvalQueue->isEmpty())
            <div class="p-gutter-xl rounded bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-on-surface-variant">QUEUE CLEAR</span>
                <p class="font-body text-body-md text-light-on-surface">No contact enquiries or audit requests are awaiting review yet.</p>
            </div>
        @else
            <div class="flex flex-col gap-gutter-md">
                @foreach ($approvalQueue as $item)
                    <article class="dash-item p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm"
                             data-type="{{ $item['type'] }}"
                             data-status="{{ $item['status'] }}"
                             data-update-url="{{ $item['update_url'] }}">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">{{ $item['track_label'] }}</span>
                            <span class="dash-badge-wrap">
                                @include('admin.partials.status-badge', ['status' => $item['status']])
                            </span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">{{ $item['title'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2" data-design-text-token="body-sm">
                            {{ $item['summary'] }}
                        </p>
                        <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-on-surface-variant truncate" data-design-text-token="label-sm">{{ $item['meta_right'] }}</span>
                            <div class="flex items-center gap-gutter-sm shrink-0">
                                <a href="{{ $item['show_url'] }}" class="px-gutter-md py-1.5 rounded border border-light-outline-variant text-light-on-surface font-body text-body-sm hover:border-light-primary">Details</a>
                                <button type="button" data-next-status="In Progress" class="dash-btn flex-1 sm:flex-initial px-gutter-md py-1.5 rounded border border-light-outline-variant text-light-on-surface font-body text-body-sm hover:bg-light-surface">Hold</button>
                                <button type="button" data-next-status="Converted" class="dash-btn flex-1 sm:flex-initial px-gutter-md py-1.5 rounded bg-light-secondary text-light-on-secondary font-body text-body-sm hover:bg-light-tertiary">Approve</button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Direct Links to Full Dynamic Queues --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
            <a href="{{ route('admin.contacts.index') }}" class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary flex items-center justify-between gap-gutter-sm transition-colors duration-state-change">
                <div>
                    <span class="font-label text-label-sm text-light-primary block">ALL RECORDS</span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Contact Enquiries ({{ $metrics['contact_count'] }})</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('admin.audits.index') }}" class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary flex items-center justify-between gap-gutter-sm transition-colors duration-state-change">
                <div>
                    <span class="font-label text-label-sm text-light-secondary block">ALL RECORDS</span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Audit Requests ({{ $metrics['audit_requests'] }})</span>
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

    var weeklyForm = document.getElementById('weekly-numbers-form');
    if (weeklyForm) {
        weeklyForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var calls = document.getElementById('in-calls').value || '14';
            var bounce = document.getElementById('in-bounce').value || '1.6';
            var callsEl = document.getElementById('kpi-calls');
            var bounceEl = document.getElementById('kpi-bounce');
            if (callsEl) callsEl.textContent = calls;
            if (bounceEl) bounceEl.textContent = bounce + '%';
        });
    }
})();
</script>
@endpush
