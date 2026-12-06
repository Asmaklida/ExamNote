<?php

namespace App\Http\Requests;

class SemestreRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'numero' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}
