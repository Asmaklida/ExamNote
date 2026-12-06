<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'code' => $this->code,
            'description' => $this->description,
            'coefficient' => (float) $this->coefficient,
            'filiere_id' => $this->filiere_id,
            'filiere' => $this->whenLoaded('filiere', fn () => $this->filiere->nom),
            'semestre_id' => $this->semestre_id,
            'semestre' => $this->whenLoaded('semestre', fn () => $this->semestre->nom),
        ];
    }
}
