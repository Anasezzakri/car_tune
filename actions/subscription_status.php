<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['active' => false, 'error' => 'not_logged_in']);
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT * FROM subscriptions 
    WHERE user_id = ? AND statut = 'active' AND date_fin >= CURDATE()
    ORDER BY date_fin DESC 
    LIMIT 1
");
$stmt->execute([$user_id]);
$subscription = $stmt->fetch();

if ($subscription) {
    echo json_encode([
        'active' => true,
        'plan' => $subscription['plan_type'],
        'expiry' => $subscription['date_fin'],
        'statut' => $subscription['statut']
    ]);
} else {
    echo json_encode([
        'active' => false,
        'plan' => null,
        'expiry' => null,
        'statut' => 'none'
    ]);
}
?>
