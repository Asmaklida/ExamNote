<?php

namespace Tests\Feature;

use App\Models\Filiere;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_un_administrateur_creer_une_filiere(): void
    {
        $this->withToken($this->connexionAdmin())
            ->postJson('/api/filieres', [
                'nom' => 'Intelligence artificielle',
                'code' => 'IA',
                'description' => 'Nouvelle formation.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'IA');

        $this->assertDatabaseHas('filieres', ['code' => 'IA']);
    }

    public function test_le_code_dune_filiere_est_unique(): void
    {
        $this->withToken($this->connexionAdmin())
            ->postJson('/api/filieres', ['nom' => 'Doublon', 'code' => 'DD'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }

    public function test_une_filiere_avec_modules_ne_peut_pas_etre_supprimee(): void
    {
        $filiere = Filiere::where('code', 'DD')->firstOrFail();

        $this->withToken($this->connexionAdmin())
            ->deleteJson('/api/filieres/'.$filiere->id)
            ->assertUnprocessable();

        $this->assertDatabaseHas('filieres', ['id' => $filiere->id]);
    }

    public function test_un_utilisateur_peut_etre_desactive_sans_supprimer_son_profil(): void
    {
        $user = User::where('email', 'enseignant@example.com')->firstOrFail();

        $this->withToken($this->connexionAdmin())
            ->postJson('/api/utilisateurs/'.$user->id.'/toggle-active')
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => false]);
        $this->assertDatabaseHas('enseignants', ['user_id' => $user->id]);
    }

    public function test_un_administrateur_ne_peut_pas_desactiver_son_propre_compte(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->withToken($this->connexionAdmin())
            ->postJson('/api/utilisateurs/'.$admin->id.'/toggle-active')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('is_active');
    }

    public function test_la_pagination_est_normalisee(): void
    {
        $reponse = $this->withToken($this->connexionAdmin())
            ->getJson('/api/etudiants?per_page=5')
            ->assertOk();

        $reponse->assertJsonStructure(['success', 'data' => ['data', 'current_page', 'last_page', 'per_page', 'total']]);
        $this->assertCount(5, $reponse->json('data.data'));
    }

    private function connexionAdmin(): string
    {
        return $this->postJson('/api/login', ['email' => 'admin@example.com', 'password' => 'Demo@1234'])
            ->json('data.token');
    }
}
