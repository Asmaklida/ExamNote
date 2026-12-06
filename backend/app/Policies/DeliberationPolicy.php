<?php

namespace App\Policies;

use App\Models\Deliberation;
use App\Models\SessionDeliberation;
use App\Models\User;

class DeliberationPolicy
{
    public function voir(User $user, Deliberation $deliberation): bool
    {
        if ($user->estAdministrateur()) {
            return true;
        }
        if ($user->estEtudiant()) {
            return $user->etudiant?->id === $deliberation->etudiant_id
                && $deliberation->session?->est_publiee === true;
        }

        return $this->estMembreDuJury($user, $deliberation->session);
    }

    public function modifier(User $user, Deliberation $deliberation): bool
    {
        return $user->estAdministrateur() || $this->estMembreDuJury($user, $deliberation->session);
    }

    public function publier(User $user, SessionDeliberation $session): bool
    {
        return $user->estAdministrateur() || $this->estMembreDuJury($user, $session);
    }

    /** Consultation d'une session : un jury ne voit que ses propres sessions. */
    public function voirSession(User $user, SessionDeliberation $session): bool
    {
        return $user->estAdministrateur() || $this->estMembreDuJury($user, $session);
    }

    /** Préparation, validation et suppression : réservées aux membres de la session. */
    public function gererSession(User $user, SessionDeliberation $session): bool
    {
        return $user->estAdministrateur() || $this->estMembreDuJury($user, $session);
    }

    private function estMembreDuJury(User $user, ?SessionDeliberation $session): bool
    {
        if (! $user->estJury() || ! $session) {
            return false;
        }

        return $session->membres()->where('users.id', $user->id)->exists();
    }
}
