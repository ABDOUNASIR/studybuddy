<!-- mentor/partials/header.php -->
<header class="bg-white dark:bg-gray-800 shadow-lg transition-colors duration-300 sticky top-0 z-40">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex justify-between items-center py-3 sm:py-4">
            <!-- Logo et Titre -->
            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="mentor/dashboard" class="flex items-center space-x-2 sm:space-x-3">
                    <div class="bg-blue-500 text-white p-1.5 sm:p-2 rounded-lg">
                        <i class="fas fa-hands-helping text-sm sm:text-base"></i>
                    </div>
                    <div>
                        <span class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">StudyBuddy</span>
                        <div class="text-blue-600 dark:text-blue-400 text-xs sm:text-sm font-medium hidden sm:block" id="headerSubtitle">
                            Tableau de bord mentor
                        </div>
                    </div>
                </a>
            </div>

            <!-- Menu Utilisateur -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                <!-- Theme Toggle -->
                <button id="themeToggle" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-1.5 sm:p-2 rounded-lg transition-colors">
                    <i class="fas fa-moon text-sm sm:text-base" id="themeIcon"></i>
                </button>

                <!-- Notifications -->
                <div class="relative">
                    <button id="notificationsButton" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-1.5 sm:p-2 rounded-lg transition-colors relative">
                        <i class="fas fa-bell text-lg sm:text-xl"></i>
                        <span class="absolute -top-0.5 -right-0.5 sm:-top-1 sm:-right-1 bg-red-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-xs flex items-center justify-center notification-dot" id="notificationBadge">5</span>
                    </button>
                </div>
                
                <!-- User Profile - Desktop -->
                <div class="hidden sm:flex relative">
                    <button id="userMenuButton" class="flex items-center space-x-2 sm:space-x-3 text-left">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                             alt="Profile" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-blue-200 dark:border-blue-800">
                        <div class="hidden lg:block">
                            <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base" id="userName">Thomas Martin</div>
                            <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Mentor Mathématiques</div>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-xs sm:text-sm"></i>
                    </button>
                    
                    <!-- User Dropdown Menu -->
                    <div id="userDropdown" class="hidden absolute right-0 top-full mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700">
                        <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Thomas Martin</div>
                            <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">thomas.martin@edu.fr</div>
                        </div>
                        <div class="p-1 sm:p-2">
                            <a href="/mentor/profile" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 sm:p-2 transition-colors text-sm sm:text-base">
                                <i class="fas fa-user w-4 sm:w-5 text-xs sm:text-sm"></i>
                                <span>Mon profil</span>
                            </a>
                            <a href="/mentor/settings" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 sm:p-2 transition-colors text-sm sm:text-base">
                                <i class="fas fa-cog w-4 sm:w-5 text-xs sm:text-sm"></i>
                                <span>Paramètres</span>
                            </a>
                            <a href="video-room" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 sm:p-2 transition-colors text-sm sm:text-base">
                                <i class="fas fa-chart-bar w-4 sm:w-5 text-xs sm:text-sm"></i>
                                <span>Statistiques</span>
                            </a>
                            <div class="border-t border-gray-200 dark:border-gray-700 mt-1 sm:mt-2 pt-1 sm:pt-2">
                                <button id="logoutButton" class="flex items-center space-x-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg p-1.5 sm:p-2 w-full text-left transition-colors text-sm sm:text-base">
                                    <i class="fas fa-sign-out-alt w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Déconnexion</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Profile - Mobile (Avatar only) -->
                <div class="sm:hidden relative">
                    <button id="userMenuButtonMobile" class="text-left">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                             alt="Profile" class="w-8 h-8 rounded-full border-2 border-blue-200 dark:border-blue-800">
                    </button>
                    
                    <!-- Mobile User Dropdown Menu -->
                    <div id="userDropdownMobile" class="hidden absolute right-0 top-full mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700">
                        <div class="p-3 border-b border-gray-200 dark:border-gray-700">
                            <div class="font-semibold text-gray-800 dark:text-white text-sm">Thomas Martin</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 truncate">thomas.martin@edu.fr</div>
                        </div>
                        <div class="p-1">
                            <a href="/mentor/profile" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 transition-colors text-sm">
                                <i class="fas fa-user w-4 text-xs"></i>
                                <span>Mon profil</span>
                            </a>
                            <a href="/mentor/settings" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 transition-colors text-sm">
                                <i class="fas fa-cog w-4 text-xs"></i>
                                <span>Paramètres</span>
                            </a>
                            <a href="video-room" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-1.5 transition-colors text-sm">
                                <i class="fas fa-chart-bar w-4 text-xs"></i>
                                <span>Statistiques</span>
                            </a>
                            <div class="border-t border-gray-200 dark:border-gray-700 mt-1 pt-1">
                                <button id="logoutButtonMobile" class="flex items-center space-x-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg p-1.5 w-full text-left transition-colors text-sm">
                                    <i class="fas fa-sign-out-alt w-4 text-xs"></i>
                                    <span>Déconnexion</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuButton" class="sm:hidden text-gray-600 dark:text-gray-300 p-1">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Notifications Dropdown -->
<div id="notificationsDropdown" class="hidden fixed sm:absolute top-16 sm:top-full right-2 sm:right-4 mt-2 w-[calc(100%-16px)] sm:w-80 max-w-sm bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700">
    <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Notifications</h3>
            <button class="text-blue-600 dark:text-blue-400 text-xs sm:text-sm font-semibold">Tout marquer comme lu</button>
        </div>
    </div>
    <div class="max-h-64 sm:max-h-96 overflow-y-auto" id="notificationsList">
        <!-- Notifications will be populated by JavaScript -->
    </div>
    <div class="p-3 sm:p-4 border-t border-gray-200 dark:border-gray-700 text-center">
        <a href="notifications" class="text-blue-600 dark:text-blue-400 font-semibold text-sm sm:text-base">Voir toutes les notifications</a>
    </div>
</div>

<!-- Mobile Sidebar Menu -->
<div id="mobileSidebar" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden sm:hidden">
    <div class="absolute right-0 top-0 h-full w-64 bg-white dark:bg-gray-800 shadow-xl transform transition-transform duration-300">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-gray-800 dark:text-white">Menu</h3>
                <button id="closeMobileMenu" class="text-gray-600 dark:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-4">
            <a href="/mentor/dashboard" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                <i class="fas fa-tachometer-alt w-5"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="/mentor/sessions" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                <i class="fas fa-calendar-check w-5"></i>
                <span>Mes sessions</span>
            </a>
            <a href="/mentor/students" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                <i class="fas fa-users w-5"></i>
                <span>Mes étudiants</span>
            </a>
            <a href="/mentor/resources" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                <i class="fas fa-book w-5"></i>
                <span>Ressources</span>
            </a>
            <div class="border-t border-gray-200 dark:border-gray-700 mt-4 pt-4">
                <a href="/mentor/profile" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                    <i class="fas fa-user w-5"></i>
                    <span>Mon profil</span>
                </a>
                <a href="/mentor/settings" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-3 mb-2">
                    <i class="fas fa-cog w-5"></i>
                    <span>Paramètres</span>
                </a>
                <button id="mobileLogoutButton" class="flex items-center space-x-3 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg p-3 w-full text-left">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Déconnexion</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Script pour gérer les interactions du header responsive
    document.addEventListener('DOMContentLoaded', function() {
        // Theme toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        
        themeToggle.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        });

        // User dropdowns
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenuButtonMobile = document.getElementById('userMenuButtonMobile');
        const userDropdown = document.getElementById('userDropdown');
        const userDropdownMobile = document.getElementById('userDropdownMobile');
        
        if (userMenuButton) {
            userMenuButton.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
                notificationsDropdown.classList.add('hidden');
            });
        }
        
        if (userMenuButtonMobile) {
            userMenuButtonMobile.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdownMobile.classList.toggle('hidden');
                notificationsDropdown.classList.add('hidden');
            });
        }

        // Notifications dropdown
        const notificationsButton = document.getElementById('notificationsButton');
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        
        if (notificationsButton) {
            notificationsButton.addEventListener('click', function(e) {
                e.stopPropagation();
                notificationsDropdown.classList.toggle('hidden');
                userDropdown.classList.add('hidden');
                userDropdownMobile.classList.add('hidden');
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            userDropdown.classList.add('hidden');
            userDropdownMobile.classList.add('hidden');
            notificationsDropdown.classList.add('hidden');
        });

        // Mobile menu
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        const mobileLogoutButton = document.getElementById('mobileLogoutButton');
        
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', function() {
                mobileSidebar.classList.remove('hidden');
            });
        }
        
        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', function() {
                mobileSidebar.classList.add('hidden');
            });
        }
        
        // Close mobile sidebar when clicking on backdrop
        mobileSidebar.addEventListener('click', function(e) {
            if (e.target === mobileSidebar) {
                mobileSidebar.classList.add('hidden');
            }
        });

        // Logout functionality
        const logoutButton = document.getElementById('logoutButton');
        const logoutButtonMobile = document.getElementById('logoutButtonMobile');
        
        function handleLogout() {
            if (confirm('Voulez-vous vraiment vous déconnecter ?')) {
                window.location.href = '../../model/logout';
            }
        }
        
        if (logoutButton) logoutButton.addEventListener('click', handleLogout);
        if (logoutButtonMobile) logoutButtonMobile.addEventListener('click', handleLogout);
        if (mobileLogoutButton) mobileLogoutButton.addEventListener('click', handleLogout);

        // Close mobile sidebar on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !mobileSidebar.classList.contains('hidden')) {
                mobileSidebar.classList.add('hidden');
            }
        });

        // Initialize theme from localStorage
        if (localStorage.getItem('theme') === 'dark' || 
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        }
    });
</script>