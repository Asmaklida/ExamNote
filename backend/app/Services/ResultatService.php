<?php

namespace App\Services;

use App\Models\AnneeUniversitaire;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Note;
use App\Models\Semestre;
use App\Models\SessionDeliberation;

class ResultatService
{
    public function __construct(protected CalculMoyenneService $calcul) {}

    /** Données complètes d'un étudiant pour un semestre donné. */
    public function calculerDonneesEtudiant(
        Etudiant $etudiant,
        Filiere $filiere,
        Semestre $semestre,
        AnneeUniversitaire $annee
    ): array {
        $modules = $this->calcul->moyennesModules($etudiant, $filiere, $semestre, $annee);
        $moyenneBrute = $this->calcul->moyenneSemestre($etudiant, $filiere, $semestre, $annee);
        $moyenne = $this->calcul->arrondir($moyenneBrute);

        return [
            'etudiant_id' => $etudiant->id,
            'matricule' => $etudiant->matricule,
            'nom' => $etudiant->user?->nom ?? '',
            'prenom' => $etudiant->user?->prenom ?? '',
            'filiere' => $filiere->nom,
            'semestre' => $semestre->nom,
            'annee_universitaire' => $annee->libelle,
            'modules' => $modules,
            'module_valides' => collect($modules)->filter(
                fn ($m) => $m['complet'] && $m['moyenne_brute'] >= 10
            )->count(),
            'moyenne_generale' => $moyenne,
            'moyenne_brute' => $moyenneBrute,
            'mention' => $this->calcul->mention($moyenneBrute),
            'decision_proposee' => $this->calcul->decisionProposee($moyenneBrute, $modules),
            'complet' => $moyenneBrute !== null,
        ];
    }

    /**
     * Résultat visible par l'étudiant : uniquement après publication.
     * Le jury et l'administrateur peuvent consulter les brouillons.
     */
    public function resultatPourEtudiant(Etudiant $etudiant): array
    {
        $inscription = $etudiant->inscriptions()
            ->with(['filiere', 'semestre', 'anneeUniversitaire'])
            ->latest('id')
            ->first();

        if (! $inscription) {
            return ['disponible' => false, 'message' => 'Aucune inscription trouvée.'];
        }

        $session = SessionDeliberation::where('filiere_id', $inscription->filiere_id)
            ->where('semestre_id', $inscription->semestre_id)
            ->where('annee_universitaire_id', $inscription->annee_universitaire_id)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->first();

        if (! $session) {
            return [
                'disponible' => false,
                'message' => 'Les résultats ne sont pas encore publiés pour votre semestre.',
                'inscription' => [
                    'filiere' => $inscription->filiere->nom,
                    'semestre' => $inscription->semestre->nom,
                    'annee_universitaire' => $inscription->anneeUniversitaire->libelle,
                ],
            ];
        }

        $deliberation = $session->deliberations()->where('etudiant_id', $etudiant->id)->first();

        return [
            'disponible' => true,
            'published_at' => $session->published_at?->toIso8601String(),
            'inscription' => [
                'filiere' => $inscription->filiere->nom,
                'semestre' => $inscription->semestre->nom,
                'annee_universitaire' => $inscription->anneeUniversitaire->libelle,
            ],
            'donnees' => $this->calculerDonneesEtudiant(
                $etudiant,
                $inscription->filiere,
                $inscription->semestre,
                $inscription->anneeUniversitaire
            ),
            'decision_finale' => $deliberation?->decision_finale,
            'mention' => $this->calcul->mention($deliberation?->moyenne_generale),
            'observation' => $deliberation?->observation,
        ];
    }

    /**
     * Recalcule les sessions non publiées concernées après une modification
     * de note validée. Appelé par le contrôleur des notes dans une transaction.
     */
    public function recalculerApresNote(Note $note, ?DeliberationService $deliberations = null): void
    {
        $etudiant = $note->etudiant;
        $inscriptions = $etudiant->inscriptions;

        foreach ($inscriptions as $inscription) {
            $sessions = SessionDeliberation::where('filiere_id', $inscription->filiere_id)
                ->where('semestre_id', $inscription->semestre_id)
                ->where('annee_universitaire_id', $inscription->annee_universitaire_id)
                ->whereNull('published_at')
                ->get();

            foreach ($sessions as $session) {
                $deliberations?->preparerSession($session);
            }
        }
    }
}
