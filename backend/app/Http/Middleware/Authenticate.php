<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * API first : une requête non authentifiée reçoit un JSON 401, jamais un redirect.
     *
     * Le middleware parent appelle unauthenticated() puis poursuit le pipeline si
     * cette méthode retourne une réponse ; on intercepte donc l'exception ici.
     */
    public function handle($request, Closure $next, ...$guards)
    {
        try {
            $this->authenticate($request, $guards);
        } catch (AuthenticationException $exception) {
            return ApiResponse::error('Vous devez être connecté pour accéder à cette ressource.', 401);
        }

        return $next($request);
    }

    protected function redirectTo(Request $request): ?string
    {
        return null;
    }
}
