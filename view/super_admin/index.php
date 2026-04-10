<?php
// view/super_admin/dashboard.php
// Tableau de bord Super Admin
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

// masquer les erreurs de deprecation pour éviter les problèmes d'affichage
error_reporting(E_ALL & ~E_DEPRECATED);

requireSuperAdmin();

$db = getDatabaseConnection();

// Statistiques globales
$stats = [];

// Utilisateurs
$stmt = $db->query("SELECT COUNT(*) as total FROM users");
$stats['total_users'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
$stats['total_students'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'mentor'");
$stats['total_mentors'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
$stats['total_admins'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE is_verified = 0 AND role = 'mentor'");
$stats['pending_mentors'] = $stmt->fetch()['total'];

// Sessions
$stmt = $db->query("SELECT COUNT(*) as total FROM bookings");
$stats['total_sessions'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$stats['pending_sessions'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'completed'");
$stats['completed_sessions'] = $stmt->fetch()['total'];

// Statistiques de bénévolat
$stmt = $db->query("SELECT COALESCE(SUM(total_hours), 0) as total FROM volunteer_stats");
$stats['total_volunteer_hours'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COALESCE(SUM(total_students_helped), 0) as total FROM volunteer_stats");
$stats['total_students_helped'] = $stmt->fetch()['total'];

// Signalements
$stmt = $db->query("SELECT COUNT(*) as total FROM reports WHERE status = 'pending'");
$stats['pending_reports'] = $stmt->fetch()['total'];

// Utilisateurs en ligne
$stats['online_users'] = getOnlineUsersCount();

// Derniers inscrits
$stmt = $db->prepare("
    SELECT id, first_name, last_name, email, role, created_at, is_verified 
    FROM users 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute();
$recent_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dernières sessions
$stmt = $db->prepare("
    SELECT b.*, 
           m.first_name as mentor_first, m.last_name as mentor_last,
           s.first_name as student_first, s.last_name as student_last,
           sub.name as subject_name
    FROM bookings b
    JOIN users m ON b.mentor_id = m.id
    JOIN users s ON b.student_id = s.id
    JOIN subjects sub ON b.subject_id = sub.id
    ORDER BY b.created_at DESC
    LIMIT 10
");
$stmt->execute();
$recent_sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Activité récente
$recent_activity = getRecentActivityLogs(20);

// Statistiques par jour (7 derniers jours)
$stmt = $db->query("
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as count
    FROM users
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date
");
$user_stats_weekly = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $db->query("
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as count
    FROM bookings
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date
");
$session_stats_weekly = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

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
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-gray-900 text-white w-64 flex-shrink-0 overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="bg-green-500 text-white p-2 rounded-lg">
                        <i class="fas fa-crown text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold">StudyBuddy</span>
                        <div class="text-green-400 text-xs">Super Admin</div>
                    </div>
                </div>

                <div class="flex items-center space-x-3 mb-8 pb-4 border-b border-gray-700">
                    <div class="bg-gray-700 rounded-full w-10 h-10 flex items-center justify-center">
                        <i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <div>
                        <div class="font-semibold">
                            <?php echo $_SESSION['user_first_name']  ?></div>
                        <div class="text-gray-400 text-sm"><?php echo $_SESSION['user_email']; ?></div>
                    </div>
                </div>

                <nav class="space-y-2">
                    <a href="dashboard.php"
                        class="flex items-center space-x-3 px-4 py-3 bg-gray-800 rounded-lg text-white">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="users.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-users w-5"></i>
                        <span>Utilisateurs</span>
                    </a>
                    <a href="mentors.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-chalkboard-teacher w-5"></i>
                        <span>Mentors</span>
                    </a>
                    <a href="pending_verification.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-clock w-5"></i>
                        <span>Vérifications</span>
                        <?php if ($stats['pending_mentors'] > 0): ?>
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                            <?php echo $stats['pending_mentors']; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <a href="sessions.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Sessions</span>
                    </a>
                    <a href="subjects.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-book w-5"></i>
                        <span>Matières</span>
                    </a>
                    <a href="badges.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-medal w-5"></i>
                        <span>Badges</span>
                    </a>
                    <a href="reports.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-flag w-5"></i>
                        <span>Signalements</span>
                        <?php if ($stats['pending_reports'] > 0): ?>
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                            <?php echo $stats['pending_reports']; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <a href="system_settings.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-cog w-5"></i>
                        <span>Configuration</span>
                    </a>
                    <a href="logs.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-history w-5"></i>
                        <span>Logs</span>
                    </a>
                    <a href="admins.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-gray-800 rounded-lg transition-colors">
                        <i class="fas fa-user-tie w-5"></i>
                        <span>Administrateurs</span>
                    </a>
                    <hr class="border-gray-700 my-4">

                    <a href="../../model/logout.php"
                        class="flex items-center space-x-3 px-4 py-3 text-gray-400 hover:bg-red-600 hover:text-white rounded-lg transition-colors">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Déconnexion</span>
                    </a>
                </nav>
            </div>
        </div>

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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Tableau de bord</h1>
                        <p class="text-gray-600 mt-1">Bienvenue, <?php echo $_SESSION['user_first_name']; ?>. Voici un
                            aperçu de la plateforme.</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex items-center space-x-4">
                        <div class="bg-white px-4 py-2 rounded-lg shadow-sm">
                            <i class="fas fa-users text-green-500 mr-2"></i>
                            <span class="font-semibold"><?php echo $stats['online_users']; ?></span>
                            <span class="text-gray-600 text-sm">en ligne</span>
                        </div>
                        <div class="text-gray-600">
                            <i class="fas fa-calendar mr-2"></i>
                            <?php echo date('d/m/Y'); ?>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Utilisateurs totaux</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                    <?php echo number_format($stats['total_users'], 0); ?></h3>
                                <div class="flex items-center mt-2 text-sm">
                                    <span class="text-blue-600"><?php echo $stats['total_students']; ?> étudiants</span>
                                    <span class="mx-2 text-gray-300">|</span>
                                    <span class="text-green-600"><?php echo $stats['total_mentors']; ?> mentors</span>
                                </div>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Sessions</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                    <?php echo number_format($stats['total_sessions'], 0); ?></h3>
                                <div class="flex items-center mt-2 text-sm">
                                    <span class="text-green-600"><?php echo $stats['completed_sessions']; ?>
                                        complétées</span>
                                    <span class="mx-2 text-gray-300">|</span>
                                    <span class="text-yellow-600"><?php echo $stats['pending_sessions']; ?> en
                                        attente</span>
                                </div>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Impact social</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                    <?php echo number_format($stats['total_volunteer_hours'], 0); ?>h</h3>
                                <div class="flex items-center mt-2 text-sm">
                                    <span
                                        class="text-purple-600"><?php echo number_format($stats['total_students_helped'], 0); ?>
                                        étudiants aidés</span>
                                </div>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-heart text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">En attente</p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-2">
                                    <?php echo $stats['pending_mentors'] + $stats['pending_reports']; ?></h3>
                                <div class="flex items-center mt-2 text-sm">
                                    <span class="text-orange-600"><?php echo $stats['pending_mentors']; ?> mentors à
                                        vérifier</span>
                                    <span class="mx-2 text-gray-300">|</span>
                                    <span class="text-red-600"><?php echo $stats['pending_reports']; ?>
                                        signalements</span>
                                </div>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Nouveaux utilisateurs (7 jours)</h2>
                        <div class="chart-container">
                            <canvas id="usersChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Nouvelles sessions (7 jours)</h2>
                        <div class="chart-container">
                            <canvas id="sessionsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Users & Sessions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Derniers inscrits -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h2 class="text-lg font-bold text-gray-800">Derniers inscrits</h2>
                            <a href="users.php" class="text-green-600 hover:text-green-700 text-sm font-semibold">
                                Voir tous <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($recent_users as $user): ?>
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gray-200 rounded-full w-10 h-10 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <?php echo htmlspecialchars($user['email']); ?></div>
                                        <div class="flex items-center mt-1">
                                            <span class="text-xs px-2 py-1 rounded-full 
                                                <?php 
                                                switch($user['role']) {
                                                    case 'super_admin':
                                                        echo 'bg-purple-100 text-purple-800';
                                                        break;
                                                    case 'admin':
                                                        echo 'bg-red-100 text-red-800';
                                                        break;
                                                    case 'mentor':
                                                        echo 'bg-green-100 text-green-800';
                                                        break;
                                                    default:
                                                        echo 'bg-blue-100 text-blue-800';
                                                }
                                                ?>">
                                                <?php echo $user['role']; ?>
                                            </span>
                                            <?php if ($user['is_verified']): ?>
                                            <span class="ml-2 text-xs text-green-600">
                                                <i class="fas fa-check-circle"></i> Vérifié
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Dernières sessions -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h2 class="text-lg font-bold text-gray-800">Dernières sessions</h2>
                            <a href="sessions.php" class="text-green-600 hover:text-green-700 text-sm font-semibold">
                                Voir toutes <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($recent_sessions as $session): ?>
                            <div class="px-6 py-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($session['title']); ?>
                                        </div>
                                        <div class="text-sm text-gray-600 mt-1">
                                            <span class="text-green-600 font-medium">Mentor:</span>
                                            <?php echo htmlspecialchars($session['mentor_first'] . ' ' . $session['mentor_last']); ?>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <span class="text-blue-600 font-medium">Étudiant:</span>
                                            <?php echo htmlspecialchars($session['student_first'] . ' ' . $session['student_last']); ?>
                                        </div>
                                        <div class="flex items-center mt-2">
                                            <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded">
                                                <?php echo htmlspecialchars($session['subject_name']); ?>
                                            </span>
                                            <span class="mx-2 text-gray-300">|</span>
                                            <span class="text-xs text-gray-600">
                                                <?php echo date('d/m/Y', strtotime($session['session_date'])); ?>
                                                <?php echo substr($session['start_time'], 0, 5); ?>
                                            </span>
                                            <span class="ml-2 text-xs px-2 py-1 rounded-full
                                                <?php
                                                switch($session['status']) {
                                                    case 'completed':
                                                        echo 'bg-green-100 text-green-800';
                                                        break;
                                                    case 'pending':
                                                        echo 'bg-yellow-100 text-yellow-800';
                                                        break;
                                                    case 'cancelled':
                                                        echo 'bg-red-100 text-red-800';
                                                        break;
                                                    default:
                                                        echo 'bg-blue-100 text-blue-800';
                                                }
                                                ?>">
                                                <?php echo $session['status']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Activity Logs -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h2 class="text-lg font-bold text-gray-800">Activité récente</h2>
                        <a href="logs.php" class="text-green-600 hover:text-green-700 text-sm font-semibold">
                            Voir tous les logs <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Utilisateur</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Action</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Description</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        IP</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($recent_activity as $log): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($log['user_id']): ?>
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($log['first_name'] . ' ' . $log['last_name']); ?>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            <?php echo htmlspecialchars($log['email']); ?>
                                        </div>
                                        <?php else: ?>
                                        <span class="text-sm text-gray-500">Utilisateur inconnu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            <?php
                                            if (strpos($log['activity_type'], 'login') !== false) echo 'bg-green-100 text-green-800';
                                            elseif (strpos($log['activity_type'], 'delete') !== false) echo 'bg-red-100 text-red-800';
                                            elseif (strpos($log['activity_type'], 'update') !== false) echo 'bg-blue-100 text-blue-800';
                                            else echo 'bg-gray-100 text-gray-800';
                                            ?>">
                                            <?php echo htmlspecialchars($log['activity_type']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate">
                                            <?php echo htmlspecialchars($log['description']); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $log['ip_address'] ?? 'N/A'; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('d/m/Y H:i', strtotime($log['created_at'])); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Actions rapides</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="pending_verification.php"
                            class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <i class="fas fa-check-circle text-blue-600 text-2xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Vérifier mentors</span>
                            <?php if ($stats['pending_mentors'] > 0): ?>
                            <span class="mt-1 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                <?php echo $stats['pending_mentors']; ?> en attente
                            </span>
                            <?php endif; ?>
                        </a>
                        <a href="reports.php"
                            class="flex flex-col items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                            <i class="fas fa-flag text-red-600 text-2xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Signalements</span>
                            <?php if ($stats['pending_reports'] > 0): ?>
                            <span class="mt-1 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                <?php echo $stats['pending_reports']; ?> en attente
                            </span>
                            <?php endif; ?>
                        </a>
                        <a href="admins.php"
                            class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                            <i class="fas fa-user-plus text-purple-600 text-2xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Ajouter admin</span>
                        </a>
                        <a href="system_settings.php"
                            class="flex flex-col items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-sliders-h text-gray-600 text-2xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Paramètres</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Charts initialization
    document.addEventListener('DOMContentLoaded', function() {
        // Users Chart
        const usersCtx = document.getElementById('usersChart').getContext('2d');
        const usersLabels = <?php echo json_encode(array_column($user_stats_weekly, 'date')); ?>;
        const usersData = <?php echo json_encode(array_column($user_stats_weekly, 'count')); ?>;

        new Chart(usersCtx, {
            type: 'line',
            data: {
                labels: usersLabels,
                datasets: [{
                    label: 'Nouveaux utilisateurs',
                    data: usersData,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Sessions Chart
        const sessionsCtx = document.getElementById('sessionsChart').getContext('2d');
        const sessionsLabels = <?php echo json_encode(array_column($session_stats_weekly, 'date')); ?>;
        const sessionsData = <?php echo json_encode(array_column($session_stats_weekly, 'count')); ?>;

        new Chart(sessionsCtx, {
            type: 'line',
            data: {
                labels: sessionsLabels,
                datasets: [{
                    label: 'Nouvelles sessions',
                    data: sessionsData,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });

    // Mobile sidebar toggle
    $('#sidebar-toggle').click(function() {
        $('#sidebar').toggleClass('open');
    });

    // Auto-refresh stats every 60 seconds
    setInterval(function() {
        location.reload();
    }, 60000);
    </script>
</body>

</html>