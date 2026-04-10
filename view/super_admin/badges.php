<?php
// view/super_admin/badges.php
// Gestion complète des badges et récompenses
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// =============================================
// FONCTIONS INTÉGRÉES
// =============================================

function getBadgeColor($badge_type) {
    switch($badge_type) {
        case 'progression': return '#10B981';
        case 'achievement': return '#3B82F6';
        case 'special': return '#8B5CF6';
        case 'admin': return '#F59E0B';
        default: return '#3B82F6';
    }
}

function getBadgeTextColor($badge_type) {
    return '#FFFFFF';
}

function getBadgeIcon($badge_type) {
    switch($badge_type) {
        case 'progression': return 'fas fa-chart-line';
        case 'achievement': return 'fas fa-trophy';
        case 'special': return 'fas fa-star';
        case 'admin': return 'fas fa-crown';
        default: return 'fas fa-medal';
    }
}

function checkBadgeCriteria($user_id, $criteria_type, $criteria_value) {
    $db = getDatabaseConnection();
    
    switch($criteria_type) {
        case 'sessions_count':
            $stmt = $db->prepare("SELECT total_sessions FROM volunteer_stats WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $value = $stmt->fetch()['total_sessions'] ?? 0;
            return $value >= $criteria_value;
            
        case 'hours_volunteered':
            $stmt = $db->prepare("SELECT total_hours FROM volunteer_stats WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $value = $stmt->fetch()['total_hours'] ?? 0;
            return $value >= $criteria_value;
            
        case 'rating':
            $stmt = $db->prepare("SELECT average_rating FROM volunteer_stats WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $value = $stmt->fetch()['average_rating'] ?? 0;
            return $value >= $criteria_value;
            
        case 'subjects_count':
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM mentor_subjects WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $value = $stmt->fetch()['count'] ?? 0;
            return $value >= $criteria_value;
            
        case 'response_time':
            // À implémenter selon votre logique
            return false;
            
        default:
            return false;
    }
}

function awardBadgeToUser($user_id, $badge_id, $awarded_by = null, $reason = null) {
    $db = getDatabaseConnection();
    
    // Vérifier si l'utilisateur a déjà le badge
    $check = $db->prepare("SELECT id FROM user_badges WHERE user_id = ? AND badge_id = ?");
    $check->execute([$user_id, $badge_id]);
    
    if ($check->rowCount() == 0) {
        $stmt = $db->prepare("
            INSERT INTO user_badges (user_id, badge_id, awarded_by, award_reason, awarded_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $result = $stmt->execute([$user_id, $badge_id, $awarded_by, $reason]);
        
        if ($result) {
            // Créer une notification et envoyer un e-mail via NotificationModel si disponible
            $badge = $db->prepare("SELECT name FROM badges WHERE id = ?");
            $badge->execute([$badge_id]);
            $badge_name = $badge->fetch()['name'] ?? '';

            $message = 'Vous avez obtenu le badge "' . $badge_name . '"';

            // Try to use NotificationModel if available (it also handles e-mail)
            try {
                if (class_exists('NotificationModel')) {
                    $nm = new NotificationModel($db);
                    $nm->create($user_id, 'badge_earned', 'Nouveau badge débloqué !', $message, '/profile.php', 'Voir le profil', $badge_id, 'badge');
                } else {
                    // Fallback: insert directly into notifications
                    $notif = $db->prepare("INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type, created_at) VALUES (?, 'badge_earned', ?, ?, ?, 'badge', NOW())");
                    $notif->execute([$user_id, 'Nouveau badge débloqué !', $message, $badge_id]);
                }
            } catch (Exception $e) {
                // Don't break awarding if notification fails
                error_log('Badge notification error: ' . $e->getMessage());
            }

            return true;
        }
    }
    return false;
}

function removeBadgeFromUser($user_id, $badge_id) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("DELETE FROM user_badges WHERE user_id = ? AND badge_id = ?");
    return $stmt->execute([$user_id, $badge_id]);
}

function autoAwardBadges($user_id = null) {
    $db = getDatabaseConnection();
    
    // Récupérer tous les badges automatiques
    $badges_sql = "SELECT * FROM badges WHERE criteria_type != 'manual' AND is_active = 1";
    $badges_stmt = $db->query($badges_sql);
    $badges = $badges_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les utilisateurs concernés
    $users_sql = "SELECT id FROM users WHERE role = 'mentor' AND is_active = 1";
    if ($user_id) {
        $users_sql .= " AND id = ?";
        $users_stmt = $db->prepare($users_sql);
        $users_stmt->execute([$user_id]);
    } else {
        $users_stmt = $db->query($users_sql);
    }
    $users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $awarded_count = 0;
    
    foreach ($users as $user) {
        foreach ($badges as $badge) {
            if (checkBadgeCriteria($user['id'], $badge['criteria_type'], $badge['criteria_value'])) {
                if (awardBadgeToUser($user['id'], $badge['id'], null, 'Attribution automatique')) {
                    $awarded_count++;
                }
            }
        }
    }
    
    return $awarded_count;
}

// =============================================
// TRAITEMENT DES ACTIONS
// =============================================

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

// Filtres
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$criteria_filter = isset($_GET['criteria']) ? $_GET['criteria'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = [];
$params = [];

if ($type_filter) {
    $where_conditions[] = "badge_type = ?";
    $params[] = $type_filter;
}

if ($criteria_filter) {
    $where_conditions[] = "criteria_type = ?";
    $params[] = $criteria_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Compter le total des badges
$count_sql = "SELECT COUNT(*) as total FROM badges $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_badges = $count_stmt->fetch()['total'] ?? 0;
$total_pages = ceil($total_badges / $limit);

// Récupérer les badges
$sql = "
    SELECT 
        b.*,
        COUNT(DISTINCT ub.user_id) as awarded_count,
        COUNT(DISTINCT CASE WHEN ub.awarded_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN ub.user_id END) as recent_count,
        GROUP_CONCAT(DISTINCT u.first_name, ' ', u.last_name SEPARATOR '||') as recent_recipients
    FROM badges b
    LEFT JOIN user_badges ub ON b.id = ub.badge_id
    LEFT JOIN users u ON ub.user_id = u.id
    $where_clause
    GROUP BY b.id
    ORDER BY b.position ASC, b.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$badges = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les utilisateurs pour attribution manuelle
$users_list = $db->query("
    SELECT id, first_name, last_name, email, role 
    FROM users 
    WHERE is_active = 1 
    ORDER BY first_name
")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer tous les badges actifs pour la sélection d'attribution
$all_badges = $db->query("SELECT id, name, icon, color, description FROM badges WHERE is_active = 1 ORDER BY position ASC, name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les statistiques globales
$stats = [];

// Total badges
$stmt = $db->query("SELECT COUNT(*) as total FROM badges");
$stats['total_badges'] = $stmt->fetch()['total'] ?? 0;

// Badges actifs
$stmt = $db->query("SELECT COUNT(*) as total FROM badges WHERE is_active = 1");
$stats['active_badges'] = $stmt->fetch()['total'] ?? 0;

// Total attributions
$stmt = $db->query("SELECT COUNT(*) as total FROM user_badges");
$stats['total_awarded'] = $stmt->fetch()['total'] ?? 0;

// Attributions ce mois
$stmt = $db->query("
    SELECT COUNT(*) as total 
    FROM user_badges 
    WHERE awarded_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
$stats['monthly_awarded'] = $stmt->fetch()['total'] ?? 0;

// Utilisateurs avec au moins 1 badge
$stmt = $db->query("SELECT COUNT(DISTINCT user_id) as total FROM user_badges");
$stats['users_with_badges'] = $stmt->fetch()['total'] ?? 0;

// Badges par type
$stmt = $db->query("
    SELECT badge_type, COUNT(*) as count 
    FROM badges 
    GROUP BY badge_type
");
$badges_by_type = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top 5 badges les plus attribués
$stmt = $db->query("
    SELECT 
        b.id,
        b.name,
        b.icon,
        b.color,
        COUNT(ub.id) as count
    FROM badges b
    JOIN user_badges ub ON b.id = ub.badge_id
    GROUP BY b.id
    ORDER BY count DESC
    LIMIT 5
");
$top_badges = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top 5 utilisateurs avec le plus de badges
$stmt = $db->query("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.avatar,
        COUNT(ub.id) as badges_count,
        GROUP_CONCAT(b.name SEPARATOR ', ') as badges_names
    FROM users u
    JOIN user_badges ub ON u.id = ub.user_id
    JOIN badges b ON ub.badge_id = b.id
    WHERE u.role = 'mentor'
    GROUP BY u.id
    ORDER BY badges_count DESC
    LIMIT 5
");
$top_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =============================================
// ACTIONS CRUD
// =============================================

// AJOUTER un badge
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_badge'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $icon = sanitize($_POST['icon']);
    $badge_type = sanitize($_POST['badge_type']);
    $criteria_type = sanitize($_POST['criteria_type']);
    $criteria_value = !empty($_POST['criteria_value']) ? (float)$_POST['criteria_value'] : null;
    $color = sanitize($_POST['color']);
    $position = (int)$_POST['position'];
    
    $stmt = $db->prepare("
        INSERT INTO badges (
            name, description, icon, badge_type, criteria_type, 
            criteria_value, color, text_color, position, is_active, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, '#FFFFFF', ?, 1, NOW())
    ");
    
    if ($stmt->execute([$name, $description, $icon, $badge_type, $criteria_type, $criteria_value, $color, $position])) {
        logActivity($_SESSION['user_id'], 'badge_added', "Badge ajouté: $name", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('badges.php', 'success', 'Badge ajouté avec succès.');
    } else {
        redirectWithMessage('badges.php', 'error', 'Erreur lors de l\'ajout du badge.');
    }
}

// MODIFIER un badge
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_badge'])) {
    $id = (int)$_POST['id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $icon = sanitize($_POST['icon']);
    $badge_type = sanitize($_POST['badge_type']);
    $criteria_type = sanitize($_POST['criteria_type']);
    $criteria_value = !empty($_POST['criteria_value']) ? (float)$_POST['criteria_value'] : null;
    $color = sanitize($_POST['color']);
    $position = (int)$_POST['position'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $stmt = $db->prepare("
        UPDATE badges 
        SET name = ?, description = ?, icon = ?, badge_type = ?, 
            criteria_type = ?, criteria_value = ?, color = ?, 
            position = ?, is_active = ?, updated_at = NOW()
        WHERE id = ?
    ");
    
    if ($stmt->execute([$name, $description, $icon, $badge_type, $criteria_type, $criteria_value, $color, $position, $is_active, $id])) {
        logActivity($_SESSION['user_id'], 'badge_updated', "Badge modifié: $name", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('badges.php', 'success', 'Badge modifié avec succès.');
    } else {
        redirectWithMessage('badges.php', 'error', 'Erreur lors de la modification.');
    }
}

// SUPPRIMER un badge
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Vérifier si le badge est attribué
    $check = $db->prepare("SELECT COUNT(*) as count FROM user_badges WHERE badge_id = ?");
    $check->execute([$id]);
    $awarded_count = $check->fetch()['count'] ?? 0;
    
    if ($awarded_count > 0) {
        redirectWithMessage('badges.php', 'error', 
            "Impossible de supprimer : ce badge est attribué à $awarded_count utilisateur(s). Désactivez-le plutôt.");
    }
    
    $stmt = $db->prepare("DELETE FROM badges WHERE id = ?");
    if ($stmt->execute([$id])) {
        logActivity($_SESSION['user_id'], 'badge_deleted', "Badge #$id supprimé", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('badges.php', 'success', 'Badge supprimé avec succès.');
    }
}

// ACTIVER/DÉSACTIVER un badge
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $db->prepare("SELECT is_active FROM badges WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch()['is_active'] ?? 0;
    
    $new_status = $current ? 0 : 1;
    $stmt = $db->prepare("UPDATE badges SET is_active = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    
    logActivity($_SESSION['user_id'], 'badge_toggled', "Badge #$id " . ($new_status ? 'activé' : 'désactivé'), $_SERVER['REMOTE_ADDR']);
    redirectWithMessage('badges.php', 'success', 'Statut du badge modifié avec succès.');
}

// ATTRIBUER un badge à un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['award_badge'])) {
    $badge_id = (int)$_POST['badge_id'];
    $reason = sanitize($_POST['reason'] ?? '');

    // Accept single user_id or multiple user_ids[]
    $user_ids = [];
    if (isset($_POST['user_ids']) && is_array($_POST['user_ids'])) {
        foreach ($_POST['user_ids'] as $uid) {
            $user_ids[] = (int)$uid;
        }
    } elseif (isset($_POST['user_id'])) {
        $user_ids[] = (int)$_POST['user_id'];
    }

    if (empty($user_ids)) {
        redirectWithMessage('badges.php', 'error', 'Veuillez sélectionner au moins un utilisateur.');
    }

    $awarded = 0;
    $skipped = 0;
    foreach ($user_ids as $uid) {
        if (awardBadgeToUser($uid, $badge_id, $_SESSION['user_id'], $reason)) {
            $awarded++;
            logActivity($_SESSION['user_id'], 'badge_awarded', "Badge #$badge_id attribué à l'utilisateur #$uid", $_SERVER['REMOTE_ADDR']);
        } else {
            $skipped++;
        }
    }

    if ($awarded > 0) {
        $msg = $awarded . ' badge(s) attribué(s)';
        if ($skipped > 0) $msg .= ' — ' . $skipped . ' déjà possédés';
        redirectWithMessage('badges.php', 'success', $msg . '.');
    } else {
        redirectWithMessage('badges.php', 'error', 'Aucun badge attribué : tous les utilisateurs sélectionnés avaient déjà ce badge.');
    }
}

// RETIRER un badge
if (isset($_GET['remove']) && isset($_GET['user_id']) && isset($_GET['badge_id'])) {
    $user_id = (int)$_GET['user_id'];
    $badge_id = (int)$_GET['badge_id'];
    
    if (removeBadgeFromUser($user_id, $badge_id)) {
        logActivity($_SESSION['user_id'], 'badge_removed', "Badge #$badge_id retiré de l'utilisateur #$user_id", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('badges.php', 'success', 'Badge retiré avec succès.');
    }
}

// ACTIONS EN MASSE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_badges = $_POST['selected_badges'] ?? [];
    
    if (!empty($selected_badges)) {
        $placeholders = implode(',', array_fill(0, count($selected_badges), '?'));
        
        switch ($action) {
            case 'activate':
                $sql = "UPDATE badges SET is_active = 1, updated_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'deactivate':
                $sql = "UPDATE badges SET is_active = 0, updated_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'delete':
                // Vérifier les attributions
                $check = $db->prepare("
                    SELECT badge_id, COUNT(*) as count 
                    FROM user_badges 
                    WHERE badge_id IN ($placeholders) 
                    GROUP BY badge_id
                ");
                $check->execute($selected_badges);
                $conflicts = $check->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($conflicts)) {
                    $conflict_list = [];
                    foreach ($conflicts as $conflict) {
                        $conflict_list[] = "Badge #{$conflict['badge_id']}: {$conflict['count']} attribution(s)";
                    }
                    redirectWithMessage('badges.php', 'error', 
                        "Impossible de supprimer : " . implode(', ', $conflict_list));
                }
                
                $sql = "DELETE FROM badges WHERE id IN ($placeholders)";
                break;
            case 'auto_award':
                $count = autoAwardBadges();
                redirectWithMessage('badges.php', 'success', 
                    "Attribution automatique terminée : $count badge(s) attribué(s).");
                break;
        }
        
        if (isset($sql)) {
            $stmt = $db->prepare($sql);
            $stmt->execute($selected_badges);
            
            logActivity($_SESSION['user_id'], 'bulk_badge_update', 
                       "Action '$action' sur " . count($selected_badges) . " badges", 
                       $_SERVER['REMOTE_ADDR']);
            
            redirectWithMessage('badges.php', 'success', count($selected_badges) . ' badge(s) mis à jour avec succès.');
        }
    }
}

// RÉINITIALISER les positions
if (isset($_GET['reorder'])) {
    $stmt = $db->query("SELECT id FROM badges ORDER BY position ASC, name ASC");
    $badges_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $position = 1;
    foreach ($badges_list as $badge) {
        $update = $db->prepare("UPDATE badges SET position = ? WHERE id = ?");
        $update->execute([$position, $badge['id']]);
        $position++;
    }
    
    redirectWithMessage('badges.php', 'success', 'Positions réinitialisées avec succès.');
}

// EXPORTER les badges
if (isset($_GET['export'])) {
    $type = $_GET['export'];
    
    if ($type == 'badges') {
        $stmt = $db->query("
            SELECT 
                b.id,
                b.name,
                b.description,
                b.badge_type,
                b.criteria_type,
                b.criteria_value,
                b.is_active,
                COUNT(ub.user_id) as awarded_count
            FROM badges b
            LEFT JOIN user_badges ub ON b.id = ub.badge_id
            GROUP BY b.id
            ORDER BY b.id
        ");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=badges_export_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Nom', 'Description', 'Type', 'Critère', 'Valeur', 'Actif', 'Attributions']);
        
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['description'],
                $row['badge_type'],
                $row['criteria_type'],
                $row['criteria_value'],
                $row['is_active'] ? 'Oui' : 'Non',
                $row['awarded_count']
            ]);
        }
        fclose($output);
        exit;
    }
    
    if ($type == 'attributions') {
        $stmt = $db->query("
            SELECT 
                ub.id,
                u.first_name,
                u.last_name,
                u.email,
                b.name as badge_name,
                ub.awarded_at,
                ub.award_reason,
                a.first_name as awarded_by_first,
                a.last_name as awarded_by_last
            FROM user_badges ub
            JOIN users u ON ub.user_id = u.id
            JOIN badges b ON ub.badge_id = b.id
            LEFT JOIN users a ON ub.awarded_by = a.id
            ORDER BY ub.awarded_at DESC
        ");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=attributions_export_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Utilisateur', 'Email', 'Badge', 'Date', 'Raison', 'Attribué par']);
        
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['first_name'] . ' ' . $row['last_name'],
                $row['email'],
                $row['badge_name'],
                $row['awarded_at'],
                $row['award_reason'],
                ($row['awarded_by_first'] ?? 'Système') . ' ' . ($row['awarded_by_last'] ?? '')
            ]);
        }
        fclose($output);
        exit;
    }
}

// Liste des types de badges
$badge_types = [
    'progression' => 'Progression',
    'achievement' => 'Succès',
    'special' => 'Spécial',
    'admin' => 'Administration'
];

// Liste des types de critères
$criteria_types = [
    'manual' => 'Attribution manuelle',
    'sessions_count' => 'Nombre de sessions',
    'hours_volunteered' => 'Heures de bénévolat',
    'rating' => 'Note moyenne',
    'subjects_count' => 'Nombre de matières',
    'response_time' => 'Temps de réponse'
];

// Liste des icônes disponibles
$available_icons = [
    'fas fa-trophy' => 'Trophée',
    'fas fa-medal' => 'Médaille',
    'fas fa-crown' => 'Couronne',
    'fas fa-star' => 'Étoile',
    'fas fa-heart' => 'Cœur',
    'fas fa-bolt' => 'Éclair',
    'fas fa-shield-check' => 'Bouclier',
    'fas fa-hands-helping' => 'Entraide',
    'fas fa-graduation-cap' => 'Diplôme',
    'fas fa-chart-line' => 'Progression',
    'fas fa-rocket' => 'Rocket',
    'fas fa-gem' => 'Gemme',
    'fas fa-flask' => 'Expert',
    'fas fa-brain' => 'Cerveau',
    'fas fa-clock' => 'Rapidité',
    'fas fa-check-circle' => 'Validé',
    'fas fa-award' => 'Récompense',
    'fas fa-certificate' => 'Certificat',
    'fas fa-ribbon' => 'Ruban',
    'fas fa-fire' => 'En feu'
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des badges - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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

    .badge-card {
        transition: all 0.3s ease;
    }

    .badge-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .color-preview {
        width: 30px;
        height: 30px;
        border-radius: 6px;
    }

    .badge-icon {
        transition: all 0.3s ease;
    }

    .badge-card:hover .badge-icon {
        transform: scale(1.1);
    }

    .draggable {
        cursor: move;
    }

    .draggable.dragging {
        opacity: 0.5;
        background: #f3f4f6;
    }

    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <?php  include 'side.php'; ?>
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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des badges</h1>
                        <p class="text-gray-600 mt-1">Créez et gérez les badges et récompenses pour les mentors</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                        <button onclick="openAwardModal()"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-gift mr-2"></i>Attribuer un badge
                        </button>
                        <button onclick="openAddModal()"
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Nouveau badge
                        </button>
                    </div>
                </div>

                <!-- MESSAGES FLASH -->
                <?php if (isset($_SESSION['success'])): ?>
                <div
                    class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative animate-pulse">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>

                <!-- STATISTIQUES -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-blue-100 text-sm">Total badges</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($stats['total_badges'] ?? 0); ?>
                                </h3>
                                <p class="text-blue-100 text-xs mt-1"><?php echo $stats['active_badges'] ?? 0; ?>
                                    actifs
                                </p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-medal text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-green-100 text-sm">Attributions</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($stats['total_awarded'] ?? 0); ?></h3>
                                <p class="text-green-100 text-xs mt-1">
                                    +<?php echo $stats['monthly_awarded'] ?? 0; ?> ce
                                    mois</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-award text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-purple-100 text-sm">Mentors récompensés</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo number_format($stats['users_with_badges'] ?? 0); ?></h3>
                                <p class="text-purple-100 text-xs mt-1">mentors avec badges</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-yellow-100 text-sm">Attributions auto</p>
                                <h3 class="text-3xl font-bold" id="auto-award-count">0</h3>
                                <p class="text-yellow-100 text-xs mt-1">sessions programmées</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-robot text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-red-100 text-sm">À venir</p>
                                <h3 class="text-3xl font-bold" id="upcoming-badges">0</h3>
                                <p class="text-red-100 text-xs mt-1">nouveaux badges</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GRAPHIQUES ET TOP -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Distribution par type -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-chart-pie text-green-500 mr-2"></i>
                            Distribution par type
                        </h2>
                        <div class="chart-container">
                            <canvas id="typeChart"></canvas>
                        </div>
                        <div class="mt-4 space-y-2">
                            <?php foreach ($badges_by_type as $type): ?>
                            <div class="flex justify-between text-sm">
                                <span
                                    class="text-gray-600"><?php echo $badge_types[$type['badge_type']] ?? $type['badge_type']; ?></span>
                                <span class="font-semibold text-gray-800"><?php echo $type['count']; ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Top 5 badges -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                            Badges les plus attribués
                        </h2>
                        <div class="space-y-4">
                            <?php if (!empty($top_badges)): ?>
                            <?php foreach ($top_badges as $index => $badge): ?>
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white mr-3"
                                    style="background-color: <?php echo $badge['color'] ?? '#3B82F6'; ?>">
                                    <i class="<?php echo $badge['icon'] ?? 'fas fa-medal'; ?> text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between">
                                        <span class="text-sm font-medium text-gray-800">
                                            <?php echo htmlspecialchars($badge['name']); ?>
                                        </span>
                                        <span class="text-sm font-bold text-gray-900">
                                            <?php echo $badge['count']; ?>
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                        <div class="bg-green-500 h-1.5 rounded-full"
                                            style="width: <?php echo ($badge['count'] / $top_badges[0]['count']) * 100; ?>%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucun badge attribué</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Top utilisateurs -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-crown text-yellow-500 mr-2"></i>
                            Top mentors récompensés
                        </h2>
                        <div class="space-y-4">
                            <?php if (!empty($top_users)): ?>
                            <?php foreach ($top_users as $user): ?>
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white font-bold mr-3">
                                    <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between">
                                        <span class="text-sm font-medium text-gray-800">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                        </span>
                                        <span class="text-sm font-bold text-yellow-600">
                                            <?php echo $user['badges_count']; ?> badges
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-500 truncate max-w-[200px]"
                                        title="<?php echo htmlspecialchars($user['badges_names']); ?>">
                                        <?php echo htmlspecialchars(substr($user['badges_names'], 0, 30)) . '...'; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucun badge attribué</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- FILTRES ET ACTIONS EN MASSE -->
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Filtres -->
                    <div class="lg:col-span-3 bg-white rounded-xl shadow-lg p-6">
                        <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                                <select name="type"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Tous les types</option>
                                    <?php foreach ($badge_types as $key => $label): ?>
                                    <option value="<?php echo $key; ?>"
                                        <?php echo $type_filter == $key ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Critère</label>
                                <select name="criteria"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Tous les critères</option>
                                    <?php foreach ($criteria_types as $key => $label): ?>
                                    <option value="<?php echo $key; ?>"
                                        <?php echo $criteria_filter == $key ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                                <div class="flex">
                                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                        placeholder="Nom, description..."
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500">
                                    <button type="submit"
                                        class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <a href="badges.php"
                                        class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Actions en masse -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Actions en masse</label>
                        <form id="bulk-action-form" method="POST" class="space-y-3">
                            <select name="bulk_action"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Sélectionner</option>
                                <option value="activate">✓ Activer les badges</option>
                                <option value="deactivate">✗ Désactiver les badges</option>
                                <option value="delete" class="text-red-600">🗑 Supprimer</option>
                                <option value="auto_award">🤖 Attribution automatique</option>
                            </select>
                            <div class="flex items-center justify-between">
                                <span id="selected-count" class="text-sm text-gray-600">0 sélectionné(s)</span>
                                <button type="submit"
                                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600"
                                    onclick="return confirmBulkAction()">
                                    Appliquer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- LISTE DES BADGES -->
                <div id="badges-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php if (empty($badges)): ?>
                    <div class="col-span-full bg-white rounded-xl shadow-lg p-12 text-center">
                        <i class="fas fa-medal text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun badge trouvé</h3>
                        <p class="text-gray-600">Créez votre premier badge pour récompenser les mentors.</p>
                        <button onclick="openAddModal()"
                            class="mt-4 bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus mr-2"></i>Créer un badge
                        </button>
                    </div>
                    <?php else: ?>
                    <?php foreach ($badges as $badge): 
                            $bg_color = $badge['color'] ?? getBadgeColor($badge['badge_type']);
                            $text_color = $badge['text_color'] ?? '#FFFFFF';
                            $recent_recipients = !empty($badge['recent_recipients']) ? explode('||', $badge['recent_recipients']) : [];
                        ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden badge-card"
                        data-id="<?php echo $badge['id']; ?>" data-position="<?php echo $badge['position']; ?>">
                        <!-- En-tête avec couleur -->
                        <div class="h-2" style="background-color: <?php echo $bg_color; ?>"></div>

                        <div class="p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center space-x-3">
                                    <!-- Checkbox -->
                                    <input type="checkbox" value="<?php echo $badge['id']; ?>"
                                        class="badge-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">

                                    <!-- Icône -->
                                    <div class="w-14 h-14 rounded-lg flex items-center justify-center text-white badge-icon"
                                        style="background-color: <?php echo $bg_color; ?>">
                                        <i
                                            class="<?php echo $badge['icon'] ?? getBadgeIcon($badge['badge_type']); ?> text-2xl"></i>
                                    </div>

                                    <!-- Infos -->
                                    <div>
                                        <h3 class="font-bold text-gray-800 flex items-center">
                                            <?php echo htmlspecialchars($badge['name']); ?>
                                            <?php if (!$badge['is_active']): ?>
                                            <span
                                                class="ml-2 px-2 py-0.5 bg-red-100 text-red-800 text-xs rounded-full">Inactif</span>
                                            <?php endif; ?>
                                        </h3>
                                        <div class="flex items-center mt-1 space-x-2">
                                            <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">
                                                <?php echo $badge_types[$badge['badge_type']] ?? $badge['badge_type']; ?>
                                            </span>
                                            <?php if ($badge['criteria_type'] != 'manual'): ?>
                                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded-full">
                                                Auto
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Menu d'actions -->
                                <div class="relative" x-data="{ open: false }">
                                    <button onclick="toggleMenu(<?php echo $badge['id']; ?>)"
                                        class="p-2 hover:bg-gray-100 rounded-lg">
                                        <i class="fas fa-ellipsis-v text-gray-500"></i>
                                    </button>
                                    <div id="menu-<?php echo $badge['id']; ?>"
                                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border z-20">
                                        <div class="py-1">
                                            <button onclick="openEditModal(<?php echo $badge['id']; ?>, 
                                                        '<?php echo addslashes($badge['name']); ?>', 
                                                        '<?php echo addslashes($badge['description'] ?? ''); ?>', 
                                                        '<?php echo $badge['icon'] ?? ''; ?>', 
                                                        '<?php echo $badge['badge_type']; ?>', 
                                                        '<?php echo $badge['criteria_type']; ?>', 
                                                        '<?php echo $badge['criteria_value']; ?>', 
                                                        '<?php echo $badge['color']; ?>', 
                                                        <?php echo $badge['position']; ?>, 
                                                        <?php echo $badge['is_active'] ? 1 : 0; ?>)"
                                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-edit text-blue-500 mr-2"></i>Modifier
                                            </button>
                                            <button
                                                onclick="openAwardModal(<?php echo $badge['id']; ?>, '<?php echo addslashes($badge['name']); ?>')"
                                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-gift text-purple-500 mr-2"></i>Attribuer
                                            </button>
                                            <a href="?toggle=1&id=<?php echo $badge['id']; ?>"
                                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i
                                                    class="fas fa-<?php echo $badge['is_active'] ? 'ban' : 'check'; ?> text-orange-500 mr-2"></i>
                                                <?php echo $badge['is_active'] ? 'Désactiver' : 'Activer'; ?>
                                            </a>
                                            <hr class="my-1">
                                            <a href="?delete=1&id=<?php echo $badge['id']; ?>"
                                                onclick="return confirm('Supprimer ce badge ?')"
                                                class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                <i class="fas fa-trash mr-2"></i>Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <?php if ($badge['description']): ?>
                            <p class="text-sm text-gray-600 mt-3 line-clamp-2">
                                <?php echo htmlspecialchars($badge['description']); ?>
                            </p>
                            <?php endif; ?>

                            <!-- Critères -->
                            <?php if ($badge['criteria_type'] != 'manual'): ?>
                            <div class="mt-3 bg-gray-50 p-3 rounded-lg">
                                <div class="text-xs text-gray-500">Critère d'obtention</div>
                                <div class="text-sm font-medium text-gray-800">
                                    <?php echo $criteria_types[$badge['criteria_type']] ?? $badge['criteria_type']; ?>
                                    <?php if ($badge['criteria_value']): ?>
                                    : <?php echo $badge['criteria_value']; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Statistiques -->
                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center space-x-4">
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-gray-800">
                                            <?php echo $badge['awarded_count'] ?? 0; ?></div>
                                        <div class="text-xs text-gray-500">Attributions</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-green-600">
                                            <?php echo $badge['recent_count'] ?? 0; ?></div>
                                        <div class="text-xs text-gray-500">30 jours</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-500">Position</div>
                                    <div class="text-sm font-bold text-gray-700">
                                        #<?php echo $badge['position'] ?? 0; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Derniers bénéficiaires -->
                            <?php if (!empty($recent_recipients)): ?>
                            <div class="mt-3 flex items-center">
                                <div class="flex -space-x-2">
                                    <?php foreach (array_slice($recent_recipients, 0, 3) as $recipient): ?>
                                    <div
                                        class="w-6 h-6 rounded-full bg-gray-300 border-2 border-white flex items-center justify-center text-xs font-bold text-gray-700">
                                        <?php 
                                                        $names = explode(' ', trim($recipient));
                                                        echo substr($names[0] ?? '', 0, 1) . substr($names[1] ?? '', 0, 1);
                                                    ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <span class="ml-2 text-xs text-gray-500">
                                    +<?php echo max(0, $badge['awarded_count'] - 3); ?> autres
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Footer avec drag handle -->
                        <div class="px-6 py-3 bg-gray-50 flex justify-between items-center draggable-handle">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-calendar mr-1"></i>
                                Créé le <?php echo date('d/m/Y', strtotime($badge['created_at'])); ?>
                            </span>
                            <i class="fas fa-grip-lines text-gray-400 draggable"></i>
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
                            Page <?php echo $page; ?> sur <?php echo $total_pages; ?> (<?php echo $total_badges; ?>
                            badges)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&type=<?php echo $type_filter; ?>&criteria=<?php echo $criteria_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&type=<?php echo $type_filter; ?>&criteria=<?php echo $criteria_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&type=<?php echo $type_filter; ?>&criteria=<?php echo $criteria_filter; ?>&search=<?php echo urlencode($search); ?>"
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
    <!-- MODALS -->
    <!-- ========================================= -->

    <!-- MODAL AJOUTER -->
    <div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-plus-circle text-green-500 mr-2"></i>
                    Créer un nouveau badge
                </h3>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form method="POST" id="addBadgeForm">
                <input type="hidden" name="add_badge" value="1">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du badge *</label>
                        <input type="text" name="name" id="add_name" required maxlength="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="ex: Mentor Étoile">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="badge_type" id="add_badge_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                            onchange="updateAddFields()">
                            <?php foreach ($badge_types as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="add_description" rows="2" maxlength="500"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                            placeholder="Description du badge et comment l'obtenir..."></textarea>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                        <select name="icon" id="add_icon"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <option value="fas fa-medal">Sélectionnez une icône</option>
                            <?php foreach ($available_icons as $icon => $label): ?>
                            <option value="<?php echo $icon; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="mt-2 flex items-center" id="add_icon_preview">
                            <div class="w-8 h-8 rounded-lg bg-blue-500 flex items-center justify-center text-white">
                                <i class="fas fa-medal"></i>
                            </div>
                            <span class="ml-2 text-xs text-gray-500">Aperçu</span>
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Couleur</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="color" id="add_color" value="#3B82F6"
                                class="w-12 h-10 border border-gray-300 rounded-lg cursor-pointer">
                            <input type="text" name="color_text" id="add_color_text" value="#3B82F6" maxlength="7"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                placeholder="#RRGGBB">
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1" id="add_criteria_container">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Critère d'attribution</label>
                        <select name="criteria_type" id="add_criteria_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <?php foreach ($criteria_types as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2 md:col-span-1" id="add_value_container">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Valeur du critère</label>
                        <input type="number" name="criteria_value" id="add_criteria_value" step="0.1" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                            placeholder="ex: 10">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Position d'affichage</label>
                        <input type="number" name="position" id="add_position" value="<?php echo $total_badges + 1; ?>"
                            min="1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                        <i class="fas fa-save mr-2"></i>Créer le badge
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL MODIFIER -->
    <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-edit text-blue-500 mr-2"></i>
                    Modifier le badge
                </h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form method="POST" id="editBadgeForm">
                <input type="hidden" name="edit_badge" value="1">
                <input type="hidden" name="id" id="edit_id">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du badge *</label>
                        <input type="text" name="name" id="edit_name" required maxlength="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="badge_type" id="edit_badge_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                            onchange="updateEditFields()">
                            <?php foreach ($badge_types as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="edit_description" rows="2" maxlength="500"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"></textarea>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                        <select name="icon" id="edit_icon"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <option value="fas fa-medal">Sélectionnez une icône</option>
                            <?php foreach ($available_icons as $icon => $label): ?>
                            <option value="<?php echo $icon; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="mt-2 flex items-center" id="edit_icon_preview">
                            <div class="w-8 h-8 rounded-lg bg-blue-500 flex items-center justify-center text-white">
                                <i class="fas fa-medal"></i>
                            </div>
                            <span class="ml-2 text-xs text-gray-500">Aperçu</span>
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Couleur</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="color" id="edit_color" value="#3B82F6"
                                class="w-12 h-10 border border-gray-300 rounded-lg cursor-pointer">
                            <input type="text" name="color_text" id="edit_color_text" value="#3B82F6" maxlength="7"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Critère d'attribution</label>
                        <select name="criteria_type" id="edit_criteria_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <?php foreach ($criteria_types as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Valeur du critère</label>
                        <input type="number" name="criteria_value" id="edit_criteria_value" step="0.1" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Position d'affichage</label>
                        <input type="number" name="position" id="edit_position" min="1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="col-span-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" id="edit_is_active"
                                class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-700">Badge actif et visible</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL ATTRIBUER -->
    <div id="awardModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-gift text-purple-500 mr-2"></i>
                    Attribuer un badge
                </h3>
                <button onclick="closeAwardModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form method="POST" id="awardBadgeForm">
                <input type="hidden" name="award_badge" value="1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner le badge</label>
                <select name="badge_id" id="award_badge_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-3 focus:ring-2 focus:ring-purple-500">
                    <option value="">-- Sélectionnez un badge --</option>
                    <?php foreach ($all_badges as $ab): ?>
                    <option value="<?php echo $ab['id']; ?>"><?php echo htmlspecialchars($ab['name']); ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Badge à attribuer</label>
                    <div id="award_badge_info" class="bg-gray-50 p-3 rounded-lg flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center text-white mr-3">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800" id="award_badge_name">-</div>
                            <div class="text-xs text-gray-500" id="award_badge_desc">-</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Attribuer à</label>
                        <select name="user_ids[]" id="award_user_ids" required multiple size="8"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            <option value="">Sélectionnez un ou plusieurs utilisateurs (maintenez Ctrl/Commande)</option>
                            <optgroup label="Mentors">
                                <?php foreach ($users_list as $user): ?>
                                <?php if ($user['role'] == 'mentor'): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'] . ' - ' . $user['email']); ?>
                                </option>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Étudiants">
                                <?php foreach ($users_list as $user): ?>
                                <?php if ($user['role'] == 'student'): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </option>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Raison de l'attribution</label>
                    <textarea name="reason" id="award_reason" rows="2" maxlength="255"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                        placeholder="Ex: Excellent travail, dévouement exceptionnel..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAwardModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                        <i class="fas fa-gift mr-2"></i>Attribuer le badge
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PRÉVISUALISATION -->
    <div id="previewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-eye text-green-500 mr-2"></i>
                    Aperçu du badge
                </h3>
                <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div id="preview_content" class="text-center py-6">
                <!-- Rempli par JS -->
            </div>

            <div class="flex justify-end mt-4">
                <button onclick="closePreviewModal()"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
    // =========================================
    // VARIABLES GLOBALES
    // =========================================
    let currentBadgeId = null;
    let sortable = null;

    // =========================================
    // INITIALISATION
    // =========================================
    $(document).ready(function() {
        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Sélection multiple
        $('#select-all').change(function() {
            $('.badge-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });

        $('.badge-checkbox').change(function() {
            updateSelectedCount();
            updateSelectAll();
        });

        // Auto-submit filters
        $('select[name="type"], select[name="criteria"]').change(function() {
            $('#filterForm').submit();
        });

        // Initialisation du tri par glisser-déposer
        initSortable();

        // Graphique des types
        initTypeChart();

        // Prévisualisation couleur/icône
        $('#add_color, #add_color_text').on('input', function() {
            let color = $('#add_color').val();
            $('#add_color_text').val(color);
            $('#add_icon_preview div').css('background-color', color);
        });

        $('#add_icon').change(function() {
            let icon = $(this).val();
            $('#add_icon_preview i').attr('class', icon);
        });

        $('#edit_color, #edit_color_text').on('input', function() {
            let color = $('#edit_color').val();
            $('#edit_color_text').val(color);
            $('#edit_icon_preview div').css('background-color', color);
        });

        $('#edit_icon').change(function() {
            let icon = $(this).val();
            $('#edit_icon_preview i').attr('class', icon);
        });

        // Initialisation des compteurs
        updateAutoAwardCount();
        updateUpcomingBadges();
        
        // Lorsque l'admin change le badge sélectionné, afficher ses infos
        $('#award_badge_id').change(function() {
            var id = $(this).val();
            if (!id) {
                $('#award_badge_name').text('-');
                $('#award_badge_desc').text('-');
                $('#award_badge_info .bg-blue-500').css('background-color', '#3B82F6');
                $('#award_badge_info i').attr('class', 'fas fa-medal');
                return;
            }

            $.ajax({
                url: 'ajax/get_badge.php',
                method: 'GET',
                data: { id: id },
                success: function(response) {
                    if (response.success) {
                        $('#award_badge_name').text(response.badge.name || '-');
                        $('#award_badge_desc').text(response.badge.description || 'Aucune description');
                        $('#award_badge_info .bg-blue-500').css('background-color', response.badge.color || '#3B82F6');
                        $('#award_badge_info i').attr('class', response.badge.icon || 'fas fa-medal');
                    }
                }
            });
        });
    });

    // =========================================
    // FONCTIONS DE SÉLECTION
    // =========================================
    function updateSelectedCount() {
        var count = $('.badge-checkbox:checked').length;
        $('#selected-count').text(count + ' sélectionné(s)');
    }

    function updateSelectAll() {
        var allChecked = $('.badge-checkbox:checked').length === $('.badge-checkbox').length;
        $('#select-all').prop('checked', allChecked);
    }

    // =========================================
    // FONCTIONS DE TRI
    // =========================================
    function initSortable() {
        let list = document.getElementById('badges-list');
        if (list) {
            sortable = Sortable.create(list, {
                handle: '.draggable',
                animation: 150,
                ghostClass: 'dragging',
                onEnd: function(evt) {
                    let order = [];
                    $('#badges-list .badge-card').each(function(index) {
                        let id = $(this).data('id');
                        order.push({
                            id: id,
                            position: index + 1
                        });
                    });

                    // Sauvegarder le nouvel ordre
                    $.ajax({
                        url: 'ajax/update_badge_positions.php',
                        method: 'POST',
                        data: {
                            order: order
                        },
                        success: function(response) {
                            if (response.success) {
                                showNotification('Ordre mis à jour', 'success');
                            }
                        }
                    });
                }
            });
        }
    }

    // =========================================
    // FONCTIONS DES MODALS
    // =========================================
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
        // Valeurs par défaut
        $('#add_position').val(<?php echo ($total_badges + 1); ?>);
        $('#add_color').val('#3B82F6');
        $('#add_color_text').val('#3B82F6');
        updateAddFields();
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('addBadgeForm').reset();
    }

    function openEditModal(id, name, description, icon, type, criteria, value, color, position, isActive) {
        $('#edit_id').val(id);
        $('#edit_name').val(name);
        $('#edit_description').val(description);
        $('#edit_badge_type').val(type);
        $('#edit_criteria_type').val(criteria);
        $('#edit_criteria_value').val(value);
        $('#edit_color').val(color || '#3B82F6');
        $('#edit_color_text').val(color || '#3B82F6');
        $('#edit_position').val(position);
        $('#edit_is_active').prop('checked', isActive == 1);

        if (icon) {
            $('#edit_icon').val(icon);
            $('#edit_icon_preview i').attr('class', icon);
        }

        $('#edit_icon_preview div').css('background-color', color || '#3B82F6');

        document.getElementById('editModal').classList.remove('hidden');
        updateEditFields();
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editBadgeForm').reset();
    }

    function openAwardModal(badgeId = null, badgeName = null) {
        if (badgeId) {
            // Pré-sélectionner le badge dans le select puis charger ses infos
            $('#award_badge_id').val(badgeId).trigger('change');
            if (badgeName) $('#award_badge_name').text(badgeName);
        } else {
            // Aucun badge pré-sélectionné : réinitialiser
            $('#award_badge_id').val('');
            $('#award_badge_name').text('-');
            $('#award_badge_desc').text('-');
            $('#award_badge_info .bg-blue-500').css('background-color', '#3B82F6');
            $('#award_badge_info i').attr('class', 'fas fa-medal');
        }

        document.getElementById('awardModal').classList.remove('hidden');
    }

    function closeAwardModal() {
        document.getElementById('awardModal').classList.add('hidden');
        document.getElementById('awardBadgeForm').reset();
    }

    function openPreviewModal(badgeId) {
        // Récupérer les infos du badge et afficher l'aperçu
        $.ajax({
            url: 'ajax/get_badge.php',
            method: 'GET',
            data: {
                id: badgeId
            },
            success: function(response) {
                if (response.success) {
                    let html = `
                            <div class="inline-block p-6 rounded-xl" style="background-color: ${response.badge.color}20;">
                                <div class="w-24 h-24 rounded-full mx-auto flex items-center justify-center text-white mb-4"
                                     style="background-color: ${response.badge.color};">
                                    <i class="${response.badge.icon || 'fas fa-medal'} text-4xl"></i>
                                </div>
                                <h4 class="text-xl font-bold text-gray-800 mb-2">${response.badge.name}</h4>
                                <p class="text-gray-600 mb-4">${response.badge.description || 'Aucune description'}</p>
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">
                                    ${response.badge.badge_type}
                                </span>
                            </div>
                        `;
                    $('#preview_content').html(html);
                    document.getElementById('previewModal').classList.remove('hidden');
                }
            }
        });
    }

    function closePreviewModal() {
        document.getElementById('previewModal').classList.add('hidden');
    }

    // =========================================
    // GESTION DES MENUS
    // =========================================
    function toggleMenu(id) {
        $(`#menu-${id}`).toggleClass('hidden');
    }

    // Fermer les menus au clic ailleurs
    $(document).click(function(event) {
        if (!$(event.target).closest('.relative').length) {
            $('[id^="menu-"]').addClass('hidden');
        }
    });

    // =========================================
    // VALIDATION DES FORMULAIRES
    // =========================================
    function updateAddFields() {
        let type = $('#add_badge_type').val();
        if (type === 'admin' || type === 'special') {
            $('#add_criteria_type').val('manual');
            $('#add_criteria_type').prop('disabled', true);
            $('#add_criteria_value').prop('disabled', true);
            $('#add_criteria_value').val('');
        } else {
            $('#add_criteria_type').prop('disabled', false);
            $('#add_criteria_value').prop('disabled', false);
        }
    }

    function updateEditFields() {
        let type = $('#edit_badge_type').val();
        if (type === 'admin' || type === 'special') {
            $('#edit_criteria_type').val('manual');
            $('#edit_criteria_type').prop('disabled', true);
            $('#edit_criteria_value').prop('disabled', true);
            $('#edit_criteria_value').val('');
        } else {
            $('#edit_criteria_type').prop('disabled', false);
            $('#edit_criteria_value').prop('disabled', false);
        }
    }

    // =========================================
    // CONFIRMATIONS
    // =========================================
    function confirmBulkAction() {
        var action = $('select[name="bulk_action"]').val();
        var count = $('.badge-checkbox:checked').length;

        if (!action) {
            alert('Veuillez sélectionner une action');
            return false;
        }

        if (count === 0) {
            alert('Veuillez sélectionner au moins un badge');
            return false;
        }

        if (action === 'delete') {
            return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement ' + count +
                ' badge(s) ?\n\nCette action est irréversible et ne peut être effectuée que si aucun utilisateur ne possède ces badges.'
            );
        }

        return confirm('Appliquer "' + action + '" à ' + count + ' badge(s) ?');
    }

    // =========================================
    // GRAPHIQUES
    // =========================================
    function initTypeChart() {
        var ctx = document.getElementById('typeChart');
        if (ctx) {
            ctx = ctx.getContext('2d');

            var labels = [];
            var data = [];
            var colors = ['#10B981', '#3B82F6', '#8B5CF6', '#F59E0B'];

            <?php foreach ($badges_by_type as $type): ?>
            labels.push('<?php echo $badge_types[$type['badge_type']] ?? $type['badge_type']; ?>');
            data.push(<?php echo $type['count']; ?>);
            <?php endforeach; ?>

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors.slice(0, data.length),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15
                            }
                        }
                    }
                }
            });
        }
    }

    // =========================================
    // STATISTIQUES DYNAMIQUES
    // =========================================
    function updateAutoAwardCount() {
        // Simuler un compteur d'attributions automatiques
        let count = Math.floor(Math.random() * 10) + 5;
        $('#auto-award-count').text(count);
    }

    function updateUpcomingBadges() {
        // Simuler un compteur de badges à venir
        let count = Math.floor(Math.random() * 5) + 1;
        $('#upcoming-badges').text(count);
    }

    // =========================================
    // NOTIFICATIONS
    // =========================================
    function showNotification(message, type = 'info') {
        let bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        let notification = $(`
                <div class="fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>
                    ${message}
                </div>
            `);

        $('body').append(notification);
        setTimeout(() => {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // =========================================
    // FERMETURE DES MODALS AU CLIC EXTERIEUR
    // =========================================
    window.onclick = function(event) {
        var addModal = document.getElementById('addModal');
        var editModal = document.getElementById('editModal');
        var awardModal = document.getElementById('awardModal');
        var previewModal = document.getElementById('previewModal');

        if (event.target == addModal) closeAddModal();
        if (event.target == editModal) closeEditModal();
        if (event.target == awardModal) closeAwardModal();
        if (event.target == previewModal) closePreviewModal();
    }

    // =========================================
    // RAFRAÎCHISSEMENT AUTOMATIQUE
    // =========================================
    <?php if (empty($type_filter) && empty($criteria_filter) && empty($search)): ?>
    setInterval(function() {
        // Mettre à jour les compteurs toutes les 60 secondes
        updateAutoAwardCount();
        updateUpcomingBadges();
    }, 60000);
    <?php endif; ?>
    </script>

    <style>
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    </style>
</body>

</html>