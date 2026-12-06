<?php

namespace App\Http\Requests;

class ExamenRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'affectation_id' => ['required', 'exists:affectations,id'],
            'date_examen' => ['required', 'date'],
            'heure_debut' => ['nullable', 'date_format:H:i'],
            'duree' => ['nullable', 'integer', 'min:15', 'max:600'],
            'salle' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:devoir,examen,rattrapage'],
            'session' => ['required', 'in:normale,rattrapage'],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'statut' => ['required', 'in:programme,en_cours,termine,archive'],
        ];
    }
}
