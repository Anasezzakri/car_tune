<?php
/**
 * Helper function to create a notification
 * Include this file and call createNotification() from any action script.
 */

function createNotification($pdo, $user_id, $type, $title, $message, $icon = '🔔', $target_role = 'user') {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, type, title, message, icon, target_role) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $type, $title, $message, $icon, $target_role]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
?>
