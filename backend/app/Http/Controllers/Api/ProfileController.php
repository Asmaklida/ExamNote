<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Http\Resources\UserResource;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load(['etudiant', 'enseignant']);

        return ApiResponse::success([
            'user' => new UserResource($user),
            'telephone' => $user->etudiant?->telephone ?? $user->enseignant?->telephone,
        ]);
    }

    public function update(ProfileRequest $request)
    {
        $user = $request->user();
        $donnees = $request->validated();

        $user->fill(array_intersect_key($donnees, array_flip(['nom', 'prenom', 'email'])));

        if (! empty($donnees['password'])) {
            $user->password = Hash::make($donnees['password']);
        }
        $user->save();

        if (isset($donnees['telephone'])) {
            $user->etudiant?->update(['telephone' => $donnees['telephone']]);
            $user->enseignant?->update(['telephone' => $donnees['telephone']]);
        }

        return ApiResponse::success(new UserResource($user->refresh()), 'Profil mis à jour.');
    }
}
