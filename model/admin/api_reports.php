<?php
ini_set('display_errors', 0); header('Content-Type: application/json'); session_start();
require_once '../../config/config.php'; require_once 'AdminReportsModel.php';

if ($_SESSION['user_role'] !== 'admin') exit;

$model = new AdminReportsModel(getDatabaseConnection());
$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    echo json_encode(['success' => true, 'reports' => $model->getReports()]);
} elseif ($action === 'resolve') {
    $model->resolveReport($_POST['id'], $_POST['status']);
    echo json_encode(['success' => true]);
}
?>