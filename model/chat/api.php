<?php
// model/chat/api.php

// 1. DÉSACTIVER L'AFFICHAGE DES ERREURS (Elles iront dans les logs, pas à l'écran)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// 2. DÉMARRER LA TEMPORISATION DE SORTIE
// Cela capture tout ce qui est affiché (erreurs, espaces vides) avant l'envoi du JSON
ob_start();

// 3. Configuration des Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// 4. Session Sécurisée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour envoyer la réponse JSON proprement
function sendJsonResponse($data, $code = 200) {
    // On vide le tampon (efface les erreurs PHP potentielles qui ont été capturées)
    ob_clean(); 
    
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

// Fonction pour gérer les erreurs fatales
function handleFatalError() {
    $error = error_get_last();
    if ($error && ($error['type'] === E_ERROR || $error['type'] === E_USER_ERROR)) {
        // On vide le tampon qui contient le HTML de l'erreur fatale
        ob_clean();
        $response = [
            'success' => false,
            'error' => 'Erreur fatale serveur',
            'debug' => $error['message'] . ' on line ' . $error['line']
        ];
        http_response_code(500);
        echo json_encode($response);
        exit();
    }
}
register_shutdown_function('handleFatalError');

// 5. Vérification Auth
if (!isset($_SESSION['user_id'])) {
    sendJsonResponse(['success' => false, 'error' => 'Non authentifié'], 401);
}

// 6. Inclusions
try {
    // Vérifiez bien ces chemins !
    require_once __DIR__ . '/ChatController.php';
    require_once __DIR__ . '/../../config/config.php';
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'error' => 'Erreur de chargement: ' . $e->getMessage()], 500);
}

// 7. Routeur
try {
    $action = $_GET['action'] ?? '';
    
    // Si c'est du JSON raw (fetch POST)
    if (empty($action)) {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
    }

    // Récupération POST classique
    if (empty($action) && isset($_POST['action'])) {
        $action = $_POST['action'];
    }

    if (empty($action)) {
        sendJsonResponse(['success' => false, 'error' => 'Action requise'], 400);
    }

    $controller = new ChatController();
    
    // Fusion des données
    $data = array_merge($_GET, $_POST);
    $inputJSON = json_decode(file_get_contents('php://input'), true);
    if ($inputJSON) {
        $data = array_merge($data, $inputJSON);
    }

    // 8. Exécution du contrôleur
    // Note: Le contrôleur doit maintenant retourner les données au lieu de faire echo
    // Nous allons modifier légèrement comment le contrôleur répond ou capturer sa sortie
    
    // Hack temporaire pour votre contrôleur existant :
    // Votre contrôleur fait des 'echo json_encode' et 'exit'.
    // Comme nous avons ob_start(), ces echos seront capturés.
    // Nous devons juste appeler la fonction.
    
    // IMPORTANT : On vide le tampon juste avant d'appeler le contrôleur
    // pour être sûr qu'il n'y a pas de warning résiduel
    ob_clean(); 
    
    $controller->handleRequest($action, $data, $_FILES);
    
    // Si le contrôleur n'a pas fait exit(), on récupère ce qu'il a affiché
    $output = ob_get_clean();
    if (!empty($output)) {
        echo $output;
    } else {
        // Cas où le contrôleur n'a rien renvoyé
        echo json_encode(['success' => false, 'error' => 'Réponse vide du contrôleur']);
    }

} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
} catch (Error $e) {
    // Capture les erreurs PHP 7+ (TypeError, ArgumentCountError, etc.)
    sendJsonResponse(['success' => false, 'error' => 'Erreur critique: ' . $e->getMessage()], 500);
}
?>