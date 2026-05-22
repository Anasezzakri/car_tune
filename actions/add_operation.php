<?php
require_once '../config.php';
require_once 'notify_helper.php';

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

if ($isAjax) {
    header('Content-Type: application/json');
}

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) { echo json_encode(['success' => false, 'error' => 'Non autorisé']); exit(); }
    header("Location: ../index.php");
    exit();
}

$user_id        = $_SESSION['user_id'];
$vehicle_id     = $_POST['vehicle_id'] ?? '';
$type_id        = $_POST['type_id'] ?? '';
$montant        = $_POST['montant'] ?? '';
$kilometrage    = !empty($_POST['kilometrage']) ? intval($_POST['kilometrage']) : null;
$date_operation = $_POST['date_operation'] ?? date('Y-m-d');
$notes          = trim($_POST['notes'] ?? '');

if (!$vehicle_id || !$type_id || !$montant) {
    if ($isAjax) { echo json_encode(['success' => false, 'error' => 'Champs requis manquants']); exit(); }
    header("Location: ../index.php");
    exit();
}

try {
    $checkStmt = $pdo->prepare("SELECT 1 FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
    $checkStmt->execute([$vehicle_id, $user_id]);
    if (!$checkStmt->fetch()) {
        if ($isAjax) { echo json_encode(['success' => false, 'error' => 'Véhicule non trouvé']); exit(); }
        header("Location: ../index.php");
        exit();
    }

    $stmt = $pdo->prepare("
        INSERT INTO operations (vehicle_id, user_id, type_id, montant, devise, kilometrage, date_operation, notes, statut)
        VALUES (?, ?, ?, ?, 'MAD', ?, ?, ?, 'validé')
    ");
    $stmt->execute([$vehicle_id, $user_id, $type_id, $montant, $kilometrage, $date_operation, $notes]);

    if ($kilometrage) {
        $updStmt = $pdo->prepare("UPDATE vehicles SET kilometrage_actuel = GREATEST(kilometrage_actuel, ?) WHERE vehicle_id = ?");
        $updStmt->execute([$kilometrage, $vehicle_id]);
    }

    $logStmt = $pdo->prepare("INSERT INTO logs_activite (user_id, action, description) VALUES (?, 'Ajout de dépense', ?)");
    $logStmt->execute([$user_id, "Dépense de $montant MAD sur le véhicule #$vehicle_id"]);

    $typeStmt = $pdo->prepare("SELECT nom_type FROM types_operations WHERE type_id = ?");
    $typeStmt->execute([$type_id]);
    $typeName = $typeStmt->fetchColumn() ?: 'Dépense';

    $vStmt = $pdo->prepare("SELECT marque, modele FROM vehicles WHERE vehicle_id = ?");
    $vStmt->execute([$vehicle_id]);
    $vInfo = $vStmt->fetch();
    $vehicleName = $vInfo ? $vInfo['marque'] . ' ' . $vInfo['modele'] : 'Véhicule';

    createNotification($pdo, $user_id, 'expense', 'Dépense enregistrée', $montant . ' MAD - ' . $typeName . ' (' . $vehicleName . ')', '💰', 'user');

    $userName = $_SESSION['nom_complet'] ?? 'Utilisateur';
    createNotification($pdo, null, 'expense', 'Nouvelle opération', $userName . ': ' . $montant . ' MAD - ' . $typeName, '📊', 'admin');

    if ($isAjax) {
        echo json_encode(['success' => true, 'type' => $typeName, 'montant' => $montant, 'vehicle' => $vehicleName]);
        exit();
    }
} catch (PDOException $e) {
    if ($isAjax) { echo json_encode(['success' => false, 'error' => 'Erreur base de données']); exit(); }
}

header("Location: ../index.php#history");
exit();
?>