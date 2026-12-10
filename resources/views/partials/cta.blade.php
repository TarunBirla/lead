<section class="bg-light-surface border-t border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
            <div class="max-w-2xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-light-primary">{{ $eyebrow ?? 'NEXT STEP FOR YOUR BUSINESS' }}</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">
                    {{ $heading ?? 'Ready to Build a More Predictable Way to Win Customers?' }}
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    {{ $text ?? 'Start with a Free Technology Audit. We will review your website, online visibility, and lead journey in plain English — with practical steps you can act on straight away.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
                <a href="{{ $primaryUrl ?? route('technology-audit') }}" data-nx-cta
                   class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="font-body text-label-lg">{{ $primaryText ?? 'Get Your Free Technology Audit' }}</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ $secondaryUrl ?? route('contact') }}" data-nx-cta
                   class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                    <span class="font-body text-label-lg">{{ $secondaryText ?? 'Speak With Nexteck' }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
