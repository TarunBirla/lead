@extends('admin.layout')

@section('title', 'Contact Enquiries')
@section('page_title', 'Contact Enquiries')
@section('page_subtitle', 'Search, filter, update follow-up status, and export CSV reports')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-gutter-sm">
    <div>
        <span class="font-label text-label-sm text-light-primary block">INBOUND MANAGEMENT</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Contact Enquiries</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Search, filter, update statuses, and export contact records.</p>
    </div>
    <a href="{{ route('admin.contacts.export', request()->query()) }}"
       class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-body text-label-lg transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">download</span>
        <span>Export CSV</span>
    </a>
</div>

<div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg">
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
        <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
            <label for="c_search" class="font-label text-label-sm text-light-on-surface-variant">SEARCH</label>
            <input id="c_search" type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, company, message..."
                   class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
        </div>
        <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
            <label for="c_service" class="font-label text-label-sm text-light-on-surface-variant">SERVICE</label>
            <select id="c_service" name="service" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
                <option value="">All services</option>
                @foreach ($services as $s)
                    <option value="{{ $s }}" @selected(request('service') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
            <label for="c_status" class="font-label text-label-sm text-light-on-surface-variant">STATUS</label>
            <select id="c_status" name="status" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">
                <option value="">All statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-gutter-xs">
            <button type="submit" class="flex-1 py-2 px-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
            <a href="{{ route('admin.contacts.index') }}" class="py-2 px-3 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm hover:border-light-primary">Reset</a>
        </div>
    </form>
</div>

<div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg">
    @if ($contacts->isEmpty())
        <p class="font-body text-body-md text-light-on-surface-variant py-gutter-md text-center">No enquiries match your current filters.</p>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block w-full overflow-x-auto rounded border border-light-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">ID</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">CONTACT</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">COMPANY</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">SERVICE</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">STATUS</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant">SUBMITTED</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($contacts as $contact)
                        <tr class="hover:bg-light-surface transition-colors duration-state-change">
                            <td class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant tabular-nums">#{{ $contact->id }}</td>
                            <td class="px-gutter-md py-3">
                                <div class="font-body text-label-lg text-light-on-surface">{{ $contact->name }}</div>
                                <div class="font-body text-body-sm text-light-on-surface-variant">{{ $contact->email }}</div>
                            </td>
                            <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface">{{ $contact->company_name }}</td>
                            <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $contact->service }}</td>
                            <td class="px-gutter-md py-3">@include('admin.partials.status-badge', ['status' => $contact->status])</td>
                            <td class="px-gutter-md py-3 font-label text-label-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $contact->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-gutter-md py-3 text-right">
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface hover:border-light-primary font-body text-body-sm text-light-on-surface">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden flex flex-col gap-gutter-sm">
            @foreach ($contacts as $contact)
                <article class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-primary tabular-nums">#{{ $contact->id }} · {{ $contact->created_at?->format('d M Y') }}</span>
                        @include('admin.partials.status-badge', ['status' => $contact->status])
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $contact->name }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $contact->company_name }} · {{ $contact->service }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $contact->email }}</p>
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="mt-1 w-full text-center py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-sm text-light-on-surface">
                        Manage enquiry
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-gutter-md">
            {{ $contacts->links('vendor.pagination.nexteck') }}
        </div>
    @endif
</div>
@endsection
