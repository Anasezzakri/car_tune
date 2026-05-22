<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$new_password = $_POST['new_password'] ?? '';

if ($new_password) {
    try {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET mot_de_passe = ? WHERE user_id = ?");
        $stmt->execute([$hashed_password, $user_id]);

        $logStmt = $pdo->prepare("INSERT INTO logs_activite (user_id, action, description) VALUES (?, 'Changement de mot de passe', '')");
        $logStmt->execute([$user_id]);
    } catch (PDOException $e) {
        // Ignore errors
    }
}

header("Location: ../index.php#profile");
exit();
?>