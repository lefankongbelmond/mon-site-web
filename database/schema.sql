-- =====================================================================
-- ARAILD - Script de création de la base de données MySQL
-- Action pour la Recherche et l'Appui aux Initiatives Locales de Développement
-- Compatible MySQL 5.7+ / MariaDB 10.3+ (hébergement LWS)
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Table : users (administrateurs du back-office)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `username` VARCHAR(60) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('super_admin','editor','moderator') NOT NULL DEFAULT 'editor',
    `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `last_login` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : categories (catégories d'articles / documents)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL,
    `type` ENUM('article','document') NOT NULL DEFAULT 'article',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug_type` (`slug`, `type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : articles (actualités / blog)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `excerpt` VARCHAR(500) DEFAULT NULL,
    `content` LONGTEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `video_youtube` VARCHAR(255) DEFAULT NULL,
    `category_id` INT UNSIGNED DEFAULT NULL,
    `author_id` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('published','draft') NOT NULL DEFAULT 'draft',
    `views` INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_articles_slug` (`slug`),
    KEY `idx_articles_status` (`status`),
    CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_articles_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : documents (publications / rapports / études téléchargeables)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `documents` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `category` ENUM('rapport','etude','guide','communique') NOT NULL DEFAULT 'rapport',
    `downloads` INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` DATE DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_documents_slug` (`slug`),
    KEY `idx_documents_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : albums (albums photos)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `albums` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL,
    `cover_image` VARCHAR(255) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_albums_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : photos (galerie)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `photos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `album_id` INT UNSIGNED DEFAULT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `caption` VARCHAR(255) DEFAULT NULL,
    `is_carousel` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_photos_album` FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : newsletter (abonnés)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(190) NOT NULL,
    `status` ENUM('active','unsubscribed') NOT NULL DEFAULT 'active',
    `subscribed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_newsletter_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : contacts (messages du formulaire de contact)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contacts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) DEFAULT NULL,
    `subject` VARCHAR(255) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('new','read','replied') NOT NULL DEFAULT 'new',
    `admin_reply` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_contacts_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : volunteers (candidatures de volontariat spontanées)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `volunteers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) DEFAULT NULL,
    `domain_interest` VARCHAR(150) DEFAULT NULL,
    `motivation` TEXT DEFAULT NULL,
    `cv_path` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_volunteers_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : jobs (offres d'emploi, stages, volontariat structuré)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL,
    `type` ENUM('emploi','stage','volontariat') NOT NULL DEFAULT 'emploi',
    `description` TEXT NOT NULL,
    `requirements` TEXT DEFAULT NULL,
    `location` VARCHAR(150) DEFAULT NULL,
    `deadline` DATE DEFAULT NULL,
    `status` ENUM('open','closed') NOT NULL DEFAULT 'open',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_jobs_slug` (`slug`),
    KEY `idx_jobs_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : applications (candidatures liées à une offre)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `applications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `job_id` INT UNSIGNED NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) DEFAULT NULL,
    `cv_path` VARCHAR(255) DEFAULT NULL,
    `cover_letter_path` VARCHAR(255) DEFAULT NULL,
    `message` TEXT DEFAULT NULL,
    `status` ENUM('new','reviewed','accepted','rejected') NOT NULL DEFAULT 'new',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_applications_status` (`status`),
    CONSTRAINT `fk_applications_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : partners (partenaires et logos)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `partners` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `logo_path` VARCHAR(255) NOT NULL,
    `website_url` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : settings (paramètres généraux clé/valeur)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table : site_statistics (chiffres clés / compteurs d'impact)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_statistics` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `label` VARCHAR(150) NOT NULL,
    `value` INT UNSIGNED NOT NULL DEFAULT 0,
    `icon` VARCHAR(60) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- DONNÉES INITIALES (SEED)
-- =====================================================================

-- Compte administrateur par défaut
-- Identifiant : admin   |   Mot de passe : Araild@2026
-- IMPORTANT : changez ce mot de passe dès la première connexion (Gestion Utilisateurs).
INSERT INTO `users` (`name`, `username`, `email`, `password_hash`, `role`, `status`) VALUES
('Administrateur ARAILD', 'admin', 'contact@araild.com', '$2y$12$vQdTOhREpM5ah9yd.Lgn9eToPggdro77xAWHAL0HWYvM8K9p9ZXVq', 'super_admin', 'active');

-- Catégories d'articles
INSERT INTO `categories` (`name`, `slug`, `type`) VALUES
('Vie associative', 'vie-associative', 'article'),
('Terrain', 'terrain', 'article'),
('Partenariats', 'partenariats', 'article'),
('Événements', 'evenements', 'article');

-- Catégories de documents (alignées sur les valeurs de l'ENUM `documents.category`)
INSERT INTO `categories` (`name`, `slug`, `type`) VALUES
('Rapports annuels', 'rapport', 'document'),
('Études', 'etude', 'document'),
('Guides', 'guide', 'document'),
('Communiqués', 'communique', 'document');

-- Statistiques d'impact (fiche de présentation ARAILD)
INSERT INTO `site_statistics` (`label`, `value`, `icon`, `sort_order`) VALUES
('Causeries éducatives', 115, 'fa-comments', 1),
('Personnes sensibilisées', 560, 'fa-people-group', 2),
('Consultations gratuites', 222, 'fa-stethoscope', 3),
('Personnes formées', 21, 'fa-graduation-cap', 4);

-- Paramètres généraux
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'ARAILD'),
('site_tagline', "Action pour la Recherche et l'Appui aux Initiatives Locales de Développement"),
('contact_email', 'contact@araild.com'),
('contact_phone', '+237 676 460 158'),
('facebook_url', 'https://facebook.com/araild237'),
('linkedin_url', 'https://linkedin.com/company/araild'),
('instagram_url', 'https://instagram.com/araild237'),
('youtube_url', 'https://youtube.com/@araild237');
