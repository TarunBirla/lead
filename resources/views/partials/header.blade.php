@php
    $isServiceActive = request()->routeIs('outbound', 'inbound', 'seo-ai', 'seo-geo-aeo-aio-sxo', 'lead-conversion');
@endphp

<header class="sticky-top">
    <nav id="nxMainNav" class="navbar navbar-expand-lg nx-navbar" aria-label="Primary Navigation">
        <div class="container">
            <a class="nx-brand" href="{{ route('home') }}" aria-label="Nexteck Home">
                <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck icon" width="34" height="34">
                <span class="nx-brand-text">NEX<span>TECK</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#nxMobileMenu" aria-controls="nxMobileMenu" aria-label="Open navigation menu">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="nxDesktopNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link nx-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nx-nav-link {{ request()->routeIs('how-it-works') ? 'active' : '' }}" href="{{ route('how-it-works') }}">How It Works</a>
                    </li>
                    <li class="nav-item dropdown nx-nav-dropdown">
                        <a class="nav-link nx-nav-link dropdown-toggle {{ $isServiceActive ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Services
                        </a>
                        <ul class="dropdown-menu nx-dropdown-menu">
                            <li>
                                <a class="dropdown-item nx-dropdown-item {{ request()->routeIs('outbound') ? 'active' : '' }}" href="{{ route('outbound') }}">
                                    <span class="nx-dropdown-icon"><i class="bi bi-send-check"></i></span>
                                    <span>
                                        <strong class="d-block small">Outbound Lead Generation</strong>
                                        <span class="text-secondary" style="font-size:0.78rem;">Targeted outreach to decision-makers</span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item nx-dropdown-item {{ request()->routeIs('inbound') ? 'active' : '' }}" href="{{ route('inbound') }}">
                                    <span class="nx-dropdown-icon"><i class="bi bi-megaphone"></i></span>
                                    <span>
                                        <strong class="d-block small">Inbound Marketing</strong>
                                        <span class="text-secondary" style="font-size:0.78rem;">LinkedIn, Instagram &amp; helpful content</span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item nx-dropdown-item {{ request()->routeIs('seo-ai') ? 'active' : '' }}" href="{{ route('seo-ai') }}">
                                    <span class="nx-dropdown-icon"><i class="bi bi-search"></i></span>
                                    <span>
                                        <strong class="d-block small">SEO &amp; AI Visibility</strong>
                                        <span class="text-secondary" style="font-size:0.78rem;">SEO, AEO &amp; GEO search clarity</span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item nx-dropdown-item {{ request()->routeIs('seo-geo-aeo-aio-sxo') ? 'active' : '' }}" href="{{ route('seo-geo-aeo-aio-sxo') }}">
                                    <span class="nx-dropdown-icon"><i class="bi bi-stars"></i></span>
                                    <span>
                                        <strong class="d-block small">SEO, GEO, AEO, AIO &amp; SXO</strong>
                                        <span class="text-secondary" style="font-size:0.78rem;">Complete search &amp; AI growth strategy</span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item nx-dropdown-item {{ request()->routeIs('lead-conversion') ? 'active' : '' }}" href="{{ route('lead-conversion') }}">
                                    <span class="nx-dropdown-icon"><i class="bi bi-funnel"></i></span>
                                    <span>
                                        <strong class="d-block small">Lead Conversion</strong>
                                        <span class="text-secondary" style="font-size:0.78rem;">Turn visitors into booked calls</span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nx-nav-link {{ request()->routeIs('technology-audit') ? 'active' : '' }}" href="{{ route('technology-audit') }}">Technology Audit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nx-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nx-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('technology-audit') }}" class="btn-nx-primary btn-nx-nav">
                        Book Free Audit <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Offcanvas Drawer -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="nxMobileMenu" aria-labelledby="nxMobileMenuLabel">
        <div class="offcanvas-header border-bottom">
            <a class="nx-brand" href="{{ route('home') }}" id="nxMobileMenuLabel">
                <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck icon" width="30" height="30">
                <span class="nx-brand-text">NEX<span>TECK</span></span>
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="nav flex-column gap-1">
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('how-it-works') ? 'active' : '' }}" href="{{ route('how-it-works') }}">How It Works</a></li>
                <li class="nav-item mt-2 px-2 text-uppercase small fw-bold text-secondary">Services</li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('outbound') ? 'active' : '' }}" href="{{ route('outbound') }}"><i class="bi bi-send-check me-2 text-primary"></i>Outbound Lead Generation</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('inbound') ? 'active' : '' }}" href="{{ route('inbound') }}"><i class="bi bi-megaphone me-2 text-primary"></i>Inbound Marketing</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('seo-ai') ? 'active' : '' }}" href="{{ route('seo-ai') }}"><i class="bi bi-search me-2 text-primary"></i>SEO &amp; AI Visibility</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('seo-geo-aeo-aio-sxo') ? 'active' : '' }}" href="{{ route('seo-geo-aeo-aio-sxo') }}"><i class="bi bi-stars me-2 text-primary"></i>SEO, GEO, AEO, AIO &amp; SXO</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('lead-conversion') ? 'active' : '' }}" href="{{ route('lead-conversion') }}"><i class="bi bi-funnel me-2 text-primary"></i>Lead Conversion</a></li>
                <li class="nav-item mt-2"><a class="nav-link nx-nav-link {{ request()->routeIs('technology-audit') ? 'active' : '' }}" href="{{ route('technology-audit') }}">Technology Audit</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link nx-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <div class="pt-4 border-top">
                <a href="{{ route('technology-audit') }}" class="btn-nx-primary w-100 mb-3">
                    Book Free Audit <i class="bi bi-arrow-right"></i>
                </a>
                <div class="small text-secondary">
                    <div><i class="bi bi-envelope me-2"></i>{{ config('nexteck.contact_email') }}</div>
                    <div class="mt-1"><i class="bi bi-telephone me-2"></i>{{ config('nexteck.phone_display') }}</div>
                </div>
            </div>
        </div>
    </div>
</header>
