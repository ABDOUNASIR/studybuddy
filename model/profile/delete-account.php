<?php
session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Demander confirmation supplémentaire via mot de passe
if (!isset($_POST['password'])) {
    echo json_encode(['error' => 'Mot de passe requis']);
    exit;
}

try {
    $db = getDatabaseConnection();
    
    // Vérifier le mot de passe
    $query = "SELECT password FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $user_id);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!password_verify($_POST['password'] . PEPPER, $user['password'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Mot de passe incorrect']);
        exit;
    }
    
    // Marquer l'utilisateur comme supprimé (soft delete)
    $query = "UPDATE users SET 
                is_active = 0, 
                email = CONCAT(email, '_deleted_', UNIX_TIMESTAMP()),
                deleted_at = NOW(),
                updated_at = NOW()
              WHERE id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $user_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Votre compte a été supprimé avec succès.'
        ]);
    } else {
        throw new Exception('Erreur lors de la suppression');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>