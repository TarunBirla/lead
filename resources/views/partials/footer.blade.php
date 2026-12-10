<footer class="nx-footer">
    <div class="container">
        <div class="row g-4 pb-5 border-bottom border-white border-opacity-10">
            <div class="col-lg-4 pe-lg-4">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none text-white mb-3" href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck icon" width="34" height="34">
                    <span class="fw-bold fs-4" style="font-family:'Manrope',sans-serif;letter-spacing:-0.03em;">NEX<span style="color:#93C5FD;">TECK</span></span>
                </a>
                <p class="small text-light opacity-75 mb-3">
                    {{ config('nexteck.legal_name') }} helps business owners, founders, and leadership teams turn fragmented marketing and technology into a clear, dependable lead-generation system.
                </p>
                <p class="small mb-0" style="color:#93C5FD;">
                    <i class="bi bi-geo-alt me-1"></i> {{ config('nexteck.headquarters') }}
                </p>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h4 class="nx-footer-title">Navigation</h4>
                <ul class="nx-footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('how-it-works') }}">How It Works</a></li>
                    <li><a href="{{ route('technology-audit') }}">Technology Audit</a></li>
                    <li><a href="{{ route('about') }}">About Nexteck</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h4 class="nx-footer-title">Growth Services</h4>
                <ul class="nx-footer-links">
                    <li><a href="{{ route('outbound') }}">Outbound Lead Generation</a></li>
                    <li><a href="{{ route('inbound') }}">Inbound Marketing</a></li>
                    <li><a href="{{ route('seo-ai') }}">SEO &amp; AI Visibility</a></li>
                    <li><a href="{{ route('seo-geo-aeo-aio-sxo') }}">SEO, GEO, AEO, AIO &amp; SXO</a></li>
                    <li><a href="{{ route('lead-conversion') }}">Lead Conversion</a></li>
                    <li><a href="{{ route('technology-audit') }}">Free Technology Audit</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h4 class="nx-footer-title">Contact Nexteck</h4>
                <ul class="nx-footer-links">
                    <li>
                        <a href="mailto:{{ config('nexteck.contact_email') }}">
                            <i class="bi bi-envelope me-2 text-info"></i>{{ config('nexteck.contact_email') }}
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ config('nexteck.phone_href') }}">
                            <i class="bi bi-telephone me-2 text-info"></i>{{ config('nexteck.phone_display') }}
                        </a>
                    </li>
                    <li class="pt-2">
                        <a href="{{ route('technology-audit') }}" class="btn btn-sm btn-primary px-3 py-2 rounded-3 fw-semibold text-white">
                            Request Free Audit <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 small text-light opacity-75">
            <div>
                &copy; {{ date('Y') }} {{ config('nexteck.legal_name') }}. All rights reserved. {{ config('nexteck.registration_notice') }}
            </div>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <a href="{{ route('privacy-policy') }}" class="text-decoration-none text-light">Privacy Policy</a>
                <span aria-hidden="true">&bull;</span>
                <a href="{{ route('terms-and-conditions') }}" class="text-decoration-none text-light">Terms &amp; Conditions</a>
                <span aria-hidden="true">&bull;</span>
                <a href="{{ route('sitemap') }}" class="text-decoration-none text-light">XML Sitemap</a>
            </div>
        </div>
    </div>
</footer>
