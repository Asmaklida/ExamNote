<?php

namespace App\Http\Requests;

class EnseignantRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $regles = [
            'specialite' => ['nullable', 'string', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ];

        if ($this->estCreation()) {
            $regles = array_merge($regles, [
                'nom' => ['required', 'string', 'max:100'],
                'prenom' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255', $this->uniqueOuIgnore('users', 'email')],
                'password' => ['nullable', 'string', 'min:8'],
            ]);
        }

        return $regles;
    }
}
