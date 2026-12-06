<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AffectationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'enseignant_id' => $this->enseignant_id,
            'enseignant' => $this->whenLoaded('enseignant', fn () => $this->enseignant->nom_complet),
            'module_id' => $this->module_id,
            'module' => $this->whenLoaded('module', fn () => [
                'id' => $this->module->id,
                'nom' => $this->module->nom,
                'code' => $this->module->code,
                'coefficient' => (float) $this->module->coefficient,
                'filiere' => $this->module->filiere?->nom,
                'semestre' => $this->module->semestre?->nom,
            ]),
            'annee_universitaire_id' => $this->annee_universitaire_id,
            'annee_universitaire' => $this->whenLoaded('anneeUniversitaire', fn () => $this->anneeUniversitaire->libelle),
        ];
    }
}
