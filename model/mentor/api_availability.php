<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../../config/config.php';
require_once 'MentorAvailabilityModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$mentorId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MentorAvailabilityModel($db);

    if ($method === 'GET') {
        echo json_encode([
            'success' => true,
            'availabilities' => $model->getAll($mentorId),
            'stats' => $model->getStats($mentorId)
        ]);
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'add') {
            $model->add($mentorId, $input);
            echo json_encode(['success' => true, 'message' => 'Disponibilité ajoutée']);
        }
        elseif ($action === 'edit') {
            if(!isset($input['id'])) throw new Exception("ID manquant");
            $model->update($input['id'], $mentorId, $input);
            echo json_encode(['success' => true, 'message' => 'Disponibilité modifiée']);
        }
        elseif ($action === 'delete') {
            if(!isset($input['id'])) throw new Exception("ID manquant");
            $model->delete($input['id'], $mentorId);
            echo json_encode(['success' => true, 'message' => 'Disponibilité supprimée']);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>