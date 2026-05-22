<?php
require_once '../config.php';

// Only admins can download logs
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Fetch ALL activity logs
$logs = $pdo->query("
    SELECT l.log_id, l.date_action, u.nom_complet, l.action, l.description
    FROM logs_activite l 
    LEFT JOIN users u ON l.user_id = u.user_id 
    ORDER BY l.date_action DESC
")->fetchAll();

// Generate CSV
$filename = 'journal_activite_' . date('Y-m-d_H-i') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header row
fputcsv($output, ['ID', 'Date', 'Utilisateur', 'Action', 'Description'], ';');

// Data rows
foreach ($logs as $log) {
    fputcsv($output, [
        $log['log_id'],
        $log['date_action'],
        $log['nom_complet'] ?? 'Système',
        $log['action'],
        $log['description']
    ], ';');
}

fclose($output);
exit();
?>
