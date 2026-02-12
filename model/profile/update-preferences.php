<?php
session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    if (!$db) {
        throw new Exception('Erreur de connexion à la base de données');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        http_response_code(400);
        echo json_encode(['error' => 'Données invalides']);
        exit;
    }
    
    // Construire la requête
    $updates = [];
    $params = [':id' => $user_id];
    
    // Gérer les préférences
    if (isset($data['preferred_language'])) {
        $allowed_languages = ['fr', 'en', 'es'];
        if (in_array($data['preferred_language'], $allowed_languages)) {
            $updates[] = "preferred_language = :language";
            $params[':language'] = $data['preferred_language'];
        }
    }
    
    if (isset($data['timezone'])) {
        $updates[] = "timezone = :timezone";
        $params[':timezone'] = sanitize($data['timezone']);
    }
    
    // Gérer les notifications
    if (isset($data['notification_email'])) {
        $updates[] = "notification_email = :notif_email";
        $params[':notif_email'] = $data['notification_email'] ? 1 : 0;
    }
    
    if (isset($data['notification_sms'])) {
        $updates[] = "notification_sms = :notif_sms";
        $params[':notif_sms'] = $data['notification_sms'] ? 1 : 0;
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'Aucune donnée à mettre à jour']);
        exit;
    }
    
    $updates[] = "updated_at = NOW()";
    $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = :id";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute($params)) {
        echo json_encode([
            'success' => true,
            'message' => 'Préférences mises à jour avec succès'
        ]);
    } else {
        throw new Exception('Erreur lors de la mise à jour');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>