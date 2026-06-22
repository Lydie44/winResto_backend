# WinResto API - README Equipe

Ce projet est une API multi-tenant pour la gestion de restaurants.
Objectif: donner une base claire pour que toute l'equipe implemente les memes regles.

## 1) Portee du backend

- API centrale (plateforme SaaS): gestion tenants, plans, abonnements, administration.
- API tenant (restaurant): zones, tables, categories, plats, commandes, paiements, staff.
- Authentification via Laravel Sanctum.
- Isolation multi-tenant via Stancl Tenancy (tenant par domaine).

## 2) Prerequis local

- PHP 8.3+
- Composer 2+
- Node.js 20+
- npm 10+
- MySQL 8+

## 3) Setup rapide

1. Installer les dependances

composer install
npm install

2. Initialiser l'environnement

cp .env.example .env
php artisan key:generate

3. Configurer la DB dans .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=winresto
DB_USERNAME=root
DB_PASSWORD=

4. Migrer

php artisan migrate

5. Lancer en local

composer run dev

## 4) Conventions API (obligatoires)

### 4.1 Reponse JSON standard

Succes:
{
  "success": true,
  "data": {},
  "message": "OK"
}

Erreur:
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "field": ["..."]
  }
}

### 4.2 Codes HTTP

- 200: lecture/mise a jour OK
- 201: creation OK
- 204: suppression OK (sans body)
- 401: non authentifie
- 403: interdit
- 404: introuvable
- 422: validation
- 500: erreur serveur

### 4.3 Validation

- Toute entree externe doit passer par Form Request.
- Retourner 422 avec erreurs de champs.

### 4.4 Auth et securite

- Routes protegees sous auth:sanctum.
- Pas de logique metier dans les controllers.
- Utiliser policies/permissions pour l'autorisation.

## 5) Organisation des routes

- routes/api.php: endpoints API centraux.
- routes/tenant.php: endpoints tenant scopes par domaine.
- Eviter les collisions de chemins entre central et tenant.

Note: la route web / reste reservee a la partie centrale de base.

## 6) Priorites API a implementer

### Phase 1 - Auth et users

- POST /api/auth/login
- POST /api/auth/logout
- GET /api/me

### Phase 2 - Catalogue restaurant (tenant)

- GET/POST/PUT/DELETE zones
- GET/POST/PUT/DELETE restaurant-tables
- GET/POST/PUT/DELETE categories
- GET/POST/PUT/DELETE dishes

### Phase 3 - Operations

- POST orders
- GET orders
- PATCH orders/{id}/status
- POST payments

### Phase 4 - Plateforme centrale

- GET tenants
- PATCH tenants/{id}/status
- GET plans
- POST subscriptions

## 7) Workflow equipe

1. Branch feature depuis main.
2. Une PR = une feature claire.
3. Lancer les tests avant PR:

php artisan test

4. Si migration ajoutee:
- decrire impact DB dans la PR
- verifier rollback minimalement

5. Ajouter au moins:
- tests feature pour endpoints critiques
- validation request
- gestion erreurs coherente

## 8) Checklist definition of done

- Endpoint implemente
- Validation en place
- Autorisation en place
- Tests passent en local
- Reponse JSON conforme
- PR documentee

## 9) Commandes utiles

php artisan route:list
php artisan migrate:status
php artisan test
composer run test

## 10) Notes techniques actuelles

- Projet Laravel 13 + Stancl Tenancy.
- Le projet est positionne API-first.
- La documentation OpenAPI/Postman est a produire en priorite apres stabilisation des endpoints Phase 1.
