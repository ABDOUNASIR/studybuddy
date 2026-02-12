<?php
ini_set('display_errors', 0); header('Content-Type: application/json'); session_start();
require_once '../../config/config.php'; require_once 'AdminUsersModel.php';

if ($_SESSION['user_role'] !== 'admin') exit(json_encode(['error' => 'Interdit']));

$model = new AdminUsersModel(getDatabaseConnection());
$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    echo json_encode(['success' => true, 'users' => $model->getUsers($_GET['search'] ?? '', $_GET['role'] ?? '')]);
} elseif ($action === 'toggle') {
    $model->toggleStatus($_POST['id'], $_POST['status']);
    echo json_encode(['success' => true]);
} elseif ($action === 'delete') {
    $model->deleteUser($_POST['id']);
    echo json_encode(['success' => true]);
}
else {
    echo json_encode(['success' => false, 'error' => 'Action invalide']);
}
// Additional admin actions: promote/demote, reset password, notify
if ($action === 'promote') {
    $id = intval($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? '';
    $ok = $model->changeRole($id, $role);
    if ($ok) {
        echo json_encode(['success' => true]);
    } else echo json_encode(['success' => false, 'error' => 'Impossible de changer le rôle']);
    exit;
}

if ($action === 'reset_password') {
    $id = intval($_POST['id'] ?? 0);
    $newPass = bin2hex(random_bytes(5)); // 10 chars
    $ok = $model->resetPassword($id, $newPass);
    if ($ok) {
        // notify user via NotificationModel (autoload)
        try {
            $user = $model->getUserById($id);
            if ($user) {
                $notif = new NotificationModel(getDatabaseConnection());
                $title = 'Mot de passe réinitialisé';
                $message = "Bonjour " . trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) . ",\n\nVotre mot de passe a été réinitialisé par un administrateur. Nouveau mot de passe : " . $newPass;
                $notif->create($id, 'security', $title, $message, '/view/auth/login.php', 'Se connecter', $id, 'user');
            }
        } catch (Exception $e) { error_log('Notif error: '.$e->getMessage()); }

        echo json_encode(['success' => true]);
    } else echo json_encode(['success' => false, 'error' => 'Impossible de réinitialiser']);
    exit;
}

if ($action === 'notify') {
    $id = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? 'Notification administrateur');
    $message = trim($_POST['message'] ?? '');
    if ($id && $message) {
        try {
            $notif = new NotificationModel(getDatabaseConnection());
            $notif->create($id, 'admin_message', $title, $message, '/view/notifications.php', 'Voir', $id, 'user');
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Erreur notification']);
        }
    } else echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
    exit;
}
?>