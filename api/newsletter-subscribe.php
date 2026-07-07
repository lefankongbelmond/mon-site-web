<?php
/**
 * Inscription à la newsletter
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$referer = $_SERVER['HTTP_REFERER'] ?? '/index.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

$email = filter_var(post('email'), FILTER_VALIDATE_EMAIL);

if (!$email) {
    set_flash('error', "Merci de renseigner une adresse e-mail valide.");
    redirect($referer);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (:email) ON DUPLICATE KEY UPDATE status = 'active'");
    $stmt->execute(['email' => $email]);
    set_flash('success', 'Merci ! Votre inscription à la newsletter ARAILD est confirmée.');
} catch (Throwable $e) {
    set_flash('error', "Une erreur est survenue. Merci de réessayer plus tard.");
}

redirect($referer);
