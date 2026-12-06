<?php

namespace Tests\Unit;

use App\Models\AnneeUniversitaire;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Note;
use App\Models\Semestre;
use App\Models\User;
use App\Services\CalculMoyenneService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculMoyenneServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CalculMoyenneService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->service = app(CalculMoyenneService::class);
    }

    public function test_les_mentions_sont_conformes_aux_seuils(): void
    {
        $this->assertSame('Très bien', $this->service->mention(16));
        $this->assertSame('Bien', $this->service->mention(14));
        $this->assertSame('Assez bien', $this->service->mention(12));
        $this->assertSame('Passable', $this->service->mention(10));
        $this->assertSame('Aucune mention', $this->service->mention(9.99));
        $this->assertSame('Aucune mention', $this->service->mention(null));
    }

    public function test_les_decisions_sont_conformes_aux_seuils(): void
    {
        $this->assertSame('admis', $this->service->decisionProposee(10));
        $this->assertSame('rattrapage', $this->service->decisionProposee(8));
        $this->assertSame('ajourne', $this->service->decisionProposee(7.99));
        $this->assertSame('incomplet', $this->service->decisionProposee(null));

        $moduleEchoue = [['complet' => true, 'moyenne_brute' => 4.0]];
        $this->assertSame('rattrapage', $this->service->decisionProposee(11, $moduleEchoue));
        $this->assertSame('ajourne', $this->service->decisionProposee(7, $moduleEchoue));
    }

    public function test_une_note_de_rattrapage_validee_remplace_la_note_normale(): void
    {
        $etudiant = Etudiant::whereHas('user', fn ($q) => $q->where('email', 'etudiant@example.com'))->firstOrFail();
        $module = Module::where('code', 'M101')->firstOrFail();
        $annee = AnneeUniversitaire::where('is_active', true)->firstOrFail();
        $examenRattrapage = Examen::whereHas('affectation', fn ($q) => $q->where('module_id', $module->id))
            ->where('session', 'rattrapage')->firstOrFail();

        Note::where('etudiant_id', $etudiant->id)->where('examen_id', $examenRattrapage->id)
            ->update(['valeur' => 18, 'absence' => false, 'statut' => 'valide']);

        // Le rattrapage remplace l'examen normal (coef. 2) mais pas le devoir (coef. 1).
        $devoir = Examen::whereHas('affectation', fn ($q) => $q->where('module_id', $module->id))
            ->where('type', 'devoir')->where('statut', 'termine')->firstOrFail();
        $noteDevoir = Note::where('etudiant_id', $etudiant->id)->where('examen_id', $devoir->id)->firstOrFail();
        $attendu = ((float) $noteDevoir->valeur * 1 + 18.0 * 2) / 3;

        $this->assertEqualsWithDelta($attendu, $this->service->moyenneModule($etudiant, $module, $annee), 0.01);
    }

    public function test_une_note_manquante_rend_le_semestre_incomplet(): void
    {
        $etudiant = Etudiant::where('matricule', 'ENF-2026-021')->firstOrFail();
        $inscription = $etudiant->inscriptions()->firstOrFail();

        $this->assertNull($this->service->moyenneSemestre(
            $etudiant,
            $inscription->filiere,
            $inscription->semestre,
            $inscription->anneeUniversitaire
        ));
    }

    public function test_une_absence_validee_compte_zero_sans_etre_confondue_avec_une_note_manquante(): void
    {
        $etudiant = Etudiant::where('matricule', 'ENF-2026-017')->firstOrFail();
        $module = Module::where('code', 'R101')->firstOrFail();
        $annee = AnneeUniversitaire::where('is_active', true)->firstOrFail();
        $admin = User::where('role', 'administrateur')->firstOrFail();

        $notes = Note::where('etudiant_id', $etudiant->id)
            ->whereIn('examen_id', Examen::whereHas('affectation', fn ($q) => $q->where('module_id', $module->id))->pluck('id'))
            ->where('statut', 'termine')
            ->get();

        $devoir = Examen::whereHas('affectation', fn ($q) => $q->where('module_id', $module->id))
            ->where('type', 'devoir')->where('statut', 'termine')->firstOrFail();
        $examen = Examen::whereHas('affectation', fn ($q) => $q->where('module_id', $module->id))
            ->where('type', 'examen')->where('statut', 'termine')->firstOrFail();

        Note::updateOrCreate(['etudiant_id' => $etudiant->id, 'examen_id' => $devoir->id], [
            'valeur' => null, 'absence' => true, 'statut' => 'valide', 'validated_by' => $admin->id, 'validated_at' => now(),
        ]);
        Note::updateOrCreate(['etudiant_id' => $etudiant->id, 'examen_id' => $examen->id], [
            'valeur' => 12, 'absence' => false, 'statut' => 'valide', 'validated_by' => $admin->id, 'validated_at' => now(),
        ]);

        // (0 × 1 + 12 × 2) / 3 = 8
        $this->assertEqualsWithDelta(8.0, $this->service->moyenneModule($etudiant, $module, $annee), 0.01);
        unset($notes);
    }
}
