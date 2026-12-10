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

<nav aria-label="Breadcrumb" class="mb-gutter-md">
    <ol class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
        <li><a href="{{ route('home') }}" class="hover:text-light-primary transition-colors duration-state-change">HOME</a></li>
        @foreach ($items as $item)
            <li aria-hidden="true" class="text-light-outline">/</li>
            @if ($loop->last)
                <li aria-current="page" class="text-light-primary">{{ strtoupper($item['label']) }}</li>
            @else
                <li><a href="{{ $item['url'] }}" class="hover:text-light-primary transition-colors duration-state-change">{{ strtoupper($item['label']) }}</a></li>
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
