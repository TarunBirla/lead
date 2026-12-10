@extends('admin.layout')

@section('title', 'Contact Enquiries')
@section('page_title', 'Contact Enquiries')
@section('page_subtitle', 'Search, filter, update follow-up status, and export CSV reports')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Contact Enquiries</h1>
        <p class="small text-secondary mb-0">Search, filter, update statuses, and export contact records.</p>
    </div>
    <a href="{{ route('admin.contacts.export', request()->query()) }}" class="btn btn-outline-primary btn-sm fw-semibold">
        <i class="bi bi-download me-1"></i>Export CSV
    </a>
</div>

<div class="admin-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email, company, message...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Service</label>
            <select name="service" class="form-select form-select-sm">
                <option value="">All services</option>
                @foreach ($services as $s)
                    <option value="{{ $s }}" @selected(request('service') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-light btn-sm border">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card p-3 p-md-4">
    @if ($contacts->isEmpty())
        <p class="text-secondary mb-0">No enquiries match your current filters.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Contact</th>
                    <th>Company</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td>#{{ $contact->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $contact->name }}</div>
                            <div class="text-secondary">{{ $contact->email }}</div>
                        </td>
                        <td>{{ $contact->company_name }}</td>
                        <td>{{ $contact->service }}</td>
                        <td>@include('admin.partials.status-badge', ['status' => $contact->status])</td>
                        <td class="text-secondary">{{ $contact->created_at?->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $contacts->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
