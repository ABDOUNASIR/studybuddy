<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    echo '0';
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    $query = "SELECT COUNT(*) as count FROM notifications 
              WHERE user_id = :user_id AND is_read = FALSE";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo $result['count'] ?? '0';
    
} catch (Exception $e) {
    echo '0';
}
?>