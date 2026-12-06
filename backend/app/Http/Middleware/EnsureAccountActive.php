<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;

class EnsureAccountActive
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            return ApiResponse::error('Votre compte a été désactivé. Contactez l’administrateur.', 403);
        }

        return $next($request);
    }
}
