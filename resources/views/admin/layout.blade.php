<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rova — Weekly Review & Approval Dashboard')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/rova-mark.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <meta name="theme-color" content="#780026">
    @include('partials.tailwind-config')
    <link href="{{ asset('assets/css/nexteck.css') }}" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">

    {{-- Desktop App Sidebar --}}
    <aside class="hidden lg:flex lg:w-64 shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant flex-col justify-between sticky top-0 h-screen overflow-y-auto" aria-label="Workspace Sidebar">
        @include('admin.partials.sidebar-nav')
    </aside>

    {{-- Mobile App Header (WeeklyReviewDashboardMobile.html Parity) --}}
    <header class="lg:hidden sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="px-gutter-md h-14 flex items-center justify-between gap-gutter-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm min-w-0">
                <span class="w-7 h-7 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-lg shrink-0">R</span>
                <span class="font-headline text-headline-sm text-light-on-surface truncate" data-design-text-token="headline-sm">@yield('mobile_title', 'Wk 49 Review')</span>
            </a>
            <button id="admin-menu-toggle" type="button" aria-label="Toggle workspace menu" aria-expanded="false"
                    class="w-9 h-9 rounded border border-light-outline-variant flex items-center justify-center text-light-on-surface">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </button>
        </div>

        <nav id="admin-mobile-nav" aria-label="Workspace navigation"
             class="hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md flex-col gap-gutter-sm max-h-[82vh] overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="font-body text-label-lg py-1 {{ request()->routeIs('admin.dashboard') ? 'text-light-primary' : 'text-light-on-surface-variant' }}" data-design-text-token="label-lg">Weekly Review</a>
            <a href="{{ route('admin.dashboard') }}#approval-queue" class="font-body text-label-lg text-light-on-surface-variant py-1" data-design-text-token="label-lg">Approval Queue</a>
            <a href="{{ route('admin.contacts.index') }}" class="flex items-center justify-between font-body text-label-lg py-1 {{ request()->routeIs('admin.contacts.*') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                <span>Contact Enquiries</span>
                <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm tabular-nums">{{ $sidebarNewContacts ?? 0 }} NEW</span>
            </a>
            <a href="{{ route('admin.audits.index') }}" class="flex items-center justify-between font-body text-label-lg py-1 {{ request()->routeIs('admin.audits.*') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                <span>Audit Requests</span>
                <span class="px-2 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-sm tabular-nums">{{ $sidebarNewAudits ?? 0 }} NEW</span>
            </a>
            <div class="pt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                <a href="{{ route('admin.contacts.export') }}" class="font-body text-body-sm py-1 text-light-on-surface-variant">Export Contacts CSV</a>
                <a href="{{ route('admin.audits.export') }}" class="font-body text-body-sm py-1 text-light-on-surface-variant">Export Audits CSV</a>
                <a href="{{ route('home') }}" class="font-body text-label-lg text-light-primary py-1" data-design-text-token="label-lg">← Public Landing Page</a>
            </div>
            <div class="pt-gutter-xs border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-light-on-surface-variant truncate">{{ auth()->user()->email ?? '' }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm">Sign Out</button>
                </form>
            </div>
        </nav>
    </header>

    {{-- Main App Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Desktop Top App Bar --}}
        <header class="hidden lg:flex bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-xl h-16 items-center justify-between gap-gutter-md sticky top-0 z-30">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <h1 class="font-headline text-headline-md text-light-on-surface truncate" data-design-text-token="headline-md">@yield('page_title', 'Week 49 Review Loop')</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm shrink-0" data-design-text-token="label-sm">HUMAN GATE ACTIVE</span>
            </div>
            <div class="flex items-center gap-gutter-sm shrink-0">
                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">EST. REVIEW TIME: 12 MIN</span>
                <a href="{{ route('admin.contacts.index', ['status' => 'New']) }}"
                   class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded bg-light-surface border border-light-outline-variant hover:border-light-primary font-body text-body-sm text-light-on-surface">
                    <span>Contacts</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">{{ $sidebarNewContacts ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.audits.index', ['status' => 'New']) }}"
                   class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded bg-light-surface border border-light-outline-variant hover:border-light-primary font-body text-body-sm text-light-on-surface">
                    <span>Audits</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm tabular-nums">{{ $sidebarNewAudits ?? 0 }}</span>
                </a>
            </div>
        </header>

        <main id="overview" class="flex-1 px-gutter-md py-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if (session('status'))
                <div class="p-gutter-md rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary flex items-center gap-gutter-sm" role="alert">
                    <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-body text-body-sm">{{ session('status') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script src="{{ asset('assets/js/nexteck.js') }}"></script>
@stack('scripts')
</body>
</html>
