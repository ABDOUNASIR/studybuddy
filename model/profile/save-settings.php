<?php
// DÉSACTIVER les erreurs
error_reporting(0);
ini_set('display_errors', 0);

ob_start();
header('Content-Type: application/json; charset=utf-8');

session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    ob_end_clean();
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    if (!$db) {
        throw new Exception('Database error');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        ob_end_clean();
        echo json_encode(['error' => 'Données invalides']);
        exit;
    }
    
    $category = $input['category'] ?? '';
    $settings = $input['settings'] ?? [];
    
    // Liste des champs autorisés (commencez avec les colonnes existantes)
    $allowedFields = [
        'notification_email', 'notification_sms', 'theme', 'avis', 'song',
        'public_profile', 'email_visible', 'phone_visible', 'notifications_enabled',
        'donnees_partagees', 'donnees_anonymisees', 'double_authentication'
    ];
    
    // Construire la requête de mise à jour
    $updateFields = [];
    $params = [':user_id' => $user_id];
    
    foreach ($settings as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $updateFields[] = "$key = :$key";
            $params[":$key"] = $value;
        }
    }
    
    if (!empty($updateFields)) {
        $params[':updated_at'] = date('Y-m-d H:i:s');
        $updateFields[] = 'updated_at = :updated_at';
        
        $query = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = :user_id";
        $stmt = $db->prepare($query);
        
        foreach ($params as $param => $val) {
            $stmt->bindValue($param, $val);
        }
        
        $stmt->execute();
        
        // Mettre à jour la session pour le thème
        if (isset($settings['theme'])) {
            $_SESSION['theme'] = $settings['theme'];
        }
    }
    
    ob_end_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Paramètres sauvegardés'
    ]);
    
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['error' => 'Erreur de sauvegarde']);
}
?>