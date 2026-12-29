<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Only let the request through if the user has the given role.
     *
     * Used in routes/web.php as "role:admin", "role:donor" or "role:seeker".
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless($request->user()?->role === UserRole::from($role), 403);

        return $next($request);
    }
}
