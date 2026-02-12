<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'StudentMentorProfileModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$studentId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new StudentMentorProfileModel($db);

    if ($method === 'GET') {
        $mentorId = $_GET['id'] ?? 0;
        $profile = $model->getMentorProfile($mentorId, $studentId);
        echo json_encode(['success' => true, 'profile' => $profile]);
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'toggle_favorite') {
            $isFav = $model->toggleFavorite($studentId, $input['mentor_id']);
            echo json_encode(['success' => true, 'is_favorite' => $isFav]);
        }
        elseif ($action === 'report_user') {
            $model->submitReport($studentId, $input['mentor_id'], $input['reason'], $input['details']);
            echo json_encode(['success' => true, 'message' => 'Signalement envoyé aux administrateurs.']);
        }
        elseif ($action === 'submit_review') {
            $model->submitReview($studentId, $input['mentor_id'], $input['rating'], $input['comment']);
            echo json_encode(['success' => true, 'message' => 'Avis publié avec succès !']);
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>