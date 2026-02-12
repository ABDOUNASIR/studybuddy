<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'StudentFavoritesModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$studentId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new StudentFavoritesModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'list') {
            $filters = [
                'sort' => $_GET['sort'] ?? 'recent'
            ];
            echo json_encode([
                'success' => true,
                'favorites' => $model->getFavorites($studentId, $filters),
                'stats' => $model->getStats($studentId)
            ]);
        }
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($input['action'] === 'remove') {
            $model->removeFavorite($studentId, $input['mentor_id']);
            echo json_encode(['success' => true]);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    // Log detailed error for debugging
    $logPath = __DIR__ . '/../../logs/api_favorite.log';
    $reqAction = $_GET['action'] ?? ($input['action'] ?? '');
    $payload = file_get_contents('php://input');
    $log = "[" . date('Y-m-d H:i:s') . "] user_id={$studentId} action={$reqAction} error=" . $e->getMessage() . "\nTrace:\n" . $e->getTraceAsString() . "\nPayload:\n" . $payload . "\n\n";
    @file_put_contents($logPath, $log, FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur. Voir logs/api_favorite.log']);
}
?>