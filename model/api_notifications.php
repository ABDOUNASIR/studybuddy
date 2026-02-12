<?php
// model/api_notifications.php

// Configuration
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../config/config.php';
require_once 'NotificationModel.php';

// Vérification auth
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new NotificationModel($db);

    // --- CAS 1 : RÉCUPÉRATION (GET) ---
    if ($method === 'GET') {
        $notifications = $model->getAll($userId);
        $unreadCount = $model->getUnreadCount($userId);
        
        echo json_encode([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    } 
    // --- CAS 2 : ACTIONS (POST) ---
    elseif ($method === 'POST') {
        // On récupère les données JSON envoyées
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'mark_read') {
            $id = $input['id'] ?? 0;
            $model->markAsRead($id, $userId);
            echo json_encode(['success' => true]);

        } elseif ($action === 'mark_all_read') {
            $model->markAllAsRead($userId);
            echo json_encode(['success' => true]);

        } elseif ($action === 'delete') {
            $id = $input['id'] ?? 0;
            $model->delete($id, $userId);
            echo json_encode(['success' => true]);
            
        } else {
            throw new Exception("Action inconnue");
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>