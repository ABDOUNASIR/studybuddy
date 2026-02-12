<?php
session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    $query = "UPDATE users SET is_active = 0, updated_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $user_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Votre compte a été désactivé. Vous pouvez le réactiver en vous reconnectant.'
        ]);
    } else {
        throw new Exception('Erreur lors de la désactivation');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>