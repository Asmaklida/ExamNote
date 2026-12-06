<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EtudiantResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'matricule' => $this->matricule,
            'nom' => $this->user?->nom ?? '',
            'prenom' => $this->user?->prenom ?? '',
            'nom_complet' => $this->nom_complet,
            'email' => $this->user?->email ?? '',
            'date_naissance' => $this->date_naissance?->toDateString(),
            'telephone' => $this->telephone,
            'is_active' => $this->user?->is_active ?? false,
            'inscriptions' => InscriptionResource::collection($this->whenLoaded('inscriptions')),
        ];
    }
}
