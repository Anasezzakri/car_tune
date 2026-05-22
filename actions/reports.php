<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit();
}

$user_id = $_SESSION['user_id'];
$year    = intval($_GET['year'] ?? date('Y'));

// Clamp to reasonable range
if ($year < 2000 || $year > 2100) {
    echo json_encode(['error' => 'Année invalide']);
    exit();
}

// Monthly breakdown for the requested year
$stmtMonths = $pdo->prepare("
    SELECT MONTH(date_operation)  AS mois_num,
           SUM(montant)           AS total,
           COUNT(*)               AS nb_ops
    FROM operations
    WHERE user_id = ? AND YEAR(date_operation) = ?
    GROUP BY MONTH(date_operation)
    ORDER BY mois_num ASC
");
$stmtMonths->execute([$user_id, $year]);
$rows = $stmtMonths->fetchAll();

// Yearly total
$stmtTotal = $pdo->prepare("
    SELECT SUM(montant) AS total, COUNT(*) AS nb_ops
    FROM operations
    WHERE user_id = ? AND YEAR(date_operation) = ?
");
$stmtTotal->execute([$user_id, $year]);
$yearTotal = $stmtTotal->fetch();

// Recent operations for the requested year (grouped by date, last 30)
$stmtOps = $pdo->prepare("
    SELECT o.montant, o.date_operation, o.kilometrage,
           t.nom_type, t.icone,
           v.marque, v.modele, v.immatriculation AS vehicle_immat
    FROM operations o
    LEFT JOIN types_operations t ON o.type_id = t.type_id
    LEFT JOIN vehicles v ON o.vehicle_id = v.vehicle_id
    WHERE o.user_id = ? AND YEAR(o.date_operation) = ?
    ORDER BY o.date_operation DESC
    LIMIT 30
");
$stmtOps->execute([$user_id, $year]);
$ops = $stmtOps->fetchAll();

$frMonths = ['','Janvier','Février','Mars','Avril','Mai','Juin',
             'Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

// Build months array (all 12 slots)
$months = [];
$monthsMap = [];
foreach ($rows as $r) { $monthsMap[(int)$r['mois_num']] = $r; }
for ($m = 1; $m <= 12; $m++) {
    $months[] = [
        'label'  => $frMonths[$m],
        'total'  => isset($monthsMap[$m]) ? (float)$monthsMap[$m]['total'] : 0,
        'nb_ops' => isset($monthsMap[$m]) ? (int)$monthsMap[$m]['nb_ops'] : 0,
    ];
}

// Build daily-grouped ops
$grouped = [];
foreach ($ops as $op) {
    $dayKey = $op['date_operation'];
    $ts     = strtotime($dayKey);
    $label  = date('d', $ts) . ' ' . $frMonths[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    $grouped[$dayKey]['label'] = $label;
    $grouped[$dayKey]['ops'][] = [
        'icone'        => $op['icone'] ?? '💰',
        'nom_type'     => $op['nom_type'] ?? 'Dépense',
        'marque'       => $op['marque'] ?? '',
        'modele'       => $op['modele'] ?? '',
        'immat'        => $op['vehicle_immat'] ?? '',
        'montant'      => (float)$op['montant'],
        'kilometrage'  => $op['kilometrage'] ? (int)$op['kilometrage'] : null,
    ];
}

echo json_encode([
    'success'     => true,
    'year'        => $year,
    'year_total'  => (float)($yearTotal['total'] ?? 0),
    'year_nb_ops' => (int)($yearTotal['nb_ops'] ?? 0),
    'months'      => $months,
    'days'        => array_values($grouped),
]);
?>
