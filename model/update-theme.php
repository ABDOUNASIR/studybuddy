<?php
require_once '../config/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
    $user_id = $_SESSION['user_id'];
    $theme = intval($_POST['theme']);
    
    // Valider le thème (1 ou 2 seulement)
    if ($theme !== 1 && $theme !== 2) {
        echo json_encode(['success' => false, 'message' => 'Thème invalide']);
        exit;
    }
    
    try {
        $db = getDatabaseConnection();
        if (!$db) {
            throw new Exception('Erreur de connexion à la base de données');
        }
        
        // Mettre à jour le thème dans la base de données
        $query = "UPDATE users SET theme = :theme WHERE id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":theme", $theme);
        $stmt->bindParam(":user_id", $user_id);
        
        if ($stmt->execute()) {
            // Mettre à jour le cookie
            setcookie('studybuddy_theme', $theme, time() + (365 * 24 * 60 * 60), '/');
            
            echo json_encode([
                'success' => true, 
                'message' => 'Thème mis à jour',
                'theme' => $theme
            ]);
        } else {
            throw new Exception('Erreur lors de la mise à jour du thème');
        }
        
    } catch (Exception $e) {
        error_log("Erreur mise à jour thème: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>