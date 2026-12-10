<!DOCTYPE html>
<html lang="en-GB" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Rova — Human + AI Lead Generation Engine')</title>
    <meta name="description" content="@yield('meta_description', 'Generic AI tools flood inboxes with off-brand noise. Rova pairs result-oriented AI execution with mandatory Human Approval Gates—so every email, social post, and pound spent drives booked calls without ever spoiling your brand.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="{{ config('nexteck.legal_name') }}">
    <meta name="geo.region" content="GB-LND">
    <meta name="geo.placename" content="London">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    @if (config('nexteck.analytics.gsc_verification'))
        <meta name="google-site-verification" content="{{ config('nexteck.analytics.gsc_verification') }}">
    @endif
    @if (config('nexteck.analytics.bing_verification'))
        <meta name="msvalidate.01" content="{{ config('nexteck.analytics.bing_verification') }}">
    @endif

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:site_name" content="{{ config('nexteck.brand_name') }}">
    <meta property="og:title" content="@yield('title', 'Nexteck Business Growth System')">
    <meta property="og:description" content="@yield('meta_description', 'Discover a smarter way to attract potential customers, improve your online visibility, and turn business opportunities into meaningful conversations.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/banners/hero-growth.webp'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Nexteck business growth and lead generation consulting')">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Nexteck Business Growth System')">
    <meta name="twitter:description" content="@yield('meta_description', 'Discover a smarter way to attract potential customers, improve your online visibility, and turn business opportunities into meaningful conversations.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/images/banners/hero-growth.webp'))">

    <!-- Favicon & Theme Color -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/rova-mark.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <meta name="theme-color" content="#780026">

    <!-- Rova Architectural Design System (Tailwind + Bricolage Grotesque, Commissioner, Fragment Mono) -->
    @include('partials.tailwind-config')
    <link href="{{ asset('assets/css/nexteck.css') }}" rel="stylesheet">
    @stack('styles')

    @if (config('nexteck.analytics.gtm_id'))
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ config('nexteck.analytics.gtm_id') }}');</script>
    @elseif (config('nexteck.analytics.ga4_id'))
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('nexteck.analytics.ga4_id') }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ config('nexteck.analytics.ga4_id') }}');</script>
    @endif

    <!-- Organization, ProfessionalService & WebSite Entity Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": ["Organization", "ProfessionalService"],
                "@id": "{{ url('/') }}#organization",
                "name": "{{ config('nexteck.brand_name') }}",
                "legalName": "{{ config('nexteck.legal_name') }}",
                "url": "{{ url('/') }}",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('assets/images/icons/rova-mark.svg') }}"
                },
                "email": "{{ config('nexteck.contact_email') }}",
                "telephone": "{{ config('nexteck.phone_href') }}",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "London",
                    "addressCountry": "GB"
                },
                "areaServed": ["United Kingdom", "United States", "United Arab Emirates"],
                "knowsAbout": [
                    "B2B Lead Generation Services",
                    "Outbound Lead Generation",
                    "Inbound Marketing Services",
                    "Search Engine Optimization (SEO)",
                    "Generative Engine Optimization (GEO)",
                    "Answer Engine Optimization (AEO)",
                    "AI Search Optimization (AIO)",
                    "Search Experience Optimization (SXO)",
                    "Website Conversion Optimization",
                    "Technology Audit Services"
                ],
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "{{ config('nexteck.phone_href') }}",
                    "email": "{{ config('nexteck.contact_email') }}",
                    "contactType": "sales",
                    "availableLanguage": ["English"]
                }
            },
            {
                "@type": "WebSite",
                "@id": "{{ url('/') }}#website",
                "url": "{{ url('/') }}",
                "name": "{{ config('nexteck.brand_name') }} Business Growth System",
                "publisher": {
                    "@id": "{{ url('/') }}#organization"
                },
                "inLanguage": "en-GB"
            }
        ]
    }
    </script>
    @stack('schema')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    @if (config('nexteck.analytics.gtm_id'))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('nexteck.analytics.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <div class="min-h-screen flex flex-col">
        @include('partials.header')

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <script src="{{ asset('assets/js/nexteck.js') }}"></script>
    @stack('scripts')
</body>
</html>
