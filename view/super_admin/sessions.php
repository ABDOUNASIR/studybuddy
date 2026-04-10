<?php
// view/super_admin/sessions.php
// Gestion complète des sessions de mentorat
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

// ignorer les erreurs de deprecation pour les fonctions obsolètes utilisées dans ce fichier
error_reporting(E_ALL & ~E_DEPRECATED);


requireSuperAdmin();

$db = getDatabaseConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filtres
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$mentor_filter = isset($_GET['mentor']) ? (int)$_GET['mentor'] : 0;
$student_filter = isset($_GET['student']) ? (int)$_GET['student'] : 0;
$subject_filter = isset($_GET['subject']) ? (int)$_GET['subject'] : 0;
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "b.status = ?";
    $params[] = $status_filter;
}

if ($mentor_filter > 0) {
    $where_conditions[] = "b.mentor_id = ?";
    $params[] = $mentor_filter;
}

if ($student_filter > 0) {
    $where_conditions[] = "b.student_id = ?";
    $params[] = $student_filter;
}

if ($subject_filter > 0) {
    $where_conditions[] = "b.subject_id = ?";
    $params[] = $subject_filter;
}

if ($date_from) {
    $where_conditions[] = "b.session_date >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $where_conditions[] = "b.session_date <= ?";
    $params[] = $date_to;
}

if ($search) {
    $where_conditions[] = "(b.title LIKE ? OR u_mentor.first_name LIKE ? OR u_mentor.last_name LIKE ? OR u_student.first_name LIKE ? OR u_student.last_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Récupérer la liste des mentors pour le filtre
$mentors = $db->query("SELECT id, first_name, last_name, email FROM users WHERE role = 'mentor' AND is_active = 1 ORDER BY first_name")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des étudiants pour le filtre
$students = $db->query("SELECT id, first_name, last_name, email FROM users WHERE role = 'student' AND is_active = 1 ORDER BY first_name")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des matières pour le filtre
$subjects = $db->query("SELECT id, name FROM subjects WHERE is_active = 1 ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Compter le total des sessions
$count_sql = "
    SELECT COUNT(DISTINCT b.id) as total 
    FROM bookings b
    LEFT JOIN users u_mentor ON b.mentor_id = u_mentor.id
    LEFT JOIN users u_student ON b.student_id = u_student.id
    $where_clause
";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_sessions = $count_stmt->fetch()['total'];
$total_pages = ceil($total_sessions / $limit);

// Récupérer les sessions
$sql = "
    SELECT 
        b.id,
        b.title,
        b.description,
        b.objectives,
        b.difficulty_level,
        b.session_date,
        b.start_time,
        b.end_time,
        b.duration_minutes,
        b.modality,
        b.meeting_link,
        b.location,
        b.status,
        b.student_notes,
        b.mentor_notes,
        b.preparation_materials,
        b.reminder_sent,
        b.follow_up_sent,
        b.cancelled_by,
        b.cancellation_reason,
        b.cancelled_at,
        b.confirmed_at,
        b.completed_at,
        b.created_at,
        b.updated_at,
        
        -- Mentor
        u_mentor.id as mentor_id,
        u_mentor.first_name as mentor_first_name,
        u_mentor.last_name as mentor_last_name,
        u_mentor.email as mentor_email,
        u_mentor.avatar as mentor_avatar,
        u_mentor.is_verified as mentor_verified,
        
        -- Étudiant
        u_student.id as student_id,
        u_student.first_name as student_first_name,
        u_student.last_name as student_last_name,
        u_student.email as student_email,
        u_student.avatar as student_avatar,
        
        -- Matière
        s.id as subject_id,
        s.name as subject_name,
        s.category as subject_category,
        s.icon as subject_icon,
        
        -- Avis
        r.id as review_id,
        r.rating,
        r.clarity_rating,
        r.patience_rating,
        r.expertise_rating,
        r.comment as review_comment,
        r.mentor_reply,
        r.created_at as review_date,
        
        -- Visioconférence
        vr.room_id,
        vr.status as video_status,
        vr.start_time as video_start_time,
        vr.end_time as video_end_time,
        vr.recording_enabled,
        
        -- Messages
        (SELECT COUNT(*) FROM messages m WHERE m.booking_id = b.id) as messages_count,
        (SELECT COUNT(*) FROM chat_messages cm WHERE cm.conversation_id = b.id) as chat_messages_count,
        
        -- Fichiers
        (SELECT COUNT(*) FROM session_files sf WHERE sf.room_id = vr.room_id) as files_count
        
    FROM bookings b
    JOIN users u_mentor ON b.mentor_id = u_mentor.id
    JOIN users u_student ON b.student_id = u_student.id
    JOIN subjects s ON b.subject_id = s.id
    LEFT JOIN reviews r ON b.id = r.booking_id AND r.author_role = 'student'
    LEFT JOIN video_rooms vr ON b.id = vr.booking_id
    $where_clause
    ORDER BY 
        CASE 
            WHEN b.status = 'in_progress' THEN 1
            WHEN b.status = 'pending' THEN 2
            WHEN b.status = 'confirmed' THEN 3
            WHEN b.status = 'completed' THEN 4
            ELSE 5
        END,
        b.session_date DESC,
        b.start_time DESC
    LIMIT ? OFFSET ?
";


$stats = [];

// Total sessions
$stmt = $db->query("SELECT COUNT(*) as total FROM bookings");
$stats['total'] = $stmt->fetch()['total'] ?? 0;

// Sessions par statut
$stmt = $db->query("
    SELECT 
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
        SUM(CASE WHEN status = 'no_show' THEN 1 ELSE 0 END) as no_show,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
    FROM bookings
");
$status_stats = $stmt->fetch(PDO::FETCH_ASSOC);
// Initialiser les valeurs par défaut
$status_stats = array_merge([
    'completed' => 0,
    'pending' => 0,
    'confirmed' => 0,
    'in_progress' => 0,
    'cancelled' => 0,
    'no_show' => 0,
    'rejected' => 0
], $status_stats ?: []);

// Heures totales de mentorat
$stmt = $db->query("SELECT COALESCE(SUM(duration_minutes), 0) as total_minutes FROM bookings WHERE status = 'completed'");
$total_minutes = $stmt->fetch()['total_minutes'] ?? 0;
$stats['total_hours'] = round($total_minutes / 60, 1);

// Taux de complétion
$stmt = $db->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM bookings
    WHERE status IN ('completed', 'cancelled', 'no_show', 'rejected')
");
$completion = $stmt->fetch(PDO::FETCH_ASSOC);
$completion_total = $completion['total'] ?? 0;
$completion_completed = $completion['completed'] ?? 0;
$stats['completion_rate'] = $completion_total > 0 ? round(($completion_completed / $completion_total) * 100, 1) : 0;

// Sessions aujourd'hui
$stmt = $db->prepare("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE session_date = CURDATE() 
    AND status IN ('confirmed', 'in_progress')
");
$stmt->execute();
$stats['today'] = $stmt->fetch()['total'] ?? 0;

// Sessions cette semaine
$stmt = $db->prepare("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE WEEK(session_date) = WEEK(CURDATE()) 
    AND YEAR(session_date) = YEAR(CURDATE())
");
$stmt->execute();
$stats['week'] = $stmt->fetch()['total'] ?? 0;

// Note moyenne
$stmt = $db->query("SELECT COALESCE(AVG(rating), 0) as avg_rating FROM reviews WHERE is_approved = 1");
$stats['avg_rating'] = round($stmt->fetch()['avg_rating'] ?? 0, 1);

// Sessions par jour (7 derniers jours)
$stmt = $db->query("
    SELECT 
        DATE(session_date) as date,
        COUNT(*) as count,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
    FROM bookings
    WHERE session_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(session_date)
    ORDER BY date
");
$sessions_by_day = $stmt->fetchAll(PDO::FETCH_ASSOC);
// S'assurer qu'il y a au moins une ligne pour éviter les erreurs dans le graphique
if (empty($sessions_by_day)) {
    $sessions_by_day = [];
}

// Top mentors
$stmt = $db->query("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.avatar,
        COUNT(b.id) as sessions_count,
        COALESCE(AVG(r.rating), 0) as avg_rating
    FROM users u
    JOIN bookings b ON u.id = b.mentor_id AND b.status = 'completed'
    LEFT JOIN reviews r ON b.id = r.booking_id
    WHERE u.role = 'mentor' AND u.is_active = 1
    GROUP BY u.id
    ORDER BY sessions_count DESC
    LIMIT 5
");
$top_mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top matières
$stmt = $db->query("
    SELECT 
        s.id,
        s.name,
        s.icon,
        COUNT(b.id) as sessions_count,
        COALESCE(AVG(r.rating), 0) as avg_rating
    FROM subjects s
    JOIN bookings b ON s.id = b.subject_id AND b.status = 'completed'
    LEFT JOIN reviews r ON b.id = r.booking_id
    WHERE s.is_active = 1
    GROUP BY s.id
    ORDER BY sessions_count DESC
    LIMIT 5
");
$top_subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);


$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques globales
$stats = [];

// Total sessions
$stmt = $db->query("SELECT COUNT(*) as total FROM bookings");
$stats['total'] = $stmt->fetch()['total'];

// Sessions par statut
$stmt = $db->query("
    SELECT 
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
        SUM(CASE WHEN status = 'no_show' THEN 1 ELSE 0 END) as no_show,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
    FROM bookings
");
$status_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Heures totales de mentorat
$stmt = $db->query("SELECT COALESCE(SUM(duration_minutes), 0) as total_minutes FROM bookings WHERE status = 'completed'");
$total_minutes = $stmt->fetch()['total_minutes'];
$stats['total_hours'] = round($total_minutes / 60, 1);

// Taux de complétion
$stmt = $db->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM bookings
    WHERE status IN ('completed', 'cancelled', 'no_show', 'rejected')
");
$completion = $stmt->fetch();
$stats['completion_rate'] = $completion['total'] > 0 ? round(($completion['completed'] / $completion['total']) * 100, 1) : 0;

// Sessions aujourd'hui
$stmt = $db->prepare("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE session_date = CURDATE() 
    AND status IN ('confirmed', 'in_progress')
");
$stmt->execute();
$stats['today'] = $stmt->fetch()['total'];

// Sessions cette semaine
$stmt = $db->prepare("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE WEEK(session_date) = WEEK(CURDATE()) 
    AND YEAR(session_date) = YEAR(CURDATE())
");
$stmt->execute();
$stats['week'] = $stmt->fetch()['total'];

// Note moyenne
$stmt = $db->query("SELECT COALESCE(AVG(rating), 0) as avg_rating FROM reviews WHERE is_approved = 1");
$stats['avg_rating'] = round($stmt->fetch()['avg_rating'], 1);

// Sessions par jour (7 derniers jours)
$stmt = $db->query("
    SELECT 
        DATE(session_date) as date,
        COUNT(*) as count,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
    FROM bookings
    WHERE session_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(session_date)
    ORDER BY date
");
$sessions_by_day = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top mentors
$stmt = $db->query("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.avatar,
        COUNT(b.id) as sessions_count,
        COALESCE(AVG(r.rating), 0) as avg_rating
    FROM users u
    JOIN bookings b ON u.id = b.mentor_id AND b.status = 'completed'
    LEFT JOIN reviews r ON b.id = r.booking_id
    WHERE u.role = 'mentor' AND u.is_active = 1
    GROUP BY u.id
    ORDER BY sessions_count DESC
    LIMIT 5
");
$top_mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top matières
$stmt = $db->query("
    SELECT 
        s.id,
        s.name,
        s.icon,
        COUNT(b.id) as sessions_count,
        COALESCE(AVG(r.rating), 0) as avg_rating
    FROM subjects s
    JOIN bookings b ON s.id = b.subject_id AND b.status = 'completed'
    LEFT JOIN reviews r ON b.id = r.booking_id
    WHERE s.is_active = 1
    GROUP BY s.id
    ORDER BY sessions_count DESC
    LIMIT 5
");
$top_subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Actions en masse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_sessions = $_POST['selected_sessions'] ?? [];
    
    if (!empty($selected_sessions)) {
        $placeholders = implode(',', array_fill(0, count($selected_sessions), '?'));
        
        switch ($action) {
            case 'confirm':
                $sql = "UPDATE bookings SET status = 'confirmed', confirmed_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'complete':
                $sql = "UPDATE bookings SET status = 'completed', completed_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'cancel':
                $sql = "UPDATE bookings SET status = 'cancelled', cancelled_by = 'system', cancelled_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'delete':
                $sql = "DELETE FROM bookings WHERE id IN ($placeholders)";
                break;
            case 'export':
                exportSessionsData($selected_sessions);
                break;
        }
        
        if (isset($sql)) {
            $stmt = $db->prepare($sql);
            $stmt->execute($selected_sessions);
            
            logActivity($_SESSION['user_id'], 'bulk_session_update', 
                       "Action '$action' sur " . count($selected_sessions) . " sessions", 
                       $_SERVER['REMOTE_ADDR']);
            
            redirectWithMessage('sessions.php', 'success', count($selected_sessions) . ' session(s) mise(s) à jour avec succès.');
        }
    }
}

// Fonction d'export CSV
function exportSessionsData($session_ids) {
    $db = getDatabaseConnection();
    
    $placeholders = implode(',', array_fill(0, count($session_ids), '?'));
    
    $sql = "
        SELECT 
            b.id,
            b.title,
            b.session_date,
            b.start_time,
            b.end_time,
            b.duration_minutes,
            b.modality,
            b.status,
            CONCAT(u_mentor.first_name, ' ', u_mentor.last_name) as mentor,
            u_mentor.email as mentor_email,
            CONCAT(u_student.first_name, ' ', u_student.last_name) as student,
            u_student.email as student_email,
            s.name as subject,
            b.difficulty_level,
            b.created_at as booking_date,
            b.confirmed_at,
            b.completed_at,
            b.cancelled_at,
            b.cancellation_reason,
            r.rating,
            r.comment as review_comment
        FROM bookings b
        JOIN users u_mentor ON b.mentor_id = u_mentor.id
        JOIN users u_student ON b.student_id = u_student.id
        JOIN subjects s ON b.subject_id = s.id
        LEFT JOIN reviews r ON b.id = r.booking_id AND r.author_role = 'student'
        WHERE b.id IN ($placeholders)
        ORDER BY b.session_date DESC
    ";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($session_ids);
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // En-têtes CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=sessions_export_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
    
    // En-têtes
    fputcsv($output, [
        'ID', 'Titre', 'Date', 'Heure début', 'Heure fin', 'Durée (min)', 
        'Modalité', 'Statut', 'Mentor', 'Email mentor', 'Étudiant', 'Email étudiant',
        'Matière', 'Niveau', 'Date réservation', 'Confirmé le', 'Complété le',
        'Annulé le', 'Raison annulation', 'Note', 'Commentaire'
    ]);
    
    // Données
    foreach ($sessions as $session) {
        fputcsv($output, [
            $session['id'],
            $session['title'],
            $session['session_date'],
            $session['start_time'],
            $session['end_time'],
            $session['duration_minutes'],
            $session['modality'],
            $session['status'],
            $session['mentor'],
            $session['mentor_email'],
            $session['student'],
            $session['student_email'],
            $session['subject'],
            $session['difficulty_level'],
            $session['booking_date'],
            $session['confirmed_at'],
            $session['completed_at'],
            $session['cancelled_at'],
            $session['cancellation_reason'],
            $session['rating'],
            $session['review_comment']
        ]);
    }
    
    fclose($output);
    exit;
}

// Annuler une session
if (isset($_GET['cancel']) && isset($_GET['id'])) {
    $session_id = (int)$_GET['id'];
    $reason = sanitize($_GET['reason'] ?? 'Annulation par l\'administration');
    
    $stmt = $db->prepare("
        UPDATE bookings 
        SET status = 'cancelled', 
            cancelled_by = 'system', 
            cancellation_reason = ?,
            cancelled_at = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$reason, $session_id]);
    
    // Notifier le mentor et l'étudiant
    $session = $db->prepare("
        SELECT mentor_id, student_id, title, session_date 
        FROM bookings WHERE id = ?
    ");
    $session->execute([$session_id]);
    $data = $session->fetch();
    
    // Notification mentor
    $notif = $db->prepare("
        INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type)
        VALUES (?, 'booking_cancelled', 'Session annulée', 
                'Votre session \"' . ? . '\" du ' . ? . ' a été annulée par l\'administration. Raison: ' . ?,
                ?, 'booking')
    ");
    $notif->execute([$data['mentor_id'], $data['title'], $data['session_date'], $reason, $session_id]);
    
    // Notification étudiant
    $notif->execute([$data['student_id'], $data['title'], $data['session_date'], $reason, $session_id]);
    
    logActivity($_SESSION['user_id'], 'session_cancelled', "Session #$session_id annulée: $reason", $_SERVER['REMOTE_ADDR']);
    
    redirectWithMessage('sessions.php', 'success', 'Session annulée avec succès.');
}

// Supprimer une session
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $session_id = (int)$_GET['id'];
    
    $stmt = $db->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$session_id]);
    
    logActivity($_SESSION['user_id'], 'session_deleted', "Session #$session_id supprimée", $_SERVER['REMOTE_ADDR']);
    
    redirectWithMessage('sessions.php', 'success', 'Session supprimée avec succès.');
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des sessions - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Datepicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

    <style>
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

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

    .status-badge {
        transition: all 0.3s ease;
    }

    .status-badge:hover {
        transform: scale(1.05);
    }

    .session-card {
        transition: all 0.3s ease;
    }

    .session-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <?php include 'side.php'; ?>

        <!-- Mobile sidebar toggle -->
        <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 md:p-8">
                <!-- Header -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des sessions</h1>
                        <p class="text-gray-600 mt-1">Suivez et gérez toutes les sessions de mentorat</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex space-x-3">
                        <button onclick="exportCurrentPage()"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-file-export mr-2"></i>Exporter
                        </button>
                        <a href="add_session.php"
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Créer une session
                        </a>
                    </div>
                </div>

                <!-- Messages Flash -->
                <?php if (isset($_SESSION['success'])): ?>
                <div
                    class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative animate__animated animate__fadeIn">
                    <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                <div
                    class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative animate__animated animate__fadeIn">
                    <?php 
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                </div>
                <?php endif; ?>

                <!-- Statistics Cards -->

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Total sessions</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['total'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Complétées</p>
                                <h3 class="text-2xl font-bold text-green-600">
                                    <?php echo number_format($status_stats['completed'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">En cours</p>
                                <h3 class="text-2xl font-bold text-blue-600">
                                    <?php echo number_format($status_stats['in_progress'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-video text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">En attente</p>
                                <h3 class="text-2xl font-bold text-yellow-600">
                                    <?php echo number_format($status_stats['pending'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Annulées</p>
                                <h3 class="text-2xl font-bold text-red-600">
                                    <?php echo number_format($status_stats['cancelled'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <i class="fas fa-times-circle text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Aujourd'hui</p>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['today'] ?? 0; ?></h3>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-sun text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Note moyenne</p>
                                <h3 class="text-2xl font-bold text-yellow-600">
                                    <?php echo $stats['avg_rating'] ?? 0; ?>/5</h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-star text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Sessions par jour -->
                    <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Sessions des 7 derniers jours</h2>
                        <div class="chart-container">
                            <canvas id="sessionsChart"></canvas>
                        </div>
                    </div>

                    <!-- Top mentors -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Top 5 mentors</h2>
                        <div class="space-y-4">
                            <?php foreach ($top_mentors as $index => $mentor): ?>
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                    <?php if ($mentor['avatar']): ?>
                                    <img src="<?php echo htmlspecialchars($mentor['avatar']); ?>"
                                        class="w-8 h-8 rounded-full object-cover">
                                    <?php else: ?>
                                    <span class="text-sm font-bold text-gray-600">#<?php echo $index + 1; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">
                                        <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>
                                    </p>
                                    <div class="flex items-center">
                                        <span class="text-xs text-gray-500"><?php echo $mentor['sessions_count']; ?>
                                            sessions</span>
                                        <span class="mx-2 text-gray-300">•</span>
                                        <span class="text-xs text-yellow-600">
                                            <i
                                                class="fas fa-star mr-1"></i><?php echo round($mentor['avg_rating'], 1); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <h2 class="text-lg font-bold text-gray-800 mt-6 mb-4">Top 5 matières</h2>
                        <div class="space-y-4">
                            <?php foreach ($top_subjects as $subject): ?>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-700"><?php echo htmlspecialchars($subject['name']); ?></span>
                                    <span class="font-semibold"><?php echo $subject['sessions_count']; ?>
                                        sessions</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full"
                                        style="width: <?php echo ($subject['sessions_count'] / $top_subjects[0]['sessions_count']) * 100; ?>%">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous les statuts</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>En
                                    attente</option>
                                <option value="confirmed"
                                    <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmée</option>
                                <option value="in_progress"
                                    <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                                <option value="completed"
                                    <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Complétée</option>
                                <option value="cancelled"
                                    <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Annulée</option>
                                <option value="no_show" <?php echo $status_filter == 'no_show' ? 'selected' : ''; ?>>
                                    Absence</option>
                                <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>
                                    Rejetée</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mentor</label>
                            <select name="mentor"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="0">Tous les mentors</option>
                                <?php foreach ($mentors as $mentor): ?>
                                <option value="<?php echo $mentor['id']; ?>"
                                    <?php echo $mentor_filter == $mentor['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Étudiant</label>
                            <select name="student"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="0">Tous les étudiants</option>
                                <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>"
                                    <?php echo $student_filter == $student['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                            <select name="subject"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="0">Toutes les matières</option>
                                <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>"
                                    <?php echo $subject_filter == $subject['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date du</label>
                            <input type="text" name="date_from" value="<?php echo $date_from; ?>"
                                class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="AAAA-MM-JJ">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date au</label>
                            <input type="text" name="date_to" value="<?php echo $date_to; ?>"
                                class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="AAAA-MM-JJ">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <div class="flex">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Titre, mentor, étudiant..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="sessions.php"
                                    class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Bulk Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form id="bulk-action-form" method="POST" class="flex items-center space-x-4">
                        <select name="bulk_action"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Actions en masse</option>
                            <optgroup label="Modifier">
                                <option value="confirm">✓ Confirmer</option>
                                <option value="complete">✅ Marquer comme complétées</option>
                                <option value="cancel">✗ Annuler</option>
                            </optgroup>
                            <optgroup label="Supprimer">
                                <option value="delete" class="text-red-600">🗑 Supprimer</option>
                            </optgroup>
                            <optgroup label="Export">
                                <option value="export">📊 Exporter la sélection</option>
                            </optgroup>
                        </select>
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors"
                            onclick="return confirmBulkAction()">
                            Appliquer
                        </button>
                        <span id="selected-count" class="text-sm text-gray-600">0 session(s) sélectionnée(s)</span>
                    </form>
                </div>

                <!-- Sessions List -->
                <div class="space-y-4">
                    <?php if (empty($sessions)): ?>
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucune session trouvée</h3>
                        <p class="text-gray-600">Modifiez vos filtres ou créez une nouvelle session.</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($sessions as $session): 
                            $status_colors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'confirmed' => 'bg-blue-100 text-blue-800',
                                'in_progress' => 'bg-green-100 text-green-800',
                                'completed' => 'bg-gray-100 text-gray-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'no_show' => 'bg-orange-100 text-orange-800',
                                'rejected' => 'bg-red-100 text-red-800'
                            ];
                            
                            $status_labels = [
                                'pending' => 'En attente',
                                'confirmed' => 'Confirmée',
                                'in_progress' => 'En cours',
                                'completed' => 'Complétée',
                                'cancelled' => 'Annulée',
                                'no_show' => 'Absence',
                                'rejected' => 'Rejetée'
                            ];
                            
                            $is_today = $session['session_date'] == date('Y-m-d');
                            $is_upcoming = $session['session_date'] > date('Y-m-d');
                            $is_past = $session['session_date'] < date('Y-m-d') && $session['status'] != 'completed';
                        ?>
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden session-card">
                        <div class="p-6">
                            <!-- En-tête de la session -->
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between">
                                <div class="flex items-start space-x-4">
                                    <!-- Checkbox -->
                                    <div class="flex items-center mt-1">
                                        <input type="checkbox" value="<?php echo $session['id']; ?>"
                                            class="session-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    </div>

                                    <!-- Date/Heure -->
                                    <div class="flex-shrink-0 text-center">
                                        <div class="bg-gray-100 rounded-lg p-2 min-w-[80px]">
                                            <div class="text-2xl font-bold text-gray-700">
                                                <?php echo date('d', strtotime($session['session_date'])); ?>
                                            </div>
                                            <div class="text-xs uppercase text-gray-500">
                                                <?php echo date('M', strtotime($session['session_date'])); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Infos principales -->
                                    <div class="flex-1">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h2 class="text-xl font-bold text-gray-800">
                                                <?php echo htmlspecialchars($session['title']); ?>
                                            </h2>

                                            <!-- Badges de statut -->
                                            <span
                                                class="px-2 py-1 text-xs rounded-full <?php echo $status_colors[$session['status']]; ?> status-badge">
                                                <?php echo $status_labels[$session['status']]; ?>
                                            </span>

                                            <?php if ($is_today && $session['status'] == 'confirmed'): ?>
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                                <i class="fas fa-bolt mr-1"></i>Aujourd'hui
                                            </span>
                                            <?php endif; ?>

                                            <?php if ($session['modality'] == 'online'): ?>
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                                                <i class="fas fa-video mr-1"></i>En ligne
                                            </span>
                                            <?php else: ?>
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                                <i class="fas fa-building mr-1"></i>Présentiel
                                            </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Mentor et Étudiant -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <?php if ($session['mentor_avatar']): ?>
                                                    <img src="<?php echo htmlspecialchars($session['mentor_avatar']); ?>"
                                                        class="w-8 h-8 rounded-full object-cover">
                                                    <?php else: ?>
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                                        <i class="fas fa-user-graduate text-green-600 text-sm"></i>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-xs text-gray-500">Mentor</p>
                                                    <p class="text-sm font-medium text-gray-800">
                                                        <?php echo htmlspecialchars($session['mentor_first_name'] . ' ' . $session['mentor_last_name']); ?>
                                                        <?php if ($session['mentor_verified']): ?>
                                                        <i class="fas fa-check-circle text-green-500 text-xs ml-1"
                                                            title="Vérifié"></i>
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <?php if ($session['student_avatar']): ?>
                                                    <img src="<?php echo htmlspecialchars($session['student_avatar']); ?>"
                                                        class="w-8 h-8 rounded-full object-cover">
                                                    <?php else: ?>
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <i class="fas fa-user text-blue-600 text-sm"></i>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-xs text-gray-500">Étudiant</p>
                                                    <p class="text-sm font-medium text-gray-800">
                                                        <?php echo htmlspecialchars($session['student_first_name'] . ' ' . $session['student_last_name']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Matière et difficulté -->
                                        <div class="flex items-center mt-2">
                                            <span class="text-sm bg-gray-100 text-gray-700 px-2 py-1 rounded">
                                                <i
                                                    class="<?php echo $session['subject_icon'] ?? 'fas fa-book'; ?> mr-1 text-xs"></i>
                                                <?php echo htmlspecialchars($session['subject_name']); ?>
                                            </span>
                                            <span class="mx-2 text-gray-300">|</span>
                                            <span class="text-sm text-gray-600">
                                                <i class="fas fa-signal mr-1"></i>
                                                <?php 
                                                    $difficulty_labels = [
                                                        'beginner' => 'Débutant',
                                                        'intermediate' => 'Intermédiaire',
                                                        'advanced' => 'Avancé'
                                                    ];
                                                    echo $difficulty_labels[$session['difficulty_level']] ?? $session['difficulty_level'];
                                                    ?>
                                            </span>
                                            <span class="mx-2 text-gray-300">|</span>
                                            <span class="text-sm text-gray-600">
                                                <i class="fas fa-clock mr-1"></i>
                                                <?php echo $session['duration_minutes']; ?> min
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Horaires et actions rapides -->
                                <div class="flex items-center space-x-4 mt-4 lg:mt-0">
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-gray-800">
                                            <?php echo substr($session['start_time'], 0, 5); ?> -
                                            <?php echo substr($session['end_time'], 0, 5); ?>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Créée le <?php echo date('d/m/Y', strtotime($session['created_at'])); ?>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <a href="view_session.php?id=<?php echo $session['id']; ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_session.php?id=<?php echo $session['id']; ?>"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($session['status'] != 'cancelled' && $session['status'] != 'completed'): ?>
                                        <button
                                            onclick="openCancelModal(<?php echo $session['id']; ?>, '<?php echo addslashes($session['title']); ?>')"
                                            class="p-2 text-orange-600 hover:bg-orange-50 rounded-lg transition-colors"
                                            title="Annuler">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="?delete=1&id=<?php echo $session['id']; ?>"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Supprimer"
                                            onclick="return confirm('Supprimer définitivement cette session ? Cette action est irréversible.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Description et objectifs -->
                            <?php if ($session['description'] || $session['objectives']): ?>
                            <div class="mt-4 pl-14">
                                <?php if ($session['description']): ?>
                                <p class="text-sm text-gray-600 line-clamp-2">
                                    <span class="font-medium">Description:</span>
                                    <?php echo htmlspecialchars($session['description']); ?>
                                </p>
                                <?php endif; ?>
                                <?php if ($session['objectives']): ?>
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                    <span class="font-medium">Objectifs:</span>
                                    <?php echo htmlspecialchars($session['objectives']); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Métriques et avis -->
                            <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-4 gap-4">
                                <!-- Messages -->
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-comments text-gray-400 mr-2"></i>
                                    <span class="text-gray-600">
                                        <?php echo $session['messages_count'] + $session['chat_messages_count']; ?>
                                        messages
                                    </span>
                                </div>

                                <!-- Fichiers -->
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-paperclip text-gray-400 mr-2"></i>
                                    <span class="text-gray-600">
                                        <?php echo $session['files_count'] ?? 0; ?> fichier(s)
                                    </span>
                                </div>

                                <!-- Avis -->
                                <?php if ($session['review_id']): ?>
                                <div class="flex items-center text-sm">
                                    <div class="text-yellow-400 mr-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $session['rating']): ?>
                                        <i class="fas fa-star"></i>
                                        <?php else: ?>
                                        <i class="far fa-star"></i>
                                        <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="text-gray-600">
                                        <?php echo date('d/m/Y', strtotime($session['review_date'])); ?>
                                    </span>
                                </div>
                                <?php else: ?>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-star text-gray-300 mr-2"></i>
                                    <span class="text-gray-500">Pas d'avis</span>
                                </div>
                                <?php endif; ?>

                                <!-- Raison d'annulation -->
                                <?php if ($session['cancellation_reason']): ?>
                                <div class="flex items-center text-sm text-red-600">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <span class="truncate"
                                        title="<?php echo htmlspecialchars($session['cancellation_reason']); ?>">
                                        <?php echo htmlspecialchars(substr($session['cancellation_reason'], 0, 30)) . '...'; ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Lien de visioconférence -->
                            <?php if ($session['meeting_link'] && $session['status'] == 'in_progress'): ?>
                            <div class="mt-3 bg-green-50 p-3 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="fas fa-video text-green-600 mr-2"></i>
                                        <span class="text-sm text-gray-700">Session en cours</span>
                                    </div>
                                    <a href="<?php echo htmlspecialchars($session['meeting_link']); ?>" target="_blank"
                                        class="bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600">
                                        <i class="fas fa-external-link-alt mr-1"></i>Rejoindre
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 bg-white rounded-xl shadow-sm px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Page <span class="font-medium"><?php echo $page; ?></span> sur
                            <span class="font-medium"><?php echo $total_pages; ?></span>
                            (<?php echo number_format($total_sessions); ?> sessions)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&status=<?php echo $status_filter; ?>&mentor=<?php echo $mentor_filter; ?>&student=<?php echo $student_filter; ?>&subject=<?php echo $subject_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&mentor=<?php echo $mentor_filter; ?>&student=<?php echo $student_filter; ?>&subject=<?php echo $subject_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&status=<?php echo $status_filter; ?>&mentor=<?php echo $mentor_filter; ?>&student=<?php echo $student_filter; ?>&subject=<?php echo $subject_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&search=<?php echo urlencode($search); ?>"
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

    <!-- Modal d'annulation -->
    <div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-5xl mb-4"></i>
                <h3 class="text-lg font-bold text-gray-900 mb-4">Annuler la session</h3>
                <form method="GET" id="cancelForm">
                    <input type="hidden" name="cancel" value="1">
                    <input type="hidden" name="id" id="cancel_session_id">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Raison de l'annulation</label>
                        <select name="reason" id="cancel_reason"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            required>
                            <option value="">Sélectionnez une raison</option>
                            <option value="Annulation par l'administration">Annulation administrative</option>
                            <option value="Mentor indisponible">Mentor indisponible</option>
                            <option value="Étudiant absent">Étudiant absent</option>
                            <option value="Problème technique">Problème technique</option>
                            <option value="Conflit d'horaire">Conflit d'horaire</option>
                            <option value="Autre">Autre raison</option>
                        </select>
                    </div>

                    <div class="mb-4" id="other_reason_container" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Précisez la raison</label>
                        <textarea name="other_reason" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Entrez la raison..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeCancelModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            Confirmer l'annulation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Initialisation des datepickers
        flatpickr(".datepicker", {
            locale: "fr",
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Graphique des sessions - CORRECTION
        var sessionsData = <?php echo json_encode($sessions_by_day ?: []); ?>;
        var labels = [];
        var completedData = [];
        var cancelledData = [];

        if (sessionsData.length > 0) {
            labels = sessionsData.map(item => item.date);
            completedData = sessionsData.map(item => parseInt(item.completed) || 0);
            cancelledData = sessionsData.map(item => parseInt(item.cancelled) || 0);
        } else {
            // Données par défaut pour les 7 derniers jours
            for (var i = 6; i >= 0; i--) {
                var d = new Date();
                d.setDate(d.getDate() - i);
                labels.push(d.toISOString().split('T')[0]);
                completedData.push(0);
                cancelledData.push(0);
            }
        }

        var ctx = document.getElementById('sessionsChart');
        if (ctx) {
            ctx = ctx.getContext('2d');
            var sessionsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Complétées',
                            data: completedData,
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderColor: '#10B981',
                            borderWidth: 1
                        },
                        {
                            label: 'Annulées',
                            data: cancelledData,
                            backgroundColor: 'rgba(239, 68, 68, 0.8)',
                            borderColor: '#EF4444',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // Confirmation pour les actions en masse
        function confirmBulkAction() {
            var action = $('select[name="bulk_action"]').val();
            var count = $('.session-checkbox:checked').length;

            if (!action) {
                alert('Veuillez sélectionner une action');
                return false;
            }

            if (count === 0) {
                alert('Veuillez sélectionner au moins une session');
                return false;
            }

            if (action === 'delete') {
                return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement ' + count +
                    ' session(s) ? Cette action est irréversible.');
            }

            if (action === 'cancel') {
                return confirm('Annuler ' + count + ' session(s) ?');
            }

            return confirm('Appliquer "' + action + '" à ' + count + ' session(s) ?');
        }

        // Export des sessions sélectionnées
        function exportCurrentPage() {
            var selected = [];
            $('.session-checkbox:checked').each(function() {
                selected.push($(this).val());
            });

            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins une session à exporter');
                return;
            }

            var form = $('<form method="POST" action="sessions.php">');
            form.append($('<input type="hidden" name="bulk_action" value="export">'));
            form.append($('<input type="hidden" name="selected_sessions" value="' + JSON.stringify(
                    selected) +
                '">'));
            $('body').append(form);
            form.submit();
        }

        // Modal d'annulation
        function openCancelModal(sessionId, sessionTitle) {
            document.getElementById('cancel_session_id').value = sessionId;
            document.getElementById('cancelModal').classList.remove('hidden');
        }

        function closeCancelModal() {
            document.getElementById('cancelModal').classList.add('hidden');
            document.getElementById('cancelForm').reset();
            document.getElementById('other_reason_container').style.display = 'none';
        }

        // Gestionnaire du formulaire d'annulation
        $('#cancelForm').submit(function(e) {
            var reason = $('#cancel_reason').val();
            if (!reason) {
                e.preventDefault();
                alert('Veuillez sélectionner une raison');
                return;
            }

            if (reason === 'Autre') {
                var otherReason = $('textarea[name="other_reason"]').val();
                if (!otherReason) {
                    e.preventDefault();
                    alert('Veuillez préciser la raison');
                    return;
                }
                // Remplacer la raison par le texte personnalisé
                $('<input>').attr({
                    type: 'hidden',
                    name: 'reason',
                    value: otherReason
                }).appendTo('#cancelForm');
                $('select[name="reason"]').removeAttr('name');
            }
        });

        // Auto-refresh toutes les 30 secondes pour les sessions en cours
        setInterval(function() {
            if (<?php echo $status_filter == 'in_progress' ? 'true' : 'false'; ?>) {
                location.reload();
            }
        }, 30000);
    });
    </script>


</body>

</html>