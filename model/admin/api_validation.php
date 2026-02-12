<?php
ini_set('display_errors', 0); header('Content-Type: application/json'); session_start();
require_once '../../config/config.php'; require_once 'AdminValidationModel.php';
// NotificationModel will be autoloaded from model/NotificationModel.php

if ($_SESSION['user_role'] !== 'admin') exit(json_encode(['error' => 'Interdit']));

$db = getDatabaseConnection();
$model = new AdminValidationModel($db);
$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    echo json_encode(['success' => true, 'mentors' => $model->getPendingMentors()]);

} elseif ($action === 'validate') {
    $id = intval($_POST['id'] ?? 0);
    // fetch user info
    $u = $db->prepare("SELECT id, email, first_name, last_name FROM users WHERE id = ? LIMIT 1");
    $u->execute([$id]);
    $user = $u->fetch(PDO::FETCH_ASSOC);

    $res = $model->validateMentor($id);

    // create notification for the user
    if ($res && $user) {
        try {
            $notif = new NotificationModel($db);
            $title = 'Compte mentor approuvé';
            $message = "Bonjour " . trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) . ",\n\nVotre demande pour devenir mentor a été approuvée. Vous pouvez maintenant accéder aux fonctionnalités mentor.";
            $actionUrl = '../../view/profile.php';
            $notif->create($user['id'], 'mentor_validation', $title, $message, $actionUrl, 'Voir mon profil', $user['id'], 'user');
        } catch (Exception $e) {
            error_log('Notif error: ' . $e->getMessage());
        }
    }

    echo json_encode(['success' => true]);

} elseif ($action === 'reject') {
    $id = intval($_POST['id'] ?? 0);
    $u = $db->prepare("SELECT id, email, first_name, last_name FROM users WHERE id = ? LIMIT 1");
    $u->execute([$id]);
    $user = $u->fetch(PDO::FETCH_ASSOC);

    $res = $model->rejectMentor($id);

    if ($res && $user) {
        try {
            $notif = new NotificationModel($db);
            $title = 'Demande mentor rejetée';
            $message = "Bonjour " . trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) . ",\n\nNous avons examiné votre demande pour devenir mentor et elle a été rejetée. Vous pouvez contacter le support pour plus d'informations.";
            $actionUrl = '/view/profile.php';
            $notif->create($user['id'], 'mentor_validation_reject', $title, $message, $actionUrl, 'Voir mon profil', $user['id'], 'user');
        } catch (Exception $e) {
            error_log('Notif error: ' . $e->getMessage());
        }
    }

    echo json_encode(['success' => true]);
}
?>