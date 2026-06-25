# EduLib — Semaine 1 — Foundations (Laravel + Flutter) + Auth Sanctum

Objectif: à la fin de la semaine, tu as **2 applications qui tournent** (API + mobile) et une **auth de bout-en-bout** (Flutter → Laravel), avec un profil stagiaire qui contient `division` + `year`.

## Comment utiliser les guides (règle du cours)
- Le dossier `docs/guide_semaines/` contient **4 fichiers** (`semaine1.md` → `semaine4.md`).
- Tu termines la semaine N (critères d’acceptation OK) avant de commencer la semaine N+1.
- À chaque étape:
  - tu exécutes la commande
  - tu compares le résultat avec “Résultat attendu”
  - si c’est KO, tu appliques “Stop (si KO)” et tu corriges avant d’avancer.

## Livrables (fin de semaine)
- Backend Laravel initialisé + migrations + seed (1 directeur + 3 stagiaires)
- Flutter initialisé + navigation minimale
- Auth end-to-end (Register/Login/Me/Logout)
- Liste des routes API (`php artisan route:list`) copiée dans votre rendu

## Checkpoint “GO / NO-GO”
- **GO** si:
  - `php artisan serve` démarre sans erreur
  - `php artisan migrate --seed` passe
  - Flutter lance l’app (`flutter run`)
  - Login → token → `/api/me` renvoie `division` + `year`
- **NO-GO** si:
  - DB instable / migrations cassées
  - token non stocké
  - l’app dépend d’un fichier local non partagé

---

## Routine obligatoire (à chaque séance)

### Avant de commencer (5 min)
- Lancer MySQL
- Lancer l’API
- Lancer Flutter

### Fin de séance (10 min)
- 1 commit propre
- Vérifier:
  - API démarre
  - Flutter démarre
  - DB accessible
- Noter:
  - ce qui marche
  - ce qui est cassé
  - prochaine étape

### GO / NO-GO (avant de montrer)
- **GO**: parcours principal fait 2 fois sans bug
- **NO-GO**: “ça marche uniquement sur ma machine”

---

## Séance 1 (Jour 1) — Setup machine + conventions de projet

### 1) Préparer l’environnement (sans sauter d’étapes)

#### 1.1 Vérifier les outils (PowerShell)
```powershell
php -v
composer -V
mysql --version
flutter --version
flutter doctor
java -version
```

Résultat attendu:
- les commandes répondent
- `flutter doctor` n’a pas d’erreurs bloquantes

Stop (si KO):
- tu corriges l’installation/le PATH avant d’aller plus loin

#### 1.2 Vérifier MySQL (accès)
```powershell
mysql -u root -p
```
Puis:
```sql
SHOW DATABASES;
```

Résultat attendu:
- tu arrives sur un prompt MySQL

#### 1.3 Créer la base
```sql
CREATE DATABASE edulib;
```

### 2) Vérifier l’arborescence
Dans `EduLib/`:
- `edulib_api/`
- `edulib_app/`

### 3) Conventions minimales (à respecter toute l’année)

#### Erreurs JSON
Format unique:
```json
{ "message": "..." }
```

#### Nommage
- tables au pluriel (`users`, `contents`)
- endpoints au pluriel (`/api/contents`)

#### Rôles
- `trainee`
- `director`

### 4) Validation séance 1
- Un camarade peut ouvrir le projet et comprendre:
  - où est l’API
  - où est le mobile
  - quelle DB est utilisée

---

## Séance 2 (Jour 2) — Laravel: DB + modèles + Sanctum

### 1) Initialiser Laravel (si pas fait)
Dans `edulib_api/`:
```powershell
composer install
cp .env.example .env
php artisan key:generate
```

### 2) Configurer la DB
Dans `edulib_api/.env`:
- `DB_DATABASE=edulib`
- `DB_USERNAME=...`
- `DB_PASSWORD=...`

Résultat attendu:
- l’API peut se connecter à MySQL

### 3) Migrations à créer (MVP)
- `users`: `email`, `password`, `role`, `division`, `year`

#### Schéma `users` (référence claire)
- `email` unique
- `password` hashé
- `role`: `trainee|director`
- `division`: `dev|business|health`
- `year`: `1|2`

### 4) Seed obligatoire
- 1 directeur
- 3 stagiaires (1 par division)

Résultat attendu:
- après seed, il existe au moins 4 users en DB

### 5) Installer/configurer Sanctum
But: obtenir des tokens et sécuriser les routes.

### 6) Endpoints auth à avoir en fin de séance
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/me`
- `POST /api/auth/logout`

#### Contrat API Auth (à implémenter exactement)

Règles:
- tout renvoie du JSON
- erreurs:
  - 401 = pas authentifié
  - 403 = pas autorisé
  - 404 = ressource inexistante

`POST /api/auth/register`
- Body: `name`, `email`, `password`, `division`, `year`
- Résultat attendu: `token` + `user`

`POST /api/auth/login`
- Body: `email`, `password`
- Résultat attendu: `token` + `user`

`GET /api/me`
- Header: `Authorization: Bearer <token>`

`POST /api/auth/logout`
- Header: `Authorization: Bearer <token>`

### 7) Commandes de validation
```powershell
php artisan migrate --seed
php artisan route:list
php artisan serve
```

### 8) Validation séance 2
- `php artisan migrate --seed` passe.
- `route:list` montre les routes d’auth.

---

## Séance 3 (Jour 3) — Flutter: UI auth + token + /me

### 1) Écrans Flutter à créer
- Register (avec champs `division` + `year`)
- Login
- Profil (affiche `/api/me`)

### 2) Stocker le token
- Stockage sécurisé (secure storage)

Résultat attendu:
- l’app conserve le token après redémarrage

### 3) Test minimal
Scénario:
1. Register stagiaire
2. Login
3. Appel `/api/me` et affichage de `division` + `year`

### 4) Validation séance 3
- Sans token: `/api/me` échoue (401)
- Avec token: `/api/me` répond

---

## Séance 4 (Jour 4) — RBAC minimal (roles)

### 1) Mettre en place la protection côté API
Objectif:
- les routes `director/*` accessibles seulement au rôle `director`
- les routes “stagiaire” seulement pour `trainee`

### 2) Test manuel RBAC (obligatoire)
- Se connecter en tant que stagiaire → appeler une route directeur → **403**
- Se connecter en tant que directeur → OK

### 3) Validation séance 4
- 401/403 cohérents (pas des 500)

---

## Séance 5 (Jour 5) — Stabilisation

### 1) Tests manuels documentés
Écrire une checklist dans votre rendu:
- mauvais mot de passe
- email inconnu
- token absent
- token invalide

### 2) Qualité minimale
- réponses JSON cohérentes
- messages d’erreur lisibles côté Flutter

### 3) Critères d’acceptation (fin semaine 1)
- Un stagiaire se connecte depuis Flutter
- `division` et `year` sont enregistrés et renvoyés par `/api/me`
- Le seed directeur existe
