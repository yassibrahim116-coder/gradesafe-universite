<?php

return [
    'roles' => [
        'admin' => 'Administrateur',
        'scolarite' => 'Scolarité',
        'enseignant' => 'Enseignant',
        'etudiant' => 'Étudiant',
    ],

    'levels' => [
        'L1' => ['label' => 'Licence 1', 'semesters' => ['S1', 'S2']],
        'L2' => ['label' => 'Licence 2', 'semesters' => ['S3', 'S4']],
        'L3' => ['label' => 'Licence 3', 'semesters' => ['S5', 'S6']],
        'M1' => ['label' => 'Master 1', 'semesters' => ['S7', 'S8']],
        'M2' => ['label' => 'Master 2', 'semesters' => ['S9', 'S10']],
    ],

    'semesters' => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6', 'S7', 'S8', 'S9', 'S10'],
    'cycles' => ['Licence', 'Master', 'Ingénieur', 'DUT'],
    'titles' => ['M.', 'Mme', 'Dr.', 'Pr.'],
    'days' => [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'],
    'slot_types' => ['CM' => 'Cours magistral', 'TD' => 'Travaux dirigés', 'TP' => 'Travaux pratiques'],

    // Moyenne d'une matière = cc * weights.cc + examen * weights.exam
    'weights' => ['cc' => 0.5, 'exam' => 0.5],
    'pass_mark' => 10,

    'auto_approve' => (bool) env('AUTO_APPROVE_REGISTRATIONS', true),
    'admin_registration_code' => env('ADMIN_REGISTRATION_CODE', 'UAHB-ADMIN-2026'),

    // Valeurs par défaut, modifiables dans Paramètres (table settings)
    'defaults' => [
        'university_name' => 'Université UAHB',
        'university_short' => 'UAHB',
        'academic_year' => env('ACADEMIC_YEAR', '2026-2027'),
        'address' => 'Dakar, Sénégal',
        'phone' => '',
        'email' => 'scolarite@gradesafe.local',
        'city' => 'Dakar',
        'director_title' => 'Le Recteur',
        'director_name' => '',
        'registrar_title' => 'Le Chef de la Scolarité',
        'registrar_name' => '',
    ],
];
