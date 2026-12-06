<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Base de CRUD REST simple. Les contrôleurs métier plus complexes
 * (notes, délibérations, examens) étendent directement Controller.
 */
abstract class CrudController extends Controller
{
    protected string $model;
    protected string $requestClass;
    protected string $resourceClass;
    protected array $relations = [];
    /** Relations qui interdisent la suppression si elles contiennent des données. */
    protected array $blockingRelations = [];
    protected array $searchable = [];
    protected array $sortables = ['id', 'created_at'];
    protected string $triDefaut = 'id';

    public function index(Request $request)
    {
        $query = $this->model::with($this->relations);

        return ApiResponse::paginate(
            $this->liste($request, $query, $this->searchable, $this->sortables, $this->triDefaut),
            $this->resourceClass
        );
    }

    public function store(Request $request)
    {
        $donnees = app($this->requestClass)->validated();
        $entite = $this->model::create($donnees);

        return ApiResponse::success(
            new $this->resourceClass($entite->loadMissing($this->relations)),
            'Enregistrement créé avec succès.',
            201
        );
    }

    public function show(int $id)
    {
        $entite = $this->model::with($this->relations)->findOrFail($id);

        return ApiResponse::success(new $this->resourceClass($entite));
    }

    public function update(Request $request, int $id)
    {
        $entite = $this->model::findOrFail($id);
        $donnees = app($this->requestClass)->validated();
        $entite->update($donnees);

        return ApiResponse::success(
            new $this->resourceClass($entite->loadMissing($this->relations)),
            'Enregistrement mis à jour avec succès.'
        );
    }

    public function destroy(int $id)
    {
        $entite = $this->model::findOrFail($id);

        foreach ($this->blockingRelations as $relation) {
            $count = $entite->{$relation}()->count();
            $this->verifierSuppression($relation, $count, $relation);
        }

        $entite->delete();

        return ApiResponse::success(null, 'Enregistrement supprimé avec succès.');
    }
}
