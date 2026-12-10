<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In — Nexteck</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/nexteck-mark.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F5F8FC; color: #14233B; font-family: 'Inter', system-ui, sans-serif; min-height: 100vh; display: flex; align-items: center; }
        .login-card { max-width: 430px; width: 100%; margin: 0 auto; background: #fff; border: 1px solid #E5EAF2; border-radius: 20px; box-shadow: 0 22px 48px rgba(16, 42, 86, 0.08); }
    </style>
</head>
<body>
<div class="container px-3">
    <div class="login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <img src="{{ asset('assets/images/icons/nexteck-mark.svg') }}" alt="Nexteck" width="44" height="44" class="mb-3">
            <h1 class="h4 fw-bold mb-1">Nexteck Admin Panel</h1>
            <p class="small text-secondary mb-0">Sign in to manage contacts and technology audit requests.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-info small">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Admin Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-secondary" for="remember">Keep me signed in</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <a href="{{ route('home') }}" class="small text-decoration-none text-secondary">&larr; Return to public website</a>
        </div>
    </div>
</div>
</body>
</html>
