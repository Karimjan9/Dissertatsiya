<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $adminRoles = [Role::ADMINISTRATOR, Role::SUPER_ADMIN, 'admin'];

        $isAdmin = $user
            && (
                $user->hasAnyRole($adminRoles)
                || $user->primaryRole()->whereIn('name', $adminRoles)->exists()
            );

        if (! $isAdmin) {
            abort(403, "Sizda bu sahifaga kirish huquqi yo'q.");
        }

        return $next($request);
    }
}
