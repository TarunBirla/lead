@extends('admin.layout')

@section('title', 'Enquiry #' . $contact->id)
@section('page_title', 'Contact Enquiry #' . $contact->id)
@section('page_subtitle', $contact->company_name . ' — ' . $contact->service)

@section('content')
<div>
    <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-primary hover:underline">
        <span>&larr; Back to Contact Enquiries</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <div class="lg:col-span-7 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-start justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
            <div>
                <span class="font-label text-label-sm text-light-primary block">CONTACT RECORD #{{ $contact->id }}</span>
                <h2 class="font-headline text-headline-md text-light-on-surface">{{ $contact->name }}</h2>
                <div class="font-body text-body-sm text-light-on-surface-variant">{{ $contact->company_name }} · Submitted {{ $contact->created_at?->format('d M Y, H:i') }}</div>
            </div>
            @include('admin.partials.status-badge', ['status' => $contact->status])
        </div>

        <dl class="divide-y divide-light-outline-variant">
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">EMAIL</dt>
                <dd class="sm:col-span-2 font-body text-body-sm"><a href="mailto:{{ $contact->email }}" class="text-light-primary underline break-all">{{ $contact->email }}</a></dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">PHONE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface">{{ $contact->phone ?: 'Not provided' }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">WEBSITE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm">
                    @if ($contact->website)
                        <a href="{{ $contact->website }}" target="_blank" rel="noopener noreferrer" class="text-light-primary underline break-all">{{ $contact->website }}</a>
                    @else
                        <span class="text-light-on-surface-variant">Not provided</span>
                    @endif
                </dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">SERVICE INTEREST</dt>
                <dd class="sm:col-span-2 font-body text-label-lg text-light-on-surface">{{ $contact->service }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">MESSAGE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface whitespace-pre-line">{{ $contact->message }}</dd>
            </div>
        </dl>
    </div>

    <div class="lg:col-span-5 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="border-b border-light-outline-variant pb-gutter-sm">
            <span class="font-label text-label-sm text-light-secondary block">HUMAN REVIEW GATE</span>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Status &amp; Internal Notes</h2>
        </div>

        <form method="POST" action="{{ route('admin.contacts.update', $contact) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PATCH')
            <div class="flex flex-col gap-gutter-xs">
                <label for="status" class="font-body text-label-lg text-light-on-surface">Status</label>
                <select id="status" name="status" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($contact->status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="admin_notes" class="font-body text-label-lg text-light-on-surface">Internal Follow-Up Notes</label>
                <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Add call summary, next follow-up date, or owner notes..."
                          class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">{{ old('admin_notes', $contact->admin_notes) }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 px-gutter-md rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-lg transition-colors duration-state-change">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
