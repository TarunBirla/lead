<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Nexteck</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/nexteck-mark.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --nx-admin-bg: #F5F8FC;
            --nx-admin-sidebar: #102A56;
            --nx-admin-border: #E5EAF2;
            --nx-admin-primary: #2563EB;
            --nx-admin-ink: #14233B;
            --nx-admin-muted: #66758A;
        }
        body {
            background: var(--nx-admin-bg);
            color: var(--nx-admin-ink);
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5 {
            font-family: 'Manrope', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 268px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #0D2246 0%, #102A56 100%);
            color: #CBD5E1;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1020;
        }
        .admin-brand-box {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .admin-nav-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(203, 213, 225, 0.55);
            padding: 0 0.75rem;
            margin-bottom: 0.45rem;
        }
        .admin-side-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.62rem 0.85rem;
            border-radius: 10px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .admin-side-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }
        .admin-side-link.active {
            background: linear-gradient(135deg, #2563EB 0%, #3B82F6 100%);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }
        .admin-side-link i {
            font-size: 1rem;
            flex-shrink: 0;
        }
        .admin-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .admin-main {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--nx-admin-border);
            padding: 0.9rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1010;
        }
        .admin-content {
            padding: 1.75rem 1.5rem 3rem;
            flex-grow: 1;
        }
        .admin-card {
            background: #FFFFFF;
            border: 1px solid var(--nx-admin-border);
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(16, 42, 86, 0.04);
        }
        .admin-kpi-card {
            background: #FFFFFF;
            border: 1px solid var(--nx-admin-border);
            border-radius: 16px;
            padding: 1.35rem 1.4rem;
            box-shadow: 0 6px 22px rgba(16, 42, 86, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .admin-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 42, 86, 0.08);
        }
        .admin-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .admin-initial-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #EAF2FF;
            color: #2563EB;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .admin-offcanvas {
            width: 276px !important;
            background: linear-gradient(180deg, #0D2246 0%, #102A56 100%);
            color: #CBD5E1;
        }
        @media (max-width: 991.98px) {
            .admin-content {
                padding: 1.25rem 1rem 2.5rem;
            }
            .admin-topbar {
                padding: 0.8rem 1rem;
            }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    {{-- Desktop Fixed Left Sidebar --}}
    <aside class="admin-sidebar d-none d-lg-block" aria-label="Admin Sidebar">
        @include('admin.partials.sidebar-nav')
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start admin-offcanvas d-lg-none" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-white border-opacity-10 py-2 px-3">
            <span class="small fw-semibold text-white text-opacity-75" id="adminMobileSidebarLabel">Navigation</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close sidebar"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('admin.partials.sidebar-nav')
        </div>
    </div>

    {{-- Main Workspace --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar" aria-label="Toggle admin menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <div class="fw-bold text-dark lh-sm" style="font-family:'Manrope',sans-serif;font-size:1.05rem;">
                            @yield('page_title', 'Dashboard')
                        </div>
                        <div class="text-secondary d-none d-sm-block" style="font-size:0.78rem;">
                            @yield('page_subtitle', 'Nexteck Lead Strategy Management Console')
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.contacts.index', ['status' => 'New']) }}" class="btn btn-sm btn-light border d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-envelope text-primary"></i>
                        <span>New Contacts</span>
                        <span class="badge rounded-pill text-bg-primary">{{ $sidebarNewContacts ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.audits.index', ['status' => 'New']) }}" class="btn btn-sm btn-light border d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-clipboard2-check text-primary"></i>
                        <span>New Audits</span>
                        <span class="badge rounded-pill text-bg-info">{{ $sidebarNewAudits ?? 0 }}</span>
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i><span class="d-none d-sm-inline">Open Website</span>
                    </a>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
