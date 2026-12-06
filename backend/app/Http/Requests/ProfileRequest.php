<?php

namespace App\Http\Requests;

class ProfileRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'nom' => ['sometimes', 'required', 'string', 'max:100'],
            'prenom' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:users,email,'.$userId.',id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ];
    }
}
