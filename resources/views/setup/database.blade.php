<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Database Setup — Nexteck Lead Strategy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F5F8FC; color: #14233B; font-family: 'Inter', system-ui, sans-serif; }
        .setup-card { max-width: 760px; margin: 4rem auto; background: #fff; border: 1px solid #E5EAF2; border-radius: 18px; box-shadow: 0 20px 45px rgba(16, 42, 86, 0.08); }
    </style>
</head>
<body>
<div class="container px-3">
    <div class="setup-card p-4 p-md-5">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
            <div>
                <span class="badge rounded-pill text-bg-primary mb-2">Nexteck Deployment Bootstrap</span>
                <h1 class="h3 fw-bold mb-0">Database &amp; Schema Initialisation</h1>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">Go to Website</a>
        </div>

        @if (! $authorized)
            <div class="alert alert-danger mb-0">
                <strong>Access Denied:</strong> {{ $error }}
            </div>
        @else
            @if ($error)
                <div class="alert alert-danger mb-4">
                    <strong>Setup encountered an issue:</strong> {{ $error }}
                </div>
            @else
                <div class="alert alert-success mb-4">
                    <strong>Database setup completed successfully.</strong> All tables are created and your admin panel is ready.
                </div>
            @endif

            <div class="list-group mb-4">
                @foreach ($steps as $step)
                    <div class="list-group-item d-flex justify-content-between align-items-start py-3">
                        <div class="me-3">
                            <div class="fw-semibold">{{ $step['label'] }}</div>
                            <div class="small text-secondary mt-1">{{ $step['detail'] }}</div>
                        </div>
                        <span class="badge rounded-pill {{ $step['status'] === 'ok' ? 'text-bg-success' : 'text-bg-danger' }}">
                            {{ $step['status'] === 'ok' ? 'OK' : 'Error' }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if (! $error)
                <div class="p-3 rounded-3 mb-4" style="background:#EAF2FF; border:1px solid #C7DBFF;">
                    <div class="fw-semibold text-primary mb-1">Next Steps</div>
                    <ul class="mb-0 small text-dark ps-3">
                        <li>Sign in to the Admin Panel at <a href="{{ route('admin.login') }}" class="fw-semibold">{{ route('admin.login') }}</a> using <code>{{ $adminEmail }}</code>.</li>
                        <li>For security, set <code>DB_SETUP_ENABLED=false</code> in your production <code>.env</code> file after setup completes.</li>
                    </ul>
                </div>
            @endif
        @endif
    </div>
</div>
</body>
</html>
