# EduLib — Semaine 3 — Favoris + Quiz + stockage résultats

Objectif: ajouter de l’interaction (favoris) + évaluation (quiz) avec persistance DB.

## Pourquoi on fait ça (big picture)
- Les **favoris** rendent l’app utile au quotidien.
- Les **quiz** prouvent que le stagiaire a consommé le contenu (score) et permettent un suivi.
- La DB doit garder l’historique (sinon la démo n’est pas crédible).

## Livrables (fin de semaine)
- Favoris persistants (backend + Flutter)
- Quiz QCM + score enregistré (backend + Flutter)
- Préparation FCM démarrée (token collecté + endpoint register appelé)

## Contrat API (à implémenter exactement)

Favoris:
- `GET /api/favorites`
- `POST /api/favorites/{contentId}`
- `DELETE /api/favorites/{contentId}`

Quiz:
- `GET /api/contents/{id}/quiz`
- `POST /api/quizzes/{id}/submit`
  - Body: `answers` (structure définie par vous, mais stable et documentée)

Devices / FCM:
- `POST /api/devices/register`
  - Body: `token`, `platform`

## Checkpoint “GO / NO-GO”
- **GO** si:
  - un contenu peut être ajouté/retiré des favoris
  - un quiz peut être soumis et un score est enregistré
- **NO-GO** si:
  - favoris non persistants
  - score calculé côté Flutter uniquement

---

## Séance 1 (Jour 1) — Backend favoris

### 1) Table favoris
- `favorites(user_id, content_id)`
- UNIQUE(`user_id`, `content_id`)

Résultat attendu:
- un favori = 1 ligne unique

Stop (si KO):
- si doublons possibles: ajouter la contrainte UNIQUE et retester

### 2) Endpoints
- add / remove / list

Résultat attendu:
- l’API peut ajouter, lister, supprimer

### 3) Validation
- un même favori ne peut pas être dupliqué

Test obligatoire:
- appeler 2 fois “add favori” sur le même contenu → pas 2 lignes en DB

---

## Séance 2 (Jour 2) — Flutter favoris

### 1) Bouton favori
- sur l’écran détail

### 2) Écran liste favoris

### 3) Validation
- favoris affichés après relance app

Résultat attendu:
- favoris persistants même après redémarrage

---

## Séance 3 (Jour 3) — Backend quiz

### 1) Tables
- `quizzes`, `questions`, `quiz_attempts`

#### Mini schéma DB (référence)
- `quizzes`: `id`, `content_id`
- `questions`: `id`, `quiz_id`, `text`, `choices_json`, `correct_answer`
- `quiz_attempts`: `id`, `user_id`, `quiz_id`, `score`, `answers_json`, `created_at`

### 2) Endpoint submit
- calcule le score côté backend

Résultat attendu:
- le score est calculé côté API
- une tentative est enregistrée en DB

Stop (si KO):
- si Flutter calcule le score: tu reviens en arrière → c’est le backend qui tranche

---

## Séance 4 (Jour 4) — Flutter quiz UI

### 1) UI quiz
- afficher questions
- choisir réponses

### 2) Submit
- afficher écran résultat

Résultat attendu:
- le résultat vient de la réponse API (pas d’un calcul local)

---

## Séance 5 (Jour 5) — Stabilisation

### 1) Validations
- réponses non vides
- erreurs affichées en UI

Tests obligatoires:
- submit sans réponses → erreur claire
- quiz inexistant → 404

---

## Préparation FCM (fin de semaine 3)

---

## En parallèle (dès fin semaine 3) — Préparer FCM
Objectif: **enregistrer le token**, pas encore envoyer les push.

### Étape 1 — Firebase (préparation)
- projet Firebase créé
- `google-services.json` prêt

### Étape 2 — Flutter
- config Firebase/FCM
- récupérer un token device

Résultat attendu:
- l’app compile
- un token existe (log / print)

### Étape 3 — API
- appeler `POST /api/devices/register` après login

Résultat attendu:
- le token est stocké en DB (table `device_tokens`)

## Critères d’acceptation (fin semaine 3)
- Favoris OK
- Un quiz est passé et score enregistré
