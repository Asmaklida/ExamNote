<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\AnneeUniversitaireRequest;
use App\Http\Resources\AnneeUniversitaireResource;
use App\Models\AnneeUniversitaire;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnneeUniversitaireController extends CrudController
{
    protected string $model = AnneeUniversitaire::class;
    protected string $requestClass = AnneeUniversitaireRequest::class;
    protected string $resourceClass = AnneeUniversitaireResource::class;
    protected array $blockingRelations = ['inscriptions', 'affectations'];
    protected array $searchable = ['libelle'];
    protected array $sortables = ['id', 'libelle', 'date_debut'];
    protected string $triDefaut = 'date_debut';

    public function store(Request $request)
    {
        // Valider avant toute désactivation : une requête invalide ne doit pas
        // laisser le système sans année active.
        $donnees = app(AnneeUniversitaireRequest::class)->validated();

        $annee = DB::transaction(function () use ($donnees) {
            if (! empty($donnees['is_active'])) {
                AnneeUniversitaire::query()->update(['is_active' => false]);
            }

            return AnneeUniversitaire::create($donnees);
        });

        return ApiResponse::success(
            new AnneeUniversitaireResource($annee->loadMissing($this->relations)),
            'Enregistrement créé avec succès.',
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $donnees = app(AnneeUniversitaireRequest::class)->validated();
        $annee = AnneeUniversitaire::findOrFail($id);

        DB::transaction(function () use ($donnees, $annee) {
            if (! empty($donnees['is_active'])) {
                // On n'inclut pas l'année courante dans la désactivation.
                AnneeUniversitaire::where('id', '!=', $annee->id)->update(['is_active' => false]);
            }

            $annee->update($donnees);
        });

        return ApiResponse::success(
            new AnneeUniversitaireResource($annee->refresh()->loadMissing($this->relations)),
            'Enregistrement mis à jour avec succès.'
        );
    }
}
