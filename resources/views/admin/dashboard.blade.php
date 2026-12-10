@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Enquiry Management Dashboard')
@section('page_subtitle', 'Real-time overview of incoming business enquiries and Technology Audit requests')

@section('content')
{{-- Top KPI Strip (2x2 on mobile, 4-col on desktop) --}}
<section aria-label="Enquiry metrics" class="grid grid-cols-2 xl:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">TOTAL ENQUIRIES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums">{{ $metrics['total_enquiries'] }}</span>
            <span class="hidden sm:inline font-label text-label-sm text-light-secondary tabular-nums">{{ $metrics['contact_count'] }}C / {{ $metrics['audit_requests'] }}A</span>
        </div>
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $metrics['contact_count'] }} contacts · {{ $metrics['audit_requests'] }} audits</span>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">NEW ENQUIRIES</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-secondary tabular-nums">{{ $metrics['new_enquiries'] }}</span>
            <span class="font-label text-label-sm text-light-secondary">AWAITING</span>
        </div>
        <a href="{{ route('admin.contacts.index', ['status' => 'New']) }}" class="font-body text-body-sm text-light-primary hover:underline">Review new leads &rarr;</a>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">AUDIT REQUESTS</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface tabular-nums">{{ $metrics['audit_requests'] }}</span>
            <span class="font-label text-label-sm text-light-on-surface-variant">QUEUE</span>
        </div>
        <a href="{{ route('admin.audits.index') }}" class="font-body text-body-sm text-light-primary hover:underline">Manage audit queue &rarr;</a>
    </div>

    <div class="p-gutter-md lg:p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">PENDING FOLLOW-UPS</span>
        <div class="flex items-baseline justify-between gap-gutter-xs">
            <span class="font-headline text-headline-md lg:text-headline-lg text-light-primary tabular-nums">{{ $metrics['pending_follow_ups'] }}</span>
            <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $metrics['converted_count'] }} WON</span>
        </div>
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $metrics['converted_count'] }} converted to date</span>
    </div>
</section>

{{-- Pipeline & Breakdown Row --}}
<section class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
    <div class="xl:col-span-7 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="border-b border-light-outline-variant pb-gutter-sm">
            <span class="font-label text-label-sm text-light-primary block">PIPELINE TELEMETRY</span>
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
                            <strong class="text-light-on-surface">{{ $item['total'] }}</strong> total ({{ $item['contacts'] }}C, {{ $item['audits'] }}A) · {{ $item['percent'] }}%
                        </span>
                    </div>
                    <div class="w-full h-2 rounded-sm bg-light-surface-container-low border border-light-outline-variant overflow-hidden">
                        <div class="h-full {{ $barColor }}" style="width: {{ $item['percent'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="xl:col-span-5 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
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
    </div>
</section>

{{-- Recent Contacts & Audit Requests --}}
<section class="grid grid-cols-1 xl:grid-cols-2 gap-gutter-lg items-start">

    {{-- Recent Contact Enquiries --}}
    <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
            <div>
                <span class="font-label text-label-sm text-light-primary block">INBOUND QUEUE</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Recent Contact Enquiries</h2>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:border-light-primary font-body text-body-sm shrink-0">View All</a>
        </div>

        @if ($recentContacts->isEmpty())
            <p class="font-body text-body-sm text-light-on-surface-variant py-gutter-md text-center">No contact enquiries submitted yet.</p>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">LEAD</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">SERVICE</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">STATUS</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant text-right">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($recentContacts as $c)
                            <tr class="hover:bg-light-surface transition-colors duration-state-change">
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="w-8 h-8 rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary font-headline text-label-lg flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($c->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-body text-label-lg text-light-on-surface truncate">{{ $c->name }}</div>
                                            <div class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $c->company_name }} · {{ $c->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $c->service }}</td>
                                <td class="px-gutter-md py-3">@include('admin.partials.status-badge', ['status' => $c->status])</td>
                                <td class="px-gutter-md py-3 text-right">
                                    <a href="{{ route('admin.contacts.show', $c) }}" class="px-3 py-1 rounded border border-light-outline-variant bg-light-surface hover:border-light-primary font-body text-body-sm text-light-on-surface">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards (WeeklyReviewDashboardMobile.html Pattern) --}}
            <div class="md:hidden flex flex-col gap-gutter-sm">
                @foreach ($recentContacts as $c)
                    <article class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-primary truncate">{{ strtoupper($c->service) }}</span>
                            @include('admin.partials.status-badge', ['status' => $c->status])
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $c->name }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $c->company_name }} · {{ $c->created_at?->diffForHumans() }}</p>
                        <a href="{{ route('admin.contacts.show', $c) }}" class="mt-1 w-full text-center py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface hover:border-light-primary">
                            Manage enquiry
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Recent Technology Audit Requests --}}
    <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
            <div>
                <span class="font-label text-label-sm text-light-secondary block">AUDIT QUEUE</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Recent Technology Audit Requests</h2>
            </div>
            <a href="{{ route('admin.audits.index') }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:border-light-primary font-body text-body-sm shrink-0">View All</a>
        </div>

        @if ($recentAudits->isEmpty())
            <p class="font-body text-body-sm text-light-on-surface-variant py-gutter-md text-center">No technology audit requests submitted yet.</p>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">COMPANY</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">INDUSTRY</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant">STATUS</th>
                            <th scope="col" class="px-gutter-md py-2.5 font-label text-label-sm text-light-on-surface-variant text-right">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($recentAudits as $a)
                            <tr class="hover:bg-light-surface transition-colors duration-state-change">
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="w-8 h-8 rounded bg-light-secondary-container text-light-on-secondary-container font-headline text-label-lg flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($a->company_name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-body text-label-lg text-light-on-surface truncate">{{ $a->company_name }}</div>
                                            <div class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $a->name }} · {{ $a->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3">
                                    <div class="font-body text-body-sm text-light-on-surface">{{ $a->industry }}</div>
                                    <div class="font-label text-label-sm text-light-on-surface-variant">{{ $a->company_size }}</div>
                                </td>
                                <td class="px-gutter-md py-3">@include('admin.partials.status-badge', ['status' => $a->status])</td>
                                <td class="px-gutter-md py-3 text-right">
                                    <a href="{{ route('admin.audits.show', $a) }}" class="px-3 py-1 rounded border border-light-outline-variant bg-light-surface hover:border-light-primary font-body text-body-sm text-light-on-surface">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards (WeeklyReviewDashboardMobile.html Pattern) --}}
            <div class="md:hidden flex flex-col gap-gutter-sm">
                @foreach ($recentAudits as $a)
                    <article class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary truncate">{{ strtoupper($a->industry) }}</span>
                            @include('admin.partials.status-badge', ['status' => $a->status])
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $a->company_name }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $a->name }} · {{ $a->company_size }} · {{ $a->created_at?->diffForHumans() }}</p>
                        <a href="{{ route('admin.audits.show', $a) }}" class="mt-1 w-full text-center py-2 rounded bg-light-secondary text-light-on-secondary font-body text-body-sm hover:bg-light-tertiary">
                            Review audit request
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

</section>
@endsection
