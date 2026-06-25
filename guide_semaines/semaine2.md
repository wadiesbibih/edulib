# EduLib — Semaine 2 — Bibliothèque + lecture + filtrage strict

Objectif: le stagiaire voit **uniquement** son contenu autorisé (division + année) et peut le lire.

## Pourquoi on fait ça (big picture)
La règle centrale d’EduLib est simple:
- la **division** et l’**année** sont stockées sur le user
- le backend filtre les `contents` avec ces deux champs

Si tu casses ça, tu casses tout le projet (sécurité + logique + démo).

## Livrables (fin de semaine)
- Backend: migration `contents` + seed 12–20 contenus
- Backend: filtrage strict sur `GET /api/contents` et `GET /api/contents/{id}`
- Flutter: écran Bibliothèque + Détail

## Contrat API (à implémenter exactement)

Règles générales:
- tout renvoie du JSON
- erreurs:
  - 401 = pas authentifié
  - 403 = authentifié mais pas autorisé
  - 404 = ressource inexistante

Endpoints:
- `GET /api/contents`
  - Résultat attendu: liste filtrée selon `division/year` de l’utilisateur connecté
- `GET /api/contents/{id}`
  - Résultat attendu: détail du contenu si autorisé

## Checkpoint “GO / NO-GO”
- **GO** si:
  - 2 stagiaires de divisions différentes voient 2 bibliothèques différentes
  - accès direct à un contenu non autorisé → 403/404
- **NO-GO** si:
  - filtrage fait uniquement côté Flutter

---

## Séance 1 (Jour 1) — Laravel: contents

### 1) Créer la migration `contents`
Champs:
- `division` (string/enum)
- `year` (1/2)
- `type` (lesson/manual)
- `title`, `body`

#### Mini schéma DB (référence)
Table `contents`:
- `division`: `dev|business|health` (ou équivalent)
- `year`: `1|2`
- `type`: `lesson|manual`
- `title`: string
- `body`: text

### 2) Seed (12–20 contenus)
Règle:
- au moins 2–3 contenus par combinaison division/année

Résultat attendu:
- chaque stagiaire aura “quelque chose à voir” dès la démo

### 3) Validation
- `php artisan migrate --seed` passe

Stop (si KO):
- si seed/migration échoue: corriger DB/.env avant de continuer

---

## Séance 2 (Jour 2) — Filtrage central (règle non négociable)

### 1) `GET /api/contents`
- filtre par `division` + `year` du user connecté

Résultat attendu:
- 2 stagiaires ≠ 2 listes

### 2) `GET /api/contents/{id}`
- refuse si contenu non autorisé

Résultat attendu:
- accéder à un contenu d’une autre division/année retourne 403 (ou 404)

### 3) Test obligatoire
- Se connecter avec 2 stagiaires différents
- comparer les listes

Test “anti-triche”:
- en tant que stagiaire A, tenter d’ouvrir un `contentId` qui appartient à la division de stagiaire B

---

## Séance 3 (Jour 3) — Flutter: bibliothèque

### 1) Écran Bibliothèque
- afficher liste des contenus renvoyés par l’API

Résultat attendu:
- l’écran affiche une liste non vide (grâce au seed)

### 2) UX minimale
- loading
- erreurs lisibles

---

## Séance 4 (Jour 4) — Flutter: lecture

### 1) Écran Détail
- ouvrir un contenu
- afficher `title` + `body`

Résultat attendu:
- si l’API renvoie 403/404: afficher un message clair (pas une page blanche)

### 2) (Option) progress simple
- marquer “vu” (si vous l’implémentez)

---

## Séance 5 (Jour 5) — Progress (option MVP)

### 1) Si vous faites progress
- table `progress`
- endpoints

### 2) Sinon
- stabiliser + tests

Tests manuels (obligatoire):
- token absent → 401
- contenu non autorisé → 403/404
- API down → message lisible côté Flutter

---

## Critères d’acceptation (fin semaine 2)
- Deux stagiaires de divisions différentes voient des bibliothèques différentes
- Lecture OK
