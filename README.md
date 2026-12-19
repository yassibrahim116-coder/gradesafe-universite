# GradeSafe — Plateforme universitaire (Laravel)

Application web de gestion académique, reconstruite en **Laravel 11/12** à partir des maquettes de l'atelier Backend II :
inscription par rôle, gestion des départements, filières, modules, matières, étudiants et enseignants, saisie / import /
validation des notes, bulletins, cartes d'étudiant, attestations, emploi du temps, absences, annonces, export, journal d'audit.

## Installation (Windows + XAMPP / VS Code)

Prérequis : **PHP 8.2+**, **Composer**, MySQL (XAMPP) ou SQLite.

```bash
composer install
copy .env.example .env          # (Linux/Mac : cp .env.example .env)
php artisan key:generate
# Créez la base "gradesafe_univ" dans phpMyAdmin (ou passez à SQLite, voir .env.example)
php artisan migrate --seed      # crée les tables + données de démonstration
php artisan storage:link        # photos des étudiants
php artisan serve               # http://localhost:8000
```

> Extensions PHP requises (activées par défaut dans XAMPP) : `pdo_mysql` (ou `pdo_sqlite`), `mbstring`, `fileinfo`, `openssl`.

## Comptes de démonstration (après `--seed`)

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@gradesafe.local | GradeSafe2026! |
| Scolarité | scolarite@gradesafe.local | Scolarite2026! |
| Enseignant | enseignant@gradesafe.local | Enseignant2026! |
| Étudiant | etudiant@gradesafe.local | Etudiant2026! |

**Données fournies** : 5 départements, 8 filières, 46 modules, 92 matières, 12 enseignants, 48 étudiants, notes (validées /
en attente / rejetées), emploi du temps, absences, annonces. Réinitialisation : `php artisan migrate:fresh --seed`.

## Fonctionnalités

- **Accueil → inscription** en tant qu'administrateur, enseignant ou étudiant (`/inscription`). L'inscription *administrateur*
  exige le code `ADMIN_REGISTRATION_CODE` du `.env` (sauf pour le tout premier administrateur). Avec
  `AUTO_APPROVE_REGISTRATIONS=false`, les comptes enseignant/étudiant attendent l'approbation d'un administrateur.
- **Rôles** : `admin`, `scolarite`, `enseignant`, `etudiant` (middleware `role:`), compte actif/en attente/suspendu.
- **CRUD complets** (ajout, modification, suppression avec garde-fous d'intégrité) : départements, filières, modules,
  matières, étudiants (photo, compte optionnel), enseignants, annonces, créneaux d'emploi du temps (détection de conflits
  de salle/enseignant), absences, comptes utilisateurs.
- **Notes** : saisie par matière (moyenne calculée en direct), import CSV, archivage des feuilles scannées, validation
  / rejet / remise en attente en masse, notes validées verrouillées pour l'enseignant, consultation côté étudiant.
- **Documents** (impression ou « Enregistrer en PDF » depuis le navigateur) : bulletin de notes par semestre (moyennes
  de module et de semestre, crédits, mention, décision), carte d'étudiant (recto/verso), attestation de scolarité,
  avec page publique de vérification d'authenticité.
- **Export CSV** (compatible Excel) des étudiants et des notes, **journal d'audit**, **paramètres** de l'université
  (nom, année universitaire, signataires des documents), profil et changement de mot de passe.

## Règles de calcul (modifiables dans `config/university.php`)

- Moyenne de matière = CC × 50 % + Examen × 50 %
- Moyenne de module = moyenne des matières pondérée par leurs coefficients
- Moyenne de semestre = moyenne des modules pondérée par leurs crédits ; semestre acquis si ≥ 10 (compensation)
- Seules les notes **validées** apparaissent sur les bulletins.

## Limites connues / pistes d'amélioration

- Pas de réinitialisation de mot de passe par e-mail (un administrateur peut changer un mot de passe).
- Pas d'OCR des feuilles scannées : elles sont archivées, les notes se saisissent ou s'importent.
- PDF générés par l'impression du navigateur (aucune dépendance) ; `barryvdh/laravel-dompdf` peut être ajouté pour du PDF serveur.
- Les styles utilisent Tailwind via CDN (connexion Internet nécessaire côté navigateur).

## Envoyer le projet sur GitHub

```bash
git init
git add .
git commit -m "Plateforme universitaire GradeSafe en Laravel"
git branch -M main
git remote add origin https://github.com/VOTRE_PSEUDO/VOTRE_DEPOT.git
git push -u origin main
```

Ne committez jamais le fichier `.env` (déjà ignoré par `.gitignore`).
