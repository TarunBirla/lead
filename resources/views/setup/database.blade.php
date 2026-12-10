<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Database Setup — Nexteck Lead Strategy</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/nexteck-mark.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <meta name="theme-color" content="#780026">
    @include('partials.tailwind-config')
    <link href="{{ asset('assets/css/nexteck.css') }}" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen p-gutter-md lg:p-gutter-xl">
<div class="max-w-3xl mx-auto rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm inline-block mb-1">NEXTECK DEPLOYMENT BOOTSTRAP</span>
            <h1 class="font-headline text-headline-md text-light-on-surface">Database &amp; Schema Initialisation</h1>
        </div>
        <a href="{{ route('home') }}" class="px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-light-primary font-body text-body-sm">Go to Website</a>
    </div>

    @if (! $authorized)
        <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error font-body text-body-sm">
            <strong>Access Denied:</strong> {{ $error }}
        </div>
    @else
        @if ($error)
            <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error font-body text-body-sm">
                <strong>Setup encountered an issue:</strong> {{ $error }}
            </div>
        @else
            <div class="p-gutter-md rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary font-body text-body-sm">
                <strong>Database setup completed successfully.</strong> All tables are created and your admin panel is ready.
            </div>
        @endif

        <div class="rounded border border-light-outline-variant divide-y divide-light-outline-variant">
            @foreach ($steps as $step)
                <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                    <div>
                        <div class="font-body text-label-lg text-light-on-surface">{{ $step['label'] }}</div>
                        <div class="font-body text-body-sm text-light-on-surface-variant mt-0.5">{{ $step['detail'] }}</div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm shrink-0 {{ $step['status'] === 'ok' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-error-container text-light-on-error-container' }}">
                        {{ $step['status'] === 'ok' ? 'OK' : 'ERROR' }}
                    </span>
                </div>
            @endforeach
        </div>

        @if (! $error)
            <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-primary">NEXT STEPS</span>
                <ul class="list-disc pl-5 font-body text-body-sm text-light-on-surface flex flex-col gap-1">
                    <li>Sign in to the Admin Panel at <a href="{{ route('admin.login') }}" class="text-light-primary font-semibold underline">{{ route('admin.login') }}</a> using <code class="font-label">{{ $adminEmail }}</code>.</li>
                    <li>For security, set <code class="font-label">DB_SETUP_ENABLED=false</code> in your production <code class="font-label">.env</code> file after setup completes.</li>
                </ul>
            </div>
        @endif
    @endif
</div>
</body>
</html>
