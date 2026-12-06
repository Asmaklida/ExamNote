<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    /** Un enseignant ne peut toucher qu'aux notes de ses propres modules. */
    public function modifier(User $user, Note $note): bool
    {
        if ($user->estAdministrateur()) {
            return true;
        }
        if (! $user->estEnseignant() || ! $user->enseignant) {
            return false;
        }
        if ($note->statut === 'valide' && ! $user->estAdministrateur()) {
            return false; // Les notes validées sont verrouillées.
        }

        return $note->examen->affectation->enseignant_id === $user->enseignant->id;
    }

    public function valider(User $user, Note $note): bool
    {
        return $this->modifier($user, $note);
    }

    public function voir(User $user, Note $note): bool
    {
        if ($user->estAdministrateur() || $user->estJury()) {
            return true;
        }
        if ($user->estEtudiant()) {
            return $user->etudiant?->id === $note->etudiant_id;
        }

        return $this->modifier($user, $note->refresh());
    }
}
