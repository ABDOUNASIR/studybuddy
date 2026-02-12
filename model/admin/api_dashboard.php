<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'AdminDashboardModel.php';

// Sécurité Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Accès interdit']);
    exit;
}

try {
    $db = getDatabaseConnection();
    $model = new AdminDashboardModel($db);

    echo json_encode([
        'success' => true,
        'stats' => $model->getStats(),
        'users' => $model->getRecentUsers(),
        'reports' => $model->getRecentReports()
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>