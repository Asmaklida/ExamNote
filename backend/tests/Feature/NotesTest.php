<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotesTest extends TestCase
{
    use RefreshDatabase;

    protected Examen $examen;
    protected int $etudiantA;
    protected int $etudiantB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $enseignant = User::where('email', 'enseignant@example.com')->firstOrFail()->enseignant;
        $this->examen = Examen::whereHas('affectation', fn ($q) => $q->where('enseignant_id', $enseignant->id))
            ->where('statut', 'programme')->firstOrFail();
        $this->etudiantA = Etudiant::whereHas('user', fn ($q) => $q->where('email', 'etudiant@example.com'))
            ->firstOrFail()->id;
        $this->etudiantB = Etudiant::where('matricule', 'ENF-2026-003')->firstOrFail()->id;
    }

    public function test_une_note_hors_de_la_plage_0_20_est_refusee(): void
    {
        $this->withToken($this->connexion('enseignant@example.com'))
            ->postJson('/api/notes', [
                'examen_id' => $this->examen->id,
                'notes' => [['etudiant_id' => $this->etudiantA, 'valeur' => 20.5]],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('notes.0.valeur');
    }

    public function test_un_brouillon_est_enregistre_puis_valide(): void
    {
        $jeton = $this->connexion('enseignant@example.com');

        $this->withToken($jeton)->postJson('/api/notes', [
            'examen_id' => $this->examen->id,
            'notes' => [['etudiant_id' => $this->etudiantA, 'valeur' => 12.5, 'commentaire' => 'Bonne copie.']],
        ])->assertOk()->assertJsonPath('data.count', 1);

        $this->assertDatabaseHas('notes', [
            'examen_id' => $this->examen->id, 'etudiant_id' => $this->etudiantA,
            'valeur' => 12.50, 'statut' => 'brouillon',
        ]);

        $this->withToken($jeton)->postJson('/api/notes/valider', [
            'examen_id' => $this->examen->id,
            'etudiant_ids' => [$this->etudiantA],
        ])->assertOk()->assertJsonPath('data.count', 1);

        $note = Note::where('examen_id', $this->examen->id)->where('etudiant_id', $this->etudiantA)->firstOrFail();
        $this->assertSame('valide', $note->statut);
        $this->assertNotNull($note->validated_at);
    }

    public function test_une_absence_est_explicite_et_ne_devient_pas_un_zero(): void
    {
        $this->withToken($this->connexion('enseignant@example.com'))
            ->postJson('/api/notes', [
                'examen_id' => $this->examen->id,
                'notes' => [['etudiant_id' => $this->etudiantB, 'valeur' => null, 'absence' => true]],
            ])
            ->assertOk();

        $note = Note::where('examen_id', $this->examen->id)->where('etudiant_id', $this->etudiantB)->firstOrFail();
        $this->assertTrue((bool) $note->absence);
        $this->assertNull($note->valeur);
    }

    public function test_la_saisie_recupere_les_notes_sous_forme_de_liste(): void
    {
        $examen = Examen::whereHas('notes')->firstOrFail();

        $reponse = $this->withToken($this->connexion('admin@example.com'))
            ->getJson("/api/examens/{$examen->id}/etudiants")
            ->assertOk();

        $notes = $reponse->json('data.notes');

        $this->assertIsArray($notes);
        $this->assertNotEmpty($notes);
        $this->assertSame(range(0, count($notes) - 1), array_keys($notes));
        $this->assertArrayHasKey('etudiant_id', $notes[0]);
    }

    public function test_un_etudiant_ne_peut_pas_saisir_les_notes_des_autres(): void
    {
        $this->withToken($this->connexion('etudiant@example.com'))
            ->postJson('/api/notes', [
                'examen_id' => $this->examen->id,
                'notes' => [['etudiant_id' => $this->etudiantB, 'valeur' => 15]],
            ])
            ->assertForbidden();
    }

    public function test_un_etudiant_recupere_uniquement_ses_resultats_publies(): void
    {
        $reponse = $this->withToken($this->connexion('etudiant@example.com'))
            ->getJson('/api/resultats/mes-resultats')
            ->assertOk();

        $reponse->assertJsonPath('success', true)
            ->assertJsonPath('data.disponible', true)
            ->assertJsonStructure(['data' => ['disponible', 'inscription', 'donnees' => ['modules', 'moyenne_generale'], 'mention', 'decision_finale']]);
    }

    private function connexion(string $email): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'Demo@1234'])->json('data.token');
    }
}
