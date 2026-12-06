<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    /** Vérifie que l'utilisateur connecté possède l'un des rôles attendus. */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $user = $request->user();

        if (! $user) {
            return ApiResponse::error('Vous devez être connecté pour accéder à cette ressource.', 401);
        }

        if (! $user->is_active) {
            return ApiResponse::error('Ce compte est désactivé.', 403);
        }

        if (! in_array($user->role, $roles, true)) {
            return ApiResponse::error('Accès refusé : rôle non autorisé.', 403);
        }

        return $next($request);
    }
}
