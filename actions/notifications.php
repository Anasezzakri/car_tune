<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user';
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    case 'fetch':
        // Client: their own notifications (target_role = 'user' or 'all')
        // Admin: admin-targeted notifications (target_role = 'admin' or 'all')
        if ($role === 'admin') {
            $stmt = $pdo->prepare("
                SELECT * FROM notifications 
                WHERE (target_role IN ('admin', 'all'))
                ORDER BY created_at DESC 
                LIMIT 30
            ");
            $stmt->execute();
        } else {
            $stmt = $pdo->prepare("
                SELECT * FROM notifications 
                WHERE user_id = ? AND target_role IN ('user', 'all')
                ORDER BY created_at DESC 
                LIMIT 20
            ");
            $stmt->execute([$user_id]);
        }
        $notifications = $stmt->fetchAll();
        
        // Count unread
        if ($role === 'admin') {
            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE target_role IN ('admin', 'all') AND is_read = 0");
            $countStmt->execute();
        } else {
            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND target_role IN ('user', 'all') AND is_read = 0");
            $countStmt->execute([$user_id]);
        }
        $unreadCount = $countStmt->fetchColumn();
        
        echo json_encode([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => (int)$unreadCount
        ]);
        break;

    case 'mark_read':
        $notif_id = $_POST['id'] ?? $_GET['id'] ?? 0;
        if ($notif_id) {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE notif_id = ?");
            $stmt->execute([$notif_id]);
        }
        echo json_encode(['success' => true]);
        break;

    case 'mark_all_read':
        if ($role === 'admin') {
            $pdo->exec("UPDATE notifications SET is_read = 1 WHERE target_role IN ('admin', 'all')");
        } else {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND target_role IN ('user', 'all')");
            $stmt->execute([$user_id]);
        }
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Action invalide']);
        break;
}
?>
