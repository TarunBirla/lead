<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Nexteck Business Growth System | Lead Generation & Technology Consulting')</title>
    <meta name="description" content="@yield('meta_description', 'Nexteck helps business owners generate steady, qualified leads through outbound outreach, inbound marketing, SEO & AI visibility, and free technology audits.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="author" content="{{ config('nexteck.legal_name') }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:site_name" content="{{ config('nexteck.brand_name') }}">
    <meta property="og:title" content="@yield('title', 'Nexteck Business Growth System')">
    <meta property="og:description" content="@yield('meta_description', 'Discover a smarter way to attract potential customers, improve your online visibility, and turn business opportunities into meaningful conversations.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/banners/hero-growth.webp'))">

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

    <!-- Organization JSON-LD Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ config('nexteck.brand_name') }}",
        "legalName": "{{ config('nexteck.legal_name') }}",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/images/icons/nexteck-mark.svg') }}",
        "email": "{{ config('nexteck.contact_email') }}",
        "telephone": "{{ config('nexteck.phone_href') }}",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "London",
            "addressCountry": "GB"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "{{ config('nexteck.phone_href') }}",
            "email": "{{ config('nexteck.contact_email') }}",
            "contactType": "sales",
            "availableLanguage": ["English"]
        }
    }
    </script>
    @stack('schema')
</head>
<body>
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
