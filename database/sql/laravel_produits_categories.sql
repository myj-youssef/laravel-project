-- Base de données exemple : Gestion des Produits et Catégories (Compatible Laravel)
-- Création des tables et insertion de données de test

CREATE DATABASE IF NOT EXISTS `laravel_boutique` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `laravel_boutique`;

-- --------------------------------------------------------
-- Structure de la table `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `produits`;
DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure de la table `produits`
-- --------------------------------------------------------

CREATE TABLE `produits` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prix` decimal(8,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `categorie_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `produits_categorie_id_foreign` (`categorie_id`),
  CONSTRAINT `produits_categorie_id_foreign` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Données de test pour la table `categories`
-- --------------------------------------------------------

INSERT INTO `categories` (`id`, `nom`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Électronique', 'Ordinateurs, smartphones et accessoires high-tech', NOW(), NOW()),
(2, 'Vêtements', 'Mode homme, femme et enfant', NOW(), NOW()),
(3, 'Maison & Cuisine', 'Électroménager et décoration intérieure', NOW(), NOW());

-- --------------------------------------------------------
-- Données de test pour la table `produits`
-- --------------------------------------------------------

INSERT INTO `produits` (`id`, `nom`, `prix`, `stock`, `categorie_id`, `created_at`, `updated_at`) VALUES
(1, 'Ordinateur Portable Pro 15"', 9500.00, 12, 1, NOW(), NOW()),
(2, 'Smartphone Galaxy X', 4200.00, 25, 1, NOW(), NOW()),
(3, 'Casque Bluetooth Sans Fil', 450.00, 40, 1, NOW(), NOW()),
(4, 'Veste en Jean Classique', 350.00, 18, 2, NOW(), NOW()),
(5, 'T-shirt Coton Bio', 120.00, 50, 2, NOW(), NOW()),
(6, 'Machine à Café Expresso', 1200.00, 8, 3, NOW(), NOW());
