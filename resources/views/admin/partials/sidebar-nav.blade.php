<div class="p-gutter-lg flex flex-col gap-gutter-lg">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
        <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-title-md">N</span>
        <div class="flex flex-col">
            <span class="font-headline text-headline-sm text-light-on-surface leading-none">Nexteck</span>
            <span class="font-label text-label-sm text-light-on-surface-variant">WORKSPACE</span>
        </div>
    </a>

    <div class="flex flex-col gap-gutter-md">
        <div>
            <span class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-xs px-gutter-sm">OVERVIEW</span>
            <nav aria-label="Dashboard overview navigation" class="flex flex-col gap-gutter-xs">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface' }}">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </nav>
        </div>

        <div>
            <span class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-xs px-gutter-sm">LEAD MANAGEMENT</span>
            <nav aria-label="Lead management navigation" class="flex flex-col gap-gutter-xs">
                <a href="{{ route('admin.contacts.index') }}"
                   class="inline-flex items-center justify-between gap-gutter-sm px-gutter-md py-2 rounded font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.contacts.*') ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface' }}">
                    <span class="inline-flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        <span>Contact Enquiries</span>
                    </span>
                    @if (($sidebarNewContacts ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">{{ $sidebarNewContacts }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.audits.index') }}"
                   class="inline-flex items-center justify-between gap-gutter-sm px-gutter-md py-2 rounded font-body text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.audits.*') ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface' }}">
                    <span class="inline-flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
                        <span>Audit Requests</span>
                    </span>
                    @if (($sidebarNewAudits ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm tabular-nums">{{ $sidebarNewAudits }}</span>
                    @endif
                </a>
            </nav>
        </div>

        <div>
            <span class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-xs px-gutter-sm">EXPORTS &amp; REPORTS</span>
            <nav aria-label="Export links" class="flex flex-col gap-gutter-xs">
                <a href="{{ route('admin.contacts.export') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-md text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                    <span>Export Contacts CSV</span>
                </a>
                <a href="{{ route('admin.audits.export') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-md text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">table_view</span>
                    <span>Export Audits CSV</span>
                </a>
            </nav>
        </div>

        <div>
            <span class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-xs px-gutter-sm">PUBLIC WEBSITE</span>
            <nav aria-label="Public site links" class="flex flex-col gap-gutter-xs">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-between gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-md text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                    <span class="inline-flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                        <span>Live Website</span>
                    </span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
                </a>
                <a href="{{ route('technology-audit') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-between gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-md text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                    <span class="inline-flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">bolt</span>
                        <span>Audit Landing Page</span>
                    </span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
                </a>
            </nav>
        </div>
    </div>
</div>

<div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-sm">
    <span class="font-label text-label-sm text-light-on-surface-variant">ACTIVE ACCOUNT</span>
    <div class="flex items-center gap-gutter-sm">
        <span class="w-8 h-8 rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary flex items-center justify-center font-headline text-label-lg shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </span>
        <div class="min-w-0">
            <div class="font-body text-label-lg text-light-on-surface truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
            <div class="font-label text-label-sm text-light-on-surface-variant truncate">{{ auth()->user()->email ?? '' }}</div>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="w-full py-2 px-gutter-md rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary font-body text-body-sm transition-colors duration-state-change">
            Sign Out
        </button>
    </form>
</div>
