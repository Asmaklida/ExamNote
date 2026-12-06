<?php

namespace App\Services;

use App\Models\AnneeUniversitaire;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Semestre;

/**
 * Calculs académiques officiels.
 *
 * Règle importante : une note absente n'est jamais transformée en zéro.
 * Tant qu'il manque une note validée, la moyenne est null et l'interface
 * affiche « Résultat incomplet ».
 */
class CalculMoyenneService
{
    /** Moyenne pondérée des examens validés d'un module. */
    public function moyenneModule(Etudiant $etudiant, Module $module, AnneeUniversitaire $annee): ?float
    {
        $examens = Examen::whereHas('affectation', function ($query) use ($module, $annee) {
            $query->where('module_id', $module->id)
                  ->where('annee_universitaire_id', $annee->id);
        })->get();

        // Seuls les examens passés ou terminés sont exigés : un examen
        // programmé ne doit pas rendre le résultat incomplet.
        $examens = $examens->filter(function (Examen $examen) {
            return in_array($examen->statut, ['termine', 'archive'], true)
                || $examen->date_examen->lessThanOrEqualTo(now());
        })->values();

        if ($examens->isEmpty()) {
            return null;
        }

        $notes = $etudiant->notes()
            ->whereIn('examen_id', $examens->pluck('id'))
            ->get()
            ->keyBy('examen_id');

        $sommePonderee = 0.0;
        $sommeCoefficients = 0.0;

        // On traite chaque type d'examen séparément afin que la session de
        // rattrapage remplace la session normale sans jamais la doubler.
        foreach ($examens->groupBy('type') as $examensDuType) {
            foreach ($this->examensPrisEnCompte($examensDuType, $notes) as $examen) {
                $note = $notes->get($examen->id);

                if (! $note || $note->statut !== 'valide') {
                    return null; // Note manquante ou non validée : résultat incomplet.
                }

                if ($note->absence && ! config('academique.notes.absence_compte_zero', true)) {
                    continue;
                }

                $valeur = $note->absence ? 0.0 : (float) $note->valeur;

                $sommePonderee += $valeur * (float) $examen->coefficient;
                $sommeCoefficients += (float) $examen->coefficient;
            }
        }

        return $sommeCoefficients > 0 ? $sommePonderee / $sommeCoefficients : null;
    }

    /**
     * Politique de rattrapage centralisée : une note de rattrapage validée
     * remplace la note normale du même type d'examen.
     */
    private function examensPrisEnCompte($examensDuType, $notes)
    {
        $remplace = config('academique.rattrapage.remplace_note_normale', true);
        $rattrapages = $examensDuType->where('session', 'rattrapage');

        if ($remplace && $rattrapages->isNotEmpty()) {
            $valides = $rattrapages->filter(function ($examen) use ($notes) {
                $note = $notes->get($examen->id);

                return $note && $note->statut === 'valide';
            });

            // Si la session de rattrapage est programmée mais non encore
            // saisie, le résultat reste incomplet (on ne retombe pas sur l'ancienne note).
            return $valides->isNotEmpty() ? $valides : $examensDuType->where('session', 'rattrapage');
        }

        return $examensDuType->where('session', 'normale');
    }

    /** Détail des moyennes de tous les modules d'un semestre. */
    public function moyennesModules(
        Etudiant $etudiant,
        Filiere $filiere,
        Semestre $semestre,
        AnneeUniversitaire $annee
    ): array {
        $modules = Module::where('filiere_id', $filiere->id)
            ->where('semestre_id', $semestre->id)
            ->orderBy('code')
            ->get();

        return $modules->map(function (Module $module) use ($etudiant, $annee) {
            $moyenne = $this->moyenneModule($etudiant, $module, $annee);

            return [
                'module_id' => $module->id,
                'code' => $module->code,
                'nom' => $module->nom,
                'coefficient' => (float) $module->coefficient,
                'moyenne' => $this->arrondir($moyenne),
                'moyenne_brute' => $moyenne,
                'complet' => $moyenne !== null,
            ];
        })->all();
    }

    /**
     * Moyenne générale pondérée par les coefficients des modules.
     * Retourne null si un seul module est incomplet.
     */
    public function moyenneSemestre(
        Etudiant $etudiant,
        Filiere $filiere,
        Semestre $semestre,
        AnneeUniversitaire $annee
    ): ?float {
        $modules = $this->moyennesModules($etudiant, $filiere, $semestre, $annee);

        if (empty($modules)) {
            return null;
        }

        $sommePonderee = 0.0;
        $sommeCoefficients = 0.0;

        foreach ($modules as $module) {
            if (! $module['complet']) {
                return null;
            }
            $sommePonderee += $module['moyenne_brute'] * $module['coefficient'];
            $sommeCoefficients += $module['coefficient'];
        }

        return $sommeCoefficients > 0 ? $sommePonderee / $sommeCoefficients : null;
    }

    public function mention(?float $moyenne): string
    {
        if ($moyenne === null || $moyenne < config('academique.seuils.admis', 10)) {
            return 'Aucune mention';
        }

        foreach (config('academique.mentions', []) as $mention) {
            if ($moyenne >= $mention['minimum']) {
                return $mention['libelle'];
            }
        }

        return 'Aucune mention';
    }

    /** Décision proposée par le système (le jury garde toujours le dernier mot). */
    public function decisionProposee(?float $moyenne, array $modules = []): string
    {
        if ($moyenne === null) {
            return 'incomplet';
        }

        $seuilModule = (float) config('academique.seuils.module_obligatoire', 5);
        foreach ($modules as $module) {
            if ($module['complet'] && $module['moyenne_brute'] < $seuilModule) {
                // Un module essentiel échoué interdit l'admission automatique.
                return $moyenne >= config('academique.seuils.rattrapage', 8)
                    ? 'rattrapage'
                    : 'ajourne';
            }
        }

        if ($moyenne >= config('academique.seuils.admis', 10)) {
            return 'admis';
        }

        return $moyenne >= config('academique.seuils.rattrapage', 8) ? 'rattrapage' : 'ajourne';
    }

    public function arrondir(?float $valeur): ?float
    {
        return $valeur === null
            ? null
            : round($valeur, config('academique.notes.precision_affichage', 2));
    }

    public function libelleDecision(string $decision): string
    {
        return config('academique.decisions.'.$decision, $decision);
    }
}
