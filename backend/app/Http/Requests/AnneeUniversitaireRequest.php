<?php

namespace App\Http\Requests;

class AnneeUniversitaireRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'libelle' => ['required', 'string', 'max:20', $this->uniqueOuIgnore('annees_universitaires', 'libelle')],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
