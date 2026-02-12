<?php
// model/mentor/api_dashboard.php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../../config/config.php';
require_once 'MentorDashboardModel.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$mentorId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MentorDashboardModel($db);

    if ($method === 'GET') {
        $data = [
            'stats' => $model->getStats($mentorId),
            'currentSession' => $model->getCurrentSession($mentorId),
            'upcomingSessions' => $model->getUpcomingSessions($mentorId),
            'pendingRequests' => $model->getPendingRequests($mentorId),
            'recentReviews' => $model->getRecentReviews($mentorId),
            'userFirstName' => $_SESSION['user_first_name'] ?? 'Mentor'
        ];
        echo json_encode(['success' => true, 'data' => $data]);
    }
    
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
        $requestId = $input['request_id'] ?? 0;

        if ($action === 'accept' || $action === 'decline') {
            $status = ($action === 'accept') ? 'confirmed' : 'rejected';
            $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE id = ? AND mentor_id = ?");
            $stmt->execute([$status, $requestId, $mentorId]);
            echo json_encode(['success' => true]);
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>