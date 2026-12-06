<?php

namespace App\Http\Requests;

class NotesRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'examen_id' => ['required', 'exists:examens,id'],
            'notes' => ['required', 'array', 'min:1'],
            'notes.*.etudiant_id' => ['required', 'exists:etudiants,id'],
            'notes.*.valeur' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'notes.*.absence' => ['sometimes', 'boolean'],
            'notes.*.commentaire' => ['nullable', 'string', 'max:1000'],
            'validation' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'notes.*.valeur.min' => 'Une note doit être comprise entre 0 et 20.',
            'notes.*.valeur.max' => 'Une note doit être comprise entre 0 et 20.',
            'notes.*.valeur.numeric' => 'La note doit être un nombre entre 0 et 20.',
        ]);
    }
}
