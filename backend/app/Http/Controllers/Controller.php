<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\ValidationException;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Recherche, tri et pagination serveur réutilisables.
     * Les colonnes de tri sont explicitement autorisées (pas d'injection SQL).
     */
    protected function liste(
        Request $request,
        Builder $query,
        array $searchable = [],
        array $sortables = ['id', 'created_at'],
        string $defaut = 'id'
    ): LengthAwarePaginator {
        $recherche = trim((string) $request->query('q', ''));

        if ($recherche !== '' && ! empty($searchable)) {
            $query->where(function (Builder $q) use ($searchable, $recherche) {
                foreach ($searchable as $index => $colonne) {
                    $methode = $index === 0 ? 'where' : 'orWhere';
                    $q->{$methode}($colonne, 'like', '%'.$recherche.'%');
                }
            });
        }

        $tri = (string) $request->query('tri', $defaut);
        if (! in_array($tri, $sortables, true)) {
            $tri = $defaut;
        }
        $ordre = strtolower((string) $request->query('ordre', 'desc')) === 'asc' ? 'asc' : 'desc';

        $parPage = (int) $request->query('per_page', 15);
        $parPage = max(1, min(100, $parPage));

        return $query->orderBy($tri, $ordre)->paginate($parPage);
    }

    /** Empêche la suppression d'un enregistrement référencé par l'historique. */
    protected function verifierSuppression(string $relation, int $count, string $entite): void
    {
        if ($count > 0) {
            throw ValidationException::withMessages([
                'suppression' => 'Impossible de supprimer cet enregistrement : il est référencé par '.$count.' '.$entite.'.',
            ]);
        }
    }
}
