<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$vehicle_id = $_POST['vehicle_id'] ?? null;
$marque = $_POST['marque'] ?? '';
$modele = $_POST['modele'] ?? '';
$annee = $_POST['annee'] ?? '';
$immatriculation = $_POST['immatriculation'] ?? '';
$type_carburant = $_POST['type_carburant'] ?? '';
$kilometrage = (int) ($_POST['kilometrage'] ?? 0);

if ($vehicle_id && $marque && $modele && $annee && $immatriculation && $type_carburant) {
    try {
        // Ensure vehicle belongs to user
        $checkStmt = $pdo->prepare("SELECT photo FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
        $checkStmt->execute([$vehicle_id, $user_id]);
        $vehicle = $checkStmt->fetch();

        if ($vehicle !== false) {
            $photoPath = $vehicle['photo']; // Keep old photo by default

            // Handle new photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['photo']['tmp_name'];
                $name = basename($_FILES['photo']['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic'])) {
                    $new_name = 'vehicle_' . $user_id . '_' . time() . '.' . $ext;
                    $dest = '../uploads/vehicles/' . $new_name;
                    if (move_uploaded_file($tmp_name, $dest)) {
                        $photoPath = 'uploads/vehicles/' . $new_name;
                    }
                }
            }

            $stmt = $pdo->prepare("
                UPDATE vehicles 
                SET marque = ?, modele = ?, annee = ?, immatriculation = ?, type_carburant = ?, kilometrage_actuel = ?, photo = ?
                WHERE vehicle_id = ? AND user_id = ?
            ");
            $stmt->execute([$marque, $modele, $annee, $immatriculation, $type_carburant, $kilometrage, $photoPath, $vehicle_id, $user_id]);

            // Log action
            $logStmt = $pdo->prepare("INSERT INTO logs_activite (user_id, action, description) VALUES (?, 'Modification de véhicule', ?)");
            $logStmt->execute([$user_id, "Véhicule mis à jour: $marque $modele ($immatriculation)"]);
        }
    } catch (PDOException $e) {
    }
}

header("Location: ../index.php#profile");
exit();
?>