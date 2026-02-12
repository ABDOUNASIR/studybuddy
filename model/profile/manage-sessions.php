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
$current_session_id = session_id();

try {
    $db = getDatabaseConnection();
    
    // Récupérer l'action
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? 'list';
    $session_id = $input['session_id'] ?? null;
    
    switch ($action) {
        case 'list':
            // Lister toutes les sessions
            $query = "SELECT 
                        id, session_id, user_agent, ip_address, last_activity, is_current,
                        DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as created_formatted
                      FROM active_sessions 
                      WHERE user_id = :user_id 
                      ORDER BY last_activity DESC";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'sessions' => $sessions
            ]);
            break;
            
        case 'terminate':
            // Terminer une session spécifique
            if (!$session_id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de session requis']);
                exit;
            }
            
            $query = "DELETE FROM active_sessions WHERE session_id = :session_id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":session_id", $session_id);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Session terminée'
            ]);
            break;
            
        case 'terminate_all':
            // Terminer toutes les sessions sauf la courante
            $query = "DELETE FROM active_sessions WHERE user_id = :user_id AND session_id != :current_session";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":current_session", $current_session_id);
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Toutes les autres sessions ont été terminées'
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