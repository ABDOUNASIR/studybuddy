<?php 
// Vérification stricte du rôle
// mais on adaptera le contenu via la sidebar
include_once '../partials/headerMentor.php'; 
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') { 
    header("Location: ../login"); exit(); 
}

// On inclut le header étudiant car il contient les styles de base, 

?>

<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <!-- Sidebar Admin -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-56 lg:ml-64 transition-all duration-300 p-4 sm:p-6 md:p-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 sm:mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white">Tableau de Bord</h1>
                <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400">Vue d'ensemble de la plateforme</p>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-4 w-full sm:w-auto">
                <span class="text-xs sm:text-sm text-gray-500">Dernière màj: <span id="lastUpdate">Juste maintenant</span></span>
                <button onclick="loadData()" class="bg-white dark:bg-gray-800 p-2 rounded-lg shadow hover:shadow-md transition w-full sm:w-auto flex justify-center sm:inline-flex">
                    <i class="fas fa-sync-alt text-gray-600 dark:text-gray-300"></i>
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <!-- Card 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">Utilisateurs</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white" id="stat-users">-</p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-2 sm:p-3 rounded-full"><i class="fas fa-users text-lg sm:text-xl"></i></div>
            </div>
            <!-- Card 2 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">Mentors en attente</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white" id="stat-pending">-</p>
                </div>
                <div class="bg-yellow-100 text-yellow-600 p-2 sm:p-3 rounded-full"><i class="fas fa-user-clock text-lg sm:text-xl"></i></div>
            </div>
            <!-- Card 3 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">Sessions du mois</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white" id="stat-sessions">-</p>
                </div>
                <div class="bg-green-100 text-green-600 p-2 sm:p-3 rounded-full"><i class="fas fa-calendar-check text-lg sm:text-xl"></i></div>
            </div>
            <!-- Card 4 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">Signalements</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white" id="stat-reports">-</p>
                </div>
                <div class="bg-red-100 text-red-600 p-2 sm:p-3 rounded-full"><i class="fas fa-exclamation-triangle text-lg sm:text-xl"></i></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <!-- Recent Users -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm sm:text-base">Derniers Inscrits</h3>
                    <a href="users" class="text-xs sm:text-sm text-blue-500 hover:underline">Voir tout</a>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700 max-h-80 overflow-y-auto" id="recentUsersList">
                    <div class="p-4 sm:p-6 text-center text-gray-500 text-sm sm:text-base"><i class="fas fa-spinner fa-spin"></i> Chargement...</div>
                </div>
            </div>

            <!-- Recent Reports -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm sm:text-base">Signalements Récents</h3>
                    <a href="reports" class="text-xs sm:text-sm text-blue-500 hover:underline">Voir tout</a>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700 max-h-80 overflow-y-auto" id="recentReportsList">
                    <div class="p-4 sm:p-6 text-center text-gray-500 text-sm sm:text-base"><i class="fas fa-spinner fa-spin"></i> Chargement...</div>
                </div>
            </div>
        </div>

        <?php include_once 'partials/footer.php'; ?>
    </main>
</div>

<script>
    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        $.get('../../model/admin/api_dashboard.php', function(res) {
            if (res.success) {
                // Stats
                $('#stat-users').text(res.stats.users_total);
                $('#stat-pending').text(res.stats.pending_mentors);
                $('#stat-sessions').text(res.stats.sessions_month);
                $('#stat-reports').text(res.stats.open_reports);

                // Users
                const usersList = $('#recentUsersList').empty();
                if (res.users.length === 0) usersList.html('<p class="p-4 text-center text-gray-500 text-sm sm:text-base">Aucun utilisateur récent.</p>');
                else {
                    res.users.forEach(u => {
                        const badge = u.role === 'mentor' 
                            ? '<span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">Mentor</span>' 
                            : '<span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">Étudiant</span>';
                        
                        usersList.append(`
                            <div class="p-3 sm:p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-600 text-xs sm:text-sm">${u.first_name[0]}</div>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-xs sm:text-sm text-gray-800 dark:text-white truncate">${u.first_name} ${u.last_name}</p>
                                        <p class="text-xs text-gray-500">${new Date(u.created_at).toLocaleDateString()}</p>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 ml-2">${badge}</div>
                            </div>
                        `);
                    });
                }

                // Reports
                const reportsList = $('#recentReportsList').empty();
                if (res.reports.length === 0) reportsList.html('<p class="p-4 text-center text-gray-500 text-sm sm:text-base">Aucun signalement.</p>');
                else {
                    res.reports.forEach(r => {
                        reportsList.append(`
                            <div class="p-3 sm:p-4 hover:bg-red-50 dark:hover:bg-red-900/10 cursor-pointer">
                                <div class="flex justify-between items-start gap-2">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-xs sm:text-sm text-gray-800 dark:text-white truncate">${r.title}</p>
                                        <p class="text-xs text-gray-500 truncate">Par ${r.first_name} ${r.last_name}</p>
                                    </div>
                                    <span class="text-xs text-gray-400 flex-shrink-0">${new Date(r.created_at).toLocaleDateString()}</span>
                                </div>
                            </div>
                        `);
                    });
                }
            } else {
                alert("Erreur chargement : " + res.error);
            }
        });
    }
</script>