@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Enquiry Management Dashboard')
@section('page_subtitle', 'Real-time overview of incoming business enquiries and Technology Audit requests')

@section('content')
{{-- Top KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-secondary fw-semibold">Total Enquiries</div>
                    <div class="h2 fw-bold text-dark mb-0 mt-1">{{ $metrics['total_enquiries'] }}</div>
                </div>
                <span class="admin-kpi-icon" style="background:#EAF2FF;color:#2563EB;">
                    <i class="bi bi-inboxes-fill"></i>
                </span>
            </div>
            <div class="small text-secondary">
                {{ $metrics['contact_count'] }} contacts &bull; {{ $metrics['audit_requests'] }} audit requests
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-secondary fw-semibold">New Enquiries</div>
                    <div class="h2 fw-bold text-primary mb-0 mt-1">{{ $metrics['new_enquiries'] }}</div>
                </div>
                <span class="admin-kpi-icon" style="background:#DBEAFE;color:#1D4ED8;">
                    <i class="bi bi-bell-fill"></i>
                </span>
            </div>
            <div class="small">
                <a href="{{ route('admin.contacts.index', ['status' => 'New']) }}" class="text-decoration-none fw-semibold text-primary">Review new leads &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-secondary fw-semibold">Audit Requests</div>
                    <div class="h2 fw-bold text-dark mb-0 mt-1">{{ $metrics['audit_requests'] }}</div>
                </div>
                <span class="admin-kpi-icon" style="background:#EEF2FF;color:#5B5CEB;">
                    <i class="bi bi-clipboard2-data-fill"></i>
                </span>
            </div>
            <div class="small">
                <a href="{{ route('admin.audits.index') }}" class="text-decoration-none fw-semibold text-primary">Manage audit queue &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="admin-kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-secondary fw-semibold">Pending Follow-Ups</div>
                    <div class="h2 fw-bold text-warning mb-0 mt-1">{{ $metrics['pending_follow_ups'] }}</div>
                </div>
                <span class="admin-kpi-icon" style="background:#FEF3C7;color:#D97706;">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <div class="small text-secondary">
                {{ $metrics['converted_count'] }} converted to date
            </div>
        </div>
    </div>
</div>

{{-- Pipeline & Breakdown Row --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0">Lead Pipeline Breakdown</h2>
                    <p class="small text-secondary mb-0">Combined distribution across Contact &amp; Audit workflows</p>
                </div>
            </div>

            <div class="d-grid gap-3 mt-3">
                @foreach ($pipeline as $item)
                    @php
                        $barColor = match ($item['status']) {
                            'New' => 'bg-primary',
                            'Contacted' => 'bg-info',
                            'In Progress' => 'bg-warning',
                            'Converted' => 'bg-success',
                            'Closed' => 'bg-secondary',
                            default => 'bg-primary',
                        };
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="fw-semibold text-dark">{{ $item['status'] }}</span>
                            <span class="text-secondary">
                                <strong>{{ $item['total'] }}</strong> total
                                <span class="ms-1">({{ $item['contacts'] }} contacts, {{ $item['audits'] }} audits)</span>
                            </span>
                        </div>
                        <div class="progress" style="height: 8px; background: #EEF2F7; border-radius: 999px;">
                            <div class="progress-bar {{ $barColor }}" role="progressbar" style="width: {{ $item['percent'] }}%; border-radius: 999px;" aria-valuenow="{{ $item['percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Top Requested Services &amp; Industries</h2>

            <div class="mb-4">
                <div class="small text-uppercase fw-bold text-secondary mb-2" style="font-size:0.72rem;letter-spacing:0.06em;">Contact Services</div>
                @forelse ($topServices as $srv)
                    <div class="d-flex justify-content-between align-items-center py-1 small border-bottom border-light">
                        <span class="text-dark">{{ $srv->service }}</span>
                        <span class="badge rounded-pill text-bg-light border text-dark">{{ $srv->total }}</span>
                    </div>
                @empty
                    <div class="small text-secondary">No service enquiries yet.</div>
                @endforelse
            </div>

            <div>
                <div class="small text-uppercase fw-bold text-secondary mb-2" style="font-size:0.72rem;letter-spacing:0.06em;">Audit Industries</div>
                @forelse ($topIndustries as $ind)
                    <div class="d-flex justify-content-between align-items-center py-1 small border-bottom border-light">
                        <span class="text-dark">{{ $ind->industry }}</span>
                        <span class="badge rounded-pill text-bg-light border text-dark">{{ $ind->total }}</span>
                    </div>
                @empty
                    <div class="small text-secondary">No audit industry records yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent Tables Row --}}
<div class="row g-4">
    <div class="col-xl-6">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0">Recent Contact Enquiries</h2>
                    <div class="small text-secondary">Latest messages from the contact form</div>
                </div>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">View All</a>
            </div>
            @if ($recentContacts->isEmpty())
                <div class="text-center py-4 text-secondary small">No contact enquiries submitted yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Lead</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentContacts as $c)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="admin-initial-badge">{{ strtoupper(substr($c->name, 0, 1)) }}</span>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $c->name }}</div>
                                            <div class="text-secondary" style="font-size:0.78rem;">{{ $c->company_name }} &bull; {{ $c->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $c->service }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $c->status])</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.contacts.show', $c) }}" class="btn btn-sm btn-light border">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-6">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0">Recent Technology Audit Requests</h2>
                    <div class="small text-secondary">Latest audit submissions ready for review</div>
                </div>
                <a href="{{ route('admin.audits.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">View All</a>
            </div>
            @if ($recentAudits->isEmpty())
                <div class="text-center py-4 text-secondary small">No technology audit requests submitted yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Company</th>
                            <th>Industry</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentAudits as $a)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="admin-initial-badge">{{ strtoupper(substr($a->company_name, 0, 1)) }}</span>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $a->company_name }}</div>
                                            <div class="text-secondary" style="font-size:0.78rem;">{{ $a->name }} &bull; {{ $a->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $a->industry }}</div>
                                    <div class="text-secondary" style="font-size:0.75rem;">{{ $a->company_size }}</div>
                                </td>
                                <td>@include('admin.partials.status-badge', ['status' => $a->status])</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.audits.show', $a) }}" class="btn btn-sm btn-light border">Manage</a>
                                </td>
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
