<?php
// config/super_admin_check.php
// Vérification des droits super admin

function requireSuperAdmin() {
    if (!isLoggedIn()) {
        redirectWithMessage('../view/auth/login', 'error', 'Veuillez vous connecter pour accéder à cette page.');
    }
    
    if ($_SESSION['user_role'] !== 'super_admin') {
        redirectWithMessage('../view/student_dashboard', 'error', 'Accès non autorisé. Espace super admin uniquement.');
    }
}

function isSuperAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'super_admin';
}

// Obtenir le nombre d'utilisateurs en ligne
function getOnlineUsersCount() {
    $db = getDatabaseConnection();
    $stmt = $db->query("
        SELECT COUNT(DISTINCT user_id) as count 
        FROM active_sessions 
        WHERE last_activity > DATE_SUB(NOW(), INTERVAL 15 MINUTE)
    ");
    return $stmt->fetch()['count'];
}

// Obtenir les logs récents
function getRecentActivityLogs($limit = 50) {
    $db = getDatabaseConnection();
    $stmt = $db->prepare("
        SELECT al.*, u.first_name, u.last_name, u.email 
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        ORDER BY al.created_at DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}