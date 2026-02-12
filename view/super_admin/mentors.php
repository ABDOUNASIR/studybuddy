<?php
// view/super_admin/mentors.php
// Gestion complète des mentors
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
// ignorer les erreurs de deprecation pour les fonctions obsolètes utilisées dans ce fichier
error_reporting(E_ALL & ~E_DEPRECATED);

requireSuperAdmin();

$db = getDatabaseConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

// Filtres
$verified_filter = isset($_GET['verified']) ? $_GET['verified'] : '';
$active_filter = isset($_GET['active']) ? $_GET['active'] : '';
$subject_filter = isset($_GET['subject']) ? (int)$_GET['subject'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = ["u.role = 'mentor'"];
$params = [];

if ($verified_filter !== '') {
    $where_conditions[] = "u.is_verified = ?";
    $params[] = $verified_filter;
}

if ($active_filter !== '') {
    $where_conditions[] = "u.is_active = ?";
    $params[] = $active_filter;
}

if ($subject_filter > 0) {
    $where_conditions[] = "EXISTS (SELECT 1 FROM mentor_subjects ms WHERE ms.user_id = u.id AND ms.subject_id = ?)";
    $params[] = $subject_filter;
}

if ($search) {
    $where_conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.university LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = "WHERE " . implode(" AND ", $where_conditions);

// Récupérer la liste des matières pour le filtre
$subjects = $db->query("SELECT id, name FROM subjects WHERE is_active = 1 ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Compter le total des mentors
$count_sql = "SELECT COUNT(DISTINCT u.id) as total FROM users u $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_mentors = $count_stmt->fetch()['total'];
$total_pages = ceil($total_mentors / $limit);

// Récupérer les mentors avec leurs statistiques - CORRECTION: alias de table
$sql = "
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.phone,
        u.avatar,
        u.university,
        u.field_of_study,
        u.year_of_study,
        u.bio,
        u.teaching_approach,
        u.is_verified,
        u.is_active,
        u.created_at,
        u.last_login_at,
        u.cv_path,
        u.student_card_path,
        u.diploma_path,
        
        -- Statistiques de bénévolat
        COALESCE(vs.total_sessions, 0) as total_sessions,
        COALESCE(vs.total_hours, 0) as total_hours,
        COALESCE(vs.total_students_helped, 0) as total_students_helped,
        COALESCE(vs.average_rating, 0) as average_rating,
        COALESCE(vs.sessions_this_month, 0) as sessions_this_month,
        COALESCE(vs.hours_this_month, 0) as hours_this_month,
        vs.last_session_at,
        
        -- Compétences
        GROUP_CONCAT(DISTINCT CONCAT(s.id, '|', s.name, '|', ms.expertise_level, '|', ms.years_experience, '|', ms.is_verified) SEPARATOR ';;') as subjects_data,
        
        -- Badges - CORRECTION: changement d'alias de b1 à badge au lieu de b
        GROUP_CONCAT(DISTINCT badge.id) as badge_ids,
        GROUP_CONCAT(DISTINCT badge.name) as badge_names,
        GROUP_CONCAT(DISTINCT badge.icon) as badge_icons,
        
        -- Disponibilités
        COUNT(DISTINCT a.id) as availability_count,
        
        -- Sessions en cours - CORRECTION: changement d'alias de b2 à booking pour les sessions
        COUNT(DISTINCT CASE WHEN booking.status = 'in_progress' THEN booking.id END) as ongoing_sessions,
        COUNT(DISTINCT CASE WHEN booking.status = 'pending' THEN booking.id END) as pending_sessions,
        COUNT(DISTINCT CASE WHEN booking.status = 'cancelled' THEN booking.id END) as cancelled_sessions,
        
        -- Signalements
        COUNT(DISTINCT r.id) as report_count,
        SUM(CASE WHEN r.status = 'pending' THEN 1 ELSE 0 END) as pending_reports
        
    FROM users u
    LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
    LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
    LEFT JOIN subjects s ON ms.subject_id = s.id
    LEFT JOIN user_badges ub ON u.id = ub.user_id
    LEFT JOIN badges badge ON ub.badge_id = badge.id  -- CORRECTION: alias badge au lieu de b
    LEFT JOIN availabilities a ON u.id = a.user_id AND a.is_active = 1
    LEFT JOIN bookings booking ON u.id = booking.mentor_id  -- CORRECTION: alias booking au lieu de b
    LEFT JOIN reports r ON u.id = r.reported_user_id AND r.status = 'pending'
    
    $where_clause
    GROUP BY u.id
    ORDER BY 
        CASE WHEN u.is_verified = 0 THEN 1 ELSE 2 END,
        vs.total_sessions DESC,
        u.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Actions en masse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_mentors = $_POST['selected_mentors'] ?? [];
    
    if (!empty($selected_mentors)) {
        $placeholders = implode(',', array_fill(0, count($selected_mentors), '?'));
        
        switch ($action) {
            case 'verify':
                $sql = "UPDATE users SET is_verified = 1, email_verified_at = NOW() WHERE id IN ($placeholders)";
                // Ajouter des notifications
                foreach ($selected_mentors as $mentor_id) {
                    $notif = $db->prepare("
                        INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type)
                        VALUES (?, 'mentor_validated', 'Félicitations ! Votre compte mentor a été vérifié', 
                                'Votre profil est maintenant visible par tous les étudiants. Vous pouvez commencer à donner des sessions.',
                                ?, 'mentor_verification')
                    ");
                    $notif->execute([$mentor_id, $mentor_id]);
                }
                break;
                
            case 'unverify':
                $sql = "UPDATE users SET is_verified = 0 WHERE id IN ($placeholders)";
                break;
                
            case 'activate':
                $sql = "UPDATE users SET is_active = 1 WHERE id IN ($placeholders)";
                break;
                
            case 'deactivate':
                $sql = "UPDATE users SET is_active = 0 WHERE id IN ($placeholders)";
                break;
                
            case 'featured':
                // Ajouter un badge "Mentor à la une"
                $badge_id = 10; // ID du badge "Mentor du Mois"
                foreach ($selected_mentors as $mentor_id) {
                    $check = $db->prepare("SELECT id FROM user_badges WHERE user_id = ? AND badge_id = ?");
                    $check->execute([$mentor_id, $badge_id]);
                    if ($check->rowCount() == 0) {
                        $insert = $db->prepare("
                            INSERT INTO user_badges (user_id, badge_id, awarded_by, award_reason)
                            VALUES (?, ?, ?, 'Mentor mis en avant par l\'équipe StudyBuddy')
                        ");
                        $insert->execute([$mentor_id, $badge_id, $_SESSION['user_id']]);
                    }
                }
                $sql = null;
                break;
                
            case 'export':
                // Exporter les données sélectionnées
                exportMentorsData($selected_mentors);
                break;
        }
        
        if (isset($sql)) {
            $stmt = $db->prepare($sql);
            $stmt->execute($selected_mentors);
            
            // Log de l'action
            logActivity($_SESSION['user_id'], 'bulk_mentor_update', 
                       "Action '$action' sur " . count($selected_mentors) . " mentors", 
                       $_SERVER['REMOTE_ADDR']);
            
            redirectWithMessage('mentors.php', 'success', count($selected_mentors) . ' mentor(s) mis à jour avec succès.');
        } else {
            redirectWithMessage('mentors.php', 'success', 'Action effectuée avec succès.');
        }
    }
}

// Fonction d'export CSV
function exportMentorsData($mentor_ids) {
    $db = getDatabaseConnection();
    
    $placeholders = implode(',', array_fill(0, count($mentor_ids), '?'));
    
    $sql = "
        SELECT 
            u.id,
            u.first_name,
            u.last_name,
            u.email,
            u.phone,
            u.university,
            u.field_of_study,
            u.year_of_study,
            u.is_verified,
            u.created_at,
            vs.total_sessions,
            vs.total_hours,
            vs.total_students_helped,
            vs.average_rating,
            GROUP_CONCAT(DISTINCT s.name) as subjects
        FROM users u
        LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
        LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
        LEFT JOIN subjects s ON ms.subject_id = s.id
        WHERE u.id IN ($placeholders)
        GROUP BY u.id
    ";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($mentor_ids);
    $mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // En-têtes CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=mentors_export_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
    
    // En-têtes
    fputcsv($output, [
        'ID', 'Prénom', 'Nom', 'Email', 'Téléphone', 'Université', 
        'Filière', 'Année', 'Vérifié', 'Date inscription', 
        'Sessions', 'Heures', 'Étudiants aidés', 'Note moyenne', 'Matières'
    ]);
    
    // Données
    foreach ($mentors as $mentor) {
        fputcsv($output, [
            $mentor['id'],
            $mentor['first_name'],
            $mentor['last_name'],
            $mentor['email'],
            $mentor['phone'],
            $mentor['university'],
            $mentor['field_of_study'],
            $mentor['year_of_study'],
            $mentor['is_verified'] ? 'Oui' : 'Non',
            date('d/m/Y', strtotime($mentor['created_at'])),
            $mentor['total_sessions'],
            $mentor['total_hours'],
            $mentor['total_students_helped'],
            round($mentor['average_rating'], 1),
            $mentor['subjects']
        ]);
    }
    
    fclose($output);
    exit;
}

// Statistiques pour les cartes
$stats = [];

// Total mentors
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor'");
$stats['total'] = $stmt->fetch()['total'];

// Mentors vérifiés
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor' AND is_verified = 1");
$stats['verified'] = $stmt->fetch()['total'];

// Mentors en attente
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor' AND is_verified = 0 AND is_active = 1");
$stats['pending'] = $stmt->fetch()['total'];

// Mentors actifs (avec sessions dans les 30 derniers jours)
$stmt = $db->query("
    SELECT COUNT(DISTINCT mentor_id) as total 
    FROM bookings 
    WHERE session_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    AND status = 'completed'
");
$stats['active'] = $stmt->fetch()['total'];

// Total heures bénévolat
$stmt = $db->query("SELECT COALESCE(SUM(total_hours), 0) as total FROM volunteer_stats");
$stats['hours'] = $stmt->fetch()['total'];

// Note moyenne
$stmt = $db->query("SELECT COALESCE(AVG(average_rating), 0) as avg FROM volunteer_stats WHERE average_rating > 0");
$stats['avg_rating'] = round($stmt->fetch()['avg'], 1);

// Top matières
$stmt = $db->query("
    SELECT s.name, COUNT(ms.id) as count
    FROM mentor_subjects ms
    JOIN subjects s ON ms.subject_id = s.id
    GROUP BY s.id, s.name
    ORDER BY count DESC
    LIMIT 5
");
$top_subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Distribution des niveaux d'expertise
$stmt = $db->query("
    SELECT expertise_level, COUNT(*) as count
    FROM mentor_subjects
    GROUP BY expertise_level
");
$expertise_levels = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stats = [];

// Total mentors
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor'");
$result = $stmt->fetch();
$stats['total'] = $result['total'] ?? 0;

// Mentors vérifiés
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor' AND is_verified = 1");
$result = $stmt->fetch();
$stats['verified'] = $result['total'] ?? 0;

// Mentors en attente
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor' AND is_verified = 0 AND is_active = 1");
$result = $stmt->fetch();
$stats['pending'] = $result['total'] ?? 0;

// Mentors actifs (avec sessions dans les 30 derniers jours)
$stmt = $db->query("
    SELECT COUNT(DISTINCT mentor_id) as total 
    FROM bookings 
    WHERE session_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    AND status = 'completed'
");
$result = $stmt->fetch();
$stats['active'] = $result['total'] ?? 0;

// Total heures bénévolat
$stmt = $db->query("SELECT COALESCE(SUM(total_hours), 0) as total FROM volunteer_stats");
$result = $stmt->fetch();
$stats['hours'] = $result['total'] ?? 0;

// Note moyenne
$stmt = $db->query("SELECT COALESCE(AVG(average_rating), 0) as avg FROM volunteer_stats WHERE average_rating > 0");
$result = $stmt->fetch();
$stats['avg_rating'] = round($result['avg'] ?? 0, 1);

// Top matières
$stmt = $db->query("
    SELECT s.name, COUNT(ms.id) as count
    FROM mentor_subjects ms
    JOIN subjects s ON ms.subject_id = s.id
    GROUP BY s.id, s.name
    ORDER BY count DESC
    LIMIT 5
");
$top_subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Distribution des niveaux d'expertise
$stmt = $db->query("
    SELECT expertise_level, COUNT(*) as count
    FROM mentor_subjects
    GROUP BY expertise_level
");
$expertise_levels = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Initialiser les niveaux d'expertise par défaut si vides
if (empty($expertise_levels)) {
    $expertise_levels = [
        ['expertise_level' => 'beginner', 'count' => 0],
        ['expertise_level' => 'intermediate', 'count' => 0],
        ['expertise_level' => 'expert', 'count' => 0]
    ];
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des mentors - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

    .mentor-card {
        transition: all 0.3s ease;
    }

    .mentor-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des mentors</h1>
                        <p class="text-gray-600 mt-1">Gérez les mentors, leurs compétences et leurs statuts</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex space-x-3">
                        <button onclick="exportSelected()"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-file-export mr-2"></i>Exporter
                        </button>
                        <a href="add_mentor.php"
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Ajouter un mentor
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
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Total mentors</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['total'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Vérifiés</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['verified'] ?? 0); ?></h3>
                                <p class="text-xs text-green-600">
                                    <?php 
                    $total = $stats['total'] ?? 1;
                    $verified = $stats['verified'] ?? 0;
                    echo $total > 0 ? round(($verified / $total) * 100) : 0; 
                    ?>%
                                </p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">En attente</p>
                                <h3 class="text-2xl font-bold text-yellow-600">
                                    <?php echo number_format($stats['pending'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Actifs (30j)</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['active'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-chart-line text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Heures bénévolat</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['hours'] ?? 0); ?>h</h3>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Note moyenne</p>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['avg_rating'] ?? 0; ?>/5
                                </h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-star text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Subjects & Expertise -->

                <!-- Top Subjects & Expertise -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Top 5 des matières enseignées</h2>
                        <div class="space-y-3">
                            <?php if (!empty($top_subjects)): ?>
                            <?php $max_count = $top_subjects[0]['count'] ?? 1; ?>
                            <?php foreach ($top_subjects as $subject): ?>
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-sm text-gray-700"><?php echo htmlspecialchars($subject['name'] ?? ''); ?></span>
                                <span class="text-sm font-semibold text-gray-900"><?php echo $subject['count'] ?? 0; ?>
                                    mentors</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full"
                                    style="width: <?php echo $max_count > 0 ? min(100, (($subject['count'] ?? 0) / $max_count) * 100) : 0; ?>%">
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucune matière enseignée pour le moment
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Niveaux d'expertise</h2>
                        <div class="space-y-3">
                            <?php 
            $total_expertise = array_sum(array_column($expertise_levels, 'count'));
            $level_colors = [
                'beginner' => 'bg-green-500',
                'intermediate' => 'bg-blue-500',
                'expert' => 'bg-purple-500'
            ];
            $level_labels = [
                'beginner' => 'Débutant',
                'intermediate' => 'Intermédiaire',
                'expert' => 'Expert'
            ];
            foreach ($expertise_levels as $level): 
                $percentage = $total_expertise > 0 ? (($level['count'] ?? 0) / $total_expertise) * 100 : 0;
            ?>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span
                                        class="text-gray-700"><?php echo $level_labels[$level['expertise_level']] ?? $level['expertise_level']; ?></span>
                                    <span class="font-semibold"><?php echo $level['count'] ?? 0; ?>
                                        (<?php echo round($percentage); ?>%)</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="<?php echo $level_colors[$level['expertise_level']] ?? 'bg-gray-500'; ?> h-2 rounded-full"
                                        style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut vérification</label>
                            <select name="verified"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="1" <?php echo $verified_filter === '1' ? 'selected' : ''; ?>>Vérifiés
                                </option>
                                <option value="0" <?php echo $verified_filter === '0' ? 'selected' : ''; ?>>Non vérifiés
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut actif</label>
                            <select name="active"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="1" <?php echo $active_filter === '1' ? 'selected' : ''; ?>>Actifs
                                </option>
                                <option value="0" <?php echo $active_filter === '0' ? 'selected' : ''; ?>>Inactifs
                                </option>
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

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <div class="flex">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Nom, email, université..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="mentors.php"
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
                            <optgroup label="Statut">
                                <option value="verify">✓ Vérifier</option>
                                <option value="unverify">✗ Dévérifier</option>
                                <option value="activate">▶ Activer</option>
                                <option value="deactivate">◼ Désactiver</option>
                            </optgroup>
                            <optgroup label="Badges">
                                <option value="featured">⭐ Mettre en avant</option>
                            </optgroup>
                            <optgroup label="Export">
                                <option value="export">📊 Exporter sélection</option>
                            </optgroup>
                        </select>
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors"
                            onclick="return confirmBulkAction()">
                            Appliquer
                        </button>
                        <span id="selected-count" class="text-sm text-gray-600">0 mentor(s) sélectionné(s)</span>
                    </form>
                </div>

                <!-- Mentors List -->
                <div class="space-y-4">
                    <?php if (empty($mentors)): ?>
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-chalkboard-teacher text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun mentor trouvé</h3>
                        <p class="text-gray-600">Modifiez vos filtres ou ajoutez un nouveau mentor.</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($mentors as $mentor): 
                            // Traitement des données
                            $subjects = [];
                            if ($mentor['subjects_data']) {
                                $subject_parts = explode(';;', $mentor['subjects_data']);
                                foreach ($subject_parts as $subject) {
                                    if (!empty($subject)) {
                                        $data = explode('|', $subject);
                                        $subjects[] = [
                                            'id' => $data[0] ?? '',
                                            'name' => $data[1] ?? '',
                                            'level' => $data[2] ?? '',
                                            'years' => $data[3] ?? 0,
                                            'verified' => $data[4] ?? false
                                        ];
                                    }
                                }
                            }
                            
                            $badge_ids = $mentor['badge_ids'] ? explode(',', $mentor['badge_ids']) : [];
                            $badge_names = $mentor['badge_names'] ? explode(',', $mentor['badge_names']) : [];
                            $badge_icons = $mentor['badge_icons'] ? explode(',', $mentor['badge_icons']) : [];
                            
                            $rating = round($mentor['average_rating'], 1);
                            $fullStars = floor($rating);
                            $hasHalfStar = ($rating - $fullStars) >= 0.5;
                        ?>
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden mentor-card">
                        <div class="p-6">
                            <!-- En-tête du mentor -->
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between">
                                <div class="flex items-start space-x-4">
                                    <!-- Checkbox pour sélection -->
                                    <div class="flex items-center mt-1">
                                        <input type="checkbox" value="<?php echo $mentor['id']; ?>"
                                            class="mentor-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    </div>

                                    <!-- Avatar -->
                                    <div class="flex-shrink-0">
                                        <?php if ($mentor['avatar']): ?>
                                        <img src="<?php echo htmlspecialchars($mentor['avatar']); ?>"
                                            alt="<?php echo htmlspecialchars($mentor['first_name']); ?>"
                                            class="w-16 h-16 rounded-full object-cover border-2 <?php echo $mentor['is_verified'] ? 'border-green-500' : 'border-yellow-400'; ?>">
                                        <?php else: ?>
                                        <div
                                            class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center border-2 <?php echo $mentor['is_verified'] ? 'border-green-500' : 'border-yellow-400'; ?>">
                                            <i class="fas fa-user-graduate text-2xl text-gray-600"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Infos principales -->
                                    <div class="flex-1">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h2 class="text-xl font-bold text-gray-800">
                                                <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>
                                            </h2>

                                            <!-- Badges de statut -->
                                            <?php if (!$mentor['is_verified']): ?>
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                                                <i class="fas fa-clock mr-1"></i>En attente
                                            </span>
                                            <?php else: ?>
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                                <i class="fas fa-check-circle mr-1"></i>Vérifié
                                            </span>
                                            <?php endif; ?>

                                            <?php if (!$mentor['is_active']): ?>
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                                <i class="fas fa-ban mr-1"></i>Inactif
                                            </span>
                                            <?php endif; ?>

                                            <?php if ($mentor['pending_reports'] > 0): ?>
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                                <i
                                                    class="fas fa-flag mr-1"></i><?php echo $mentor['pending_reports']; ?>
                                                signalement(s)
                                            </span>
                                            <?php endif; ?>
                                        </div>

                                        <p class="text-gray-600 mt-1">
                                            <i class="fas fa-envelope text-gray-400 mr-1 text-xs"></i>
                                            <?php echo htmlspecialchars($mentor['email']); ?>
                                            <?php if ($mentor['phone']): ?>
                                            • <i class="fas fa-phone text-gray-400 mr-1 text-xs"></i>
                                            <?php echo htmlspecialchars($mentor['phone']); ?>
                                            <?php endif; ?>
                                        </p>

                                        <p class="text-gray-600 text-sm">
                                            <i class="fas fa-university text-gray-400 mr-1"></i>
                                            <?php echo htmlspecialchars($mentor['university'] ?? 'Université non renseignée'); ?>
                                            <?php if ($mentor['field_of_study']): ?>
                                            • <?php echo htmlspecialchars($mentor['field_of_study']); ?>
                                            <?php endif; ?>
                                            <?php if ($mentor['year_of_study']): ?>
                                            • Année <?php echo $mentor['year_of_study']; ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Statistiques rapides -->
                                <div class="flex items-center space-x-6 mt-4 lg:mt-0">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-800">
                                            <?php echo $mentor['total_sessions']; ?></div>
                                        <div class="text-xs text-gray-500">Sessions</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-800">
                                            <?php echo $mentor['total_hours']; ?>h</div>
                                        <div class="text-xs text-gray-500">Bénévolat</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="flex items-center">
                                            <span
                                                class="text-2xl font-bold text-gray-800 mr-1"><?php echo $rating; ?></span>
                                            <div class="text-yellow-400 text-sm">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $fullStars): ?>
                                                <i class="fas fa-star"></i>
                                                <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                                <i class="fas fa-star-half-alt"></i>
                                                <?php else: ?>
                                                <i class="far fa-star"></i>
                                                <?php endif; ?>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-500">Note</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Compétences et badges -->
                            <div class="mt-4 flex flex-wrap items-center gap-4">
                                <!-- Matières -->
                                <div class="flex-1">
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach (array_slice($subjects, 0, 4) as $subject): ?>
                                        <span class="px-2 py-1 text-xs rounded-full 
                                                    <?php
                                                    switch($subject['level']) {
                                                        case 'expert':
                                                            echo 'bg-purple-100 text-purple-800';
                                                            break;
                                                        case 'intermediate':
                                                            echo 'bg-blue-100 text-blue-800';
                                                            break;
                                                        default:
                                                            echo 'bg-green-100 text-green-800';
                                                    }
                                                    ?>">
                                            <?php echo htmlspecialchars($subject['name']); ?>
                                            <?php if (!$subject['verified']): ?>
                                            <span class="ml-1 text-yellow-600" title="Non vérifié">•</span>
                                            <?php endif; ?>
                                        </span>
                                        <?php endforeach; ?>
                                        <?php if (count($subjects) > 4): ?>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                            +<?php echo count($subjects) - 4; ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Badges -->
                                <?php if (!empty($badge_names)): ?>
                                <div class="flex items-center space-x-1">
                                    <?php foreach (array_slice($badge_names, 0, 3) as $index => $badge): ?>
                                    <span
                                        class="inline-flex items-center px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full"
                                        title="<?php echo htmlspecialchars($badge); ?>">
                                        <i class="<?php echo $badge_icons[$index] ?? 'fas fa-medal'; ?> mr-1"></i>
                                        <?php echo htmlspecialchars($badge); ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <!-- Actions -->
                                <div class="flex items-center space-x-2">
                                    <a href="view_mentor.php?id=<?php echo $mentor['id']; ?>"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_mentor.php?id=<?php echo $mentor['id']; ?>"
                                        class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                        title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="mentor_sessions.php?id=<?php echo $mentor['id']; ?>"
                                        class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
                                        title="Sessions">
                                        <i class="fas fa-calendar-alt"></i>
                                    </a>
                                    <?php if (!$mentor['is_verified']): ?>
                                    <a href="pending_verification.php?id=<?php echo $mentor['id']; ?>"
                                        class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                        title="Vérifier">
                                        <i class="fas fa-check-circle"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($mentor['is_active']): ?>
                                    <a href="toggle_mentor.php?id=<?php echo $mentor['id']; ?>&action=deactivate"
                                        class="p-2 text-orange-600 hover:bg-orange-50 rounded-lg transition-colors"
                                        title="Désactiver" onclick="return confirm('Désactiver ce mentor ?')">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                    <?php else: ?>
                                    <a href="toggle_mentor.php?id=<?php echo $mentor['id']; ?>&action=activate"
                                        class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                        title="Activer" onclick="return confirm('Activer ce mentor ?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Détails supplémentaires -->
                            <div
                                class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Inscription:</span>
                                    <span
                                        class="ml-2 font-medium"><?php echo date('d/m/Y', strtotime($mentor['created_at'])); ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Dernière connexion:</span>
                                    <span class="ml-2 font-medium">
                                        <?php echo $mentor['last_login_at'] ? date('d/m/Y', strtotime($mentor['last_login_at'])) : 'Jamais'; ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Dernière session:</span>
                                    <span class="ml-2 font-medium">
                                        <?php echo $mentor['last_session_at'] ? date('d/m/Y', strtotime($mentor['last_session_at'])) : 'Aucune'; ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Disponibilités:</span>
                                    <span class="ml-2 font-medium"><?php echo $mentor['availability_count']; ?>
                                        créneaux</span>
                                </div>
                            </div>

                            <!-- Sessions en cours -->
                            <?php if ($mentor['ongoing_sessions'] > 0 || $mentor['pending_sessions'] > 0): ?>
                            <div class="mt-3 flex items-center space-x-4 text-xs">
                                <?php if ($mentor['ongoing_sessions'] > 0): ?>
                                <span class="text-green-600">
                                    <i class="fas fa-video mr-1"></i>
                                    <?php echo $mentor['ongoing_sessions']; ?> session(s) en cours
                                </span>
                                <?php endif; ?>
                                <?php if ($mentor['pending_sessions'] > 0): ?>
                                <span class="text-yellow-600">
                                    <i class="fas fa-clock mr-1"></i>
                                    <?php echo $mentor['pending_sessions']; ?> demande(s) en attente
                                </span>
                                <?php endif; ?>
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
                            (<?php echo number_format($total_mentors); ?> mentors)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&verified=<?php echo $verified_filter; ?>&active=<?php echo $active_filter; ?>&subject=<?php echo $subject_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&verified=<?php echo $verified_filter; ?>&active=<?php echo $active_filter; ?>&subject=<?php echo $subject_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&verified=<?php echo $verified_filter; ?>&active=<?php echo $active_filter; ?>&subject=<?php echo $subject_filter; ?>&search=<?php echo urlencode($search); ?>"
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

    <script>
    $(document).ready(function() {
        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Sélection multiple
        $('#select-all').change(function() {
            $('.mentor-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });

        $('.mentor-checkbox').change(function() {
            updateSelectedCount();
            updateSelectAll();
        });

        function updateSelectedCount() {
            var count = $('.mentor-checkbox:checked').length;
            $('#selected-count').text(count + ' mentor(s) sélectionné(s)');
        }

        function updateSelectAll() {
            var allChecked = $('.mentor-checkbox:checked').length === $('.mentor-checkbox').length;
            $('#select-all').prop('checked', allChecked);
        }

        // Auto-submit filters
        $('select[name="verified"], select[name="active"], select[name="subject"]').change(function() {
            $('#filterForm').submit();
        });
    });

    // Confirmation pour les actions en masse
    function confirmBulkAction() {
        var action = $('select[name="bulk_action"]').val();
        var count = $('.mentor-checkbox:checked').length;

        if (!action) {
            alert('Veuillez sélectionner une action');
            return false;
        }

        if (count === 0) {
            alert('Veuillez sélectionner au moins un mentor');
            return false;
        }

        if (action === 'deactivate') {
            return confirm('Désactiver ' + count + ' mentor(s) ?');
        }

        return confirm('Appliquer "' + action + '" à ' + count + ' mentor(s) ?');
    }

    // Export des mentors sélectionnés
    function exportSelected() {
        var selected = [];
        $('.mentor-checkbox:checked').each(function() {
            selected.push($(this).val());
        });

        if (selected.length === 0) {
            alert('Veuillez sélectionner au moins un mentor à exporter');
            return;
        }

        var form = $('<form method="POST" action="mentors.php">');
        form.append($('<input type="hidden" name="bulk_action" value="export">'));
        $.each(selected, function(index, value) {
            form.append($('<input type="hidden" name="selected_mentors[]" value="' + value + '">'));
        });
        $('body').append(form);
        form.submit();
    }

    // Auto-refresh toutes les 60 secondes
    <?php if ($verified_filter === '' && $active_filter === '' && $subject_filter === 0 && empty($search)): ?>
    setTimeout(function() {
        location.reload();
    }, 60000);
    <?php endif; ?>
    </script>
</body>

</html>