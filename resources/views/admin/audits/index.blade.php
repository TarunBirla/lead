@extends('admin.layout')

@section('title', 'Technology Audit Requests')
@section('page_title', 'Technology Audit Requests')
@section('page_subtitle', 'Review website audit requests, filter by industry or status, and export CSV')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Technology Audit Requests</h1>
        <p class="small text-secondary mb-0">Manage incoming Free Technology Audit submissions.</p>
    </div>
    <a href="{{ route('admin.audits.export', request()->query()) }}" class="btn btn-outline-primary btn-sm fw-semibold">
        <i class="bi bi-download me-1"></i>Export CSV
    </a>
</div>

<div class="admin-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.audits.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email, company, website, challenge...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Industry</label>
            <select name="industry" class="form-select form-select-sm">
                <option value="">All industries</option>
                @foreach ($industries as $ind)
                    <option value="{{ $ind }}" @selected(request('industry') === $ind)>{{ $ind }}</option>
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
            <a href="{{ route('admin.audits.index') }}" class="btn btn-light btn-sm border">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card p-3 p-md-4">
    @if ($audits->isEmpty())
        <p class="text-secondary mb-0">No audit requests match your current filters.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Contact</th>
                    <th>Company / Website</th>
                    <th>Industry &amp; Size</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($audits as $audit)
                    <tr>
                        <td>#{{ $audit->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $audit->name }}</div>
                            <div class="text-secondary">{{ $audit->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $audit->company_name }}</div>
                            <div class="text-secondary text-truncate" style="max-width:200px;">{{ $audit->website }}</div>
                        </td>
                        <td>
                            <div>{{ $audit->industry }}</div>
                            <div class="text-secondary">{{ $audit->company_size }}</div>
                        </td>
                        <td>@include('admin.partials.status-badge', ['status' => $audit->status])</td>
                        <td class="text-secondary">{{ $audit->created_at?->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.audits.show', $audit) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $audits->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
