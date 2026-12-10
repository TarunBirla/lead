@extends('admin.layout')

@section('title', 'Audit Request #' . $auditRequest->id)
@section('page_title', 'Audit Request #' . $auditRequest->id)
@section('page_subtitle', $auditRequest->company_name . ' — ' . $auditRequest->industry)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.audits.index') }}" class="small text-decoration-none">&larr; Back to Audit Requests</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">{{ $auditRequest->company_name }}</h1>
                    <div class="small text-secondary">Requested by {{ $auditRequest->name }} &bull; {{ $auditRequest->created_at?->format('d M Y, H:i') }}</div>
                </div>
                @include('admin.partials.status-badge', ['status' => $auditRequest->status])
            </div>

            <dl class="row small mb-0">
                <dt class="col-sm-4 text-secondary py-2 border-top">Business Email</dt>
                <dd class="col-sm-8 py-2 border-top mb-0"><a href="mailto:{{ $auditRequest->email }}">{{ $auditRequest->email }}</a></dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Website</dt>
                <dd class="col-sm-8 py-2 border-top mb-0"><a href="{{ $auditRequest->website }}" target="_blank" rel="noopener noreferrer">{{ $auditRequest->website }}</a></dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Industry</dt>
                <dd class="col-sm-8 py-2 border-top mb-0">{{ $auditRequest->industry }}</dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Company Size</dt>
                <dd class="col-sm-8 py-2 border-top mb-0">{{ $auditRequest->company_size }}</dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Main Challenge</dt>
                <dd class="col-sm-8 py-2 border-top mb-0" style="white-space:pre-line;">{{ $auditRequest->main_challenge }}</dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Additional Message</dt>
                <dd class="col-sm-8 py-2 border-top mb-0" style="white-space:pre-line;">{{ $auditRequest->additional_message ?: 'None provided' }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card p-4">
            <h2 class="h5 fw-bold mb-3">Status &amp; Internal Notes</h2>
            <form method="POST" action="{{ route('admin.audits.update', $auditRequest) }}">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected($auditRequest->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="admin_notes" class="form-label small fw-semibold">Audit Prep &amp; Follow-Up Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="form-control" placeholder="Add website review findings, call date, or next steps...">{{ old('admin_notes', $auditRequest->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
