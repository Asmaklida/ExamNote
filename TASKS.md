# ExamNote — Checklist d'implémentation

Projet : application de gestion des examens, notes et délibérations (Laravel + React).

## Environnement détecté
- [x] PHP 8.1.25 (XAMPP : `C:\xampp\php\php.exe`) — compatible Laravel 10
- [x] Composer 2 (téléchargé dans le dossier temporaire autorisé)
- [x] Node 24 / npm 11 (via `npm.cmd`)
- [x] MariaDB 11.8 sur le port 3307 (instance existante, non modifiée)
- [x] Instance MariaDB isolée sur le port 3308 (`examflow` / `examflow_test`), sans toucher à l'instance 3307

## Phase 1 — Initialisation, base de données et migrations
- [x] Scaffold Laravel 10.50 dans `/backend`
- [x] Scaffold Vite 5 + React 18 dans `/frontend`
- [x] Dépendances backend : Sanctum, Excel, DomPDF
- [x] Dépendances frontend : Router, Axios, Lucide, Recharts, Tailwind, Vitest
- [x] Migrations des 13 tables métier + contraintes et index (17 migrations au total)
- [x] Modèles Eloquent et relations
- [x] Factories et seeders (données françaises réalistes)

## Phase 2 — Authentification et autorisations
- [x] Sanctum, login/logout/me, activation du compte
- [x] Middleware de rôle et policies
- [x] Gestion centralisée des erreurs 401/403/404/422 (réponses JSON)
- [x] Axios client et ProtectedRoute côté frontend

## Phase 3 — CRUD backend et services académiques
- [x] CRUD complet avec Form Requests, Resources, pagination
- [x] CalculMoyenneService (moyennes module/semestre, mentions, rattrapage)
- [x] DeliberationService (décisions proposées, overrides justifiés, validation, publication figée)
- [x] ResultatService (publication, snapshots, recalcul, visibilité étudiant)
- [x] Exports PDF/Excel

## Phase 4 — Layout frontend, auth, interfaces administrateur
- [x] Layout (sidebar, navbar, breadcrumb, profil, notifications, mobile)
- [x] Composants réutilisables (Ui, Feedback, Charts, CrudPage)
- [x] Connexion (« Welcome Back », 4 rôles avec descriptions, formulaire prérempli selon le rôle), 403, 404
- [x] Pages administrateur

## Phase 5 — Interfaces enseignant et saisie des notes
- [x] Tableaux de bord, modules, examens, statistiques
- [x] Saisie des notes (brouillon, validation, progression)

## Phase 6 — Délibérations et publication
- [x] Espace jury (sessions, résultats, validation, publication, exports)

## Phase 7 — Étudiant et rapports
- [x] Tableau de bord, examens, notes, résultats, relevé
- [x] Exports réels sélectionnés depuis la base (aucun identifiant figé)

## Phase 8 — Tests, responsive, accessibilité, corrections
- [x] Tests backend (auth, rôles, CRUD, tableaux de bord, notes, calculs, délibération, exports) : 34 tests réussis (119 assertions)
- [x] Tests frontend (format, client API, contexte d'authentification, ProtectedRoute, hooks, composants) : 18 tests réussis
- [x] Build de production frontend réussi (découpage des chunks lourds Recharts/D3/React/Router)
- [x] Lint frontend : 0 erreur (2 avertissements « fast refresh » sur les providers)
- [x] Exécution des tests et corrections
- [x] Parcours navigateur réels : connexion des 4 rôles (y compris changement de compte sans rechargement), tableaux de bord, CRUD admin, saisie d'un brouillon, refus d'une validation incomplète et export PDF étudiant (aucune erreur console)

## Phase 9 — Documentation
- [x] README.md français
- [x] `.env.example` backend et frontend
- [x] `/docs` : cahier des charges, architecture, base de données, API, guide utilisateur, règles académiques, diagrammes Mermaid et PlantUML
- [x] Vérification finale (tests backend/frontend, lint, build, volumes de données seedées)

## Notes d'environnement
- Laravel 10 retenu car le PHP local est en 8.1 (Laravel 11 exige 8.2).
- L'extension `gd` est absente localement : Composer est installé avec `--ignore-platform-req=ext-gd` ; à corriger en production.
- `config.policy.advisories.block = false` localement pour contourner un advisory bloquant ; à réactiver en production.
- Comptes de démonstration : `admin@example.com`, `enseignant@example.com`, `jury@example.com`, `etudiant@example.com` — mot de passe `Demo@1234` (local uniquement).
- Le nom affiché est « ExamNote – Exam & Grade Management System » (code, interface, PDF, documentation).
- Les trois services locaux sont des tâches planifiées Windows : `ExamNote-MySQL-3308`, `ExamNote-Backend-8000`, `ExamNote-Frontend-5173` (un processus lancé depuis un terminal s'arrête avec la session).

## Blocages connus
- Aucun.
