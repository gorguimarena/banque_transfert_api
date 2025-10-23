# Documentation Swagger - API Comptes Bancaires

## Vue d'ensemble
Ce document explique les étapes suivies pour créer une documentation Swagger complète pour l'API de gestion des comptes bancaires dans une application Laravel.

## Prérequis
- Laravel 10.x avec le package `darkaonline/l5-swagger` installé
- PHP 8.1+
- Application Laravel avec les contrôleurs et modèles déjà configurés

## Étapes réalisées

### 1. Analyse de la structure existante
**Objectif** : Comprendre les endpoints, modèles et règles de validation existants.

**Actions effectuées** :
- Lecture des routes API (`routes/api.php`)
- Analyse du contrôleur `CompteController`
- Examen des modèles `Compte` et `User`
- Vérification des enums `TypeCompte` et `StatutCompte`
- Consultation des requêtes de validation `StoreCompteRequest` et `UpdateCompteRequest`

**Résultat** : Identification de 5 endpoints principaux avec leurs paramètres et réponses.

### 2. Ajout des annotations Swagger
**Objectif** : Documenter chaque endpoint avec les annotations OpenAPI.

**Actions effectuées** :
- Ajout de l'annotation `@OA\Info()` pour définir les informations générales de l'API
- Création du tag `@OA\Tag(name="Comptes")` pour grouper les endpoints
- Annotation de chaque méthode du contrôleur :
  - `@OA\Get()` pour la liste des comptes
  - `@OA\Post()` pour la création
  - `@OA\Get()` pour la récupération individuelle
  - `@OA\Put()` et `@OA\Patch()` pour les mises à jour

**Problème rencontré** : Erreur "Required @OA\Info() not found"
**Solution** : Ajout de l'annotation `@OA\Info()` au début du contrôleur avec titre, version et description.

### 3. Définition des schémas OpenAPI
**Objectif** : Créer des schémas réutilisables pour les modèles de données.

**Actions effectuées** :
- Définition du schéma `User` avec tous les champs
- Définition du schéma `Compte` avec les champs et enums
- Création du schéma `CompteWithUser` utilisant `allOf` pour combiner les deux
- Définition du schéma `PaginatedComptesResponse` pour la pagination

### 4. Génération de la documentation
**Commande exécutée** :
```bash
php artisan l5-swagger:generate
```

**Résultat** : Génération du fichier `storage/api-docs/api-docs.json` au format OpenAPI 3.0.

### 5. Vérification de l'accessibilité
**Actions effectuées** :
- Vérification de la présence du fichier généré
- Validation du contenu JSON généré
- Confirmation que tous les endpoints sont documentés

## Structure des annotations

### Informations générales
```php
/**
 * @OA\Info(
 *     title="Bank Account Management API",
 *     version="1.0.0",
 *     description="API for managing bank accounts in a Laravel application"
 * )
 */
```

### Endpoint exemple
```php
/**
 * @OA\Get(
 *     path="/api/comptes",
 *     tags={"Comptes"},
 *     summary="List all accounts with optional filters",
 *     description="Retrieve a paginated list of bank accounts with optional filtering by account number, user name, type, and status",
 *     @OA\Parameter(...),
 *     @OA\Response(...)
 * )
 */
```

### Schéma exemple
```php
/**
 * @OA\Schema(
 *     schema="Compte",
 *     type="object",
 *     @OA\Property(property="id", type="string", description="Account ID"),
 *     ...
 * )
 */
```

## Résolution des problèmes courants

### Erreur "Required @OA\Info() not found"
**Cause** : L'annotation `@OA\Info()` est obligatoire pour générer la documentation.
**Solution** : Ajouter cette annotation au début du fichier avec les informations de base de l'API.

### Erreur de génération
**Cause** : Annotations malformées ou syntaxe incorrecte.
**Solution** :
- Vérifier la syntaxe PHP des annotations
- S'assurer que tous les paramètres requis sont présents
- Utiliser des références valides (`$ref`)

### Documentation non accessible
**Cause** : Routes non configurées ou middleware manquant.
**Solution** :
- Vérifier la configuration dans `config/l5-swagger.php`
- S'assurer que les routes sont publiées (`php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"`)

## Utilisation de la documentation

### Accès à l'interface Swagger UI
- URL par défaut : `http://votre-domaine/api/documentation`
- Configuration dans `config/l5-swagger.php`

### Test des endpoints
- Utiliser l'interface Swagger UI pour tester les endpoints
- Tous les paramètres, corps de requête et réponses sont documentés
- Exemples de valeurs fournis pour faciliter les tests

## Fichiers modifiés
- `app/Http/Controllers/CompteController.php` : Ajout des annotations Swagger

## Fichiers générés
- `storage/api-docs/api-docs.json` : Documentation OpenAPI complète

## Commandes utiles
```bash
# Générer la documentation
php artisan l5-swagger:generate

# Publier les assets Swagger (si nécessaire)
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"

# Vider le cache de configuration
php artisan config:clear
```

## Recommandations
1. Régénérer la documentation après chaque modification des endpoints
2. Tester tous les endpoints via Swagger UI avant le déploiement
3. Maintenir les annotations à jour avec les changements du code
4. Utiliser des exemples réalistes dans les annotations pour faciliter les tests