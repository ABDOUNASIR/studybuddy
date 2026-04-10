<?php
// view/super_admin/toggle_mentor.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
action:
$action = $_GET['action'] ?? '';

if ($id <= 0 || !in_array($action, ['activate','deactivate'])) {
    redirectWithMessage('mentors.php', 'error', 'Paramètres invalides.');
}

try {
    if ($action === 'activate') {
        $stmt = $db->prepare("UPDATE users SET is_active = 1 WHERE id = ? AND role = 'mentor'");
        $stmt->execute([$id]);
        logActivity($_SESSION['user_id'], 'mentor_activated', "Mentor #$id activé", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('mentors.php', 'success', 'Mentor activé.');
    } else {
        $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = ? AND role = 'mentor'");
        $stmt->execute([$id]);
        logActivity($_SESSION['user_id'], 'mentor_deactivated', "Mentor #$id désactivé", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('mentors.php', 'success', 'Mentor désactivé.');
    }
} catch (Exception $e) {
    redirectWithMessage('mentors.php', 'error', 'Erreur lors de la mise à jour.');
}

