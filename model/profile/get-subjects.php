<?php
// model/api_subjects.php

// 1. DÉMARRAGE DU TAMPON IMMÉDIAT (Ligne 1 absolue)
ob_start();

// 2. CONFIGURATION DES ERREURS
error_reporting(0); // Désactiver l'affichage HTML des erreurs
ini_set('display_errors', 0);

// 3. HEADER JSON
header('Content-Type: application/json; charset=utf-8');

// 4. INCLUSION CONFIG (Chemin absolu)
require_once '../../config/config.php';

$response = [];

try {
    // Connexion BDD
    $db = getDatabaseConnection();
    if (!$db) {
        throw new Exception('Impossible de se connecter à la base de données');
    }

    // Requête
    $query = "SELECT * FROM subjects WHERE is_active = 1 ORDER BY category ASC, name ASC";
    $stmt = $db->prepare($query);
    
    if (!$stmt->execute()) {
        throw new Exception('Erreur lors de l\'exécution de la requête');
    }
    
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Succès
    $response = [
        'success' => true,
        'subjects' => $subjects
    ];

} catch (Exception $e) {
    // Erreur
    $response = [
        'success' => false,
        'error' => $e->getMessage()
    ];
}

// 5. NETTOYAGE FINAL ET ENVOI
// On efface tout ce qui a pu être écrit par erreur avant (espaces dans config.php, warnings, etc.)
ob_clean();

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
?>