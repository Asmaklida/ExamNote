<?php

namespace App\Exports;

use App\Services\ResultatService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReleveExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        protected int $etudiantId,
        protected ResultatService $resultats
    ) {}

    public function headings(): array
    {
        return ['Matricule', 'Nom', 'Prénom', 'Filière', 'Semestre', 'Année universitaire',
            'Module', 'Code', 'Coefficient', 'Moyenne /20'];
    }

    public function array(): array
    {
        $etudiant = \App\Models\Etudiant::with('user')->findOrFail($this->etudiantId);
        $resultat = $this->resultats->resultatPourEtudiant($etudiant);
        $lignes = [];

        foreach ($resultat['donnees']['modules'] ?? [] as $module) {
            $lignes[] = [
                $resultat['donnees']['matricule'],
                $resultat['donnees']['nom'],
                $resultat['donnees']['prenom'],
                $resultat['inscription']['filiere'] ?? '',
                $resultat['inscription']['semestre'] ?? '',
                $resultat['inscription']['annee_universitaire'] ?? '',
                $module['nom'],
                $module['code'],
                $module['coefficient'],
                $module['moyenne'] ?? 'Résultat incomplet',
            ];
        }

        $lignes[] = ['', '', '', '', '', '', 'MOYENNE GÉNÉRALE', '', '', $resultat['donnees']['moyenne_generale'] ?? 'Résultat incomplet'];
        $lignes[] = ['', '', '', '', '', '', 'MENTION', '', '', $resultat['mention'] ?? ''];
        $lignes[] = ['', '', '', '', '', '', 'DÉCISION FINALE', '', '', $resultat['decision_finale'] ?? ''];

        return $lignes;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
