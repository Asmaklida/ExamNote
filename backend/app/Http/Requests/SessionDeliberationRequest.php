<?php

namespace App\Http\Requests;

class SessionDeliberationRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'filiere_id' => ['required', 'exists:filieres,id'],
            'semestre_id' => ['required', 'exists:semestres,id'],
            'annee_universitaire_id' => ['required', 'exists:annees_universitaires,id'],
            'date_deliberation' => ['required', 'date'],
            'membres' => ['sometimes', 'array'],
            'membres.*' => ['exists:users,id'],
        ];
    }
}
