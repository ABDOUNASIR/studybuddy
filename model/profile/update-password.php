<?php
session_start();
require_once '../../config/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    
    // Récupérer les données
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['current_password']) || !isset($input['new_password'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Données manquantes']);
        exit;
    }
    
    // Vérifier l'ancien mot de passe
    $query = "SELECT password FROM users WHERE id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!password_verify($input['current_password'], $user['password'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Mot de passe actuel incorrect']);
        exit;
    }
    
    // Valider le nouveau mot de passe
    if (strlen($input['new_password']) < 8) {
        http_response_code(400);
        echo json_encode(['error' => 'Le mot de passe doit contenir au moins 8 caractères']);
        exit;
    }
    
    // Hacher le nouveau mot de passe
    $hashedPassword = password_hash($input['new_password'], PASSWORD_DEFAULT);
    
    // Mettre à jour le mot de passe
    $updateQuery = "UPDATE users SET password = :password, last_password_change = NOW(), updated_at = NOW() WHERE id = :user_id";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindParam(":password", $hashedPassword);
    $updateStmt->bindParam(":user_id", $user_id);
    $updateStmt->execute();
    
    // Envoyer un email de confirmation
    // (à implémenter avec votre système d'emails)
    
    echo json_encode([
        'success' => true,
        'message' => 'Mot de passe mis à jour avec succès'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>