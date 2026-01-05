<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Check if authenticated user's ROLE is allowed.
     * Usage: ->middleware('role:ADMIN') or 'role:ADMIN,GURU'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }
        // Support both forms: role:GURU and role:ADMIN,GURU as well as role:ADMIN,GURU,SISWA
        $allowed = collect($roles)
            ->flatMap(function ($r) {
                return explode(',', (string)$r);
            })
            ->map(fn($r) => strtoupper(trim($r)))
            ->filter();

        // Normalize role: prefer helper methods, fallback to DB value
        $role = null;
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            $role = 'ADMIN';
        } elseif (method_exists($user, 'isGuru') && $user->isGuru()) {
            $role = 'GURU';
        } elseif (method_exists($user, 'isSiswa') && $user->isSiswa()) {
            $role = 'SISWA';
        } else {
            $role = strtoupper(trim((string)($user->ROLE ?? '')));
        }

        if (!$allowed->contains($role)) {
            abort(403, 'Forbidden: role tidak diizinkan');
        }
        return $next($request);
    }
}
