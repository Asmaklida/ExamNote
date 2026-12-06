<?php

namespace App\Http\Requests;

class DeliberationRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'decision_finale' => ['required', 'in:admis,rattrapage,ajourne'],
            'justification' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
