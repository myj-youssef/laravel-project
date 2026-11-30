# Catalogue de produits par catégorie

TP Laravel 12 sur la relation Eloquent un-à-plusieurs. La page d’accueil affiche chaque catégorie avec ses produits et leurs prix en dirhams. Le jeu de démonstration comprend trois catégories et six produits.

## Installation

Il faut PHP 8.2 ou supérieur avec l’extension `pdo_mysql`, Composer et un serveur MySQL ou MariaDB démarré.

```bash
git clone https://github.com/myj-youssef/laravel-project.git
cd laravel-project
composer install
cp .env.example .env
php artisan key:generate
```

Sous PowerShell, remplacer `cp .env.example .env` par `Copy-Item .env.example .env`.

Adapter les paramètres `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `.env`. Le nom retenu par défaut est `laravel_boutique`.

### Option 1 — Migrations Laravel

Créer la base `laravel_boutique` dans MySQL ou phpMyAdmin, puis lancer les migrations avec le jeu de démonstration.

```sql
CREATE DATABASE laravel_boutique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed
```

### Option 2 — Import du fichier fourni

Importer [laravel_produits_categories.sql](database/sql/laravel_produits_categories.sql) depuis phpMyAdmin ou avec le client MySQL. Si la base a déjà été importée, passer directement au lancement.

```bash
mysql -u root -p < database/sql/laravel_produits_categories.sql
```

Le script crée la base `laravel_boutique` et recrée les tables `produits` et `categories`. Utiliser une base de TP dédiée pour préserver les éventuelles données existantes. L’import suffit pour lancer l’application.

### Lancement

```bash
php artisan serve
```

Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000). La vue Blade charge directement la feuille de style.

## Relation Eloquent

| Fichier | Rôle |
| --- | --- |
| [Categorie.php](app/Models/Categorie.php) | `hasMany(Produit::class)` associe une catégorie à ses produits. |
| [Produit.php](app/Models/Produit.php) | `belongsTo(Categorie::class)` retrouve la catégorie via `categorie_id`. |
| [CategorieController.php](app/Http/Controllers/CategorieController.php) | `with('produits')` charge les catégories et leurs produits en deux requêtes groupées quand le catalogue contient des catégories. |
| [index.blade.php](resources/views/categories/index.blade.php) | Deux boucles affichent les catégories et les produits associés. Une catégorie vide reste visible. |

La clé étrangère `produits.categorie_id` applique la suppression en cascade.

## Vérification

Avec l’extension `pdo_sqlite` activée, `php artisan test` utilise une base SQLite en mémoire. Les tests vérifient le regroupement, les prix, les états vides, le chargement en deux requêtes et la suppression en cascade.
