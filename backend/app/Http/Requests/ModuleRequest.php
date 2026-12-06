<?php

namespace App\Http\Requests;

class ModuleRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30', $this->uniqueOuIgnore('modules', 'code')],
            'description' => ['nullable', 'string'],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'semestre_id' => ['required', 'exists:semestres,id'],
        ];
    }
}
