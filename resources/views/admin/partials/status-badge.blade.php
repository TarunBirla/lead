@php
    $badgeClass = match ($status) {
        'New' => 'bg-light-primary text-light-on-primary',
        'Contacted' => 'bg-light-surface-container text-light-on-surface border border-light-outline-variant',
        'In Progress' => 'bg-light-surface-variant text-light-on-surface-variant',
        'Converted' => 'bg-light-secondary-container text-light-on-secondary-container',
        'Closed' => 'bg-light-surface-container-low text-light-on-surface-variant border border-light-outline-variant',
        default => 'bg-light-surface text-light-on-surface border border-light-outline-variant',
    };
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap {{ $badgeClass }}">{{ strtoupper($status) }}</span>
