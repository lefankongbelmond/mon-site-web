<?php
/**
 * Export CSV de la liste des abonnés à la newsletter
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

auth_require();

$pdo = getDB();
$subscribers = $pdo->query("SELECT email, status, subscribed_at FROM newsletter ORDER BY subscribed_at DESC")->fetchAll();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="newsletter-araild-' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8 pour Excel
fputcsv($output, ['E-mail', 'Statut', "Date d'inscription"]);
foreach ($subscribers as $s) {
    fputcsv($output, [$s['email'], $s['status'], $s['subscribed_at']]);
}
fclose($output);
exit;
