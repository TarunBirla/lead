<section class="nx-page-banner">
    <div class="container">
        @if (! empty($breadcrumbs))
            @include('partials.breadcrumbs', ['items' => $breadcrumbs])
        @endif

        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-up">
                @if (! empty($eyebrow))
                    <span class="nx-eyebrow mb-3">{{ $eyebrow }}</span>
                @endif
                <h1 class="nx-page-title mb-3">{{ $title }}</h1>
                <p class="nx-lead mb-4">{{ $description }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $primaryUrl ?? route('technology-audit') }}" class="btn-nx-primary">
                        {{ $primaryText ?? 'Get Your Free Technology Audit' }} <i class="bi bi-arrow-right"></i>
                    </a>
                    @if (! empty($secondaryText))
                        <a href="{{ $secondaryUrl ?? route('how-it-works') }}" class="btn-nx-secondary">
                            {{ $secondaryText }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                <div class="nx-banner-media">
                    <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" width="720" height="440">
                    @if (! empty($badgeTitle))
                        <div class="nx-floating-badge">
                            <span class="nx-dropdown-icon"><i class="bi {{ $badgeIcon ?? 'bi-graph-up-arrow' }}"></i></span>
                            <div>
                                <div class="fw-bold small text-dark">{{ $badgeTitle }}</div>
                                <div class="text-secondary" style="font-size:0.78rem;">{{ $badgeSubtitle ?? '' }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
