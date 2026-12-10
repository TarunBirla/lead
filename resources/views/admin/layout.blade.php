<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Nexteck</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/nexteck-mark.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #F5F8FC; color: #14233B; font-family: 'Inter', system-ui, sans-serif; }
        .admin-nav { background: #FFFFFF; border-bottom: 1px solid #E5EAF2; }
        .admin-card { background: #FFFFFF; border: 1px solid #E5EAF2; border-radius: 16px; box-shadow: 0 8px 24px rgba(16, 42, 86, 0.05); }
        .nav-pill-link { color: #66758A; font-weight: 600; border-radius: 9px; padding: 0.5rem 0.9rem; text-decoration: none; font-size: 0.92rem; }
        .nav-pill-link:hover, .nav-pill-link.active { color: #2563EB; background: #EAF2FF; }
    </style>
</head>
<body>
    <nav class="admin-nav py-3 mb-4 sticky-top">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <a href="{{ route('admin.dashboard') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark fw-bold fs-5" style="font-family:'Manrope',sans-serif;">
                    <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck" width="30" height="30">
                    <span>NEXTECK <span class="text-primary">Admin</span></span>
                </a>
                <div class="d-flex align-items-center gap-1 flex-wrap">
                    <a href="{{ route('admin.dashboard') }}" class="nav-pill-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.contacts.index') }}" class="nav-pill-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                        <i class="bi bi-envelope me-1"></i>Contacts
                    </a>
                    <a href="{{ route('admin.audits.index') }}" class="nav-pill-link {{ request()->routeIs('admin.audits.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-check me-1"></i>Audit Requests
                    </a>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i>View Site
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('status'))
            <div class="alert alert-success border-0 rounded-3 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
