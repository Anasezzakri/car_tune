<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    case 'fetch':
        $stmt = $pdo->prepare("
            SELECT r.*, v.marque, v.modele, v.immatriculation,
                   DATEDIFF(r.date_cible, CURDATE()) AS jours_restants
            FROM rappels r
            JOIN vehicles v ON r.vehicle_id = v.vehicle_id
            WHERE r.user_id = ? AND r.statut = 'actif'
            ORDER BY r.date_cible ASC, r.date_creation DESC
        ");
        $stmt->execute([$user_id]);
        $rappels = $stmt->fetchAll();
        echo json_encode(['success' => true, 'rappels' => $rappels]);
        break;

    case 'create':
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $vehicle_id = intval($data['vehicle_id'] ?? 0);
        $titre = trim($data['titre'] ?? '');
        $description = trim($data['description'] ?? '');
        $type_rappel = in_array($data['type_rappel'] ?? '', ['kilometrage','date','les_deux']) ? $data['type_rappel'] : 'date';
        $date_cible = !empty($data['date_cible']) ? $data['date_cible'] : null;
        $kilometrage_cible = !empty($data['kilometrage_cible']) ? intval($data['kilometrage_cible']) : null;
        $priorite = in_array($data['priorite'] ?? '', ['basse','moyenne','haute']) ? $data['priorite'] : 'moyenne';

        if (!$vehicle_id || !$titre) {
            echo json_encode(['success' => false, 'error' => 'Titre et véhicule requis']);
            break;
        }

        $vStmt = $pdo->prepare("SELECT vehicle_id FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
        $vStmt->execute([$vehicle_id, $user_id]);
        if (!$vStmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Véhicule non trouvé']);
            break;
        }

        $stmt = $pdo->prepare("
            INSERT INTO rappels (vehicle_id, user_id, titre, description, type_rappel, date_cible, kilometrage_cible, priorite)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$vehicle_id, $user_id, $titre, $description, $type_rappel, $date_cible, $kilometrage_cible, $priorite]);
        echo json_encode(['success' => true, 'rappel_id' => (int)$pdo->lastInsertId()]);
        break;

    case 'update_date':
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $rappel_id = intval($data['rappel_id'] ?? 0);
        $date_cible = trim($data['date_cible'] ?? '');

        if (!$rappel_id || !$date_cible) {
            echo json_encode(['success' => false, 'error' => 'Données manquantes']);
            break;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_cible)) {
            echo json_encode(['success' => false, 'error' => 'Format de date invalide']);
            break;
        }

        $stmt = $pdo->prepare("
            UPDATE rappels SET date_cible = ?, notification_envoyee = 0
            WHERE rappel_id = ? AND user_id = ?
        ");
        $stmt->execute([$date_cible, $rappel_id, $user_id]);
        echo json_encode(['success' => $stmt->rowCount() > 0]);
        break;

    case 'complete':
        $rappel_id = intval($_POST['rappel_id'] ?? 0);
        if ($rappel_id) {
            $stmt = $pdo->prepare("UPDATE rappels SET statut = 'complété' WHERE rappel_id = ? AND user_id = ?");
            $stmt->execute([$rappel_id, $user_id]);
        }
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $rappel_id = intval($_POST['rappel_id'] ?? 0);
        if ($rappel_id) {
            $stmt = $pdo->prepare("DELETE FROM rappels WHERE rappel_id = ? AND user_id = ?");
            $stmt->execute([$rappel_id, $user_id]);
        }
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Action invalide']);
}
?>
