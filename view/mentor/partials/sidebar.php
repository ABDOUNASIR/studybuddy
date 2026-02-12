<?php
// --- LOGIQUE BACKEND INTÉGRÉE ---

// 1. Détection de la page active pour la surbrillance
$currentPage = basename($_SERVER['PHP_SELF'], "");

// 2. Récupération des données dynamiques
// On utilise __DIR__ pour remonter proprement aux dossiers parents peu importe où ce fichier est inclus
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../model/mentor/MentorSidebarModel.php';

// Initialisation des données par défaut
$sidebarData = [
    'counts' => ['upcoming' => 0, 'pending' => 0, 'messages' => 0],
    'stats' => ['hours_month' => 0, 'students_total' => 0, 'rating' => '5.0']
];

// Si l'utilisateur est connecté, on charge ses vraies stats
if (isset($_SESSION['user_id'])) {
    $db = getDatabaseConnection();
    $sidebarModel = new MentorSidebarModel($db);
    $sidebarData = $sidebarModel->getSidebarData($_SESSION['user_id']);
}

// Fonction utilitaire pour gérer les classes CSS active/inactive
function getLinkClass($pageName, $currentPage) {
    $base = "flex items-center space-x-2 sm:space-x-3 rounded-lg sm:rounded-xl p-2.5 sm:p-3 transition-all duration-200 group border-l-2 sm:border-l-4 ";
    if ($pageName === $currentPage) {
        // Style Actif : Fond bleu clair, texte bleu, bordure bleue
        return $base . "bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-bold border-primary-500 shadow-sm";
    }
    // Style Inactif : Gris, bordure transparente
    return $base . "text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 border-transparent hover:border-primary-500";
}
?>

<!-- DÉBUT DU HTML -->
<aside class="sidebar w-64 sm:w-72 md:w-64 bg-white dark:bg-gray-800 shadow-xl md:shadow-none md:relative fixed inset-y-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto h-screen">
    <div class="p-3 sm:p-4 md:p-6 h-full flex flex-col">
        
        <!-- Header Mobile -->
        <div class="flex items-center justify-between mb-4 sm:mb-6 md:mb-8 pb-3 sm:pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="bg-gradient-to-br from-primary-500 to-primary-600 text-white p-1.5 sm:p-2 rounded-lg shadow-md">
                    <i class="fas fa-chalkboard-teacher text-xs sm:text-sm"></i>
                </div>
                <div>
                    <span class="font-bold text-gray-800 dark:text-white text-base sm:text-lg tracking-tight">StudyBuddy</span>
                    <div class="text-primary-600 dark:text-primary-400 text-xs font-bold uppercase tracking-wider hidden sm:block">Mentor</div>
                </div>
            </div>
            <!-- Close Button Mobile -->
            <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-0.5 sm:space-y-1 flex-1">
            <a href="dashboard" class="<?php echo getLinkClass('dashboard', $currentPage); ?>">
                <i class="fas fa-home text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'dashboard' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="text-sm sm:text-base">Tableau de bord</span>
            </a>
            
            <div class="pt-3 sm:pt-4 pb-1 sm:pb-2">
                <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Mentorat</p>
            </div>

            <!-- Sessions -->
            <a href="sessions" class="<?php echo getLinkClass('sessions', $currentPage); ?>">
                <i class="fas fa-calendar-check text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'sessions' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="flex-1 text-sm sm:text-base">Mes sessions</span>
                <?php if ($sidebarData['counts']['upcoming'] > 0): ?>
                    <span class="bg-primary-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-xs flex items-center justify-center font-bold shadow-md transform group-hover:scale-110 transition-transform">
                        <?php echo $sidebarData['counts']['upcoming']; ?>
                    </span>
                <?php endif; ?>
            </a>
            
            <!-- Disponibilités -->
            <a href="availability" class="<?php echo getLinkClass('availability', $currentPage); ?>">
                <i class="fas fa-clock text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'availability' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="text-sm sm:text-base">Disponibilités</span>
            </a>
            
            <!-- Demandes -->
            <a href="requests" class="<?php echo getLinkClass('requests', $currentPage); ?>">
                <i class="fas fa-inbox text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'requests' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="flex-1 text-sm sm:text-base">Demandes</span>
                <?php if ($sidebarData['counts']['pending'] > 0): ?>
                    <span class="bg-orange-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-xs flex items-center justify-center font-bold shadow-md animate-pulse">
                        <?php echo $sidebarData['counts']['pending']; ?>
                    </span>
                <?php endif; ?>
            </a>
            
            <div class="pt-3 sm:pt-4 pb-1 sm:pb-2">
                <p class="px-2 sm:px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Analyse & Social</p>
            </div>

            <!-- Statistiques -->
            <a href="statistics" class="<?php echo getLinkClass('stats', $currentPage); ?>">
                <i class="fas fa-chart-bar text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'stats' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="text-sm sm:text-base">Statistiques</span>
            </a>
            
            <!-- Messages -->
            <a href="messages" class="<?php echo getLinkClass('messages', $currentPage); ?>">
                <i class="fas fa-comments text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'messages' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="flex-1 text-sm sm:text-base">Messages</span>
                <?php if ($sidebarData['counts']['messages'] > 0): ?>
                    <span class="bg-green-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-xs flex items-center justify-center font-bold shadow-md">
                        <?php echo $sidebarData['counts']['messages']; ?>
                    </span>
                <?php endif; ?>
            </a>
            
            <!-- Profil -->
            <a href="profile" class="<?php echo getLinkClass('profile', $currentPage); ?>">
                <i class="fas fa-user-edit text-base sm:text-lg w-5 sm:w-6 text-center <?php echo $currentPage == 'profile' ? '' : 'text-gray-400 group-hover:text-primary-500'; ?> transition-colors"></i>
                <span class="text-sm sm:text-base">Profil</span>
            </a>

            <!-- Divider -->
            <div class="border-t border-gray-200 dark:border-gray-700 my-3 sm:my-4"></div>

            <!-- Switch to Student View -->
            <a href="../student_dashboard" class="flex items-center space-x-2 sm:space-x-3 text-gray-600 dark:text-gray-400 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg sm:rounded-xl p-2.5 sm:p-3 transition-all duration-200 group border border-dashed border-gray-300 dark:border-gray-600 hover:border-green-300">
                <div class="bg-gray-100 dark:bg-gray-700 group-hover:bg-green-100 dark:group-hover:bg-green-900 p-1 sm:p-1.5 rounded-lg transition-colors">
                    <i class="fas fa-user-graduate text-xs sm:text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm font-semibold truncate">Mode Étudiant</p>
                    <p class="text-[10px] sm:text-[10px] text-gray-400 truncate">Chercher un mentor</p>
                </div>
                <i class="fas fa-exchange-alt text-green-400 opacity-0 group-hover:opacity-100 transition-opacity text-xs sm:text-sm"></i>
            </a>
        </nav>

        <!-- Quick Stats Widget -->
        <div class="mt-4 sm:mt-6 p-3 sm:p-4 bg-gradient-to-br from-primary-50 to-blue-50 dark:from-gray-700 dark:to-gray-800 rounded-lg sm:rounded-xl border border-primary-100 dark:border-gray-600 shadow-sm relative overflow-hidden group">
            <!-- Decorative circle -->
            <div class="absolute top-0 right-0 -mt-1 -mr-1 sm:-mt-2 sm:-mr-2 w-8 h-8 sm:w-12 sm:h-12 bg-primary-200 dark:bg-gray-600 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
            
            <h3 class="font-semibold text-gray-800 dark:text-white mb-2 sm:mb-3 flex items-center relative z-10 text-sm sm:text-base">
                <i class="fas fa-chart-line text-primary-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                Ce mois-ci
            </h3>
            <div class="space-y-2 sm:space-y-3 text-xs sm:text-sm relative z-10">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400 flex items-center truncate">
                        <i class="fas fa-clock text-primary-400 mr-1 sm:mr-2 text-xs w-3 sm:w-4"></i>
                        <span class="truncate">Heures</span>
                    </span>
                    <span class="font-bold text-gray-800 dark:text-white bg-white dark:bg-gray-900 px-1.5 sm:px-2 py-0.5 rounded shadow-sm text-xs sm:text-sm min-w-[3rem] text-center">
                        <?php echo $sidebarData['stats']['hours_month']; ?>h
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400 flex items-center truncate">
                        <i class="fas fa-users text-green-400 mr-1 sm:mr-2 text-xs w-3 sm:w-4"></i>
                        <span class="truncate">Aidés</span>
                    </span>
                    <span class="font-bold text-gray-800 dark:text-white bg-white dark:bg-gray-900 px-1.5 sm:px-2 py-0.5 rounded shadow-sm text-xs sm:text-sm min-w-[3rem] text-center">
                        <?php echo $sidebarData['stats']['students_total']; ?>
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400 flex items-center truncate">
                        <i class="fas fa-star text-yellow-400 mr-1 sm:mr-2 text-xs w-3 sm:w-4"></i>
                        <span class="truncate">Note</span>
                    </span>
                    <span class="font-bold text-gray-800 dark:text-white bg-white dark:bg-gray-900 px-1.5 sm:px-2 py-0.5 rounded shadow-sm text-xs sm:text-sm min-w-[3rem] text-center">
                        <?php echo $sidebarData['stats']['rating']; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Logout Mobile (si besoin en bas de menu) -->
        <div class="md:hidden mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-200 dark:border-gray-600">
            <button id="logoutBtnMobile" class="flex items-center space-x-2 sm:space-x-3 text-red-600 w-full p-2.5 sm:p-3 rounded-lg sm:rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 text-sm sm:text-base">
                <i class="fas fa-sign-out-alt text-xs sm:text-sm"></i>
                <span>Déconnexion</span>
            </button>
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-30 transition-opacity duration-300 hidden backdrop-blur-sm" id="mobileOverlay"></div>

<!-- Bouton menu hamburger (Fixed Position pour Mobile) -->
<!-- Mobile Menu Button (Fixed) -->
<div class="md:hidden fixed top-14 sm:top-4 right-1 sm:left-4 z-50">
    <button class="p-2 sm:p-2.5 rounded-xl bg-white dark:bg-gray-800 shadow-lg text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 transition-transform active:scale-95 clickable-item" id="openSidebar" aria-label="Ouvrir le menu">
        <i class="fas fa-bars text-lg sm:text-xl"></i>
    </button>
</div>
<!-- Scripts JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    
    // --- Mobile Menu Logic ---
    function toggleSidebar(show) {
        if (show) {
            sidebar.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
            setTimeout(() => mobileOverlay.classList.add('opacity-100'), 10);
            document.body.style.overflow = 'hidden';
            document.documentElement.style.overflow = 'hidden';
        } else {
            sidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.remove('opacity-100');
            setTimeout(() => mobileOverlay.classList.add('hidden'), 300);
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
    }
    
    if(openSidebarBtn) openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
    if(closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
    if(mobileOverlay) mobileOverlay.addEventListener('click', () => toggleSidebar(false));

    // Déconnexion Mobile
    const logoutBtnMobile = document.getElementById('logoutBtnMobile');
    if(logoutBtnMobile) {
        logoutBtnMobile.addEventListener('click', function() {
            if(confirm('Se déconnecter ?')) window.location.href = '../model/logout';
        });
    }

    // Close sidebar when clicking on links on mobile
    const sidebarLinks = document.querySelectorAll('.sidebar a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                toggleSidebar(false);
            }
        });
    });

    // Close sidebar on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 768) {
            toggleSidebar(false);
        }
    });

    // Handle window resize
    function handleResize() {
        if (window.innerWidth >= 768) {
            // On desktop, ensure sidebar is visible
            toggleSidebar(true);
        } else {
            // On mobile, ensure sidebar is hidden by default
            if (!sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
            if (!mobileOverlay.classList.contains('hidden')) {
                mobileOverlay.classList.add('hidden');
            }
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
    }

    // Initial check
    handleResize();
    
    // Listen for resize events
    window.addEventListener('resize', handleResize);
});
</script>