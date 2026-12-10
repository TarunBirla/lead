@extends('admin.layout')

@section('title', 'Technology Audit Requests')
@section('page_title', 'Technology Audit Requests')
@section('page_subtitle', 'Review website audit requests, filter by industry or status, and export CSV')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-gutter-sm">
    <div>
        <span class="font-label text-label-sm text-light-secondary block">AUDIT QUEUE</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Technology Audit Requests</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Manage incoming Free Technology Audit submissions.</p>
    </div>
    <a href="{{ route('admin.audits.export', request()->query()) }}"
       class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-body text-label-lg transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">download</span>
        <span>Export CSV</span>
    </a>
</div>

<div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg">
    <form method="GET" action="{{ route('admin.audits.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
        <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
            <label for="a_search" class="font-label text-label-sm text-light-on-surface-variant">SEARCH</label>
            <input id="a_search" type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, company, website, challenge..."
                   class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
        </div>
        <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
            <label for="a_industry" class="font-label text-label-sm text-light-on-surface-variant">INDUSTRY</label>
            <select id="a_industry" name="industry" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
                <option value="">All industries</option>
                @foreach ($industries as $ind)
                    <option value="{{ $ind }}" @selected(request('industry') === $ind)>{{ $ind }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
            <label for="a_status" class="font-label text-label-sm text-light-on-surface-variant">STATUS</label>
            <select id="a_status" name="status" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
                <option value="">All statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-gutter-xs">
            <button type="submit" class="flex-1 py-2 px-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
            <a href="{{ route('admin.audits.index') }}" class="py-2 px-3 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm hover:border-light-primary">Reset</a>
        </div>
    </form>
</div>

<div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg">
    @if ($audits->isEmpty())
        <p class="font-body text-body-md text-light-on-surface-variant py-gutter-md text-center">No audit requests match your current filters.</p>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block w-full overflow-x-auto rounded border border-light-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">ID</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">CONTACT</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">COMPANY / WEBSITE</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">INDUSTRY &amp; SIZE</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">STATUS</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">SUBMITTED</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($audits as $audit)
                        <tr class="hover:bg-light-surface transition-colors duration-state-change">
                            <td class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant tabular-nums">#{{ $audit->id }}</td>
                            <td class="px-gutter-md py-3">
                                <div class="font-body text-label-lg text-light-on-surface">{{ $audit->name }}</div>
                                <div class="font-body text-body-sm text-light-on-surface-variant">{{ $audit->email }}</div>
                            </td>
                            <td class="px-gutter-md py-3">
                                <div class="font-body text-label-lg text-light-on-surface">{{ $audit->company_name }}</div>
                                <div class="font-body text-body-sm text-light-on-surface-variant truncate max-w-[200px]">{{ $audit->website }}</div>
                            </td>
                            <td class="px-gutter-md py-3">
                                <div class="font-body text-body-sm text-light-on-surface">{{ $audit->industry }}</div>
                                <div class="font-label text-label-sm text-light-on-surface-variant">{{ $audit->company_size }}</div>
                            </td>
                            <td class="px-gutter-md py-3">@include('admin.partials.status-badge', ['status' => $audit->status])</td>
                            <td class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $audit->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-gutter-md py-3 text-right">
                                <a href="{{ route('admin.audits.show', $audit) }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface hover:border-light-primary font-body text-body-sm text-light-on-surface">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden flex flex-col gap-gutter-sm">
            @foreach ($audits as $audit)
                <article class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">#{{ $audit->id }} · {{ $audit->created_at?->format('d M Y') }}</span>
                        @include('admin.partials.status-badge', ['status' => $audit->status])
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $audit->company_name }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $audit->name }} · {{ $audit->industry }} ({{ $audit->company_size }})</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $audit->website }}</p>
                    <a href="{{ route('admin.audits.show', $audit) }}" class="mt-1 w-full text-center py-2 rounded bg-light-secondary text-light-on-secondary font-body text-body-sm">
                        Review audit request
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-gutter-md">
            {{ $audits->links('vendor.pagination.nexteck') }}
        </div>
    @endif
</div>
@endsection
