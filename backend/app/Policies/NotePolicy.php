<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\SessionDeliberation;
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
        if ($user->estAdministrateur()) {
            return true;
        }
        if ($user->estEtudiant()) {
            if ($user->etudiant?->id !== $note->etudiant_id || $note->statut !== 'valide') {
                return false;
            }

            $note->loadMissing('examen.affectation.module');
            $affectation = $note->examen?->affectation;

            if (! $affectation || ! $affectation->module) {
                return false;
            }

            // Une note n'est visible qu'une fois les résultats de son semestre publiés.
            return SessionDeliberation::whereNotNull('published_at')
                ->where('annee_universitaire_id', $affectation->annee_universitaire_id)
                ->where('filiere_id', $affectation->module->filiere_id)
                ->where('semestre_id', $affectation->module->semestre_id)
                ->whereHas('deliberations', fn ($q) => $q->where('etudiant_id', $note->etudiant_id))
                ->exists();
        }
        if ($user->estJury()) {
            $note->loadMissing('examen.affectation.module');
            $affectation = $note->examen?->affectation;

            if (! $affectation || ! $affectation->module) {
                return false;
            }

            return $user->sessionsJury()
                ->where('annee_universitaire_id', $affectation->annee_universitaire_id)
                ->where('filiere_id', $affectation->module->filiere_id)
                ->where('semestre_id', $affectation->module->semestre_id)
                ->exists();
        }

        return $this->modifier($user, $note->refresh());
    }
}
