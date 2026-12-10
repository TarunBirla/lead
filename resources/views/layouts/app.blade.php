<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Nexteck Business Growth System | B2B Lead Generation & Digital Growth Strategy')</title>
    <meta name="description" content="@yield('meta_description', 'Nexteck helps business owners generate steady, qualified leads through outbound outreach, inbound marketing, SEO, GEO, AEO, AIO, SXO, and free technology audits.')">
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

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/nexteck-mark.svg') }}">

    <!-- Google Fonts: Manrope & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3, Bootstrap Icons, AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Nexteck Light Premium Theme -->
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
                    "url": "{{ asset('assets/images/icons/nexteck-mark.svg') }}"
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
<body>
    @if (config('nexteck.analytics.gtm_id'))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('nexteck.analytics.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    @include('partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- jQuery, Bootstrap Bundle, AOS & Custom JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/nexteck.js') }}"></script>
    @stack('scripts')
</body>
</html>
