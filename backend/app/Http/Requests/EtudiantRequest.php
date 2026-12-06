<?php

namespace App\Http\Requests;

class EtudiantRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $regles = [
            'nom' => ['sometimes', 'required', 'string', 'max:100'],
            'prenom' => ['sometimes', 'required', 'string', 'max:100'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'filiere_id' => ['sometimes', 'nullable', 'exists:filieres,id'],
            'semestre_id' => ['sometimes', 'nullable', 'exists:semestres,id'],
            'annee_universitaire_id' => ['sometimes', 'nullable', 'exists:annees_universitaires,id'],
        ];

        if ($this->estCreation()) {
            $regles = array_merge($regles, [
                'email' => ['required', 'email', 'max:255', $this->uniqueOuIgnore('users', 'email')],
                'matricule' => ['required', 'string', 'max:30', $this->uniqueOuIgnore('etudiants', 'matricule')],
                'password' => ['nullable', 'string', 'min:8'],
            ]);
        }

        return $regles;
    }
}
