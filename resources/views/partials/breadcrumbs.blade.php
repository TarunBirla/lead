@php
    $breadcrumbSchemaItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => route('home'),
        ],
    ];
    foreach ($items as $idx => $item) {
        $breadcrumbSchemaItems[] = [
            '@type' => 'ListItem',
            'position' => $idx + 2,
            'name' => $item['label'],
            'item' => $item['url'],
        ];
    }
@endphp

<nav class="nx-breadcrumbs" aria-label="Breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        @foreach ($items as $item)
            @if ($loop->last)
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $item['label'] }}</li>
            @else
                <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
            @endif
        @endforeach
    </ol>
</nav>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $breadcrumbSchemaItems,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
