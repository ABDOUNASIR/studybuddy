<?php
$currentPage = basename($_SERVER['PHP_SELF'], "");
function getAdminLinkClass($pageName, $currentPage) {
    $base = "flex items-center space-x-3 rounded-lg p-2 sm:p-3 transition-colors duration-200 group ";
    if ($pageName === $currentPage) {
        return $base . "bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 font-bold border-l-4 border-red-500 shadow-sm";
    }
    return $base . "text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-700 border-l-4 border-transparent";
}
?>
<aside class="sidebar w-56 md:w-64 bg-white dark:bg-gray-800 shadow-lg fixed inset-y-0 left-0 z-40 transition-all duration-300 transform -translate-x-full md:translate-x-0 h-screen overflow-y-auto border-r border-gray-200 dark:border-gray-700">
    <div class="p-4 sm:p-5 md:p-6">
        <div class="flex items-center space-x-2 mb-6 md:mb-8">
            <div class="bg-red-600 text-white p-1.5 sm:p-2 rounded-lg"><i class="fas fa-shield-alt text-sm sm:text-base"></i></div>
            <span class="font-bold text-gray-800 dark:text-white text-base sm:text-lg">Admin Panel</span>
        </div>

        <nav class="space-y-0.5 sm:space-y-1">
            <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1 sm:mb-2">Général</p>
            <a href="dashboard" class="<?php echo getAdminLinkClass('dashboard', $currentPage); ?>">
                <i class="fas fa-chart-line w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Tableau de bord</span>
            </a>
            
            <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4 sm:mt-6 mb-1 sm:mb-2">Gestion</p>
            <a href="users" class="<?php echo getAdminLinkClass('users', $currentPage); ?>">
                <i class="fas fa-users w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Utilisateurs</span>
            </a>
            <a href="mentors_validation" class="<?php echo getAdminLinkClass('mentors_validation', $currentPage); ?>">
                <i class="fas fa-user-check w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Validations</span>
            </a>
            <a href="subjects" class="<?php echo getAdminLinkClass('subjects', $currentPage); ?>">
                <i class="fas fa-book w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Matières</span>
            </a>

            <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4 sm:mt-6 mb-1 sm:mb-2">Support</p>
            <a href="reports" class="<?php echo getAdminLinkClass('reports', $currentPage); ?>">
                <i class="fas fa-flag w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Signalements</span>
            </a>
            <a href="settings" class="<?php echo getAdminLinkClass('settings', $currentPage); ?>">
                <i class="fas fa-cogs w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Paramètres</span>
            </a>

            <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4 sm:mt-6 mb-1 sm:mb-2">Informations</p>
            <a href="logs" class="<?php echo getAdminLinkClass('logs', $currentPage); ?>">
                <i class="fas fa-file-alt w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Journaux</span>
            </a>
            <a href="stats" class="<?php echo getAdminLinkClass('stats', $currentPage); ?>">
                <i class="fas fa-chart-pie w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Statistiques</span>   
            </a>

            <!-- retour à la plateforme -->
            <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4 sm:mt-6 mb-1 sm:mb-2">Plateforme</p>
            <a href="../../" class="<?php echo getAdminLinkClass('home', $currentPage); ?>">
                <i class="fas fa-home w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Accueil</span>
            </a>
            <!-- dashboard mentor -->
            <a href="../mentor/dashboard" class="<?php echo getAdminLinkClass('mentor_dashboard', $currentPage); ?>">
                <i class="fas fa-tachometer-alt w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Dashboard Mentor</span>  
            </a>
            <!-- dashboard etudiant -->
            <a href="../student_dashboard" class="<?php echo getAdminLinkClass('student_dashboard', $currentPage); ?>">
                <i class="fas fa-user-graduate w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Dashboard Étudiant</span> 
            </a>
            <!-- dashboard profile -->
            <a href="../profile" class="<?php echo getAdminLinkClass('profile', $currentPage); ?>">
                <i class="fas fa-user w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Mon Profil</span>
            </a>

        </nav>

        <div class="mt-6 sm:mt-8 pt-3 sm:pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="../../model/logout" class="flex items-center space-x-3 text-red-600 hover:bg-red-50 p-2 sm:p-3 rounded-lg transition-colors">
                <i class="fas fa-sign-out-alt w-5 text-center text-sm sm:text-base"></i><span class="text-sm sm:text-base">Déconnexion</span>
            </a>
        </div>
    </div>
</aside>