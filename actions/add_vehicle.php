<?php
require_once '../config.php';
require_once 'notify_helper.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Vérifier la limite de véhicules selon le type de compte
try {
    $stmtUser = $pdo->prepare("SELECT account_type FROM users WHERE user_id = ?");
    $stmtUser->execute([$user_id]);
    $accountType = $stmtUser->fetchColumn();

    if ($accountType === 'particulier') {
        // Particulier : limite stricte à 1 véhicule
        $limit = 1;
    } else {
        // Entreprise : selon l'abonnement (plan entreprise = illimité, mensuel/annuel = 5, sans abonnement = 1)
        $stmtSub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND statut = 'active' AND date_fin >= CURDATE() ORDER BY date_fin DESC LIMIT 1");
        $stmtSub->execute([$user_id]);
        $subscription = $stmtSub->fetch();

        $limit = 1;
        if ($subscription) {
            $limit = ($subscription['plan_type'] === 'entreprise') ? PHP_INT_MAX : 5;
        }
    }

    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM vehicles WHERE user_id = ? AND statut = 'actif'");
    $stmtCount->execute([$user_id]);
    $vehicleCount = $stmtCount->fetchColumn();

    if ($vehicleCount >= $limit) {
        header("Location: ../index.php?error=vehicle_limit#profile");
        exit();
    }
} catch (PDOException $e) {
    // Continue si erreur DB
}
$marque = $_POST['marque'] ?? '';
$modele = $_POST['modele'] ?? '';
$annee = $_POST['annee'] ?? '';
$immatriculation = $_POST['immatriculation'] ?? '';
$type_carburant = $_POST['type_carburant'] ?? '';
$kilometrage = (int) ($_POST['kilometrage'] ?? 0);

if ($marque && $modele && $annee && $immatriculation && $type_carburant) {
    try {
        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['photo']['tmp_name'];
            $name = basename($_FILES['photo']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                $new_name = 'vehicle_' . $user_id . '_' . time() . '.' . $ext;
                $dest = '../uploads/vehicles/' . $new_name;
                if (move_uploaded_file($tmp_name, $dest)) {
                    $photoPath = 'uploads/vehicles/' . $new_name;
                }
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO vehicles (user_id, marque, modele, annee, immatriculation, type_carburant, kilometrage_actuel, photo, statut) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'actif')
        ");
        $stmt->execute([$user_id, $marque, $modele, $annee, $immatriculation, $type_carburant, $kilometrage, $photoPath]);

        // Log action
        $logStmt = $pdo->prepare("INSERT INTO logs_activite (user_id, action, description) VALUES (?, 'Ajout de véhicule', ?)");
        $logStmt->execute([$user_id, "Nouveau véhicule: $marque $modele ($immatriculation)"]);

        // Notify user
        createNotification($pdo, $user_id, 'vehicle', 'Véhicule ajouté', $marque . ' ' . $modele . ' (' . $immatriculation . ')', '🚗', 'user');

        // Notify admin
        $userName = $_SESSION['nom_complet'] ?? 'Utilisateur';
        createNotification($pdo, null, 'vehicle', 'Nouveau véhicule', $userName . ': ' . $marque . ' ' . $modele, '🚗', 'admin');

    } catch (PDOException $e) {
    }
}

header("Location: ../index.php#profile");
exit();
?>