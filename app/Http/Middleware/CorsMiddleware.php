<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $headers = $this->buildHeaders($request);

        if ($request->getMethod() === 'OPTIONS') {
            return response()->noContent()->withHeaders($headers);
        }

        $response = $next($request);

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }

    /**
     * Prepare the response headers using the cors.php configuration file.
     *
     * @return array<string, string>
     */
    protected function buildHeaders(Request $request): array
    {
        $config = config('cors');
        $origin = $request->headers->get('Origin');
        $allowedOrigins = $config['allowed_origins'] ?? ['*'];
        $allowedPatterns = $config['allowed_origins_patterns'] ?? [];

        $shouldAllowAnyOrigin = in_array('*', $allowedOrigins, true);
        $isExplicitlyAllowed = $origin && in_array($origin, $allowedOrigins, true);
        $matchesPattern = $origin && collect($allowedPatterns)->contains(fn ($pattern) => preg_match($pattern, $origin));

        $allowOrigin = $shouldAllowAnyOrigin || $isExplicitlyAllowed || $matchesPattern
            ? ($shouldAllowAnyOrigin ? '*' : $origin)
            : ($allowedOrigins[0] ?? '*');

        $headers = [
            'Access-Control-Allow-Origin' => $allowOrigin ?? '*',
            'Access-Control-Allow-Methods' => implode(', ', $config['allowed_methods'] ?? ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS']),
            'Access-Control-Allow-Headers' => implode(', ', $config['allowed_headers'] ?? ['Content-Type', 'Authorization', 'X-Requested-With', 'X-CSRF-TOKEN', 'Accept', 'Origin']),
            'Access-Control-Expose-Headers' => implode(', ', $config['exposed_headers'] ?? []),
            'Access-Control-Max-Age' => (string) ($config['max_age'] ?? 0),
            'Vary' => 'Origin',
        ];

        if (! empty($config['supports_credentials'])) {
            $headers['Access-Control-Allow-Credentials'] = 'true';
        }

        return array_filter($headers, fn ($value) => $value !== '');
    }
}