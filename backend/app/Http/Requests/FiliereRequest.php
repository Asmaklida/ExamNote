<?php

namespace App\Http\Requests;

class FiliereRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20', $this->uniqueOuIgnore('filieres', 'code')],
            'description' => ['nullable', 'string'],
        ];
    }
}
