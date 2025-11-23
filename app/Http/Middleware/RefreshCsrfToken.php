<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Carbon;

class RefreshCsrfToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the session is active and refresh the CSRF token if needed
        if (Session::isStarted()) {
            // Initialize token creation time if not set
            if (!$request->session()->has('_token_created_at')) {
                $request->session()->put('_token_created_at', now());
            }

            // Regenerate CSRF token if it's about to expire or has expired
            if ($this->shouldRefreshToken($request)) {
                $request->session()->regenerateToken();
                $request->session()->put('_token_created_at', now());
            }
        }

        return $next($request);
    }

    /**
     * Determine if the CSRF token should be refreshed.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function shouldRefreshToken(Request $request)
    {
        // Refresh token if it's older than 10 minutes
        $tokenCreatedAt = $request->session()->get('_token_created_at');

        if (!$tokenCreatedAt) {
            return true;
        }

        // Convert to Carbon instance if it's not already
        if (!$tokenCreatedAt instanceof Carbon) {
            $tokenCreatedAt = Carbon::parse($tokenCreatedAt);
        }

        return $tokenCreatedAt->diffInMinutes(now()) > 10;
    }
}
