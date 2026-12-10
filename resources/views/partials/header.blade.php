<header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-14 md:h-16 flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
            <span class="w-7 h-7 md:w-8 md:h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-lg md:text-title-md">R</span>
            <span class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Rova</span>
            <span class="hidden sm:inline-block font-label text-label-sm text-light-on-surface-variant border-l border-light-outline-variant pl-gutter-sm" data-design-text-token="label-sm">HUMAN + AI ENGINE</span>
        </a>

        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-lg">
            <a href="{{ route('home') }}#thesis"
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('home') ? 'text-light-on-surface-variant hover:text-light-on-surface' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-lg">
                Why Human + AI
            </a>
            <a href="{{ route('how-it-works') }}"
               @if(request()->routeIs('how-it-works')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('how-it-works') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-lg">
                How It Works
            </a>
            <a href="{{ route('capabilities') }}"
               @if(request()->routeIs('capabilities')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('capabilities') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-lg">
                Capabilities
            </a>
            <a href="{{ route('home') }}#telemetry"
               class="font-body text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">
                Metrics &amp; Guardrails
            </a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ request()->routeIs('home') ? '#book-audit' : route('technology-audit') }}"
               @if(request()->routeIs('technology-audit')) aria-current="page" @endif
               data-component-id="button-primary" data-component-type="button" data-component-variant="primary" data-nx-cta
               class="inline-flex items-center justify-center gap-gutter-sm px-3 py-1.5 md:px-gutter-md md:py-2 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                <span class="md:hidden font-body text-body-sm whitespace-nowrap" data-design-text-token="body-sm">Book audit</span>
                <span class="hidden md:inline font-body text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Book 30-min audit</span>
            </a>

            <button id="nx-menu-toggle" type="button" aria-label="Toggle menu" aria-expanded="false"
                    class="md:hidden w-9 h-9 rounded border border-light-outline-variant flex items-center justify-center text-light-on-surface">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <nav id="nx-mobile-nav" aria-label="Mobile navigation"
         class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md flex-col gap-gutter-sm">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="font-body text-label-lg py-1 {{ request()->routeIs('home') ? 'text-light-primary' : 'text-light-on-surface-variant' }}" data-design-text-token="label-lg">Why Human + AI</a>
        <a href="{{ route('how-it-works') }}" @if(request()->routeIs('how-it-works')) aria-current="page" @endif class="font-body text-label-lg py-1 {{ request()->routeIs('how-it-works') ? 'text-light-primary' : 'text-light-on-surface-variant' }}" data-design-text-token="label-lg">How It Works</a>
        <a href="{{ route('capabilities') }}" @if(request()->routeIs('capabilities')) aria-current="page" @endif class="font-body text-label-lg py-1 {{ request()->routeIs('capabilities') ? 'text-light-primary' : 'text-light-on-surface-variant' }}" data-design-text-token="label-lg">Capabilities</a>
        <a href="{{ route('technology-audit') }}" @if(request()->routeIs('technology-audit')) aria-current="page" @endif class="font-body text-label-lg py-1 {{ request()->routeIs('technology-audit') ? 'text-light-primary' : 'text-light-on-surface-variant' }}" data-design-text-token="label-lg">Book 30-min audit</a>
    </nav>
</header>
