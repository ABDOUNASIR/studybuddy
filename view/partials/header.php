<?php 
require_once '../model/header.php';
?>

<!DOCTYPE html>
<html lang="fr" class="h-full <?php echo $theme_class; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>StudyBuddy - Plateforme d'Entraide Étudiante</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            900: '#064e3b',
                        }
                    },
                    screens: {
                        'xs': '375px',
                        'sm': '640px',
                        'md': '768px',
                        'lg': '1024px',
                        'xl': '1280px',
                        '2xl': '1536px',
                    }
                }
            }
        }
    </script>
    
   <style>
    /* Correction des problèmes de décalage et améliorations responsives */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    overflow-x: hidden;
    position: relative;
}

/* Header amélioré pour mobile */
.header-container {
    width: 100%;
    position: relative;
}

/* Empêcher le débordement horizontal */
.container {
    max-width: 100%;
    overflow: hidden;
}

/* Correction des dropdowns */
#userDropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 280px;
    max-height: 80vh;
    overflow-y: auto;
    z-index: 1000;
}

#notificationsDropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 320px;
    max-height: 80vh;
    overflow-y: auto;
    z-index: 1000;
}

/* Styles mobiles spécifiques */
@media (max-width: 640px) {
    #userDropdown {
        position: fixed !important;
        top: 70px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        right: auto !important;
        width: 90vw !important;
        max-width: 320px;
        max-height: calc(100vh - 80px) !important;
        overflow-y: auto;
    }
    
    #notificationsDropdown {
        position: fixed !important;
        top: 70px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        right: auto !important;
        width: 95vw !important;
        max-width: 400px;
        max-height: calc(100vh - 80px) !important;
        overflow-y: auto;
    }
    
    /* Empêcher le scroll du body quand dropdown est ouvert */
    body.dropdown-open {
        overflow: hidden !important;
        position: fixed;
        width: 100%;
    }
}

/* Amélioration du scroll dans les dropdowns */
#userDropdown::-webkit-scrollbar,
#notificationsDropdown::-webkit-scrollbar {
    width: 6px;
}

#userDropdown::-webkit-scrollbar-track,
#notificationsDropdown::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.dark #userDropdown::-webkit-scrollbar-track,
.dark #notificationsDropdown::-webkit-scrollbar-track {
    background: #374151;
}

#userDropdown::-webkit-scrollbar-thumb,
#notificationsDropdown::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.dark #userDropdown::-webkit-scrollbar-thumb,
.dark #notificationsDropdown::-webkit-scrollbar-thumb {
    background: #4b5563;
}

/* Support spécifique pour très petits écrans */
@media (max-width: 375px) {
    .container.mx-auto.px-3.sm\\:px-4 {
        padding-left: 12px;
        padding-right: 12px;
    }
    
    /* Réduire encore plus l'espacement */
    .flex.items-center.space-x-2.sm\\:space-x-3 > * {
        margin-right: 4px;
    }
    
    .flex.items-center.space-x-2.sm\\:space-x-3 > *:last-child {
        margin-right: 0;
    }
    
    /* Ajustement de la taille du logo */
    .bg-green-500.text-white.p-1.5.sm\\:p-2 {
        padding: 6px;
    }
}

/* Support paysage mobile */
@media (max-width: 768px) and (orientation: landscape) {
    .header-container {
        position: sticky;
        top: 0;
        z-index: 100;
        background: inherit;
    }
    
    .header-buttons {
        gap: 6px;
    }
}

/* Correction pour éviter le zoom sur iOS */
@media (max-width: 768px) {
    input, 
    select, 
    textarea, 
    button {
        font-size: 16px;
    }
    
    /* Correction des boutons touch */
    .clickable-item {
        min-height: 44px;
        min-width: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
}

/* Prévenir le débordement du texte */
.truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Amélioration de la barre de défilement */
#notificationsList::-webkit-scrollbar {
    width: 4px;
}

#notificationsList::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.dark #notificationsList::-webkit-scrollbar-track {
    background: #374151;
}

#notificationsList::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.dark #notificationsList::-webkit-scrollbar-thumb {
    background: #4b5563;
}

/* Correction pour les boutons actifs sur mobile */
.clickable-item.active {
    opacity: 0.7;
    transform: scale(0.98);
}

/* Assurer que le header reste au-dessus */
header.sticky {
    position: sticky;
    top: 0;
    z-index: 100;
}

/* Correction pour l'image de profil */
.user-avatar {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border: 2px solid transparent;
    transition: border-color 0.3s ease;
}

#userMenuButton:hover .user-avatar,
#userMenuButton:active .user-avatar {
    border-color: #10b981;
}

/* Assurer que les dropdowns ne dépassent pas de l'écran */
@media (max-width: 640px) {
    #userDropdown .p-3,
    #notificationsDropdown .p-3 {
        padding: 12px !important;
    }
    
    #userDropdown .p-1,
    #notificationsDropdown .p-1 {
        padding: 8px !important;
    }
    
    .dropdown-item {
        padding: 10px 12px !important;
    }
}
   </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- FullCalendar -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

    <!-- Inclure les fichiers CSS -->
    <link rel="stylesheet" href="../css/settings.css">

    <!-- OneSignal SDK -->
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "e6ccf1c3-e869-4e5a-8a56-d9378c52bfd3",
            });
        });
        
        // Définir l'ID utilisateur pour le tracker de session
        window.userId = <?php echo $_SESSION['user_id'] ?? 'null'; ?>;
    </script>

</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 min-h-screen flex flex-col transition-colors duration-300">
  
<!-- Header -->
<!-- Header -->
<header class="bg-white dark:bg-gray-800 shadow-lg transition-colors duration-300 sticky top-0 z-40 header-container">
    <div class="w-full px-3 sm:px-4 mx-auto" style="max-width: 100%;">
        <div class="flex justify-between items-center py-3 sm:py-4 w-full">
            <!-- Logo et Titre -->
            <div class="flex items-center flex-shrink-0" style="min-width: 0;">
                <a href="../" class="flex items-center no-underline" style="gap: 8px;">
                    <div class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0" style="max-width: 150px; overflow: hidden;">
                        <span class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white truncate block header-logo-text">
                            StudyBuddy
                        </span>
                        <div class="text-green-600 dark:text-green-400 text-xs sm:text-sm font-medium truncate" id="headerSubtitle">
                            <?php echo $isLoggedIn ? getSubtitle($user_role) : 'Entraide étudiante gratuite'; ?>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Menu Utilisateur -->
            <div class="flex items-center flex-shrink-0 header-buttons" style="gap: 8px;">
                <!-- Theme Toggle -->
                <button id="themeToggle" class="p-1.5 sm:p-2 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 rounded-lg transition-colors clickable-item flex items-center justify-center" aria-label="Changer le thème" style="width: 40px; height: 40px;">
                    <i id="themeIcon" class="fas <?php echo $theme === 2 ? 'fa-sun text-sm sm:text-base' : 'fa-moon text-sm sm:text-base'; ?>"></i>
                </button>

                <?php if ($isLoggedIn): ?>
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationsButton" class="text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 p-1.5 sm:p-2 rounded-lg transition-colors relative clickable-item flex items-center justify-center" aria-label="Notifications" style="width: 40px; height: 40px;">
                            <i class="fas fa-bell text-lg sm:text-xl"></i>
                            <?php if ($notification_count > 0): ?>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center text-[10px] sm:text-xs" id="notificationBadge" style="font-size: 10px; line-height: 1;">
                                    <?php echo $notification_count > 9 ? '9+' : $notification_count; ?>
                                </span>
                            <?php endif; ?>
                        </button>
                    </div>
                    
                    <!-- User Profile -->
                    <div class="relative">
                        <button id="userMenuButton" class="flex items-center text-left clickable-item" style="gap: 8px; padding: 4px;">
                            <img src="<?php echo htmlspecialchars($user_avatar); ?>" 
                                 alt="Profile" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full user-avatar object-cover flex-shrink-0">
                            <div class="hidden sm:block min-w-0" style="max-width: 120px;">
                                <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate" id="userName">
                                    <?php echo htmlspecialchars($user_name); ?>
                                </div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate" id="userRole">
                                    <?php echo getRoleText($user_role); ?>
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 hidden sm:block text-xs flex-shrink-0"></i>
                        </button>

                        <!-- User Dropdown Menu -->
                        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 sm:w-56 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700 user-dropdown">
                            <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
                                <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate" id="dropdownUserName">
                                    <?php echo htmlspecialchars($user_name); ?>
                                </div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate" id="dropdownUserEmail">
                                    <?php echo htmlspecialchars($user_email); ?>
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">
                                    <?php echo htmlspecialchars($user_university); ?>
                                </div>
                            </div>
                            <div class="p-1 sm:p-2">
                                <a href="profile" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-user w-4 sm:w-5"></i>
                                    <span>Mon profil</span>
                                </a>
                                <a href="settings" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-cog w-4 sm:w-5"></i>
                                    <span>Paramètres</span>
                                </a>
                                <a href="statistics" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-chart-bar w-4 sm:w-5"></i>
                                    <span>Statistiques</span>
                                </a>
                                <?php if ($user_role === 'mentor'): ?>
                                    <a href="mentor/dashboard" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-chalkboard-teacher w-4 sm:w-5"></i>
                                        <span>Tableau de bord Mentor</span>
                                    </a>
                                <?php endif; ?>
                                <?php if ($user_role === 'admin'): ?>
                                    <a href="admin/dashboard" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-shield-alt w-4 sm:w-5"></i>
                                        <span>Administration</span>
                                    </a>
                                <?php endif; ?>
                                 <?php if ($user_role === 'super_admin'): ?>
                                    <a href="super_admin/" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-shield-alt w-4 sm:w-5"></i>
                                        <span>Super Administration</span>
                                    </a>
                                <?php endif; ?>
                                <div class="border-t border-gray-200 dark:border-gray-700 mt-1 sm:mt-2 pt-1 sm:pt-2">
                                    <button id="logoutButton" class="flex items-center space-x-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg p-2 sm:p-2.5 w-full text-left transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-sign-out-alt w-4 sm:w-5"></i>
                                        <span>Déconnexion</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Boutons de connexion/inscription pour les utilisateurs non connectés -->
                    <div class="flex items-center" style="gap: 8px;">
                        <a href="auth/login" class="text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 font-medium transition-colors text-sm sm:text-base whitespace-nowrap py-2 px-2">
                            Connexion
                        </a>
                        <a href="auth/register" class="bg-green-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg font-semibold hover:bg-green-600 transition-colors shadow text-sm sm:text-base whitespace-nowrap">
                            Inscription
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<?php if ($isLoggedIn): ?>
<!-- Notifications Dropdown -->
<div  id="notificationsDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700 notification-dropdown">
    <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Notifications</h3>
            <button id="markAllRead" class="text-green-600 dark:text-green-400 text-xs sm:text-sm font-semibold">Tout marquer comme lu</button>
        </div>
    </div>
    <div class="max-h-64 sm:max-h-96 overflow-y-auto" id="notificationsList">
        <!-- Les notifications seront chargées dynamiquement -->
        <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <i class="fas fa-spinner fa-spin mb-2"></i>
            <p class="text-sm">Chargement des notifications...</p>
        </div>
    </div>
    <div class="p-3 sm:p-4 border-t border-gray-200 dark:border-gray-700 text-center">
        <a href="notifications" class="text-green-600 dark:text-green-400 font-semibold text-sm sm:text-base">Voir toutes les notifications</a>
    </div>
</div>
<?php endif; ?>


<script>
$(document).ready(function() {
    // Variables globales
    let isDropdownOpen = false;
    let isNotificationsOpen = false;

    // Theme Management
    function setTheme(theme) {
        if (theme === 2) {
            document.documentElement.classList.add('dark');
            $('#themeIcon').removeClass('fa-moon').addClass('fa-sun');
        } else {
            document.documentElement.classList.remove('dark');
            $('#themeIcon').removeClass('fa-sun').addClass('fa-moon');
        }
        
        // Sauvegarder dans les cookies
        document.cookie = `studybuddy_theme=${theme}; path=/; max-age=31536000`;
        
        // Sauvegarder dans la base de données si l'utilisateur est connecté
        <?php if ($isLoggedIn): ?>
        $.ajax({
            url: '../model/update-theme.php',
            method: 'POST',
            data: { theme: theme },
            success: function(response) {
                try {
                    const result = JSON.parse(response);
                    if (!result.success) {
                        console.warn('Erreur sauvegarde thème:', result.message);
                    }
                } catch(e) {
                    console.warn('Réponse invalide du serveur');
                }
            },
            error: function() {
                console.warn('Erreur réseau lors de la sauvegarde du thème');
            }
        });
        <?php endif; ?>
    }

    // Toggle theme
    $('#themeToggle').click(function() {
        const currentTheme = document.documentElement.classList.contains('dark') ? 2 : 1;
        const newTheme = currentTheme === 1 ? 2 : 1;
        setTheme(newTheme);
    });

    // Fonction pour gérer l'ouverture/fermeture du body scroll
    function toggleBodyScroll(open) {
        if ($(window).width() < 640) {
            if (open) {
                // Sauvegarder la position de scroll
                $('body').data('scroll-position', $(window).scrollTop());
                // Bloquer le scroll
                $('body').addClass('dropdown-open');
                // Ajouter padding pour compenser la barre de défilement disparue
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                if (scrollbarWidth > 0) {
                    $('body').css('padding-right', scrollbarWidth + 'px');
                }
            } else {
                // Restaurer le scroll
                $('body').removeClass('dropdown-open');
                $('body').css('padding-right', '');
                // Restaurer la position de scroll
                const savedPosition = $('body').data('scroll-position');
                if (savedPosition) {
                    $(window).scrollTop(savedPosition);
                }
            }
        }
    }

    // User dropdown
    $('#userMenuButton').click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const dropdown = $('#userDropdown');
        const notificationsDropdown = $('#notificationsDropdown');
        
        // Fermer notifications si ouvert
        if (isNotificationsOpen) {
            notificationsDropdown.addClass('hidden');
            isNotificationsOpen = false;
            toggleBodyScroll(false);
        }
        
        // Toggle user dropdown
        if (isDropdownOpen) {
            dropdown.addClass('hidden');
            isDropdownOpen = false;
            toggleBodyScroll(false);
        } else {
            // Ajuster la position sur mobile
            if ($(window).width() < 640) {
                dropdown.css({
                    'position': 'fixed',
                    'top': '70px',
                    'left': '50%',
                    'transform': 'translateX(-50%)',
                    'width': '90vw',
                    'max-width': '320px'
                });
            } else {
                dropdown.css({
                    'position': 'absolute',
                    'top': '100%',
                    'right': '0',
                    'left': 'auto',
                    'transform': 'none',
                    'width': '280px'
                });
            }
            
            dropdown.removeClass('hidden');
            isDropdownOpen = true;
            toggleBodyScroll(true);
        }
    });

    // Notifications dropdown
    $('#notificationsButton').click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const dropdown = $('#notificationsDropdown');
        const userDropdown = $('#userDropdown');
        
        // Fermer user dropdown si ouvert
        if (isDropdownOpen) {
            userDropdown.addClass('hidden');
            isDropdownOpen = false;
            toggleBodyScroll(false);
        }
        
        // Toggle notifications dropdown
        if (isNotificationsOpen) {
            dropdown.addClass('hidden');
            isNotificationsOpen = false;
            toggleBodyScroll(false);
        } else {
            // Ajuster la position sur mobile
            if ($(window).width() < 640) {
                dropdown.css({
                    'position': 'fixed',
                    'top': '70px',
                    'left': '50%',
                    'transform': 'translateX(-50%)',
                    'width': '95vw',
                    'max-width': '400px'
                });
            } else {
                dropdown.css({
                    'position': 'absolute',
                    'top': '100%',
                    'right': '0',
                    'left': 'auto',
                    'transform': 'none',
                    'width': '320px'
                });
            }
            
            dropdown.removeClass('hidden');
            isNotificationsOpen = true;
            toggleBodyScroll(true);
            
            // Charger les notifications si la liste est vide
            if ($('#notificationsList').children().length === 1) {
                loadNotifications();
            }
        }
    });

    // Fermer les dropdowns en cliquant à l'extérieur
    $(document).on('click touchstart', function(e) {
        // Vérifier si le clic est à l'extérieur des dropdowns et des boutons
        if (!$(e.target).closest('#userDropdown, #notificationsDropdown, #userMenuButton, #notificationsButton').length) {
            if (isDropdownOpen) {
                $('#userDropdown').addClass('hidden');
                isDropdownOpen = false;
                toggleBodyScroll(false);
            }
            if (isNotificationsOpen) {
                $('#notificationsDropdown').addClass('hidden');
                isNotificationsOpen = false;
                toggleBodyScroll(false);
            }
        }
    });

    // Empêcher la fermeture en cliquant dans le dropdown
    $('#userDropdown, #notificationsDropdown').on('click touchstart', function(e) {
        e.stopPropagation();
    });

    // Logout
    $('#logoutButton').click(function(e) {
        e.preventDefault();
        if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
            window.location.href = '../model/logout.php';
        }
    });

    // Marquer toutes les notifications comme lues
    $('#markAllRead').click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        $.ajax({
            url: '../model/mark-notification-read.php',
            method: 'POST',
            data: { user_id: <?php echo $user_id ?? 0; ?> },
            success: function(response) {
                $('#notificationBadge').addClass('hidden');
                loadNotifications();
                showNotification('Toutes les notifications ont été marquées comme lues.', 'success');
            },
            error: function() {
                showNotification('Erreur lors de la mise à jour des notifications.', 'error');
            }
        });
    });

    // Fonction pour charger les notifications
    function loadNotifications() {
        $.ajax({
            url: '../model/get-notifications.php',
            method: 'GET',
            data: { user_id: <?php echo $user_id ?? 0; ?> },
            success: function(response) {
                try {
                    const notifications = JSON.parse(response);
                    let html = '';
                    
                    if (notifications.length === 0) {
                        html = '<div class="p-4 text-center text-gray-500 dark:text-gray-400 text-sm">Aucune notification</div>';
                    } else {
                        notifications.forEach(notification => {
                            const timeAgo = getTimeAgo(notification.created_at);
                            const isRead = notification.is_read ? 'opacity-75' : 'bg-blue-50 dark:bg-gray-700';
                            const icon = getNotificationIcon(notification.type);
                            
                            html += `
                                <div class="notification-item p-3 border-b border-gray-200 dark:border-gray-700 ${isRead}" data-id="${notification.id}">
                                    <div class="flex items-start space-x-2">
                                        <div class="text-green-600 dark:text-green-400 mt-0.5 flex-shrink-0">
                                            ${icon}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-gray-800 dark:text-white text-sm truncate">${notification.title}</h4>
                                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">${notification.message}</p>
                                            <div class="flex justify-between items-center mt-2">
                                                <span class="text-xs text-gray-500 dark:text-gray-400">${timeAgo}</span>
                                                ${!notification.is_read ? '<span class="inline-block w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></span>' : ''}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    
                    $('#notificationsList').html(html);
                    
                    // Ajouter le clic sur les notifications
                    $('.notification-item').off('click').on('click', function() {
                        const notificationId = $(this).data('id');
                        markNotificationAsRead(notificationId);
                    });
                } catch(e) {
                    console.error('Erreur parsing notifications:', e);
                    $('#notificationsList').html('<div class="p-4 text-center text-red-500 text-sm">Erreur de chargement des notifications</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX notifications:', error);
                $('#notificationsList').html('<div class="p-4 text-center text-red-500 text-sm">Erreur de connexion au serveur</div>');
            }
        });
    }

    // Fonction pour marquer une notification comme lue
    function markNotificationAsRead(notificationId) {
        $.ajax({
            url: '../model/mark-notification-read.php',
            method: 'POST',
            data: { notification_id: notificationId },
            success: function() {
                // Mettre à jour le compteur
                const badge = $('#notificationBadge');
                if (badge.length) {
                    const currentCount = parseInt(badge.text());
                    if (currentCount > 1) {
                        badge.text(currentCount - 1);
                    } else {
                        badge.addClass('hidden');
                    }
                }
                
                // Mettre à jour l'affichage de la notification
                const notificationItem = $(`.notification-item[data-id="${notificationId}"]`);
                notificationItem.removeClass('bg-blue-50 dark:bg-gray-700');
                notificationItem.find('.rounded-full').remove();
            }
        });
    }

    // Fonction utilitaire pour le format "il y a X temps"
    function getTimeAgo(timestamp) {
        const now = new Date();
        const past = new Date(timestamp);
        const seconds = Math.floor((now - past) / 1000);
        
        if (seconds < 60) return 'À l\'instant';
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return `Il y a ${minutes} min`;
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return `Il y a ${hours} h`;
        const days = Math.floor(hours / 24);
        if (days < 7) return `Il y a ${days} j`;
        return past.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
    }

    // Fonction pour obtenir l'icône selon le type de notification
    function getNotificationIcon(type) {
        const icons = {
            'booking_request': '<i class="fas fa-calendar-plus text-xs sm:text-sm"></i>',
            'booking_confirmed': '<i class="fas fa-check-circle text-xs sm:text-sm"></i>',
            'booking_cancelled': '<i class="fas fa-times-circle text-xs sm:text-sm"></i>',
            'message_received': '<i class="fas fa-envelope text-xs sm:text-sm"></i>',
            'review_received': '<i class="fas fa-star text-xs sm:text-sm"></i>',
            'badge_earned': '<i class="fas fa-award text-xs sm:text-sm"></i>',
            'mentor_validated': '<i class="fas fa-user-check text-xs sm:text-sm"></i>',
            'reminder': '<i class="fas fa-bell text-xs sm:text-sm"></i>',
            'system': '<i class="fas fa-info-circle text-xs sm:text-sm"></i>'
        };
        return icons[type] || '<i class="fas fa-bell text-xs sm:text-sm"></i>';
    }

    // Fonction pour afficher des notifications temporaires
    function showNotification(message, type = 'info') {
        const bgColor = type === 'success' ? 'bg-green-500' : 
                       type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        const icon = type === 'success' ? 'fa-check-circle' : 
                    type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle';
        
        const notification = $(`
            <div class="fixed top-4 right-4 ${bgColor} text-white px-4 py-2 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform max-w-[calc(100vw-40px)]">
                <div class="flex items-center space-x-2">
                    <i class="fas ${icon}"></i>
                    <span class="text-sm truncate">${message}</span>
                </div>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.removeClass('translate-x-full');
        }, 100);
        
        setTimeout(() => {
            notification.addClass('translate-x-full');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Gestion du redimensionnement
    let resizeTimer;
    $(window).resize(function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            // Fermer les dropdowns et restaurer le scroll
            if (isDropdownOpen) {
                $('#userDropdown').addClass('hidden');
                isDropdownOpen = false;
            }
            if (isNotificationsOpen) {
                $('#notificationsDropdown').addClass('hidden');
                isNotificationsOpen = false;
            }
            toggleBodyScroll(false);
        }, 250);
    });

    // Support tactile amélioré
    if ('ontouchstart' in window) {
        // Ajouter un délai pour éviter les fermetures accidentelles
        $('.clickable-item').on('touchstart', function(e) {
            e.stopPropagation();
            $(this).addClass('active');
            setTimeout(() => {
                $(this).removeClass('active');
            }, 300);
        });
    }

    // Empêcher les comportements par défaut problématiques
    $('a[href="#"]').click(function(e) {
        e.preventDefault();
    });
    
    // Initialiser les états
    isDropdownOpen = false;
    isNotificationsOpen = false;
});
</script>