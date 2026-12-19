<?php

/*
 * Programme : code filière => semestre => [ nom du module => [ matière => coefficient ] ]
 * Les codes de modules/matières sont générés par le seeder (ex. GI-101, GI-101-A).
 */
return [
    'GI' => [
        'S1' => [
            'Algorithmique et programmation I' => ['Algorithmique' => 2, 'Programmation en C' => 2],
            'Mathématiques pour l\'informatique' => ['Analyse I' => 2, 'Algèbre I' => 2],
            'Culture et communication' => ['Anglais technique' => 1, 'Expression écrite et orale' => 1],
        ],
        'S2' => [
            'Algorithmique et programmation II' => ['Structures de données' => 2, 'Programmation orientée objet' => 2],
            'Architecture des ordinateurs' => ['Architecture et assembleur' => 2, 'Systèmes logiques' => 1.5],
            'Mathématiques appliquées' => ['Analyse II' => 2, 'Probabilités' => 1.5],
        ],
        'S3' => [
            'Bases de données' => ['Modélisation Merise/UML' => 2, 'SQL et bases relationnelles' => 2],
            'Systèmes d\'exploitation' => ['Unix/Linux' => 2, 'Principes des systèmes' => 2],
            'Développement web I' => ['HTML, CSS et JavaScript' => 2, 'PHP et MySQL' => 2],
        ],
        'S4' => [
            'Réseaux informatiques' => ['Réseaux I' => 2, 'Administration réseau' => 2],
            'Génie logiciel' => ['Analyse et conception' => 2, 'Gestion de projet' => 1.5],
            'Programmation avancée' => ['Java' => 2, 'Python' => 2],
        ],
        'S5' => [
            'Développement web II' => ['Framework Laravel' => 2, 'API et services web' => 2],
            'Sécurité informatique' => ['Cryptographie' => 2, 'Sécurité des réseaux' => 2],
            'Intelligence artificielle' => ['Introduction à l\'IA' => 2, 'Fouille de données' => 2],
        ],
        'S6' => [
            'Projet de fin d\'études' => ['Projet tutoré' => 3, 'Stage en entreprise' => 3],
            'Management et entrepreneuriat' => ['Entrepreneuriat' => 1.5, 'Droit du numérique' => 1],
            'Technologies mobiles' => ['Développement Android' => 2, 'Cloud computing' => 2],
        ],
    ],
    'RT' => [
        'S1' => [
            'Fondamentaux des réseaux' => ['Introduction aux réseaux' => 2, 'Électronique numérique' => 2],
            'Mathématiques et physique' => ['Analyse I' => 2, 'Physique des signaux' => 2],
        ],
        'S2' => [
            'Télécommunications I' => ['Transmission de données' => 2, 'Systèmes de télécommunications' => 2],
            'Programmation' => ['Algorithmique' => 2, 'Programmation en C' => 2],
        ],
    ],
    'GC' => [
        'S1' => [
            'Sciences de l\'ingénieur' => ['Résistance des matériaux' => 2, 'Mécanique générale' => 2],
            'Dessin et topographie' => ['Dessin technique (DAO)' => 2, 'Topographie' => 2],
        ],
        'S2' => [
            'Matériaux de construction' => ['Béton et liants' => 2, 'Géologie appliquée' => 2],
            'Mathématiques pour l\'ingénieur' => ['Analyse II' => 2, 'Statistiques' => 1.5],
        ],
    ],
    'GE' => [
        'S1' => [
            'Électricité générale' => ['Circuits électriques' => 2, 'Électromagnétisme' => 2],
            'Mathématiques et informatique' => ['Analyse I' => 2, 'Algorithmique' => 2],
        ],
        'S2' => [
            'Électronique' => ['Électronique analogique' => 2, 'Électronique numérique' => 2],
            'Machines électriques' => ['Transformateurs' => 2, 'Machines tournantes' => 2],
        ],
    ],
    'MGT' => [
        'S1' => [
            'Fondamentaux du management' => ['Introduction au management' => 2, 'Comptabilité générale' => 2],
            'Économie' => ['Microéconomie' => 2, 'Macroéconomie' => 2],
        ],
        'S2' => [
            'Gestion de l\'entreprise' => ['Marketing' => 2, 'Gestion des ressources humaines' => 2],
            'Outils quantitatifs' => ['Statistiques descriptives' => 2, 'Mathématiques financières' => 2],
        ],
    ],
    'FC' => [
        'S1' => [
            'Comptabilité' => ['Comptabilité générale I' => 3, 'Droit commercial' => 1.5],
            'Finance de base' => ['Introduction à la finance' => 2, 'Mathématiques financières' => 2],
        ],
        'S2' => [
            'Comptabilité approfondie' => ['Comptabilité générale II' => 3, 'Analyse financière' => 2],
            'Économie et statistiques' => ['Microéconomie' => 2, 'Statistiques' => 2],
        ],
    ],
    'MAT' => [
        'S1' => [
            'Analyse et algèbre' => ['Analyse I' => 3, 'Algèbre linéaire' => 3],
            'Outils informatiques' => ['Algorithmique' => 2, 'Calcul scientifique (Python)' => 2],
        ],
        'S2' => [
            'Analyse avancée' => ['Analyse II' => 3, 'Suites et séries' => 2],
            'Probabilités et statistiques' => ['Probabilités' => 3, 'Statistiques inférentielles' => 2],
        ],
    ],
    'GL' => [
        'S7' => [
            'Architecture logicielle' => ['Architectures et microservices' => 3, 'Conception avancée (UML/DDD)' => 2],
            'DevOps et qualité' => ['Intégration continue' => 2, 'Tests et qualité logicielle' => 2],
        ],
        'S8' => [
            'Données et IA' => ['Big Data' => 3, 'Apprentissage automatique' => 3],
            'Management de projets IT' => ['Méthodes agiles' => 2, 'Gouvernance des SI' => 2],
        ],
    ],
];
