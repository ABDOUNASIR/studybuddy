   <?php
// view/super_admin/dashboard.php

require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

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
               <a href="index" class="flex items-center space-x-3 px-4 py-3 bg-gray-800 rounded-lg text-white">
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