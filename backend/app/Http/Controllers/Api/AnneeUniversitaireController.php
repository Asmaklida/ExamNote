<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\AnneeUniversitaireRequest;
use App\Http\Resources\AnneeUniversitaireResource;
use App\Models\AnneeUniversitaire;
use Illuminate\Http\Request;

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
        if ($request->boolean('is_active')) {
            AnneeUniversitaire::query()->update(['is_active' => false]);
        }

        return parent::store($request);
    }

    public function update(Request $request, int $id)
    {
        if ($request->boolean('is_active')) {
            AnneeUniversitaire::query()->update(['is_active' => false]);
        }

        return parent::update($request, $id);
    }
}
