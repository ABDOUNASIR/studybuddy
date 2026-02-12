<?php
ini_set('display_errors', 0); header('Content-Type: application/json'); session_start();
require_once '../../config/config.php'; require_once 'AdminSubjectsModel.php';

if ($_SESSION['user_role'] !== 'admin') exit;

$model = new AdminSubjectsModel(getDatabaseConnection());
$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    echo json_encode(['success' => true, 'subjects' => $model->getSubjects()]);
} elseif ($action === 'add') {
    $model->addSubject($_POST['name'], $_POST['category']);
    echo json_encode(['success' => true]);
} elseif ($action === 'delete') {
    $model->deleteSubject($_POST['id']);
    echo json_encode(['success' => true]);
}
?>