<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'SearchMentorModel.php';

// Optionnel : vérifier si connecté
// if (!isset($_SESSION['user_id'])) { ... }

try {
    $db = getDatabaseConnection();
    $model = new SearchMentorModel($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération des filtres JSON
        $input = json_decode(file_get_contents('php://input'), true);
        
        $filters = [
            'search' => $input['search'] ?? '',
            'subject' => $input['subject'] ?? '',
            'expertise' => $input['expertise'] ?? [], // Array
            'rating' => $input['rating'] ?? 0,
            'availability' => $input['availability'] ?? [], // Array
            'modality' => $input['modality'] ?? [], // Array
            'sort' => $input['sort'] ?? 'relevance'
        ];

        $mentors = $model->searchMentors($filters);
        
        echo json_encode(['success' => true, 'mentors' => $mentors]);
    } 
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Chargement initial (liste des matières pour le select)
        if (isset($_GET['action']) && $_GET['action'] === 'init') {
            echo json_encode(['success' => true, 'subjects' => $model->getSubjectsList()]);
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>