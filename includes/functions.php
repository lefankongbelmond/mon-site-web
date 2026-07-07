<?php
/**
 * Fonctions utilitaires globales
 */

/**
 * Échappe une chaîne pour un affichage HTML sûr.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Retourne le contenu officiel ARAILD (tableau associatif).
 */
function araild_content(): array
{
    static $content = null;
    if ($content === null) {
        $content = require __DIR__ . '/content.php';
    }
    return $content;
}

/**
 * Génère un slug URL propre à partir d'une chaîne.
 */
function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Formate une date en français (ex: 07 juillet 2026).
 */
function format_date_fr(string $date): string
{
    $mois = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
        7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
    ];
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $mois[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Tronque un texte à une longueur donnée en respectant les mots.
 */
function excerpt(string $text, int $length = 150): string
{
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length)) . '…';
}

/**
 * Redirige vers une URL et arrête l'exécution.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Récupère une valeur POST nettoyée.
 */
function post(string $key, $default = '')
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

/**
 * Récupère une valeur GET nettoyée.
 */
function get(string $key, $default = '')
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

/**
 * Enregistre un message flash en session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Récupère et efface le message flash courant.
 */
function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Upload sécurisé d'un fichier (retourne le nom de fichier généré ou false).
 */
function handle_upload(array $file, string $destinationDir, array $allowedExt, int $maxSizeMb = 5)
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if ($file['size'] > $maxSizeMb * 1024 * 1024) {
        return false;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return false;
    }
    if (!is_dir($destinationDir)) {
        mkdir($destinationDir, 0755, true);
    }
    $filename = bin2hex(random_bytes(8)) . '-' . time() . '.' . $ext;
    $destination = rtrim($destinationDir, '/') . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return false;
    }
    return $filename;
}

/**
 * Pagination simple : calcule offset / nombre de pages.
 */
function paginate(int $totalItems, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($totalItems / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return compact('totalPages', 'currentPage', 'offset');
}

/**
 * URL courante (pour partage réseaux sociaux, canonical, etc.)
 */
function current_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/');
}
