@extends('admin.layout')

@section('title', 'Audit Request #' . $auditRequest->id)
@section('page_title', 'Audit Request #' . $auditRequest->id)
@section('page_subtitle', $auditRequest->company_name . ' — ' . $auditRequest->industry)

@section('content')
<div>
    <a href="{{ route('admin.audits.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-primary hover:underline">
        <span>&larr; Back to Audit Requests</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <div class="lg:col-span-7 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-start justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
            <div>
                <span class="font-label text-label-sm text-light-secondary block">AUDIT RECORD #{{ $auditRequest->id }}</span>
                <h2 class="font-headline text-headline-md text-light-on-surface">{{ $auditRequest->company_name }}</h2>
                <div class="font-body text-body-sm text-light-on-surface-variant">Requested by {{ $auditRequest->name }} · {{ $auditRequest->created_at?->format('d M Y, H:i') }}</div>
            </div>
            @include('admin.partials.status-badge', ['status' => $auditRequest->status])
        </div>

        <dl class="divide-y divide-light-outline-variant">
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">BUSINESS EMAIL</dt>
                <dd class="sm:col-span-2 font-body text-body-sm"><a href="mailto:{{ $auditRequest->email }}" class="text-light-primary underline break-all">{{ $auditRequest->email }}</a></dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">WEBSITE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm"><a href="{{ $auditRequest->website }}" target="_blank" rel="noopener noreferrer" class="text-light-primary underline break-all">{{ $auditRequest->website }}</a></dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">INDUSTRY</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface">{{ $auditRequest->industry }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">COMPANY SIZE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface">{{ $auditRequest->company_size }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">MAIN CHALLENGE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface whitespace-pre-line">{{ $auditRequest->main_challenge }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-gutter-xs">
                <dt class="font-label text-label-sm text-light-on-surface-variant">ADDITIONAL MESSAGE</dt>
                <dd class="sm:col-span-2 font-body text-body-sm text-light-on-surface-variant whitespace-pre-line">{{ $auditRequest->additional_message ?: 'None provided' }}</dd>
            </div>
        </dl>
    </div>

    <div class="lg:col-span-5 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="border-b border-light-outline-variant pb-gutter-sm">
            <span class="font-label text-label-sm text-light-secondary block">HUMAN REVIEW GATE</span>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Status &amp; Internal Notes</h2>
        </div>

        <form method="POST" action="{{ route('admin.audits.update', $auditRequest) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PATCH')
            <div class="flex flex-col gap-gutter-xs">
                <label for="status" class="font-body text-label-lg text-light-on-surface">Status</label>
                <select id="status" name="status" class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($auditRequest->status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="admin_notes" class="font-body text-label-lg text-light-on-surface">Audit Prep &amp; Follow-Up Notes</label>
                <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Add website review findings, call date, or next steps..."
                          class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-light-primary">{{ old('admin_notes', $auditRequest->admin_notes) }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 px-gutter-md rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-lg transition-colors duration-state-change">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
