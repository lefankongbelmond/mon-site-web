<?php
/**
 * Authentification et gestion des sessions administrateur
 */

require_once __DIR__ . '/db.php';

define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_EDITOR', 'editor');
define('ROLE_MODERATOR', 'moderator');

function auth_attempt(string $username, string $password): bool
{
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username AND status = "active" LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        usleep(300000); // limite les attaques par timing / brute force
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_role'] = $user['role'];

    $update = $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = :id');
    $update->execute(['id' => $user['id']]);

    return true;
}

function auth_check(): bool
{
    return !empty($_SESSION['admin_id']);
}

function auth_require(): void
{
    if (!auth_check()) {
        redirect('login.php');
    }
}

function auth_require_role(array $roles): void
{
    auth_require();
    if (!in_array($_SESSION['admin_role'] ?? '', $roles, true)) {
        http_response_code(403);
        die("Accès refusé : vous n'avez pas les droits nécessaires pour cette action.");
    }
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function current_admin_name(): string
{
    return $_SESSION['admin_name'] ?? '';
}

function current_admin_role(): string
{
    return $_SESSION['admin_role'] ?? '';
}
