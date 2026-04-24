<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get notifications
    $query = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 20";
    $stmt = $db->prepare($query);
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $unread_query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = false";
    $unread_stmt = $db->prepare($unread_query);
    $unread_stmt->execute([':user_id' => $_SESSION['user_id']]);
    $unread_count = $unread_stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo json_encode([
        'notifications' => $notifications,
        'unread_count' => $unread_count
    ]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    // Mark notification as read
    $query = "UPDATE notifications SET is_read = true WHERE notif_id = :notif_id AND user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':notif_id' => $_POST['mark_read'],
        ':user_id' => $_SESSION['user_id']
    ]);
    
    echo json_encode(['success' => true]);
}
?>