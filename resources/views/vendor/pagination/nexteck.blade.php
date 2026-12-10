@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
        <p class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
            SHOWING {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} OF {{ $paginator->total() }}
        </p>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 font-body text-body-sm">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-body text-body-sm">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 font-label text-label-sm text-light-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-label text-label-sm tabular-nums">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary font-body text-body-sm">Next</a>
            @else
                <span class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 font-body text-body-sm">Next</span>
            @endif
        </div>
    </nav>
@endif
