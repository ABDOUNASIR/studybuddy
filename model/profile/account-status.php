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
    
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'deactivate':
            // Désactiver le compte
            $query = "UPDATE users SET is_active = FALSE, updated_at = NOW() WHERE id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            
            // Détruire la session
            session_destroy();
            
            echo json_encode([
                'success' => true,
                'message' => 'Compte désactivé',
                'redirect' => '/login'
            ]);
            break;
            
        case 'request_deletion':
            // Programmer la suppression du compte (30 jours)
            $delete_date = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            $query = "UPDATE users SET 
                        delete_account_requested = TRUE,
                        delete_account_scheduled = :delete_date,
                        updated_at = NOW()
                      WHERE id = :user_id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":delete_date", $delete_date);
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Suppression programmée',
                'delete_date' => $delete_date
            ]);
            break;
            
        case 'cancel_deletion':
            // Annuler la suppression programmée
            $query = "UPDATE users SET 
                        delete_account_requested = FALSE,
                        delete_account_scheduled = NULL,
                        updated_at = NOW()
                      WHERE id = :user_id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Suppression annulée'
            ]);
            break;
            
        case 'export_data':
            // Générer un export des données
            $exportData = [];
            
            // Récupérer les données utilisateur
            $query = "SELECT * FROM users WHERE id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            $exportData['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Récupérer les sessions
            $query = "SELECT * FROM bookings WHERE mentor_id = :user_id OR student_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            $exportData['bookings'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Récupérer les messages
            $query = "SELECT * FROM messages WHERE sender_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            $exportData['messages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Créer un fichier JSON temporaire
            $filename = "export_user_{$user_id}_" . date('Y-m-d') . ".json";
            $filepath = "../../exports/{$filename}";
            
            // Assurez-vous que le dossier exports existe
            if (!is_dir('../../exports')) {
                mkdir('../../exports', 0755, true);
            }
            
            file_put_contents($filepath, json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            echo json_encode([
                'success' => true,
                'message' => 'Export généré',
                'download_url' => "/exports/{$filename}"
            ]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Action non reconnue']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>