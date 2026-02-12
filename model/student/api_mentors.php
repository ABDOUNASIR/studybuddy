<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'StudentMentorsModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$studentId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new StudentMentorsModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'stats') {
            echo json_encode(['success' => true, 'stats' => $model->getGlobalStats()]);
        } 
        elseif ($action === 'details') {
            echo json_encode(['success' => true, 'mentor' => $model->getMentorDetails($_GET['id'])]);
        } 
        else {
            // Liste filtrée
            $filters = [
                'student_id' => $studentId,
                'search' => $_GET['search'] ?? '',
                'subject' => $_GET['subject'] ?? '',
                'university' => $_GET['university'] ?? '',
                'rating' => $_GET['rating'] ?? 0,
                'availability' => $_GET['availability'] ?? '',
                'sort' => $_GET['sort'] ?? 'relevance'
            ];
            $offset = $_GET['offset'] ?? 0;
            
            $mentors = $model->searchMentors($filters, $offset);
            echo json_encode(['success' => true, 'mentors' => $mentors]);
        }
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if ($input['action'] === 'toggle_favorite') {
            $status = $model->toggleFavorite($studentId, $input['mentor_id']);
            echo json_encode(['success' => true, 'status' => $status]);
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>