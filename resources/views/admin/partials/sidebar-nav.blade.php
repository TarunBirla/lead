<div class="admin-sidebar-inner d-flex flex-column justify-content-between h-100">
    <div>
        <div class="admin-brand-box">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck" width="32" height="32">
                <div>
                    <div class="fw-bold text-white lh-1" style="font-family:'Manrope',sans-serif;font-size:1.12rem;letter-spacing:-0.02em;">
                        NEX<span style="color:#93C5FD;">TECK</span>
                    </div>
                    <div class="text-white text-opacity-50" style="font-size:0.7rem;letter-spacing:0.06em;text-transform:uppercase;">
                        Enquiry Console
                    </div>
                </div>
            </a>
        </div>

        <div class="px-3 py-3">
            <div class="admin-nav-label">Overview</div>
            <ul class="nav flex-column gap-1 mb-3">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="admin-side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="admin-nav-label">Lead Management</div>
            <ul class="nav flex-column gap-1 mb-3">
                <li class="nav-item">
                    <a href="{{ route('admin.contacts.index') }}" class="admin-side-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                        <i class="bi bi-envelope-paper"></i>
                        <span class="flex-grow-1">Contact Enquiries</span>
                        @if (($sidebarNewContacts ?? 0) > 0)
                            <span class="badge rounded-pill bg-primary text-white">{{ $sidebarNewContacts }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.audits.index') }}" class="admin-side-link {{ request()->routeIs('admin.audits.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-check"></i>
                        <span class="flex-grow-1">Audit Requests</span>
                        @if (($sidebarNewAudits ?? 0) > 0)
                            <span class="badge rounded-pill bg-info text-dark">{{ $sidebarNewAudits }}</span>
                        @endif
                    </a>
                </li>
            </ul>

            <div class="admin-nav-label">Exports &amp; Reports</div>
            <ul class="nav flex-column gap-1 mb-3">
                <li class="nav-item">
                    <a href="{{ route('admin.contacts.export') }}" class="admin-side-link">
                        <i class="bi bi-filetype-csv"></i>
                        <span>Export Contacts CSV</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.audits.export') }}" class="admin-side-link">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                        <span>Export Audits CSV</span>
                    </a>
                </li>
            </ul>

            <div class="admin-nav-label">Public Website</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-side-link">
                        <i class="bi bi-globe2"></i>
                        <span class="flex-grow-1">Live Website</span>
                        <i class="bi bi-box-arrow-up-right opacity-50 small"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('technology-audit') }}" target="_blank" rel="noopener noreferrer" class="admin-side-link">
                        <i class="bi bi-lightning-charge"></i>
                        <span class="flex-grow-1">Audit Landing Page</span>
                        <i class="bi bi-box-arrow-up-right opacity-50 small"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="p-3 border-top border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="admin-avatar-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="text-white fw-semibold small text-truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="text-white text-opacity-50 text-truncate" style="font-size:0.74rem;">{{ auth()->user()->email ?? '' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100 border-white border-opacity-25">
                <i class="bi bi-box-arrow-right me-1"></i> Sign Out
            </button>
        </form>
    </div>
</div>
