<?php
session_start();
require_once '../../config/config.php';

$input = json_decode(file_get_contents('php://input'), true);

try {
    $db = getDatabaseConnection();
    
    $query = "UPDATE active_sessions 
              SET last_activity = NOW() 
              WHERE session_id = :session_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":session_id", $input['session_id']);
    $stmt->execute();
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>