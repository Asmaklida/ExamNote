<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Les identifiants fournis sont incorrects.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Ce compte est désactivé. Contactez l’administrateur.',
            ]);
        }

        // Un nouveau token par connexion ; les anciens restent valides jusqu'à logout.
        $token = $user->createToken('examflow-spa')->plainTextToken;

        return ApiResponse::success([
            'user' => new UserResource($user),
            'token' => $token,
            'redirect' => $this->redirectPour($user->role),
        ], 'Connexion réussie.');
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return ApiResponse::success(null, 'Déconnexion effectuée.');
    }

    public function me(Request $request)
    {
        $user = $request->user()->load(['etudiant', 'enseignant']);

        return ApiResponse::success([
            'user' => new UserResource($user),
            'redirect' => $this->redirectPour($user->role),
            'etudiant_id' => $user->etudiant?->id,
            'enseignant_id' => $user->enseignant?->id,
        ]);
    }

    private function redirectPour(string $role): string
    {
        return match ($role) {
            'administrateur' => '/admin/dashboard',
            'enseignant' => '/enseignant/dashboard',
            'jury' => '/jury/dashboard',
            default => '/etudiant/dashboard',
        };
    }
}
