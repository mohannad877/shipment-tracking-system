<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            return $this->unauthorizedResponse($request);
        }

        $roles = $this->normalizeRoles($roles);

        if (! $this->userHasRequiredRole($user, $roles)) {
            return $this->forbiddenResponse($request);
        }

        return $next($request);
    }

    /**
     * Normalize the roles list and provide a sensible default.
     *
     * @param  string[]  $roles
     * @return string[]
     */
    protected function normalizeRoles(array $roles): array
    {
        if (empty($roles)) {
            $roles = ['admin'];
        }

        return collect($roles)
            ->flatMap(function ($role) {
                return preg_split('/[|,]/', (string) $role) ?: [];
            })
            ->map(fn ($role) => trim($role))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Determine if the authenticated user has at least one of the required roles.
     *
     * @param  \App\Models\User  $user
     * @param  string[]  $roles
     */
    protected function userHasRequiredRole($user, array $roles): bool
    {
        foreach ($roles as $role) {
            if (
                ($role === 'admin' && $user->isAdmin()) ||
                ($role === 'party1' && $user->isParty1()) ||
                ($role === 'party2' && $user->isParty2())
            ) {
                return true;
            }
        }

        return false;
    }

    protected function unauthorizedResponse(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح بالوصول',
            ], 401);
        }

        return redirect()->route('login');
    }

    protected function forbiddenResponse(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى هذا القسم',
            ], 403);
        }

        abort(403, 'غير مصرح لك بالوصول إلى هذا القسم');
    }
}