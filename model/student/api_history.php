<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'StudentHistoryModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$studentId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new StudentHistoryModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'stats') {
            echo json_encode(['success' => true, 'stats' => $model->getStats($studentId)]);
        } 
        elseif ($action === 'details') {
            echo json_encode(['success' => true, 'session' => $model->getSessionDetails($_GET['id'])]);
        } 
        else {
            // Liste filtrée
            $filters = [
                'period' => $_GET['period'] ?? 'all',
                'subject' => $_GET['subject'] ?? '',
                'status' => $_GET['status'] ?? '',
                'rating' => $_GET['rating'] ?? 0,
                'type' => $_GET['type'] ?? '',
                'sort' => $_GET['sort'] ?? 'recent'
            ];
            $offset = $_GET['offset'] ?? 0;
            
            $history = $model->getHistory($studentId, $filters, $offset);
            echo json_encode(['success' => true, 'history' => $history]);
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>