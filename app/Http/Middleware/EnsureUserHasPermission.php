<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();
        abort_unless($user, 401);

        if ($user->isAdmin()) {
            return $next($request);
        }

        if ($user->hasRole('pending') || !$user->roles()->exists()) {
            return redirect()->route('account.pending');
        }

        if (collect($permissions)->contains(fn (string $permission) => $user->hasPermission($permission))) {
            return $next($request);
        }

        abort(403);
    }
}
