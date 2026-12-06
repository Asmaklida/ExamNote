# ExamNote — Exam & Grade Management System

Application complete de gestion des examens, des notes, des moyennes et des délibérations, avec une interface **entièrement en français** et une API Laravel sécurisée.

Le projet est composé de :

- `backend/` : API REST Laravel 10 + Sanctum, MySQL/MariaDB, Eloquent, Form Requests, Policies, services métier, exports PDF et Excel ;
- `frontend/` : application React 18 (Vite), Tailwind CSS, React Router, Axios, Lucide, Recharts, Context API ;
- `docs/` : cahier des charges, architecture, base de données, API, guide utilisateur et règles académiques ;
- `TASKS.md` : suivi des neuf phases de réalisation.

Aucune donnée fictive n’est câblée dans l’interface : **tous les tableaux de bord, graphiques, relevés et procès-verbaux sont calculés à partir de la base de données**.

---

## 1. Stack et versions

| Couche | Technologie | Version |
| --- | --- | --- |
| Backend | PHP / Laravel | 8.1 / Laravel 10.50 |
| Authentification | Laravel Sanctum (Bearer token) | ^3.3 |
| Base de données | MySQL / MariaDB | testé sur MariaDB 10.4 |
| Frontend | React / Vite | 18.3 / Vite 5.4 |
| Styles | Tailwind CSS | 3.4 |
| Graphiques | Recharts | 2.13 |
| Tests backend | PHPUnit (via `artisan test`) | 10 |
| Tests frontend | Vitest + Testing Library | 2.1 |
| Exports | maatwebsite/excel + dompdf | ^3.1 / ^2.2 |

> Laravel 10 a été retenu volontairement : le PHP local est en 8.1, alors que Laravel 11 exige PHP 8.2.

---

## 2. Prérequis

- PHP ≥ 8.1 avec les extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `dom` ;
- Composer 2 ;
- Node.js ≥ 18 et npm ;
- MySQL ou MariaDB ;
- Extension PHP `gd` recommandée pour DomPDF. Elle est absente de l’installation locale : l’installation des dépendances utilise donc `--ignore-platform-req=ext-gd`. En production, installez `gd` et retirez cet ajustement.

---

## 3. Installation locale

### 3.1 Backend

```powershell
cd backend
composer install --ignore-platform-req=ext-gd
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8000
```

L’API est alors disponible sur `http://127.0.0.1:8000/api`.

**Base isolée utilisée pendant le développement :** port `3308`, base `examflow`, utilisateur `root`, mot de passe `Demo@1234`. Cette instance est distincte de l’instance XAMPP existante sur le port `3307`, qui n’a pas été modifiée. Si vous utilisez votre propre MySQL, adaptez `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `backend/.env`.

Pour démarrer l’instance isolée sur cette machine, la lancer comme **tâche planifiée Windows** afin qu’elle survive à la fermeture du terminal :

```powershell
$name = 'ExamNote-MySQL-3308'
$a = New-ScheduledTaskAction -Execute 'C:\xampp\mysql\bin\mysqld.exe' -Argument '--defaults-file=C:\Users\esta\AppData\Local\Temp\opencode\examflow-mysql\my.ini --basedir=C:/xampp/mysql --port=3308' -WorkingDirectory 'C:\Users\esta\AppData\Local\Temp\opencode\examflow-mysql'
Register-ScheduledTask -TaskName $name -Action $a -Force | Out-Null
Start-ScheduledTask -TaskName $name
```

Un simple `mysqld.exe ... --port=3308` lancé depuis un terminal reste attaché à la session et s’arrête avec elle. La même approche est utilisée sur cette machine pour `ExamNote-Backend-8000` (`php.exe artisan serve --host=127.0.0.1 --port=8000`) et `ExamNote-Frontend-5173` (`node.exe node_modules/vite/bin/vite.js --host 127.0.0.1`) : les trois tâches planifiées démarrent automatiquement les services et restent actives après la fermeture du terminal.

### 3.2 Frontend

```powershell
cd frontend
npm install
cp .env.example .env
npm run dev
```

L’interface est disponible sur `http://localhost:5173`. La variable `VITE_API_URL` du frontend doit pointer vers `http://localhost:8000/api`.

### 3.3 Données de démonstration

Le seeder crée 49 comptes (1 administrateur, 5 enseignants, 3 jurys, 40 étudiants), 3 filières, 12 modules, 2 semestres, l’année 2026-2027, 25 examens, 169 notes, 3 sessions de délibération et 28 délibérations. Une session est publiée afin de pouvoir consulter immédiatement un relevé étudiant.

La page de connexion (« Welcome Back ») affiche ces quatre rôles ; un clic préremplit l’identifiant et le mot de passe, puis le formulaire s’adapte au rôle choisi.

| Rôle affiché | Description | E-mail | Mot de passe |
| --- | --- | --- | --- |
| Admin | Gestion complète du système. | `admin@example.com` | `Demo@1234` |
| Enseignant | Gestion des examens et saisie des notes. | `enseignant@example.com` | `Demo@1234` |
| Jury | Consultation et validation des résultats. | `jury@example.com` | `Demo@1234` |
| Étudiant (Student) | Consultation des notes, examens et résultats. | `etudiant@example.com` | `Demo@1234` |

> Ces comptes sont réservés au développement local. Le mot de passe de démonstration ne doit jamais être déployé en production. Il n’existe aucun formulaire d’inscription publique : les comptes sont créés par l’administrateur.

---

## 4. Rôles et droits

| Fonction | Administrateur | Enseignant | Jury | Étudiant |
| --- | :---: | :---: | :---: | :---: |
| CRUD des référentiels et utilisateurs | ✓ | — | — | — |
| Créer des examens / affecter des modules | ✓ | — | — | — |
| Saisir, valider et modifier ses notes | ✓ | ✓ (ses modules) | — | — |
| Préparer une session de délibération | ✓ | — | ✓ | — |
| Modifier une décision avec justification | ✓ | — | ✓ | — |
| Valider et publier les résultats | ✓ | — | ✓ | — |
| Consulter ses résultats publiés | — | — | — | ✓ |
| Exporter relevés et procès-verbaux | ✓ | — | ✓ | ✓ (son relevé) |

Le contrôle d’accès est appliqué **deux fois** : `ProtectedRoute` et la configuration de navigation dans le frontend, puis les middlewares `auth:sanctum`, `role:...`, `actif` et les policies dans le backend. Le frontend n’est jamais une source de sécurité : l’API refuse les requêtes non autorisées avec 401 ou 403.

---

## 5. Règles académiques

- Les notes sont comprises entre **0 et 20** ; une absence est enregistrée explicitement (`absence = true`, `valeur = null`) et compte 0/20 une fois validée.
- Une moyenne n’est calculée que si **toutes les notes exigées sont validées**. Sinon, le résultat est `incomplet` et la moyenne vaut `null` — jamais zéro.
- Une note de rattrapage validée **remplace** la note normale du même module ; elle ne s’ajoute pas (pas de double comptage).
- Décisions proposées : `admis` ≥ 10, `rattrapage` ≥ 8, `ajourne` < 8, avec règle de module obligatoire à 5.
- Mentions : ≥ 16 Très bien, ≥ 14 Bien, ≥ 12 Assez bien, ≥ 10 Passable.
- Toute décision modifiée par le jury doit être justifiée. Les résultats incomplets ne peuvent pas être validés.
- Après publication, une session est **figée** : préparation, modification et publication sont refusées. Une décision validée ne peut être rouverte que par l’administrateur et uniquement avant publication.

Toutes ces valeurs sont centralisées dans `backend/config/academique.php`.

---

## 6. Commandes utiles

```powershell
# Backend : tests
cd backend
php artisan test

# Frontend : tests, lint, build
cd frontend
npm test
npm run lint
npm run build
```

Le jeu de tests couvre l’authentification, le verrouillage des comptes, les rôles, les CRUD, la pagination, les tableaux de bord par rôle, les notes (bornes 0–20, absence, brouillon/validation, format de liste renvoyé à la saisie), les calculs de moyennes, le rattrapage, les délibérations, la publication figée, les accès étudiants et les exports.

---

## 7. Format de l’API

Toutes les réponses suivent le même contrat :

```json
{ "success": true, "message": "Connexion réussie.", "data": { } }
```

En cas d’erreur :

```json
{ "success": false, "message": "Les données saisies sont invalides.", "errors": { "email": ["..."] } }
```

Les listes paginées exposent `data.data`, `data.current_page`, `data.last_page`, `data.per_page` et `data.total`. L’authentification se fait avec l’en-tête `Authorization: Bearer <token>` obtenu via `POST /api/login`. La route de connexion est limitée à 5 tentatives par minute (`throttle:5,1`).

La liste complète des endpoints est dans [`docs/04-api.md`](docs/04-api.md).

---

## 8. Exports

- **Relevé de notes** : PDF ou Excel, généré depuis les notes validées et la décision publiée de l’étudiant sélectionné ;
- **Procès-verbal** : PDF ou Excel, généré depuis une session de délibération avec les décisions proposées et finales.

Ces documents sont produits à la volée par `ReleveExport`, `ProcesVerbalExport` et les vues Blade `pdf/releve` et `pdf/proces-verbal`. Aucun identifiant n’est figé dans l’interface : l’utilisateur choisit la session ou l’étudiant à exporter.

---

## 9. Documentation détaillée

- [Cahier des charges](docs/01-cahier-des-charges.md)
- [Architecture et diagrammes](docs/02-architecture.md)
- [Base de données](docs/03-base-de-donnees.md)
- [API REST](docs/04-api.md)
- [Guide utilisateur](docs/05-guide-utilisateur.md)
- [Règles académiques et calculs](docs/06-regles-academiques.md)

---

## 10. Notes de déploiement

- Générez une nouvelle `APP_KEY` et désactivez `APP_DEBUG` en production.
- Remplacez tous les mots de passe de démonstration.
- Installez l’extension `gd` et réactivez les vérifications de sécurité Composer (`config.policy.advisories.block` est désactivé localement pour contourner un advisory bloquant l’installation ; ce choix doit être revu en production).
- Configurez `SANCTUM_STATEFUL_DOMAINS`, HTTPS, CORS et une politique de sauvegardes de la base.
