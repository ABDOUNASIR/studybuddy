<?php
// model/api_dashboard.php

ini_set('display_errors', 0); // Pas d'erreurs dans le JSON
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../config/config.php';
require_once 'DashboardModel.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    $dashboardModel = new DashboardModel($db);

    // Récupération des données
    $data = [
        'stats' => $dashboardModel->getStudentStats($userId),
        'upcomingSessions' => $dashboardModel->getUpcomingSessions($userId),
        'notifications' => $dashboardModel->getNotifications($userId),
        'user_info' => [
            'first_name' => $_SESSION['user_first_name'] ?? 'Étudiant'
        ]
    ];

    echo json_encode(['success' => true, 'data' => $data]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>