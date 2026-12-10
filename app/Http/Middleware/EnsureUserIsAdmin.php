<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorised.'], 403);
            }

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Administrator access is required to view this area.',
            ]);
        }

        return $next($request);
    }
}
