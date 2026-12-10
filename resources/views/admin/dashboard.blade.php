@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Enquiry Management Dashboard</h1>
        <p class="small text-secondary mb-0">Overview of website contact enquiries and Free Technology Audit requests.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="admin-card p-4">
            <div class="small text-secondary fw-semibold mb-1">Total Enquiries</div>
            <div class="h2 fw-bold text-dark mb-0">{{ $metrics['total_enquiries'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="admin-card p-4">
            <div class="small text-secondary fw-semibold mb-1">New Enquiries</div>
            <div class="h2 fw-bold text-primary mb-0">{{ $metrics['new_enquiries'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="admin-card p-4">
            <div class="small text-secondary fw-semibold mb-1">Audit Requests</div>
            <div class="h2 fw-bold text-dark mb-0">{{ $metrics['audit_requests'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="admin-card p-4">
            <div class="small text-secondary fw-semibold mb-1">Pending Follow-Ups</div>
            <div class="h2 fw-bold text-warning mb-0">{{ $metrics['pending_follow_ups'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Recent Contact Enquiries</h2>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            @if ($recentContacts->isEmpty())
                <p class="small text-secondary mb-0">No contact enquiries submitted yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead><tr><th>Name / Company</th><th>Service</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($recentContacts as $c)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $c->name }}</div>
                                    <div class="text-secondary">{{ $c->company_name }}</div>
                                </td>
                                <td>{{ $c->service }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $c->status])</td>
                                <td class="text-end"><a href="{{ route('admin.contacts.show', $c) }}" class="btn btn-sm btn-light border">View</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Recent Technology Audit Requests</h2>
                <a href="{{ route('admin.audits.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            @if ($recentAudits->isEmpty())
                <p class="small text-secondary mb-0">No technology audit requests submitted yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead><tr><th>Name / Company</th><th>Industry</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($recentAudits as $a)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $a->name }}</div>
                                    <div class="text-secondary">{{ $a->company_name }}</div>
                                </td>
                                <td>{{ $a->industry }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $a->status])</td>
                                <td class="text-end"><a href="{{ route('admin.audits.show', $a) }}" class="btn btn-sm btn-light border">View</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
