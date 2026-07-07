<?php
/**
 * Configuration générale du site ARAILD
 */

// Environnement : "production" ou "development"
define('APP_ENV', 'production');

// Affichage des erreurs (à désactiver en production)
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// URL de base du site (sans slash final) — à adapter lors de la mise en ligne sur LWS
define('SITE_URL', 'https://www.araild.com');
define('SITE_NAME', 'ARAILD');
define('SITE_FULL_NAME', "Action pour la Recherche et l'Appui aux Initiatives Locales de Développement");

// Chemin racine du projet sur le serveur
define('ROOT_PATH', dirname(__DIR__));

// Répertoires d'upload
define('UPLOAD_PDF_PATH', ROOT_PATH . '/uploads/pdf/');
define('UPLOAD_PHOTOS_PATH', ROOT_PATH . '/uploads/photos/');
define('UPLOAD_CV_PATH', ROOT_PATH . '/uploads/cv/');
define('UPLOAD_PDF_URL', SITE_URL . '/uploads/pdf/');
define('UPLOAD_PHOTOS_URL', SITE_URL . '/uploads/photos/');

// Coordonnées de l'organisation (fiche de présentation ARAILD)
define('ORG_PHONE', '+237 676 460 158');
define('ORG_PHONE_LINK', '+237676460158');
define('ORG_WHATSAPP', '237676460158');
define('ORG_EMAIL', 'contact@araild.com');
define('ORG_EMAIL_SECONDARY', 'araild237@gmail.com');
define('ORG_ADDRESS', 'Entrée CCO, Bafoussam - Cameroun');
define('ORG_BP', 'B.P. 1346 Bafoussam');
define('ORG_RECEPISSE', 'N° 044/RDA/F35/SAAJP du 13 Mai 2019');
define('ORG_NUI', 'M051914415422D');

// Réseaux sociaux (à mettre à jour avec les liens réels)
define('SOCIAL_FACEBOOK', 'https://facebook.com/araild237');
define('SOCIAL_LINKEDIN', 'https://linkedin.com/company/araild');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/araild237');
define('SOCIAL_YOUTUBE', 'https://youtube.com/@araild237');

// Configuration de l'envoi d'e-mails (PHPMailer / SMTP)
define('MAIL_HOST', 'mail.araild.com');
define('MAIL_USERNAME', 'contact@araild.com');
define('MAIL_PASSWORD', 'CHANGE_ME');
define('MAIL_PORT', 465);
define('MAIL_ENCRYPTION', 'ssl');
define('MAIL_FROM', 'contact@araild.com');
define('MAIL_FROM_NAME', 'ARAILD - Site Web');
define('MAIL_TO', 'contact@araild.com');

// Fuseau horaire
date_default_timezone_set('Africa/Douala');

// Session sécurisée
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    if (!empty($_SERVER['HTTPS'])) {
        ini_set('session.cookie_secure', 1);
    }
    session_name('araild_session');
    session_start();
}
