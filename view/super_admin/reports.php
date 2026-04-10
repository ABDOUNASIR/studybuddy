<?php
// view/super_admin/reports.php
// Gestion complète des signalements et modération
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
// masquer les erreurs de deprecation pour éviter les problèmes d'affichage
error_reporting(E_ALL & ~E_DEPRECATED);

requireSuperAdmin();

$db = getDatabaseConnection();

// =============================================
// FONCTIONS INTÉGRÉES
// =============================================

function getReportStatusBadge($status) {
    switch($status) {
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'investigating': return 'bg-blue-100 text-blue-800';
        case 'resolved': return 'bg-green-100 text-green-800';
        case 'dismissed': return 'bg-gray-100 text-gray-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function getReportStatusLabel($status) {
    switch($status) {
        case 'pending': return 'En attente';
        case 'investigating': return 'En cours';
        case 'resolved': return 'Résolu';
        case 'dismissed': return 'Rejeté';
        default: return $status;
    }
}

function getReportPriorityBadge($priority) {
    switch($priority) {
        case 'urgent': return 'bg-red-100 text-red-800 border-red-200';
        case 'high': return 'bg-orange-100 text-orange-800 border-orange-200';
        case 'medium': return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'low': return 'bg-green-100 text-green-800 border-green-200';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function getReportPriorityLabel($priority) {
    switch($priority) {
        case 'urgent': return 'Urgent';
        case 'high': return 'Élevée';
        case 'medium': return 'Moyenne';
        case 'low': return 'Faible';
        default: return $priority;
    }
}

function getReportTypeIcon($type) {
    switch($type) {
        case 'behavior': return 'fas fa-exclamation-triangle';
        case 'content': return 'fas fa-file-alt';
        case 'safety': return 'fas fa-shield-alt';
        case 'technical': return 'fas fa-wrench';
        case 'other': return 'fas fa-question-circle';
        default: return 'fas fa-flag';
    }
}

function getReportTypeLabel($type) {
    switch($type) {
        case 'behavior': return 'Comportement';
        case 'content': return 'Contenu';
        case 'safety': return 'Sécurité';
        case 'technical': return 'Technique';
        case 'other': return 'Autre';
        default: return $type;
    }
}

function sendReportNotification($user_id, $type, $title, $message, $reference_id) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("
        INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type, created_at)
        VALUES (?, ?, ?, ?, ?, 'report', NOW())
    ");
    
    return $stmt->execute([$user_id, $type, $title, $message, $reference_id]);
}

function logModerationAction($admin_id, $action, $report_id, $details) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("
        INSERT INTO activity_logs (user_id, activity_type, description, ip_address, created_at)
        VALUES (?, 'moderation', ?, ?, ?, NOW())
    ");
    
    return $stmt->execute([
        $admin_id,
        "Action de modération #$report_id: $action",
        json_encode($details),
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

function blockUser($user_id, $reason, $duration_days = null, $blocked_by) {
    $db = getDatabaseConnection();
    
    // Désactiver le compte
    $stmt = $db->prepare("UPDATE users SET is_active = 0, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$user_id]);
    
    // Ajouter une note de blocage
    $blocked_until = $duration_days ? date('Y-m-d H:i:s', strtotime("+$duration_days days")) : null;
    
    $stmt = $db->prepare("
        INSERT INTO user_restrictions (user_id, restricted_by, restriction_type, reason, expires_at, created_at)
        VALUES (?, ?, 'account_ban', ?, ?, NOW())
    ");
    $stmt->execute([$user_id, $blocked_by, $reason, $blocked_until]);
    
    // Notifier l'utilisateur
    $duration_text = $duration_days ? "$duration_days jours" : "indéfiniment";
    sendReportNotification(
        $user_id,
        'system',
        'Compte désactivé',
        "Votre compte a été désactivé pour la raison suivante : $reason. Durée : $duration_text",
        null
    );
    
    return true;
}

function warnUser($user_id, $reason, $warned_by) {
    $db = getDatabaseConnection();
    
    // Ajouter un avertissement
    $stmt = $db->prepare("
        INSERT INTO user_restrictions (user_id, restricted_by, restriction_type, reason, created_at)
        VALUES (?, ?, 'warning', ?, NOW())
    ");
    $stmt->execute([$user_id, $warned_by, $reason]);
    
    // Compter les avertissements
    $stmt = $db->prepare("
        SELECT COUNT(*) as count FROM user_restrictions 
        WHERE user_id = ? AND restriction_type = 'warning'
        AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $stmt->execute([$user_id]);
    $warning_count = $stmt->fetch()['count'] ?? 1;
    
    // Notifier l'utilisateur
    sendReportNotification(
        $user_id,
        'system',
        'Avertissement',
        "Vous avez reçu un avertissement. Raison : $reason. (Avertissement #$warning_count)",
        null
    );
    
    // Si trop d'avertissements, bloquer automatiquement
    if ($warning_count >= 3) {
        blockUser($user_id, "Trop d'avertissements (3 en 30 jours)", 30, $warned_by);
        return "warning_and_block";
    }
    
    return true;
}

function deleteReportedContent($content_type, $content_id, $deleted_by, $reason) {
    $db = getDatabaseConnection();
    
    switch($content_type) {
        case 'message':
            $stmt = $db->prepare("UPDATE messages SET is_active = 0, deleted_at = NOW(), deleted_by = ? WHERE id = ?");
            $stmt->execute([$deleted_by, $content_id]);
            break;
        case 'review':
            $stmt = $db->prepare("UPDATE reviews SET is_approved = 0, reported = 1 WHERE id = ?");
            $stmt->execute([$content_id]);
            break;
        case 'booking':
            $stmt = $db->prepare("UPDATE bookings SET status = 'cancelled', cancelled_by = 'admin', cancellation_reason = ? WHERE id = ?");
            $stmt->execute([$reason, $content_id]);
            break;
    }
    
    return true;
}

// =============================================
// CRÉATION DES TABLES SI NÉCESSAIRES
// =============================================

// Table pour les restrictions utilisateur
$db->exec("
    CREATE TABLE IF NOT EXISTS user_restrictions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        restricted_by INT NOT NULL,
        restriction_type ENUM('warning', 'account_ban', 'session_ban', 'content_restriction') NOT NULL,
        reason TEXT NOT NULL,
        expires_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (restricted_by) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user (user_id),
        INDEX idx_type (restriction_type),
        INDEX idx_expires (expires_at)
    )
");

// Table pour les notes de modération
$db->exec("
    CREATE TABLE IF NOT EXISTS moderation_notes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        report_id INT NOT NULL,
        admin_id INT NOT NULL,
        note TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
        FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_report (report_id)
    )
");

// =============================================
// TRAITEMENT DES ACTIONS
// =============================================

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

// Filtres
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$priority_filter = isset($_GET['priority']) ? $_GET['priority'] : '';
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "r.status = ?";
    $params[] = $status_filter;
}

if ($priority_filter) {
    $where_conditions[] = "r.priority = ?";
    $params[] = $priority_filter;
}

if ($type_filter) {
    $where_conditions[] = "r.report_type = ?";
    $params[] = $type_filter;
}

if ($date_from) {
    $where_conditions[] = "DATE(r.created_at) >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $where_conditions[] = "DATE(r.created_at) <= ?";
    $params[] = $date_to;
}

if ($search) {
    $where_conditions[] = "(r.title LIKE ? OR r.description LIKE ? OR 
                            reporter.first_name LIKE ? OR reporter.last_name LIKE ? OR 
                            reported.first_name LIKE ? OR reported.last_name LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Compter le total des signalements
$count_sql = "
    SELECT COUNT(DISTINCT r.id) as total 
    FROM reports r
    JOIN users reporter ON r.reporter_id = reporter.id
    JOIN users reported ON r.reported_user_id = reported.id
    $where_clause
";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_reports = $count_stmt->fetch()['total'] ?? 0;
$total_pages = ceil($total_reports / $limit);

// Récupérer les signalements
$sql = "
    SELECT 
        r.id,
        r.report_type,
        r.title,
        r.description,
        r.evidence,
        r.status,
        r.priority,
        r.created_at,
        r.updated_at,
        r.resolved_at,
        r.admin_notes,
        r.resolution,
        
        -- Auteur du signalement
        reporter.id as reporter_id,
        reporter.first_name as reporter_first_name,
        reporter.last_name as reporter_last_name,
        reporter.email as reporter_email,
        reporter.avatar as reporter_avatar,
        reporter.role as reporter_role,
        
        -- Utilisateur signalé
        reported.id as reported_id,
        reported.first_name as reported_first_name,
        reported.last_name as reported_last_name,
        reported.email as reported_email,
        reported.avatar as reported_avatar,
        reported.role as reported_role,
        reported.is_active as reported_is_active,
        reported.is_verified as reported_is_verified,
        
        -- Admin assigné
        admin.id as admin_id,
        admin.first_name as admin_first_name,
        admin.last_name as admin_last_name,
        
        -- Session associée (si applicable)
        b.id as booking_id,
        b.title as booking_title,
        b.session_date as booking_date,
        b.status as booking_status,
        
        -- Statistiques sur l'utilisateur signalé
        (SELECT COUNT(*) FROM reports WHERE reported_user_id = reported.id) as total_reports,
        (SELECT COUNT(*) FROM reports WHERE reported_user_id = reported.id AND status = 'pending') as pending_reports,
        (SELECT COUNT(*) FROM user_restrictions WHERE user_id = reported.id AND restriction_type = 'warning') as warning_count,
        (SELECT COUNT(*) FROM user_restrictions WHERE user_id = reported.id AND restriction_type = 'account_ban') as ban_count,
        
        -- Notes de modération
        GROUP_CONCAT(DISTINCT CONCAT(mn.note, '||', mn.created_at, '||', a.first_name, ' ', a.last_name) SEPARATOR ';;') as moderation_notes
        
    FROM reports r
    JOIN users reporter ON r.reporter_id = reporter.id
    JOIN users reported ON r.reported_user_id = reported.id
    LEFT JOIN users admin ON r.assigned_admin_id = admin.id
    LEFT JOIN bookings b ON r.booking_id = b.id
    LEFT JOIN moderation_notes mn ON r.id = mn.report_id
    LEFT JOIN users a ON mn.admin_id = a.id
    $where_clause
    GROUP BY r.id
    ORDER BY 
        CASE 
            WHEN r.priority = 'urgent' THEN 1
            WHEN r.priority = 'high' THEN 2
            WHEN r.priority = 'medium' THEN 3
            WHEN r.priority = 'low' THEN 4
        END,
        CASE WHEN r.status = 'pending' THEN 1 ELSE 2 END,
        r.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les statistiques globales
$stats = [];

// Total signalements
$stmt = $db->query("SELECT COUNT(*) as total FROM reports");
$stats['total'] = $stmt->fetch()['total'] ?? 0;

// Signalements par statut
$stmt = $db->query("
    SELECT 
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'investigating' THEN 1 ELSE 0 END) as investigating,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
        SUM(CASE WHEN status = 'dismissed' THEN 1 ELSE 0 END) as dismissed
    FROM reports
");
$status_stats = $stmt->fetch(PDO::FETCH_ASSOC);
$status_stats = array_merge([
    'pending' => 0,
    'investigating' => 0,
    'resolved' => 0,
    'dismissed' => 0
], $status_stats ?: []);

// Signalements par priorité
$stmt = $db->query("
    SELECT 
        SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as urgent,
        SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high,
        SUM(CASE WHEN priority = 'medium' THEN 1 ELSE 0 END) as medium,
        SUM(CASE WHEN priority = 'low' THEN 1 ELSE 0 END) as low
    FROM reports
    WHERE status IN ('pending', 'investigating')
");
$priority_stats = $stmt->fetch(PDO::FETCH_ASSOC);
$priority_stats = array_merge([
    'urgent' => 0,
    'high' => 0,
    'medium' => 0,
    'low' => 0
], $priority_stats ?: []);

// Signalements par type
$stmt = $db->query("
    SELECT report_type, COUNT(*) as count
    FROM reports
    GROUP BY report_type
    ORDER BY count DESC
");
$type_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Utilisateurs les plus signalés
$stmt = $db->query("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.role,
        u.is_active,
        COUNT(r.id) as reports_count,
        SUM(CASE WHEN r.status = 'pending' THEN 1 ELSE 0 END) as pending_count
    FROM users u
    JOIN reports r ON u.id = r.reported_user_id
    GROUP BY u.id
    ORDER BY reports_count DESC
    LIMIT 5
");
$top_reported_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Auteurs de signalements les plus actifs
$stmt = $db->query("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.role,
        COUNT(r.id) as reports_count,
        COUNT(DISTINCT r.reported_user_id) as distinct_reported
    FROM users u
    JOIN reports r ON u.id = r.reporter_id
    GROUP BY u.id
    ORDER BY reports_count DESC
    LIMIT 5
");
$top_reporters = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Temps de résolution moyen
$stmt = $db->query("
    SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, resolved_at)) as avg_hours
    FROM reports
    WHERE status = 'resolved' AND resolved_at IS NOT NULL
");
$stats['avg_resolution_time'] = round($stmt->fetch()['avg_hours'] ?? 0);

// Récupérer la liste des admins pour assignation
$admins = $db->query("
    SELECT id, first_name, last_name, email 
    FROM users 
    WHERE role IN ('admin', 'super_admin') AND is_active = 1
    ORDER BY first_name
")->fetchAll(PDO::FETCH_ASSOC);

// =============================================
// TRAITEMENT DES ACTIONS POST
// =============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ASSIGNER UN ADMIN
    if (isset($_POST['assign_admin'])) {
        $report_id = (int)$_POST['report_id'];
        $admin_id = (int)$_POST['admin_id'];
        
        $stmt = $db->prepare("
            UPDATE reports 
            SET assigned_admin_id = ?, status = 'investigating', updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$admin_id, $report_id]);
        
        // Notifier l'admin
        $admin = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $admin->execute([$admin_id]);
        $admin_name = $admin->fetch();
        
        sendReportNotification(
            $admin_id,
            'moderation',
            'Signalement assigné',
            "Le signalement #$report_id vous a été assigné.",
            $report_id
        );
        
        logModerationAction($_SESSION['user_id'], 'assign', $report_id, ['admin_id' => $admin_id]);
        
        redirectWithMessage('reports.php', 'success', 'Signalement assigné avec succès.');
    }
    
    // CHANGER LE STATUT
    if (isset($_POST['update_status'])) {
        $report_id = (int)$_POST['report_id'];
        $status = $_POST['status'];
        $resolution = sanitize($_POST['resolution'] ?? '');
        
        $update_sql = "UPDATE reports SET status = ?, updated_at = NOW()";
        $params = [$status];
        
        if ($status == 'resolved' || $status == 'dismissed') {
            $update_sql .= ", resolved_at = NOW(), resolution = ?";
            $params[] = $resolution;
        }
        
        $update_sql .= " WHERE id = ?";
        $params[] = $report_id;
        
        $stmt = $db->prepare($update_sql);
        $stmt->execute($params);
        
        // Notifier le reporter
        $report = $db->prepare("
            SELECT reporter_id, title FROM reports WHERE id = ?
        ");
        $report->execute([$report_id]);
        $report_data = $report->fetch();
        
        $status_label = getReportStatusLabel($status);
        sendReportNotification(
            $report_data['reporter_id'],
            'report_update',
            'Mise à jour de votre signalement',
            "Le signalement '{$report_data['title']}' a été marqué comme : $status_label",
            $report_id
        );
        
        logModerationAction($_SESSION['user_id'], 'status_change', $report_id, ['status' => $status]);
        
        redirectWithMessage('reports.php', 'success', 'Statut mis à jour avec succès.');
    }
    
    // AJOUTER UNE NOTE
    if (isset($_POST['add_note'])) {
        $report_id = (int)$_POST['report_id'];
        $note = sanitize($_POST['note']);
        
        $stmt = $db->prepare("
            INSERT INTO moderation_notes (report_id, admin_id, note, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$report_id, $_SESSION['user_id'], $note]);
        
        logModerationAction($_SESSION['user_id'], 'add_note', $report_id, ['note' => substr($note, 0, 50) . '...']);
        
        redirectWithMessage('reports.php', 'success', 'Note ajoutée avec succès.');
    }
    
    // ACTIONS SUR L'UTILISATEUR SIGNALÉ
    if (isset($_POST['action_on_user'])) {
        $user_id = (int)$_POST['user_id'];
        $report_id = (int)$_POST['report_id'];
        $action = $_POST['user_action'];
        $reason = sanitize($_POST['reason'] ?? '');
        
        switch($action) {
            case 'warn':
                $result = warnUser($user_id, $reason, $_SESSION['user_id']);
                $message = $result === 'warning_and_block' 
                    ? 'Avertissement envoyé et utilisateur bloqué (3 avertissements).'
                    : 'Avertissement envoyé avec succès.';
                break;
                
            case 'block_3days':
                blockUser($user_id, $reason, 3, $_SESSION['user_id']);
                $message = 'Utilisateur bloqué pour 3 jours.';
                break;
                
            case 'block_7days':
                blockUser($user_id, $reason, 7, $_SESSION['user_id']);
                $message = 'Utilisateur bloqué pour 7 jours.';
                break;
                
            case 'block_30days':
                blockUser($user_id, $reason, 30, $_SESSION['user_id']);
                $message = 'Utilisateur bloqué pour 30 jours.';
                break;
                
            case 'block_permanent':
                blockUser($user_id, $reason, null, $_SESSION['user_id']);
                $message = 'Utilisateur bloqué définitivement.';
                break;
                
            case 'delete_content':
                $content_type = $_POST['content_type'];
                $content_id = (int)$_POST['content_id'];
                deleteReportedContent($content_type, $content_id, $_SESSION['user_id'], $reason);
                $message = 'Contenu supprimé avec succès.';
                break;
        }
        
        // Mettre à jour le signalement
        $stmt = $db->prepare("
            UPDATE reports 
            SET status = 'resolved', 
                resolved_at = NOW(), 
                resolution = ?,
                admin_notes = CONCAT(IFNULL(admin_notes, ''), '\n[ACTION] ', ?)
            WHERE id = ?
        ");
        $stmt->execute([
            "Action effectuée: $action. Raison: $reason",
            date('Y-m-d H:i:s') . " - $action: $reason",
            $report_id
        ]);
        
        logModerationAction($_SESSION['user_id'], 'user_action', $report_id, [
            'action' => $action, 
            'user_id' => $user_id,
            'reason' => $reason
        ]);
        
        redirectWithMessage('reports.php', 'success', $message);
    }
    
    // ACTIONS EN MASSE
    if (isset($_POST['bulk_action'])) {
        $action = $_POST['bulk_action'];
        $selected_reports = $_POST['selected_reports'] ?? [];
        
        if (!empty($selected_reports)) {
            $placeholders = implode(',', array_fill(0, count($selected_reports), '?'));
            
            switch ($action) {
                case 'assign_to_me':
                    $sql = "UPDATE reports SET assigned_admin_id = ?, status = 'investigating', updated_at = NOW() WHERE id IN ($placeholders)";
                    $params = array_merge([$_SESSION['user_id']], $selected_reports);
                    $stmt = $db->prepare($sql);
                    $stmt->execute($params);
                    break;
                    
                case 'mark_investigating':
                    $sql = "UPDATE reports SET status = 'investigating', updated_at = NOW() WHERE id IN ($placeholders)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($selected_reports);
                    break;
                    
                case 'mark_resolved':
                    $sql = "UPDATE reports SET status = 'resolved', resolved_at = NOW(), updated_at = NOW() WHERE id IN ($placeholders)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($selected_reports);
                    break;
                    
                case 'mark_dismissed':
                    $sql = "UPDATE reports SET status = 'dismissed', resolved_at = NOW(), updated_at = NOW() WHERE id IN ($placeholders)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($selected_reports);
                    break;
                    
                case 'delete':
                    // Vérifier s'il y a des notes associées
                    $sql = "DELETE FROM moderation_notes WHERE report_id IN ($placeholders)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($selected_reports);
                    
                    $sql = "DELETE FROM reports WHERE id IN ($placeholders)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($selected_reports);
                    break;
            }
            
            logModerationAction($_SESSION['user_id'], 'bulk_action', 0, [
                'action' => $action,
                'count' => count($selected_reports)
            ]);
            
            redirectWithMessage('reports.php', 'success', count($selected_reports) . ' signalement(s) mis à jour.');
        }
    }
}

// VOIR LES DÉTAILS D'UN SIGNALEMENT
if (isset($_GET['view']) && isset($_GET['id'])) {
    $report_id = (int)$_GET['id'];
    
    $stmt = $db->prepare("
        SELECT r.*, 
               reporter.first_name as reporter_first, reporter.last_name as reporter_last,
               reported.first_name as reported_first, reported.last_name as reported_last,
               admin.first_name as admin_first, admin.last_name as admin_last
        FROM reports r
        JOIN users reporter ON r.reporter_id = reporter.id
        JOIN users reported ON r.reported_user_id = reported.id
        LEFT JOIN users admin ON r.assigned_admin_id = admin.id
        WHERE r.id = ?
    ");
    $stmt->execute([$report_id]);
    $report_detail = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($report_detail) {
        // Marquer comme vu
        $db->prepare("UPDATE reports SET status = 'investigating' WHERE id = ? AND status = 'pending'")
           ->execute([$report_id]);
        
        // Rediriger vers la page de détail
        // Ici on pourrait afficher une modale ou une page dédiée
    }
}

// SUPPRIMER UN SIGNALEMENT
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $report_id = (int)$_GET['id'];
    
    $db->prepare("DELETE FROM moderation_notes WHERE report_id = ?")->execute([$report_id]);
    $db->prepare("DELETE FROM reports WHERE id = ?")->execute([$report_id]);
    
    logModerationAction($_SESSION['user_id'], 'delete', $report_id, []);
    
    redirectWithMessage('reports.php', 'success', 'Signalement supprimé.');
}

// EXPORTER LES SIGNALEMENTS
if (isset($_GET['export'])) {
    $format = $_GET['export'];
    
    $stmt = $db->query("
        SELECT 
            r.id,
            r.report_type,
            r.title,
            r.description,
            r.status,
            r.priority,
            r.created_at,
            r.resolved_at,
            CONCAT(reporter.first_name, ' ', reporter.last_name) as reporter,
            reporter.email as reporter_email,
            CONCAT(reported.first_name, ' ', reported.last_name) as reported_user,
            reported.email as reported_email,
            reported.role as reported_role,
            CONCAT(admin.first_name, ' ', admin.last_name) as assigned_admin,
            r.resolution
        FROM reports r
        JOIN users reporter ON r.reporter_id = reporter.id
        JOIN users reported ON r.reported_user_id = reported.id
        LEFT JOIN users admin ON r.assigned_admin_id = admin.id
        ORDER BY r.created_at DESC
    ");
    
    $reports_export = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=reports_export_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    fputcsv($output, [
        'ID', 'Type', 'Titre', 'Description', 'Statut', 'Priorité',
        'Date signalement', 'Date résolution', 'Auteur', 'Email auteur',
        'Utilisateur signalé', 'Email signalé', 'Rôle', 'Admin assigné', 'Résolution'
    ]);
    
    foreach ($reports_export as $row) {
        fputcsv($output, [
            $row['id'],
            getReportTypeLabel($row['report_type']),
            $row['title'],
            $row['description'],
            getReportStatusLabel($row['status']),
            getReportPriorityLabel($row['priority']),
            $row['created_at'],
            $row['resolved_at'],
            $row['reporter'],
            $row['reporter_email'],
            $row['reported_user'],
            $row['reported_email'],
            $row['reported_role'],
            $row['assigned_admin'],
            $row['resolution']
        ]);
    }
    
    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des signalements - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    .sidebar {
        transition: transform 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            transform: translateX(-100%);
            z-index: 50;
        }

        .sidebar.open {
            transform: translateX(0);
        }
    }

    .report-card {
        transition: all 0.3s ease;
    }

    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .priority-urgent {
        border-left: 4px solid #EF4444;
    }

    .priority-high {
        border-left: 4px solid #F97316;
    }

    .priority-medium {
        border-left: 4px solid #3B82F6;
    }

    .priority-low {
        border-left: 4px solid #10B981;
    }

    .animate-pulse-slow {
        animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <?php include 'side.php'; ?>
        <!-- Mobile sidebar toggle -->
        <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- MAIN CONTENT -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 md:p-8">
                <!-- HEADER -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des signalements</h1>
                        <p class="text-gray-600 mt-1">Modérez et traitez les signalements utilisateurs</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                        <a href="?export=csv"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-download mr-2"></i>Exporter
                        </a>
                    </div>
                </div>

                <!-- MESSAGES FLASH -->
                <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>

                <!-- STATISTIQUES -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-red-100 text-sm">En attente</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($status_stats['pending'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-orange-100 text-sm">En cours</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($status_stats['investigating'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-search text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-blue-100 text-sm">Résolus</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($status_stats['resolved'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-100 text-sm">Rejetés</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($status_stats['dismissed'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-times-circle text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-yellow-100 text-sm">Urgents</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($priority_stats['urgent'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-indigo-100 text-sm">Temps moyen</p>
                                <h3 class="text-3xl font-bold"><?php echo $stats['avg_resolution_time'] ?? 0; ?>h</h3>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-hourglass-half text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATISTIQUES DÉTAILLÉES -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Priorités en cours -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            Priorités en attente
                        </h2>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-red-600 flex items-center">
                                    <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                    Urgent
                                </span>
                                <span
                                    class="text-lg font-bold text-gray-900"><?php echo $priority_stats['urgent'] ?? 0; ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-orange-600 flex items-center">
                                    <span class="w-3 h-3 bg-orange-500 rounded-full mr-2"></span>
                                    Élevée
                                </span>
                                <span
                                    class="text-lg font-bold text-gray-900"><?php echo $priority_stats['high'] ?? 0; ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-blue-600 flex items-center">
                                    <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                    Moyenne
                                </span>
                                <span
                                    class="text-lg font-bold text-gray-900"><?php echo $priority_stats['medium'] ?? 0; ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-green-600 flex items-center">
                                    <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                    Faible
                                </span>
                                <span
                                    class="text-lg font-bold text-gray-900"><?php echo $priority_stats['low'] ?? 0; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Types de signalements -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-chart-pie text-green-500 mr-2"></i>
                            Types de signalements
                        </h2>
                        <div class="space-y-3">
                            <?php foreach ($type_stats as $type): ?>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    <?php echo getReportTypeLabel($type['report_type']); ?>
                                </span>
                                <span class="text-sm font-semibold text-gray-900"><?php echo $type['count']; ?></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-green-500 h-1.5 rounded-full"
                                    style="width: <?php echo ($type['count'] / max($stats['total'], 1)) * 100; ?>%">
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Utilisateurs les plus signalés -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-user-shield text-purple-500 mr-2"></i>
                            Utilisateurs les plus signalés
                        </h2>
                        <div class="space-y-4">
                            <?php if (!empty($top_reported_users)): ?>
                            <?php foreach ($top_reported_users as $user): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-gray-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            <?php echo $user['role']; ?>
                                            <?php if (!$user['is_active']): ?>
                                            <span class="ml-1 text-red-600">(Bloqué)</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="text-lg font-bold text-red-600"><?php echo $user['reports_count']; ?></span>
                                    <?php if ($user['pending_count'] > 0): ?>
                                    <span class="block text-xs text-yellow-600"><?php echo $user['pending_count']; ?> en
                                        attente</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucun utilisateur signalé</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- FILTRES -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>En
                                    attente</option>
                                <option value="investigating"
                                    <?php echo $status_filter == 'investigating' ? 'selected' : ''; ?>>En cours</option>
                                <option value="resolved" <?php echo $status_filter == 'resolved' ? 'selected' : ''; ?>>
                                    Résolu</option>
                                <option value="dismissed"
                                    <?php echo $status_filter == 'dismissed' ? 'selected' : ''; ?>>Rejeté
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                            <select name="priority"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Toutes</option>
                                <option value="urgent" <?php echo $priority_filter == 'urgent' ? 'selected' : ''; ?>>
                                    Urgent</option>
                                <option value="high" <?php echo $priority_filter == 'high' ? 'selected' : ''; ?>>Élevée
                                </option>
                                <option value="medium" <?php echo $priority_filter == 'medium' ? 'selected' : ''; ?>>
                                    Moyenne</option>
                                <option value="low" <?php echo $priority_filter == 'low' ? 'selected' : ''; ?>>Faible
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                            <select name="type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="behavior" <?php echo $type_filter == 'behavior' ? 'selected' : ''; ?>>
                                    Comportement</option>
                                <option value="content" <?php echo $type_filter == 'content' ? 'selected' : ''; ?>>
                                    Contenu</option>
                                <option value="safety" <?php echo $type_filter == 'safety' ? 'selected' : ''; ?>>
                                    Sécurité</option>
                                <option value="technical" <?php echo $type_filter == 'technical' ? 'selected' : ''; ?>>
                                    Technique</option>
                                <option value="other" <?php echo $type_filter == 'other' ? 'selected' : ''; ?>>Autre
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                            <input type="text" name="date_from" value="<?php echo $date_from; ?>"
                                class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                placeholder="AAAA-MM-JJ">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                            <input type="text" name="date_to" value="<?php echo $date_to; ?>"
                                class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                placeholder="AAAA-MM-JJ">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <div class="flex">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Nom, email..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="reports.php"
                                    class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- ACTIONS EN MASSE -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <form id="bulk-action-form" method="POST" class="flex items-center space-x-4">
                        <select name="bulk_action"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <option value="">Actions en masse</option>
                            <option value="assign_to_me">✓ M'assigner</option>
                            <option value="mark_investigating">🔍 Marquer en cours</option>
                            <option value="mark_resolved">✅ Marquer résolu</option>
                            <option value="mark_dismissed">❌ Rejeter</option>
                            <option value="delete" class="text-red-600">🗑 Supprimer</option>
                        </select>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600"
                            onclick="return confirmBulkAction()">
                            Appliquer
                        </button>
                        <span id="selected-count" class="text-sm text-gray-600">0 signalement(s) sélectionné(s)</span>
                    </form>
                </div>

                <!-- LISTE DES SIGNALEMENTS -->
                <div class="space-y-4">
                    <?php if (empty($reports)): ?>
                    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                        <i class="fas fa-flag text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun signalement trouvé</h3>
                        <p class="text-gray-600">Modifiez vos filtres pour voir plus de résultats.</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($reports as $report): 
                            $priority_class = 'priority-' . $report['priority'];
                        ?>
                    <div
                        class="bg-white rounded-xl shadow-lg overflow-hidden report-card <?php echo $priority_class; ?>">
                        <div class="p-6">
                            <!-- En-tête -->
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex items-start space-x-4 flex-1">
                                    <!-- Checkbox -->
                                    <div class="flex items-center mt-1">
                                        <input type="checkbox" value="<?php echo $report['id']; ?>"
                                            class="report-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    </div>

                                    <!-- Icône type -->
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-red-500 to-orange-500 flex items-center justify-center text-white">
                                            <i
                                                class="<?php echo getReportTypeIcon($report['report_type']); ?> text-xl"></i>
                                        </div>
                                    </div>

                                    <!-- Infos principales -->
                                    <div class="flex-1">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h3 class="text-lg font-bold text-gray-800">
                                                <?php echo htmlspecialchars($report['title']); ?>
                                            </h3>
                                            <span
                                                class="px-2 py-1 text-xs rounded-full <?php echo getReportStatusBadge($report['status']); ?>">
                                                <?php echo getReportStatusLabel($report['status']); ?>
                                            </span>
                                            <span
                                                class="px-2 py-1 text-xs rounded-full <?php echo getReportPriorityBadge($report['priority']); ?>">
                                                <?php echo getReportPriorityLabel($report['priority']); ?>
                                            </span>
                                        </div>

                                        <p class="text-sm text-gray-600 mt-1">
                                            <span class="font-medium">Signalement #<?php echo $report['id']; ?></span>
                                            • <?php echo getReportTypeLabel($report['report_type']); ?>
                                            • Créé le <?php echo date('d/m/Y H:i', strtotime($report['created_at'])); ?>
                                        </p>

                                        <!-- Participants -->
                                        <div class="flex items-center mt-3 space-x-6">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                                    <i class="fas fa-flag text-gray-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs text-gray-500">Auteur</span>
                                                    <p class="text-sm font-medium text-gray-800">
                                                        <?php echo htmlspecialchars($report['reporter_first_name'] . ' ' . $report['reporter_last_name']); ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center">
                                                <div
                                                    class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                                    <i class="fas fa-user text-gray-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs text-gray-500">Signalé</span>
                                                    <p class="text-sm font-medium text-gray-800">
                                                        <?php echo htmlspecialchars($report['reported_first_name'] . ' ' . $report['reported_last_name']); ?>
                                                        <?php if (!$report['reported_is_active']): ?>
                                                        <span class="ml-1 text-xs text-red-600">(Bloqué)</span>
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <?php if ($report['admin_first_name']): ?>
                                            <div class="flex items-center">
                                                <div
                                                    class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center mr-2">
                                                    <i class="fas fa-user-shield text-blue-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs text-gray-500">Assigné à</span>
                                                    <p class="text-sm font-medium text-gray-800">
                                                        <?php echo htmlspecialchars($report['admin_first_name'] . ' ' . $report['admin_last_name']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Description -->
                                        <div class="mt-3 bg-gray-50 p-3 rounded-lg">
                                            <p class="text-sm text-gray-700">
                                                <?php echo nl2br(htmlspecialchars($report['description'])); ?>
                                            </p>
                                            <?php if ($report['evidence']): ?>
                                            <div class="mt-2 text-xs text-blue-600">
                                                <i class="fas fa-paperclip mr-1"></i>
                                                Pièce jointe disponible
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Session associée -->
                                        <?php if ($report['booking_id']): ?>
                                        <div class="mt-2 flex items-center text-xs bg-blue-50 p-2 rounded-lg">
                                            <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
                                            <span class="text-gray-700">Session associée:</span>
                                            <span class="ml-1 font-medium text-gray-900">
                                                <?php echo htmlspecialchars($report['booking_title']); ?>
                                            </span>
                                            <span class="ml-2 text-gray-500">
                                                (<?php echo date('d/m/Y', strtotime($report['booking_date'])); ?>)
                                            </span>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Statistiques utilisateur -->
                                        <?php if ($report['total_reports'] > 1): ?>
                                        <div class="mt-2 flex items-center space-x-3 text-xs">
                                            <span class="text-orange-600">
                                                <i class="fas fa-flag mr-1"></i>
                                                <?php echo $report['total_reports']; ?> signalement(s)
                                            </span>
                                            <?php if ($report['warning_count'] > 0): ?>
                                            <span class="text-yellow-600">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                <?php echo $report['warning_count']; ?> avertissement(s)
                                            </span>
                                            <?php endif; ?>
                                            <?php if ($report['ban_count'] > 0): ?>
                                            <span class="text-red-600">
                                                <i class="fas fa-ban mr-1"></i>
                                                <?php echo $report['ban_count']; ?> bannissement(s)
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Actions rapides -->
                                <div class="flex items-center space-x-2">
                                    <button onclick="openReportModal(<?php echo $report['id']; ?>)"
                                        class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors">
                                        <i class="fas fa-eye mr-1"></i>Traiter
                                    </button>
                                    <div class="relative" x-data="{ open: false }">
                                        <button onclick="toggleMenu(<?php echo $report['id']; ?>)"
                                            class="p-2 hover:bg-gray-100 rounded-lg">
                                            <i class="fas fa-ellipsis-v text-gray-500"></i>
                                        </button>
                                        <div id="menu-<?php echo $report['id']; ?>"
                                            class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border z-20">
                                            <div class="py-1">
                                                <?php if ($report['status'] != 'investigating'): ?>
                                                <form method="POST" class="block">
                                                    <input type="hidden" name="report_id"
                                                        value="<?php echo $report['id']; ?>">
                                                    <input type="hidden" name="status" value="investigating">
                                                    <button type="submit" name="update_status"
                                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-search text-blue-500 mr-2"></i>Prendre en
                                                        charge
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <a href="?view=1&id=<?php echo $report['id']; ?>"
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-expand text-green-500 mr-2"></i>Voir détails
                                                </a>

                                                <hr class="my-1">

                                                <a href="?delete=1&id=<?php echo $report['id']; ?>"
                                                    onclick="return confirm('Supprimer ce signalement ?')"
                                                    class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                    <i class="fas fa-trash mr-2"></i>Supprimer
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Résolution -->
                            <?php if ($report['resolution'] && ($report['status'] == 'resolved' || $report['status'] == 'dismissed')): ?>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-start">
                                    <div
                                        class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                        <i class="fas fa-check text-green-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Résolution</p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <?php echo nl2br(htmlspecialchars($report['resolution'])); ?>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <?php echo date('d/m/Y H:i', strtotime($report['resolved_at'])); ?>
                                            <?php if ($report['admin_first_name']): ?>
                                            par
                                            <?php echo htmlspecialchars($report['admin_first_name'] . ' ' . $report['admin_last_name']); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Notes de modération -->
                            <?php if ($report['moderation_notes']): ?>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <details class="group">
                                    <summary class="flex items-center text-sm font-medium text-gray-700 cursor-pointer">
                                        <i class="fas fa-sticky-note text-gray-400 mr-2"></i>
                                        Notes de modération
                                        <i
                                            class="fas fa-chevron-down ml-2 text-xs group-open:rotate-180 transition-transform"></i>
                                    </summary>
                                    <div class="mt-3 space-y-2">
                                        <?php 
                                            $notes = explode(';;', $report['moderation_notes']);
                                            foreach ($notes as $note):
                                                $parts = explode('||', $note);
                                                if (count($parts) >= 3):
                                            ?>
                                        <div class="bg-gray-50 p-3 rounded-lg text-sm">
                                            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($parts[0])); ?>
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <?php echo date('d/m/Y H:i', strtotime($parts[1])); ?>
                                                par <?php echo htmlspecialchars($parts[2]); ?>
                                            </p>
                                        </div>
                                        <?php 
                                                endif;
                                            endforeach; 
                                            ?>
                                    </div>
                                </details>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- PAGINATION -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 bg-white rounded-xl shadow-lg px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Page <?php echo $page; ?> sur <?php echo $total_pages; ?> (<?php echo $total_reports; ?>
                            signalements)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>&type=<?php echo $type_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>&type=<?php echo $type_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>&type=<?php echo $type_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                Suivant<i class="fas fa-chevron-right ml-1"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- MODAL DE TRAITEMENT -->
    <!-- ========================================= -->
    <div id="reportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-gavel text-green-500 mr-2"></i>
                    Traiter le signalement
                </h3>
                <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div id="reportModalContent" class="space-y-6">
                <!-- Rempli dynamiquement -->
            </div>
        </div>
    </div>

    <script>
    // =========================================
    // INITIALISATION
    // =========================================
    $(document).ready(function() {
        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Datepickers
        flatpickr(".datepicker", {
            locale: "fr",
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // Sélection multiple
        $('#select-all').change(function() {
            $('.report-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });

        $('.report-checkbox').change(function() {
            updateSelectedCount();
            updateSelectAll();
        });

        // Auto-submit filters
        $('select[name="status"], select[name="priority"], select[name="type"]').change(function() {
            $('#filterForm').submit();
        });
    });

    // =========================================
    // FONCTIONS DE SÉLECTION
    // =========================================
    function updateSelectedCount() {
        var count = $('.report-checkbox:checked').length;
        $('#selected-count').text(count + ' signalement(s) sélectionné(s)');
    }

    function updateSelectAll() {
        var allChecked = $('.report-checkbox:checked').length === $('.report-checkbox').length;
        $('#select-all').prop('checked', allChecked);
    }

    // =========================================
    // GESTION DES MENUS
    // =========================================
    function toggleMenu(id) {
        $(`#menu-${id}`).toggleClass('hidden');
    }

    $(document).click(function(event) {
        if (!$(event.target).closest('.relative').length) {
            $('[id^="menu-"]').addClass('hidden');
        }
    });

    // =========================================
    // CONFIRMATIONS
    // =========================================
    function confirmBulkAction() {
        var action = $('select[name="bulk_action"]').val();
        var count = $('.report-checkbox:checked').length;

        if (!action) {
            alert('Veuillez sélectionner une action');
            return false;
        }

        if (count === 0) {
            alert('Veuillez sélectionner au moins un signalement');
            return false;
        }

        if (action === 'delete') {
            return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement ' + count + ' signalement(s) ?');
        }

        return confirm('Appliquer "' + action + '" à ' + count + ' signalement(s) ?');
    }

    // =========================================
    // MODAL DE TRAITEMENT
    // =========================================
    function openReportModal(reportId) {
        // Charger les détails du signalement via AJAX
        $.ajax({
            url: 'ajax/get_report.php',
            method: 'GET',
            data: {
                id: reportId
            },
            success: function(response) {
                if (response.success) {
                    $('#reportModalContent').html(generateReportModal(response.report));
                    $('#reportModal').removeClass('hidden');
                }
            }
        });
    }

    function closeReportModal() {
        $('#reportModal').addClass('hidden');
    }

    function generateReportModal(report) {
        // Générer le HTML du modal de traitement
        return `
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Colonne gauche : Infos -->
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-800 mb-2">Informations</h4>
                            <!-- ... -->
                        </div>
                    </div>
                    
                    <!-- Colonne droite : Actions -->
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-800 mb-2">Actions</h4>
                            <!-- ... -->
                        </div>
                    </div>
                </div>
            `;
    }

    // =========================================
    // FERMETURE DES MODALS
    // =========================================
    window.onclick = function(event) {
        var modal = document.getElementById('reportModal');
        if (event.target == modal) {
            closeReportModal();
        }
    }
    </script>

    <style>
    .priority-urgent {
        border-left-width: 4px;
    }

    .priority-high {
        border-left-width: 4px;
    }

    .priority-medium {
        border-left-width: 4px;
    }

    .priority-low {
        border-left-width: 4px;
    }
    </style>
</body>

</html>