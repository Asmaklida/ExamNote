<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_la_progression_de_saisie_compte_les_etudiants_inscrits(): void
    {
        $reponse = $this->withToken($this->connexion('admin@example.com'))
            ->getJson('/api/dashboard')
            ->assertOk();

        $progression = $reponse->json('data.graphiques.progression_saisie');

        $this->assertNotEmpty($progression);
        $this->assertGreaterThan(0, $progression[0]['total']);
        $this->assertGreaterThan(0, $progression[0]['validees']);
        $this->assertLessThanOrEqual($progression[0]['total'], $progression[0]['validees']);
    }

    public function test_le_tableau_de_bord_du_jury_utilise_les_decisions_de_ses_sessions(): void
    {
        $donnees = $this->withToken($this->connexion('jury@example.com'))
            ->getJson('/api/dashboard')
            ->assertOk()
            ->json('data');

        $this->assertGreaterThan(0, $donnees['statistiques']['etudiants_a_deliberer']);
        $this->assertNotEmpty($donnees['sessions']);
        $this->assertSame(
            $donnees['statistiques']['admis'] + $donnees['statistiques']['rattrapage'] + $donnees['statistiques']['ajournes'],
            collect($donnees['graphiques']['decisions'])->sum('total')
        );
    }

    public function test_le_tableau_de_bord_etudiant_affiche_un_resultat_publie(): void
    {
        $donnees = $this->withToken($this->connexion('etudiant@example.com'))
            ->getJson('/api/dashboard')
            ->assertOk()
            ->json('data');

        $this->assertTrue($donnees['resultat']['disponible']);
        $this->assertNotNull($donnees['resultat']['donnees']['moyenne_generale']);
        $this->assertNotEmpty($donnees['graphiques']['performances']);
    }

    private function connexion(string $email): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'Demo@1234'])->json('data.token');
    }
}
