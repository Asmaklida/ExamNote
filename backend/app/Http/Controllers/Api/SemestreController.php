<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SemestreRequest;
use App\Http\Resources\SemestreResource;
use App\Models\Semestre;

class SemestreController extends CrudController
{
    protected string $model = Semestre::class;
    protected string $requestClass = SemestreRequest::class;
    protected string $resourceClass = SemestreResource::class;
    protected array $blockingRelations = ['modules', 'inscriptions'];
    protected array $searchable = ['nom'];
    protected array $sortables = ['id', 'numero', 'nom'];
    protected string $triDefaut = 'numero';
}
