<?php
// view/super_admin/toggle_user.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
action:
$action = $_GET['action'] ?? '';

if ($id <= 0 || !in_array($action, ['activate','deactivate'])) {
    redirectWithMessage('users.php', 'error', 'Paramètres invalides.');
}

try {
    if ($action === 'activate') {
        $stmt = $db->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($_SESSION['user_id'], 'user_activated', "Utilisateur #$id activé", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('users.php', 'success', 'Utilisateur activé.');
    } else {
        if ($id == $_SESSION['user_id']) {
            redirectWithMessage('users.php', 'error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }
        $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        $stmt->execute([$id]);
        logActivity($_SESSION['user_id'], 'user_deactivated', "Utilisateur #$id désactivé", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('users.php', 'success', 'Utilisateur désactivé.');
    }
} catch (Exception $e) {
    redirectWithMessage('users.php', 'error', 'Erreur lors de la mise à jour.');
}
