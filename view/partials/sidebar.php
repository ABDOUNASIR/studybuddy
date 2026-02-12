<?php
// --- LOGIQUE BACKEND ---

// 1. Détection de la page active
$currentPage = basename($_SERVER['PHP_SELF'], "");

// 2. Chargement des données
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../model/student/StudentSidebarModel.php';

$sidebarData = [
    'counts' => ['upcoming' => 0, 'messages' => 0, 'notifications' => 0, 'favorites' => 0],
    'activity' => ['weekly_sessions' => 0]
];

if (isset($_SESSION['user_id'])) {
    $db = getDatabaseConnection();
    $model = new StudentSidebarModel($db);
    $sidebarData = $model->getSidebarData($_SESSION['user_id']);
}

// Fonction pour le style des liens (Thème Vert pour Étudiant)
function getLinkClass($pageName, $currentPage) {
    $base = "flex items-center space-x-2 sm:space-x-3 rounded-lg p-2 sm:p-3 transition-colors duration-200 group text-sm sm:text-base ";
    if ($pageName === $currentPage) {
        // Actif : Vert clair + Texte Vert + Gras
        return $base . "bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 font-semibold sm:font-bold border-l-4 border-green-500 shadow-sm";
    }
    // Inactif : Gris
    return $base . "text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-gray-700 border-l-4 border-transparent";
}
?>

<!-- DÉBUT DU HTML -->
<aside class="sidebar w-64 xs:w-72 sm:w-80 md:w-64 bg-white dark:bg-gray-800 shadow-lg md:shadow-none md:relative fixed inset-y-0 left-0 z-40 md:z-auto transition-transform duration-300 transform -translate-x-full md:translate-x-0 overflow-y-auto">
     <div class="p-4 sm:p-6 h-full flex flex-col">
        
        <!-- Header Mobile -->
        <div class="flex items-center justify-between mb-4 sm:mb-6 md:hidden">
            <div class="flex items-center space-x-2">
                <div class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg flex-shrink-0">
                    <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                </div>
                <span class="font-bold text-gray-800 dark:text-white text-sm sm:text-base">StudyBuddy</span>
            </div>
            <button class="p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 clickable-item" id="closeSidebar" aria-label="Fermer le menu">
                <i class="fas fa-times text-base sm:text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-1 sm:space-y-2 flex-1 overflow-y-auto">
            
            <a href="student_dashboard" class="<?php echo getLinkClass('dashboard', $currentPage); ?>">
                <i class="fas fa-home w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="truncate">Tableau de bord</span>
            </a>
            
            <!-- Section Apprentissage -->
            <div class="pt-3 sm:pt-4 pb-1 sm:pb-2">
                <p class="px-2 sm:px-3 text-[10px] xs:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Apprentissage</p>
            </div>

            <a href="search" class="<?php echo getLinkClass('search_mentors', $currentPage); ?>">
                <i class="fas fa-search w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="truncate">Trouver un mentor</span>
            </a>

            <a href="sessions" class="<?php echo getLinkClass('sessions', $currentPage); ?>">
                <i class="fas fa-calendar-alt w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="flex-1 truncate">Mes sessions</span>
                <?php if ($sidebarData['counts']['upcoming'] > 0): ?>
                    <span class="bg-green-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-[10px] xs:text-xs flex items-center justify-center font-bold shadow-md flex-shrink-0">
                        <?php echo $sidebarData['counts']['upcoming']; ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Liste des mentors -->
            <a href="mentors" class="<?php echo getLinkClass('mentors', $currentPage); ?>">
                <i class="fas fa-users w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="truncate">Liste des mentors</span>
            </a>

            <a href="favorites" class="<?php echo getLinkClass('favorites', $currentPage); ?>">
                <i class="fas fa-star w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="flex-1 truncate">Mentors favoris</span>
                <?php if ($sidebarData['counts']['favorites'] > 0): ?>
                    <span class="bg-yellow-400 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-[10px] xs:text-xs flex items-center justify-center font-bold shadow-md flex-shrink-0">
                        <?php echo $sidebarData['counts']['favorites']; ?>
                    </span>
                <?php endif; ?>
            </a>

            <a href="history" class="<?php echo getLinkClass('history', $currentPage); ?>">
                <i class="fas fa-history w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="truncate">Historique</span>
            </a>

            <!-- Section Communication -->
            <div class="pt-3 sm:pt-4 pb-1 sm:pb-2">
                <p class="px-2 sm:px-3 text-[10px] xs:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Communication</p>
            </div>

            <a href="messages" class="<?php echo getLinkClass('messages', $currentPage); ?>">
                <i class="fas fa-comments w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="flex-1 truncate">Messages</span>
                <?php if ($sidebarData['counts']['messages'] > 0): ?>
                    <span class="bg-blue-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-[10px] xs:text-xs flex items-center justify-center font-bold shadow-md animate-pulse flex-shrink-0">
                        <?php echo $sidebarData['counts']['messages']; ?>
                    </span>
                <?php endif; ?>
            </a>

            <a href="notifications" class="<?php echo getLinkClass('notifications', $currentPage); ?>">
                <i class="fas fa-bell w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="flex-1 truncate">Notifications</span>
                <?php if ($sidebarData['counts']['notifications'] > 0): ?>
                    <span class="bg-red-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-[10px] xs:text-xs flex items-center justify-center font-bold shadow-md flex-shrink-0">
                        <?php echo $sidebarData['counts']['notifications']; ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Section Compte -->
            <div class="pt-3 sm:pt-4 pb-1 sm:pb-2">
                <p class="px-2 sm:px-3 text-[10px] xs:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Compte</p>
            </div>

            <a href="profile" class="<?php echo getLinkClass('profile', $currentPage); ?>">
                <i class="fas fa-user w-4 sm:w-5 text-center text-sm sm:text-base"></i>
                <span class="truncate">Mon profil</span>
            </a>

            <!-- Become Mentor Link (Si l'étudiant n'est pas encore mentor) -->
            <?php if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'mentor'): ?>
            <a href="auth/mentor" class="flex items-center space-x-2 sm:space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2 sm:p-3 mt-3 sm:mt-4 border border-blue-200 dark:border-blue-800 transition-colors group text-sm sm:text-base">
                <i class="fas fa-hands-helping w-4 sm:w-5 text-center text-sm sm:text-base group-hover:scale-110 transition-transform"></i>
                <span class="font-semibold truncate">Devenir mentor</span>
            </a>
            <?php else: ?>
            <!-- Switch to Mentor View -->
            <a href="../view/mentor/dashboard" class="flex items-center space-x-2 sm:space-x-3 text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg p-2 sm:p-3 mt-3 sm:mt-4 border border-purple-200 dark:border-purple-800 transition-colors group text-sm sm:text-base">
                <i class="fas fa-chalkboard-teacher w-4 sm:w-5 text-center text-sm sm:text-base group-hover:scale-110 transition-transform"></i>
                <span class="font-semibold truncate">Espace Mentor</span>
                <i class="fas fa-exchange-alt ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity hidden sm:block"></i>
            </a>
            <?php endif; ?>

        </nav>

        <!-- Quick Stats Widget -->
        <div class="mt-4 sm:mt-6 p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg sm:rounded-xl border border-gray-100 dark:border-gray-600">
            <h3 class="font-semibold text-gray-800 dark:text-white mb-2 sm:mb-3 text-xs sm:text-sm flex items-center">
                <i class="fas fa-chart-pie text-green-500 mr-1 sm:mr-2 text-sm sm:text-base"></i>
                <span class="truncate">Mon activité</span>
            </h3>
            <div class="space-y-1 sm:space-y-2 text-xs sm:text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400 truncate">Sessions cette semaine</span>
                    <span class="font-bold text-green-600 dark:text-green-400 text-xs sm:text-sm"><?php echo $sidebarData['activity']['weekly_sessions']; ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400 truncate">Mentors suivis</span>
                    <span class="font-bold text-yellow-500 text-xs sm:text-sm"><?php echo $sidebarData['counts']['favorites']; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Logout (Mobile only here, usually in header for desktop) -->
        <div class="md:hidden mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-200 dark:border-gray-700">
            <button id="logoutBtnMobile" class="flex items-center space-x-2 sm:space-x-3 text-red-600 w-full p-2 sm:p-3 rounded-lg hover:bg-red-50 text-sm sm:text-base clickable-item">
                <i class="fas fa-sign-out-alt w-4 sm:w-5 text-center"></i>
                <span class="truncate">Déconnexion</span>
            </button>
        </div>

    </div>
</aside>

<!-- Mobile Overlay -->
<div class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden transition-opacity duration-300" id="mobileOverlay"></div>

<!-- Mobile Menu Button (Fixed) -->
<div class="md:hidden fixed top-14 sm:top-4 right-1 sm:left-4 z-50">
    <button class="p-2 sm:p-2.5 rounded-xl bg-white dark:bg-gray-800 shadow-lg text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 transition-transform active:scale-95 clickable-item" id="openSidebar" aria-label="Ouvrir le menu">
        <i class="fas fa-bars text-lg sm:text-xl"></i>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const body = document.body;
    
    // Fonction pour détecter la largeur d'écran
    function getScreenSize() {
        return window.innerWidth;
    }
    
    // --- Mobile Sidebar Logic ---
    function toggleSidebar(show) {
        if (show) {
            sidebar.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
            setTimeout(() => mobileOverlay.classList.add('opacity-100'), 10);
            body.style.overflow = 'hidden';
            
            // Ajouter une classe pour indiquer que la sidebar est ouverte
            body.classList.add('sidebar-open');
        } else {
            sidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.remove('opacity-100');
            setTimeout(() => mobileOverlay.classList.add('hidden'), 300);
            body.style.overflow = '';
            body.classList.remove('sidebar-open');
        }
    }
    
    // Fonction pour fermer automatiquement sur desktop
    function handleResize() {
        if (getScreenSize() >= 768) { // md breakpoint
            toggleSidebar(false);
        }
    }
    
    // Événements
    if(openSidebarBtn) {
        openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
        openSidebarBtn.addEventListener('touchstart', (e) => {
            e.preventDefault(); // Prévenir le double tap zoom sur mobile
            toggleSidebar(true);
        });
    }
    
    if(closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
        closeSidebarBtn.addEventListener('touchstart', (e) => {
            e.preventDefault();
            toggleSidebar(false);
        });
    }
    
    if(mobileOverlay) {
        mobileOverlay.addEventListener('click', () => toggleSidebar(false));
        mobileOverlay.addEventListener('touchstart', (e) => {
            e.preventDefault();
            toggleSidebar(false);
        });
    }
    
    // Fermer la sidebar en cliquant sur un lien (mobile seulement)
    const sidebarLinks = sidebar.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (getScreenSize() < 768) {
                toggleSidebar(false);
            }
        });
    });

    // Déconnexion Mobile
    const logoutBtn = document.getElementById('logoutBtnMobile');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if(confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.href = '../logout';
            }
        });
        
        logoutBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            this.click();
        });
    }
    
    // Gestion du redimensionnement
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(handleResize, 250);
    });
    
    // Fermer la sidebar avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
            toggleSidebar(false);
        }
    });
    
    // Support tactile amélioré pour la sidebar
    if ('ontouchstart' in window) {
        let startX = 0;
        let currentX = 0;
        let isSwiping = false;
        
        // Swipe pour ouvrir/fermer
        document.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            currentX = startX;
            isSwiping = true;
        }, { passive: true });
        
        document.addEventListener('touchmove', function(e) {
            if (!isSwiping) return;
            currentX = e.touches[0].clientX;
            
            // Si on swipe de la gauche sur les 50 premiers pixels
            if (startX < 50 && currentX - startX > 30) {
                e.preventDefault();
                if (sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar(true);
                    isSwiping = false;
                }
            }
            
            // Swipe pour fermer si la sidebar est ouverte
            if (!sidebar.classList.contains('-translate-x-full') && startX - currentX > 30) {
                e.preventDefault();
                toggleSidebar(false);
                isSwiping = false;
            }
        }, { passive: false });
        
        document.addEventListener('touchend', function() {
            isSwiping = false;
        });
    }
});
</script>