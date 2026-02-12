<?php
// model/api_profile.php

// 1. DÉSACTIVER L'AFFICHAGE DES ERREURS (pour ne pas casser le JSON)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// 2. DÉMARRER LA TEMPORISATION (Capture tout ce qui serait affiché par erreur)
ob_start();

// 3. Header JSON
header('Content-Type: application/json; charset=utf-8');

session_start();

// Inclusion de la config
// Note : Utilisez __DIR__ pour des chemins absolus fiables
require_once'../../config/config.php';
// Si vous avez un fichier Model, incluez-le ici
// require_once __DIR__ . '/UserModel.php'; 

$response = [];

try {
    // Vérification de connexion
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Non connecté');
    }

    $userId = $_SESSION['user_id'];
    $db = getDatabaseConnection();

    // --- VOTRE LOGIQUE SQL ICI ---
    // Exemple basique :
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception("Utilisateur introuvable");
    }
    
    // Nettoyage des données sensibles
    unset($user['password']);

    // --- FIN LOGIQUE ---

    $response = [
        'success' => true,
        'user' => $user
    ];

} catch (Exception $e) {
    // En cas d'erreur, on prépare une réponse JSON propre
    http_response_code(500); // Optionnel : Code erreur serveur
    $response = [
        'success' => false,
        'error' => $e->getMessage()
    ];
}

// 4. NETTOYER LE TAMPON (On efface toutes les erreurs PHP ou espaces vides qui auraient pu s'imprimer avant)
ob_clean(); 

// 5. ENVOYER LE JSON FINAL
echo json_encode($response);
exit;
?>