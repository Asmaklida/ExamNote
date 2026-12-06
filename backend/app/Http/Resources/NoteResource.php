<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'etudiant_id' => $this->etudiant_id,
            'examen_id' => $this->examen_id,
            'matricule' => $this->whenLoaded('etudiant', fn () => $this->etudiant->matricule),
            'etudiant' => $this->whenLoaded('etudiant', fn () => $this->etudiant->nom_complet),
            'examen' => $this->whenLoaded('examen', fn () => $this->examen->affectation?->module?->nom),
            'valeur' => $this->valeur === null ? null : (float) $this->valeur,
            'absence' => $this->absence,
            'commentaire' => $this->commentaire,
            'statut' => $this->statut,
            'validated_at' => $this->validated_at?->toIso8601String(),
        ];
    }
}
