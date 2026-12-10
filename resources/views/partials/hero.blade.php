<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        @if (! empty($breadcrumbs))
            @include('partials.breadcrumbs', ['items' => $breadcrumbs])
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                @if (! empty($eyebrow))
                    <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">verified_user</span>
                        <span class="font-label text-label-sm">{{ $eyebrow }}</span>
                    </div>
                @endif

                <h1 class="font-headline text-display-md-mobile lg:text-display-lg text-light-on-surface text-balance">
                    {{ $title }}
                </h1>

                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    {{ $description }}
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                    <a href="{{ $primaryUrl ?? route('technology-audit') }}" data-nx-cta
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="font-body text-label-lg">{{ $primaryText ?? 'Get Your Free Technology Audit' }}</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    @if (! empty($secondaryText))
                        <a href="{{ $secondaryUrl ?? route('how-it-works') }}" data-nx-cta
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                            <span class="font-body text-label-lg">{{ $secondaryText }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded bg-light-surface border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-sm">
                    <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" width="720" height="440"
                         class="w-full h-56 sm:h-72 object-cover rounded border border-light-outline-variant">
                    @if (! empty($badgeTitle))
                        <div class="p-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm">
                                <span class="w-8 h-8 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                                </span>
                                <div>
                                    <div class="font-body text-label-lg text-light-on-surface leading-tight">{{ $badgeTitle }}</div>
                                    <div class="font-body text-body-sm text-light-on-surface-variant">{{ $badgeSubtitle ?? '' }}</div>
                                </div>
                            </div>
                            <span class="font-label text-label-sm text-light-secondary shrink-0">NEXTECK</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
