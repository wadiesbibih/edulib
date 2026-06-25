# EduLib — Semaine 4 — Directeur dashboard + Login events + Push FCM obligatoire

Objectif: donner au directeur de la visibilité + envoyer une notification push à chaque login stagiaire.

## Pourquoi on fait ça (big picture)
- Le directeur doit voir **qui s’est connecté** (suivi / présence).
- La push est le signal “pro” qui prouve qu’on a un produit vivant.

Cette semaine dépend de 3 briques:
- `login_events` (DB)
- `device_tokens` (DB)
- envoi push (FCM)

## Ordre de priorité (à respecter)
1. `login_events` + dashboard directeur fonctionnel
2. Envoi push FCM sur login stagiaire

Si FCM bloque:
- documenter clairement le problème
- livrer un dashboard stable

## Livrables (fin de semaine)
- `login_events` persistants
- UI dashboard directeur
- tokens FCM collectés
- Laravel envoie push au directeur à chaque login stagiaire

## Contrat API (à implémenter exactement)

Directeur:
- `GET /api/director/trainees`
  - Résultat attendu: liste stagiaires + `last_login_at`
- `GET /api/director/trainees/{id}/activity`
  - Résultat attendu: liste des `login_events`

Devices / FCM:
- `POST /api/devices/register`
  - Body: `token`, `platform`

## Mini schéma DB (référence)

### `login_events`
- `id`
- `user_id`
- `created_at`
- (option) `device`

### `device_tokens`
- `id`
- `user_id`
- `token`
- `platform`
- `updated_at`

---

## Séance 1 (Jour 1) — Login events

### 1) À chaque login réussi
- créer `login_events`
- inclure `device/platform` si possible

Résultat attendu:
- chaque login stagiaire crée 1 ligne en DB

### 2) Validation
- un login crée une ligne DB

Stop (si KO):
- si la ligne n’est pas créée: corriger avant de continuer (sinon dashboard et push seront faux)

---

## Séance 2 (Jour 2) — Director endpoints

### Endpoints
- `GET /api/director/trainees` (liste + dernière connexion)
- `GET /api/director/trainees/{id}/activity`

### Validation
- un directeur voit les stagiaires

Résultat attendu:
- le directeur voit au minimum: email/nom, rôle, dernière connexion

---

## Séance 3 (Jour 3) — Flutter directeur

### 1) Écran dashboard
- liste des stagiaires + last login

### 2) Détail activité
- afficher login events

Résultat attendu:
- l’écran montre l’historique (même minimal)

---

## Séance 4 (Jour 4) — FCM côté Flutter

### 1) Firebase Console (préparation)
1. Créer projet Firebase `EduLib`
2. Ajouter une app Android
3. Télécharger `google-services.json`

Résultat attendu:
- tu as `google-services.json`

### 2) Placement du fichier
- copier `google-services.json` dans:
  - `edulib_app/android/app/google-services.json`

Résultat attendu:
- le fichier est exactement à cet endroit

### 3) Vérifier compilation Firebase
Dans `edulib_app/`:
```powershell
flutter clean
flutter pub get
flutter run
```

Résultat attendu:
- l’app compile
- pas d’erreur Firebase au démarrage

### 4) Token device
- récupérer token
- appeler `POST /api/devices/register`

Résultat attendu:
- un token device existe
- l’API enregistre le token (table `device_tokens`)

Pièges classiques:
- émulateur sans Google Play → pas de token
- mauvais package name → Firebase ne reconnaît pas l’app

---

## Séance 5 (Jour 5) — FCM côté Laravel

### 1) Stocker les tokens
- table `device_tokens`

Résultat attendu:
- un directeur a un token stocké

### 2) Envoyer push à chaque login stagiaire
- tester bout-en-bout

Résultat attendu:
- login stagiaire → push reçu côté directeur

Si KO:
- documenter clairement le blocage (Firebase / permissions / émulateur) et livrer le dashboard stable

---

## Critères d’acceptation (fin semaine 4)
- À chaque login stagiaire, le directeur reçoit une push
- Le directeur voit la dernière connexion dans son dashboard
