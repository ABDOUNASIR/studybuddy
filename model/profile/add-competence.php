<?php
session_start();
require_once '../../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'mentor') {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['subject_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Données invalides']);
    exit;
}

try {
    $db = getDatabaseConnection();
    
    // Vérifier si la compétence existe déjà
    $checkQuery = "SELECT id FROM mentor_subjects WHERE user_id = :user_id AND subject_id = :subject_id";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":user_id", $user_id);
    $checkStmt->bindParam(":subject_id", $data['subject_id']);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        echo json_encode(['error' => 'Vous avez déjà cette compétence']);
        exit;
    }
    
    // Ajouter la compétence
    $query = "INSERT INTO mentor_subjects 
              (user_id, subject_id, expertise_level, description, years_experience, created_at) 
              VALUES (:user_id, :subject_id, :expertise_level, :description, :years_experience, NOW())";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->bindParam(":subject_id", $data['subject_id']);
    $stmt->bindParam(":expertise_level", $data['expertise_level']);
    $stmt->bindParam(":description", $data['description']);
    $stmt->bindParam(":years_experience", $data['years_experience']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Compétence ajoutée avec succès'
        ]);
    } else {
        throw new Exception('Erreur lors de l\'ajout');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}
?>