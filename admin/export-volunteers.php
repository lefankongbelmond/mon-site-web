<?php
/**
 * Export Excel (.xlsx) de la liste des volontaires
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../vendor/autoload.php';

auth_require();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$pdo = getDB();
$search = get('q');
$statusFilter = get('status');
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(first_name LIKE :s OR last_name LIKE :s OR email LIKE :s)';
    $params['s'] = '%' . $search . '%';
}
if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $where[] = 'status = :status';
    $params['status'] = $statusFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$stmt = $pdo->prepare("SELECT * FROM volunteers $whereSql ORDER BY created_at DESC");
$stmt->execute($params);
$volunteers = $stmt->fetchAll();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Volontaires');

$headers = ['Prénom', 'Nom', 'E-mail', 'Téléphone', "Domaine d'intérêt", 'Motivation', 'Statut', "Date d'inscription"];
$sheet->fromArray($headers, null, 'A1');
$sheet->getStyle('A1:H1')->getFont()->setBold(true);

$row = 2;
foreach ($volunteers as $v) {
    $sheet->fromArray([
        $v['first_name'], $v['last_name'], $v['email'], $v['phone'],
        $v['domain_interest'], $v['motivation'], $v['status'], $v['created_at'],
    ], null, 'A' . $row);
    $row++;
}

foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="volontaires-araild-' . date('Y-m-d') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
