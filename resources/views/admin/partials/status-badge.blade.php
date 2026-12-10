@php
    $badgeClass = match ($status) {
        'New' => 'bg-primary text-white',
        'Contacted' => 'bg-info text-dark',
        'In Progress' => 'bg-warning text-dark',
        'Converted' => 'bg-success text-white',
        'Closed' => 'bg-secondary text-white',
        default => 'bg-light text-dark border',
    };
@endphp
<span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">{{ $status }}</span>
