<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Rova Workspace Sign In</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icons/rova-mark.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <meta name="theme-color" content="#780026">
    @include('partials.tailwind-config')
    <link href="{{ asset('assets/css/nexteck.css') }}" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex items-center justify-center p-gutter-md">
<div class="w-full max-w-md rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
    <div class="flex flex-col items-center text-center gap-gutter-xs">
        <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-headline-sm">R</span>
        <span class="font-label text-label-sm text-light-secondary mt-1">ROVA WORKSPACE · HUMAN GATE</span>
        <h1 class="font-headline text-headline-md text-light-on-surface">Rova Workspace Sign In</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">Sign in to manage contacts and technology audit requests.</p>
    </div>

    @if (session('status'))
        <div class="p-gutter-sm rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary font-body text-body-sm">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="p-gutter-sm rounded bg-light-error-container text-light-on-error-container border border-light-error font-body text-body-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <div class="flex flex-col gap-gutter-xs">
            <label for="email" class="font-body text-label-lg text-light-on-surface">Admin Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="password" class="font-body text-label-lg text-light-on-surface">Password</label>
            <input type="password" id="password" name="password" required
                   class="rounded border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
        </div>
        <label class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant cursor-pointer">
            <input type="checkbox" id="remember" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
            <span>Keep me signed in</span>
        </label>
        <button type="submit" class="w-full py-2.5 px-gutter-md rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-lg transition-colors duration-state-change">
            Sign In
        </button>
    </form>

    <div class="pt-gutter-md border-t border-light-outline-variant text-center">
        <a href="{{ route('home') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary">&larr; Public landing page</a>
    </div>
</div>
</body>
</html>
