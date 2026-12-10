@php
    $isServiceActive = request()->routeIs('outbound', 'inbound', 'seo-ai', 'seo-geo-aeo-aio-sxo', 'lead-conversion');
@endphp

<header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-14 md:h-16 flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
        <a href="{{ route('home') }}" aria-label="Nexteck Home" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
            <span class="w-7 h-7 md:w-8 md:h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-lg md:text-title-md">N</span>
            <span class="font-headline text-headline-sm text-light-on-surface">Nexteck</span>
            <span class="hidden sm:inline-block font-label text-label-sm text-light-on-surface-variant border-l border-light-outline-variant pl-gutter-sm">HUMAN + AI ENGINE</span>
        </a>

        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-lg">
            <a href="{{ route('home') }}"
               @if(request()->routeIs('home')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('home') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                Home
            </a>

            <a href="{{ route('how-it-works') }}"
               @if(request()->routeIs('how-it-works')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('how-it-works') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                How It Works
            </a>

            <div id="nx-services-dropdown" class="relative">
                <button id="nx-services-toggle" type="button" aria-expanded="false" aria-haspopup="true"
                        class="inline-flex items-center gap-1 font-body text-label-lg transition-colors duration-state-change ease-state-change {{ $isServiceActive ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                    <span>Services</span>
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">expand_more</span>
                </button>

                <div id="nx-services-menu" class="hidden absolute left-0 top-full mt-2 w-80 rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xs z-50">
                    <a href="{{ route('outbound') }}" class="flex items-start gap-gutter-sm p-gutter-sm rounded transition-colors duration-state-change ease-state-change {{ request()->routeIs('outbound') ? 'bg-light-surface-container-low text-light-primary' : 'hover:bg-light-surface text-light-on-surface' }}">
                        <span class="w-8 h-8 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-body text-label-lg">Outbound Lead Generation</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Targeted outreach to decision-makers</span>
                        </span>
                    </a>
                    <a href="{{ route('inbound') }}" class="flex items-start gap-gutter-sm p-gutter-sm rounded transition-colors duration-state-change ease-state-change {{ request()->routeIs('inbound') ? 'bg-light-surface-container-low text-light-primary' : 'hover:bg-light-surface text-light-on-surface' }}">
                        <span class="w-8 h-8 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-body text-label-lg">Inbound Marketing</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">LinkedIn, Instagram &amp; helpful content</span>
                        </span>
                    </a>
                    <a href="{{ route('seo-ai') }}" class="flex items-start gap-gutter-sm p-gutter-sm rounded transition-colors duration-state-change ease-state-change {{ request()->routeIs('seo-ai') ? 'bg-light-surface-container-low text-light-primary' : 'hover:bg-light-surface text-light-on-surface' }}">
                        <span class="w-8 h-8 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">travel_explore</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-body text-label-lg">SEO &amp; AI Visibility</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">SEO, AEO &amp; GEO search clarity</span>
                        </span>
                    </a>
                    <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="flex items-start gap-gutter-sm p-gutter-sm rounded transition-colors duration-state-change ease-state-change {{ request()->routeIs('seo-geo-aeo-aio-sxo') ? 'bg-light-surface-container-low text-light-primary' : 'hover:bg-light-surface text-light-on-surface' }}">
                        <span class="w-8 h-8 rounded bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">auto_awesome</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-body text-label-lg">SEO, GEO, AEO, AIO &amp; SXO</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Complete search &amp; AI growth strategy</span>
                        </span>
                    </a>
                    <a href="{{ route('lead-conversion') }}" class="flex items-start gap-gutter-sm p-gutter-sm rounded transition-colors duration-state-change ease-state-change {{ request()->routeIs('lead-conversion') ? 'bg-light-surface-container-low text-light-primary' : 'hover:bg-light-surface text-light-on-surface' }}">
                        <span class="w-8 h-8 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="font-body text-label-lg">Lead Conversion</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Turn visitors into booked calls</span>
                        </span>
                    </a>
                </div>
            </div>

            <a href="{{ route('technology-audit') }}"
               @if(request()->routeIs('technology-audit')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('technology-audit') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                Technology Audit
            </a>

            <a href="{{ route('about') }}"
               @if(request()->routeIs('about')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('about') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                About
            </a>

            <a href="{{ route('contact') }}"
               @if(request()->routeIs('contact')) aria-current="page" @endif
               class="font-body text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs('contact') ? 'text-light-primary border-b-2 border-light-primary py-1' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                Contact
            </a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ route('technology-audit') }}" data-nx-cta
               class="inline-flex items-center justify-center gap-gutter-xs px-3 py-1.5 md:px-gutter-md md:py-2 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                <span class="font-body text-body-sm md:text-label-lg whitespace-nowrap">Book Free Audit</span>
            </a>

            <button id="nx-menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false"
                    class="md:hidden w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest flex items-center justify-center text-light-on-surface hover:border-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer (Exact Rova Mobile Pattern) -->
    <nav id="nx-mobile-nav" aria-label="Mobile navigation"
         class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md flex-col gap-gutter-xs max-h-[82vh] overflow-y-auto">
        <a href="{{ route('home') }}" class="font-body text-label-lg py-1.5 {{ request()->routeIs('home') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Home</a>
        <a href="{{ route('how-it-works') }}" class="font-body text-label-lg py-1.5 {{ request()->routeIs('how-it-works') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">How It Works</a>

        <div class="pt-gutter-xs mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-on-surface-variant pt-1">GROWTH SERVICES</span>
            <a href="{{ route('outbound') }}" class="font-body text-body-md py-1 pl-2 {{ request()->routeIs('outbound') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">Outbound Lead Generation</a>
            <a href="{{ route('inbound') }}" class="font-body text-body-md py-1 pl-2 {{ request()->routeIs('inbound') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">Inbound Marketing</a>
            <a href="{{ route('seo-ai') }}" class="font-body text-body-md py-1 pl-2 {{ request()->routeIs('seo-ai') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">SEO &amp; AI Visibility</a>
            <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="font-body text-body-md py-1 pl-2 {{ request()->routeIs('seo-geo-aeo-aio-sxo') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">SEO, GEO, AEO, AIO &amp; SXO</a>
            <a href="{{ route('lead-conversion') }}" class="font-body text-body-md py-1 pl-2 {{ request()->routeIs('lead-conversion') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">Lead Conversion</a>
        </div>

        <div class="pt-gutter-xs mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <a href="{{ route('technology-audit') }}" class="font-body text-label-lg py-1.5 {{ request()->routeIs('technology-audit') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Technology Audit</a>
            <a href="{{ route('about') }}" class="font-body text-label-lg py-1.5 {{ request()->routeIs('about') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">About Nexteck</a>
            <a href="{{ route('contact') }}" class="font-body text-label-lg py-1.5 {{ request()->routeIs('contact') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Contact</a>
        </div>

        <div class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <a href="mailto:{{ config('nexteck.contact_email') }}" class="font-label text-label-sm text-light-on-surface-variant">{{ config('nexteck.contact_email') }}</a>
            <a href="tel:{{ config('nexteck.phone_href') }}" class="font-label text-label-sm text-light-on-surface-variant">{{ config('nexteck.phone_display') }}</a>
        </div>
    </nav>
</header>
