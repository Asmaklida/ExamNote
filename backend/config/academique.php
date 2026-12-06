<?php

return [
    /*
     * Règles académiques de démonstration.
     * Ces valeurs sont volontairement centralisées : une modification ici
     * impacte tous les calculs (services) sans toucher aux contrôleurs.
     */
    'notes' => [
        'minimum' => 0,
        'maximum' => 20,
        'precision_affichage' => 2,
        // Une absence validée est explicitement enregistrée et compte 0/20.
        'absence_compte_zero' => true,
    ],

    'seuils' => [
        'admis' => 10,
        'rattrapage' => 8,
        'module_obligatoire' => 5,
    ],

    'mentions' => [
        ['minimum' => 16, 'libelle' => 'Très bien'],
        ['minimum' => 14, 'libelle' => 'Bien'],
        ['minimum' => 12, 'libelle' => 'Assez bien'],
        ['minimum' => 10, 'libelle' => 'Passable'],
    ],

    'rattrapage' => [
        // Une note de rattrapage validée remplace la note normale du même
        // module et du même type d'examen (elle ne s'ajoute jamais).
        'remplace_note_normale' => true,
    ],

    'decisions' => [
        'admis' => 'Admis',
        'rattrapage' => 'Rattrapage',
        'ajourne' => 'Ajourné',
        'incomplet' => 'Résultat incomplet',
    ],

    'statuts' => [
        'note_brouillon' => 'brouillon',
        'note_valide' => 'valide',
        'session_brouillon' => 'brouillon',
        'session_en_cours' => 'en_cours',
        'session_valide' => 'valide',
        'session_publie' => 'publie',
    ],
];
