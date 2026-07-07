<?php
/**
 * Téléchargement d'un document (publication) + incrémentation du compteur
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('Requête invalide.');
}

$pdo = getDB();
$stmt = $pdo->prepare('SELECT * FROM documents WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$doc = $stmt->fetch();

if (!$doc) {
    http_response_code(404);
    exit('Document introuvable.');
}

$filePath = UPLOAD_PDF_PATH . basename($doc['file_path']);
if (!is_file($filePath)) {
    http_response_code(404);
    exit("Le fichier n'est plus disponible sur le serveur.");
}

$update = $pdo->prepare('UPDATE documents SET downloads = downloads + 1 WHERE id = :id');
$update->execute(['id' => $id]);

header('Content-Description: File Transfer');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($doc['file_path']) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: must-revalidate');
readfile($filePath);
exit;
