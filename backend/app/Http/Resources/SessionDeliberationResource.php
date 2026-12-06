<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SessionDeliberationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'filiere_id' => $this->filiere_id,
            'filiere' => $this->whenLoaded('filiere', fn () => $this->filiere->nom),
            'semestre_id' => $this->semestre_id,
            'semestre' => $this->whenLoaded('semestre', fn () => $this->semestre->nom),
            'annee_universitaire_id' => $this->annee_universitaire_id,
            'annee_universitaire' => $this->whenLoaded('anneeUniversitaire', fn () => $this->anneeUniversitaire->libelle),
            'date_deliberation' => $this->date_deliberation?->toDateString(),
            'statut' => $this->statut,
            'published_at' => $this->published_at?->toIso8601String(),
            'membres' => UserResource::collection($this->whenLoaded('membres')),
            'deliberations_count' => $this->whenCounted('deliberations'),
        ];
    }
}
