<?php
session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    exit;
}

$user_id = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);

try {
    $db = getDatabaseConnection();
    
    // Marquer toutes les sessions précédentes comme non courantes
    $updateQuery = "UPDATE active_sessions SET is_current = FALSE WHERE user_id = :user_id";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindParam(":user_id", $user_id);
    $updateStmt->execute();
    
    // Enregistrer la nouvelle session
    $insertQuery = "INSERT INTO active_sessions 
                    (user_id, session_id, user_agent, ip_address, is_current)
                    VALUES (:user_id, :session_id, :user_agent, :ip_address, TRUE)
                    ON DUPLICATE KEY UPDATE 
                    last_activity = NOW(), is_current = TRUE";
    
    $insertStmt = $db->prepare($insertQuery);
    $insertStmt->bindParam(":user_id", $user_id);
    $insertStmt->bindParam(":session_id", $input['session_id']);
    $insertStmt->bindParam(":user_agent", $input['user_agent']);
    $insertStmt->bindParam(":ip_address", $_SERVER['REMOTE_ADDR']);
    $insertStmt->execute();
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>