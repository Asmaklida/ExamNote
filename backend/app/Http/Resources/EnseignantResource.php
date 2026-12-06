<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnseignantResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'nom' => $this->user?->nom ?? '',
            'prenom' => $this->user?->prenom ?? '',
            'nom_complet' => $this->nom_complet,
            'email' => $this->user?->email ?? '',
            'specialite' => $this->specialite,
            'telephone' => $this->telephone,
            'is_active' => $this->user?->is_active ?? false,
            'modules' => AffectationResource::collection($this->whenLoaded('affectations')),
        ];
    }
}
