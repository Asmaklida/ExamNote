<?php

namespace App\Http\Requests;

class AffectationRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'enseignant_id' => ['required', 'exists:enseignants,id'],
            'module_id' => ['required', 'exists:modules,id'],
            'annee_universitaire_id' => ['required', 'exists:annees_universitaires,id'],
        ];
    }
}
