<?php
ini_set('display_errors', 0); header('Content-Type: application/json'); session_start();
require_once '../../config/config.php'; require_once 'AdminSettingsModel.php';

if ($_SESSION['user_role'] !== 'admin') exit;

$model = new AdminSettingsModel(getDatabaseConnection());
$action = $_REQUEST['action'] ?? '';

if ($action === 'get') {
    echo json_encode(['success' => true, 'settings' => $model->getAll()]);
} elseif ($action === 'update') {
    $model->update($_POST['settings']);
    echo json_encode(['success' => true]);
}
?>