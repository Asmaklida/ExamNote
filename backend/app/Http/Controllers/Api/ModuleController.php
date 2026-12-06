<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ModuleRequest;
use App\Http\Resources\ModuleResource;
use App\Models\Module;

class ModuleController extends CrudController
{
    protected string $model = Module::class;
    protected string $requestClass = ModuleRequest::class;
    protected string $resourceClass = ModuleResource::class;
    protected array $relations = ['filiere', 'semestre'];
    protected array $blockingRelations = ['affectations'];
    protected array $searchable = ['nom', 'code'];
    protected array $sortables = ['id', 'nom', 'code', 'coefficient'];
    protected string $triDefaut = 'code';

    public function destroy(int $id)
    {
        $module = Module::findOrFail($id);
        $this->verifierSuppression('affectations', $module->affectations()->count(), 'affectations');

        return parent::destroy($id);
    }
}
