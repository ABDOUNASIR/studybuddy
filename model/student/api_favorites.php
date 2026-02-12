<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../../config/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();

    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? 'add';
        $mentorId = $input['mentor_id'] ?? null;

        if (!$mentorId) {
            echo json_encode(['success' => false, 'error' => 'Mentor_id manquant']);
            exit;
        }

        if ($action === 'add') {
            // Insert (ignore duplicate)
            $stmt = $db->prepare("INSERT IGNORE INTO favorites (student_id, mentor_id, created_at) VALUES (?, ?, NOW())");
            $ok = $stmt->execute([$userId, $mentorId]);
            if ($ok) echo json_encode(['success' => true]);
            else echo json_encode(['success' => false, 'error' => 'Insertion échouée']);
            exit;
        }

        if ($action === 'remove') {
            $stmt = $db->prepare("DELETE FROM favorites WHERE student_id = ? AND mentor_id = ?");
            $ok = $stmt->execute([$userId, $mentorId]);
            if ($ok) echo json_encode(['success' => true]);
            else echo json_encode(['success' => false, 'error' => 'Suppression échouée']);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'Action inconnue']);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
