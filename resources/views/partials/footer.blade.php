<footer class="border-t border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-light-outline-variant">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm self-start">
                    <span class="w-7 h-7 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-lg">N</span>
                    <span class="font-headline text-headline-sm text-light-on-surface">Nexteck</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant border-l border-light-outline-variant pl-gutter-sm">LEAD GROWTH ENGINE</span>
                </a>
                <p class="font-body text-body-sm text-light-on-surface-variant max-w-md">
                    {{ config('nexteck.legal_name') }} helps business owners, founders, and leadership teams turn fragmented marketing and technology into a clear, dependable lead-generation system.
                </p>
                <div class="flex items-center gap-gutter-xs font-label text-label-sm text-light-secondary">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span>
                    <span>{{ config('nexteck.headquarters') }}</span>
                </div>
            </div>

            <div class="md:col-span-2 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary">NAVIGATION</span>
                <ul class="flex flex-col gap-gutter-xs">
                    <li><a href="{{ route('home') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Home</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">How It Works</a></li>
                    <li><a href="{{ route('technology-audit') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Technology Audit</a></li>
                    <li><a href="{{ route('about') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">About Nexteck</a></li>
                    <li><a href="{{ route('contact') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Contact Us</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary">GROWTH SERVICES</span>
                <ul class="flex flex-col gap-gutter-xs">
                    <li><a href="{{ route('outbound') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Outbound Lead Generation</a></li>
                    <li><a href="{{ route('inbound') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Inbound Marketing</a></li>
                    <li><a href="{{ route('seo-ai') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">SEO &amp; AI Visibility</a></li>
                    <li><a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">SEO, GEO, AEO, AIO &amp; SXO</a></li>
                    <li><a href="{{ route('lead-conversion') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Lead Conversion</a></li>
                </ul>
            </div>

            <div class="md:col-span-2 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary">DIRECT CONTACT</span>
                <ul class="flex flex-col gap-gutter-xs">
                    <li>
                        <a href="mailto:{{ config('nexteck.contact_email') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary break-all">
                            {{ config('nexteck.contact_email') }}
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ config('nexteck.phone_href') }}" class="font-label text-label-sm text-light-on-surface hover:text-light-primary tabular-nums">
                            {{ config('nexteck.phone_display') }}
                        </a>
                    </li>
                    <li class="pt-gutter-xs">
                        <a href="{{ route('technology-audit') }}" data-nx-cta class="inline-flex items-center gap-gutter-xs px-3 py-2 rounded bg-light-primary text-light-on-primary font-body text-body-sm hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                            <span>Request Free Audit</span>
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
            <p class="font-body text-body-sm text-light-on-surface-variant">
                &copy; {{ date('Y') }} {{ config('nexteck.legal_name') }}. All rights reserved. {{ config('nexteck.registration_notice') }}
            </p>
            <div class="flex flex-wrap items-center gap-gutter-md">
                <a href="{{ route('privacy-policy') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Privacy Policy</a>
                <a href="{{ route('terms-and-conditions') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">Terms &amp; Conditions</a>
                <a href="{{ route('sitemap') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface">XML Sitemap</a>
            </div>
        </div>
    </div>
</footer>
