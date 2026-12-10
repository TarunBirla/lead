<div class="p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
            <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-title-md">R</span>
            <div class="flex flex-col">
                <span class="font-headline text-headline-sm text-light-on-surface leading-none" data-design-text-token="headline-sm">Rova</span>
                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">WORKSPACE</span>
            </div>
        </a>
    </div>

    <nav aria-label="Dashboard navigation" class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-body text-label-lg whitespace-nowrap transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface' }}" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span>
            <span>Weekly Review</span>
        </a>
        <a href="{{ route('admin.dashboard') }}#approval-queue"
           class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface font-body text-label-lg whitespace-nowrap transition-colors duration-state-change" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
            <span>Approval Queue</span>
        </a>
        <a href="{{ route('home') }}#telemetry" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface font-body text-label-lg whitespace-nowrap transition-colors duration-state-change" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shield</span>
            <span>Guardrails</span>
        </a>

        <div class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-on-surface-variant px-gutter-sm">LEAD RECORDS</span>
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
        </div>

        <div class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-on-surface-variant px-gutter-sm">EXPORTS</span>
            <a href="{{ route('admin.contacts.export') }}"
               class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                <span>Export Contacts CSV</span>
            </a>
            <a href="{{ route('admin.audits.export') }}"
               class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded font-body text-body-sm text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">table_view</span>
                <span>Export Audits CSV</span>
            </a>
        </div>
    </nav>
</div>

<div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">ACTIVE ACCOUNT</span>
    <span class="font-body text-label-lg text-light-on-surface truncate" data-design-text-token="label-lg">Nexteck UK · SME Audit</span>
    <span class="font-label text-label-sm text-light-on-surface-variant truncate">{{ auth()->user()->email ?? '' }}</span>
    <a href="{{ route('home') }}" class="font-body text-body-sm text-light-primary hover:text-light-primary-container mt-1" data-design-text-token="body-sm">← Public landing page</a>
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-gutter-xs">
        @csrf
        <button type="submit" class="w-full py-2 px-gutter-md rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary font-body text-body-sm transition-colors duration-state-change">
            Sign Out
        </button>
    </form>
</div>
