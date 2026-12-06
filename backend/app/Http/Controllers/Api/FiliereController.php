<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\FiliereRequest;
use App\Http\Resources\FiliereResource;
use App\Models\Filiere;

class FiliereController extends CrudController
{
    protected string $model = Filiere::class;
    protected string $requestClass = FiliereRequest::class;
    protected string $resourceClass = FiliereResource::class;
    protected array $relations = ['modules'];
    protected array $blockingRelations = ['modules', 'inscriptions', 'sessionsDeliberation'];
    protected array $searchable = ['nom', 'code'];
    protected array $sortables = ['id', 'nom', 'code', 'created_at'];
    protected string $triDefaut = 'nom';
}
