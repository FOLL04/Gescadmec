<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Vérifie l'authentification et les rôles éventuels.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Redirige vers login si non authentifié
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // Vérifie les rôles si précisés
        if (! empty($roles)) {
            $user = $request->user();
            $allowed = false;

            foreach ($roles as $role) {
                if (method_exists($user, 'hasRole') && $user->hasRole($role)) {
                    $allowed = true;
                    break;
                }
                if (isset($user->role) && $user->role === $role) {
                    $allowed = true;
                    break;
                }
            }

            if (! $allowed) {
                abort(403, 'Accès refusé : rôle non autorisé.');
            }
        }

        return $next($request);
    }
}
