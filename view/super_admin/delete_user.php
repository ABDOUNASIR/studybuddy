<?php
// view/super_admin/delete_user.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirectWithMessage('users.php', 'error', 'Utilisateur invalide.');

if ($id == $_SESSION['user_id']) {
    redirectWithMessage('users.php', 'error', 'Vous ne pouvez pas supprimer votre propre compte.');
}

// Supprimer l'utilisateur (soft delete could be preferable)
try {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    logActivity($_SESSION['user_id'], 'user_deleted', "Utilisateur #$id supprimé");
    redirectWithMessage('users.php', 'success', 'Utilisateur supprimé.');
} catch (Exception $e) {
    redirectWithMessage('users.php', 'error', 'Erreur lors de la suppression.');
}
