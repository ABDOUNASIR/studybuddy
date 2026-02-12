<?php
require_once '../config/config.php';

if (!isset($_POST['notification_id']) || !isset($_SESSION['user_id'])) {
    echo 'error';
    exit;
}

$notification_id = intval($_POST['notification_id']);
$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    $query = "UPDATE notifications 
              SET is_read = TRUE, read_at = NOW() 
              WHERE id = :id AND user_id = :user_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $notification_id);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    
    echo 'success';
    
} catch (Exception $e) {
    echo 'error';
}
?>