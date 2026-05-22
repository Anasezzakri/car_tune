<?php
require_once '../config.php';
require_once 'notify_helper.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$nom_complet = trim($_POST['nom_complet'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$ville = trim($_POST['ville'] ?? '');

if ($nom_complet && $email) {
    try {
        $avatarSql = "";
        $params = [$nom_complet, $email, $telephone, $ville];

        // Handle Avatar Upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['avatar']['tmp_name'];
            $name = basename($_FILES['avatar']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic'])) {
                $new_name = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
                $dest = '../uploads/avatars/' . $new_name;
                if (move_uploaded_file($tmp_name, $dest)) {
                    $avatarSql = ", avatar = ?";
                    $params[] = 'uploads/avatars/' . $new_name;
                }
            }
        }

        $params[] = $user_id;

        $stmt = $pdo->prepare("UPDATE users SET nom_complet = ?, email = ?, telephone = ?, ville = ? $avatarSql WHERE user_id = ?");
        $stmt->execute($params);

        $_SESSION['nom_complet'] = $nom_complet;

        $logStmt = $pdo->prepare("INSERT INTO logs_activite (user_id, action, description) VALUES (?, 'Mise à jour du profil', '')");
        $logStmt->execute([$user_id]);

        // Notify admin
        createNotification($pdo, null, 'profile', 'Profil mis à jour', $nom_complet . ' a modifié son profil', '👤', 'admin');
    } catch (PDOException $e) {
        // Ignore errors
    }
}

header("Location: ../index.php#profile");
exit();
?>