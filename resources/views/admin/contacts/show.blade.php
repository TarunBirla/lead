@extends('admin.layout')

@section('title', 'Enquiry #' . $contact->id)
@section('page_title', 'Contact Enquiry #' . $contact->id)
@section('page_subtitle', $contact->company_name . ' — ' . $contact->service)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.contacts.index') }}" class="small text-decoration-none">&larr; Back to Contact Enquiries</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">{{ $contact->name }}</h1>
                    <div class="small text-secondary">{{ $contact->company_name }} &bull; Submitted {{ $contact->created_at?->format('d M Y, H:i') }}</div>
                </div>
                @include('admin.partials.status-badge', ['status' => $contact->status])
            </div>

            <dl class="row small mb-0">
                <dt class="col-sm-4 text-secondary py-2 border-top">Email</dt>
                <dd class="col-sm-8 py-2 border-top mb-0"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Phone</dt>
                <dd class="col-sm-8 py-2 border-top mb-0">{{ $contact->phone ?: 'Not provided' }}</dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Website</dt>
                <dd class="col-sm-8 py-2 border-top mb-0">
                    @if ($contact->website)
                        <a href="{{ $contact->website }}" target="_blank" rel="noopener noreferrer">{{ $contact->website }}</a>
                    @else
                        Not provided
                    @endif
                </dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Service Interested In</dt>
                <dd class="col-sm-8 py-2 border-top mb-0 fw-semibold">{{ $contact->service }}</dd>

                <dt class="col-sm-4 text-secondary py-2 border-top">Message</dt>
                <dd class="col-sm-8 py-2 border-top mb-0" style="white-space:pre-line;">{{ $contact->message }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card p-4">
            <h2 class="h5 fw-bold mb-3">Status &amp; Internal Notes</h2>
            <form method="POST" action="{{ route('admin.contacts.update', $contact) }}">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected($contact->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="admin_notes" class="form-label small fw-semibold">Internal Follow-Up Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="form-control" placeholder="Add call summary, next follow-up date, or owner notes...">{{ old('admin_notes', $contact->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
