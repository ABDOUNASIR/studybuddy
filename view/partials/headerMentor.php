<?php 
require_once '../../model/headerMentor.php';
?>

<!DOCTYPE html>
<html lang="fr" class="h-full <?php echo $theme_class; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="StudyBuddy - Plateforme d'entraide étudiante gratuite pour mentor">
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
    .sidebar {
        transition: all 0.3s ease;
    }

    .mentor-card,
    .session-card {
        transition: all 0.3s ease;
    }

    .mentor-card:hover,
    .session-card:hover {
        transform: translateY(-2px);
    }

    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* Sidebar mobile */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        /* Optimisations header mobile */
        .header-container {
            padding-left: 12px;
            padding-right: 12px;
        }

        .header-logo-text {
            display: none;
        }
    }

    /* Optimisations pour très petits écrans */
    @media (max-width: 480px) {
        .fc-event {
            font-size: 10px;
            padding: 2px 4px;
        }

        .user-dropdown {
            width: calc(100vw - 40px);
            right: 10px !important;
            left: auto !important;
            transform: none !important;
        }

        .notification-dropdown {
            width: calc(100vw - 40px);
            right: 10px !important;
        }
    }

    @media (max-width: 375px) {
        .header-buttons {
            gap: 8px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
        }

        .theme-toggle,
        .notifications-button {
            padding: 6px !important;
        }
    }

    /* Support dark mode */
    .dark .fc-theme-standard td,
    .dark .fc-theme-standard th {
        border-color: #374151;
    }

    .dark .fc-theme-standard .fc-scrollgrid {
        border-color: #374151;
    }

    /* Animation notifications */
    .notification-dot {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    /* Optimisations tactiles */
    @media (hover: none) and (pointer: coarse) {
        .clickable-item {
            min-height: 44px;
            min-width: 44px;
        }

        .dropdown-item {
            padding: 12px 16px;
        }
    }

    /* Support paysage mobile */
    @media (max-height: 480px) and (orientation: landscape) {
        .header-container {
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
        }
    }

    /* Prévention zoom sur inputs mobiles */
    @media (max-width: 768px) {

        input,
        select,
        textarea {
            font-size: 16px !important;
        }
    }

    /* Optimisations pour écrans très larges */
    @media (min-width: 1536px) {
        .container {
            max-width: 1280px;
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
    <link rel="stylesheet" href="../../css/settings.css">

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

    // Détection responsive
    window.isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    window.isTablet = /iPad|Android(?!.*Mobile)|Tablet|Silk/i.test(navigator.userAgent);
    </script>
</head>

<body class="font-sans bg-gray-50 dark:bg-gray-900 min-h-screen flex flex-col transition-colors duration-300">

    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-lg transition-colors duration-300 sticky top-0 z-40">
        <div class="container mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center py-3 sm:py-4">
                <!-- Logo et Titre -->
                <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                    <a href="../../" class="flex items-center space-x-2 sm:space-x-3">
                        <div class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg flex-shrink-0">
                            <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white truncate block">
                                StudyBuddy
                            </span>
                            <div class="text-green-600 dark:text-green-400 text-xs sm:text-sm font-medium truncate"
                                id="headerSubtitle">
                                <?php echo $isLoggedIn ? getSubtitle($user_role) : 'Entraide étudiante gratuite'; ?>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Menu Utilisateur -->
                <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0 header-buttons">
                    <!-- Theme Toggle -->
                    <button id="themeToggle"
                        class="p-1.5 sm:p-2 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 rounded-lg transition-colors clickable-item theme-toggle"
                        aria-label="Changer le thème">
                        <i id="themeIcon"
                            class="fas <?php echo $theme === 2 ? 'fa-sun text-sm sm:text-base' : 'fa-moon text-sm sm:text-base'; ?>"></i>
                    </button>

                    <?php if ($isLoggedIn): ?>
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationsButton"
                            class="text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 p-1.5 sm:p-2 rounded-lg transition-colors relative clickable-item notifications-button"
                            aria-label="Notifications">
                            <i class="fas fa-bell text-lg sm:text-xl"></i>
                            <?php if ($notification_count > 0): ?>
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 text-xs flex items-center justify-center text-[10px] sm:text-xs"
                                id="notificationBadge">
                                <?php echo $notification_count > 9 ? '9+' : $notification_count; ?>
                            </span>
                            <?php endif; ?>
                        </button>
                    </div>

                    <!-- User Profile -->
                    <div class="relative">
                        <button id="userMenuButton"
                            class="flex items-center space-x-2 sm:space-x-3 text-left clickable-item">
                            <img src="../<?php echo htmlspecialchars($user_avatar); ?>" alt="Profile"
                                class="w-8 h-8 sm:w-10 sm:h-10 rounded-full user-avatar object-cover">
                            <div class="hidden sm:block min-w-0">
                                <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate max-w-[120px]"
                                    id="userName">
                                    <?php echo htmlspecialchars($user_name); ?>
                                </div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate" id="userRole">
                                    <?php echo getRoleText($user_role); ?>
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 hidden sm:block text-xs"></i>
                        </button>

                        <!-- User Dropdown Menu -->
                        <div id="userDropdown"
                            class="hidden absolute right-0 mt-2 w-48 sm:w-56 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700 user-dropdown">
                            <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
                                <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate"
                                    id="dropdownUserName">
                                    <?php echo htmlspecialchars($user_name); ?>
                                </div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate"
                                    id="dropdownUserEmail">
                                    <?php echo htmlspecialchars($user_email); ?>
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">
                                    <?php echo htmlspecialchars($user_university); ?>
                                </div>
                            </div>
                            <div class="p-1 sm:p-2">
                                <a href="profile"
                                    class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-user w-4 sm:w-5"></i>
                                    <span>Mon profil</span>
                                </a>
                                <a href="settings"
                                    class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-cog w-4 sm:w-5"></i>
                                    <span>Paramètres</span>
                                </a>
                                <a href="statistics"
                                    class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-chart-bar w-4 sm:w-5"></i>
                                    <span>Statistiques</span>
                                </a>
                                <?php if ($user_role === 'mentor'): ?>
                                <a href="mentor-dashboard"
                                    class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-chalkboard-teacher w-4 sm:w-5"></i>
                                    <span>Tableau de bord Mentor</span>
                                </a>
                                <?php endif; ?>
                                <?php if ($user_role === 'admin'): ?>
                                <a href="../../view/admin/"
                                    class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                    <i class="fas fa-shield-alt w-4 sm:w-5"></i>
                                    <span>Administration</span>
                                </a>
                                <?php endif; ?>
                                                                 <?php if ($user_role === 'super_admin'): ?>
                                    <a href="../../view/super_admin/"
                                        class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg p-2 sm:p-2.5 transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-shield-alt w-4 sm:w-5"></i>
                                        <span>Super Administration</span>
                                    </a>
                                <?php endif; ?>
                                <div class="border-t border-gray-200 dark:border-gray-700 mt-1 sm:mt-2 pt-1 sm:pt-2">
                                    <button id="logoutButton"
                                        class="flex items-center space-x-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg p-2 sm:p-2.5 w-full text-left transition-colors dropdown-item text-sm sm:text-base">
                                        <i class="fas fa-sign-out-alt w-4 sm:w-5"></i>
                                        <span>Déconnexion</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <!-- Boutons de connexion/inscription pour les utilisateurs non connectés -->
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <a href="../auth/login"
                            class="text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 font-medium transition-colors text-sm sm:text-base whitespace-nowrap">
                            Connexion
                        </a>
                        <a href="../auth/register"
                            class="bg-green-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg font-semibold hover:bg-green-600 transition-colors shadow text-sm sm:text-base whitespace-nowrap">
                            Inscription
                        </a>
                    </div>
                    <?php endif; ?>

                    <!-- Mobile Menu Button (optionnel pour sidebar) -->
                    <!-- <button id="mobileMenuButton" class="lg:hidden text-gray-600 dark:text-gray-300 clickable-item ml-2">
                    <i class="fas fa-bars text-lg"></i>
                </button> -->
                </div>
            </div>
        </div>
    </header>

    <?php if ($isLoggedIn): ?>
    <!-- Notifications Dropdown -->
    <div id="notificationsDropdown"
        class="hidden absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700 notification-dropdown">
        <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Notifications</h3>
                <button id="markAllRead"
                    class="text-green-600 dark:text-green-400 text-xs sm:text-sm font-semibold">Tout marquer comme
                    lu</button>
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
            <a href="notifications" class="text-green-600 dark:text-green-400 font-semibold text-sm sm:text-base">Voir
                toutes les notifications</a>
        </div>
    </div>
    <?php endif; ?>


    <script>
    $(document).ready(function() {
        // Theme Management
        function setTheme(theme) {
            if (theme === 2) {
                document.documentElement.classList.add('dark');
                $('#themeIcon').removeClass('fa-moon').addClass('fa-sun');
                $('.dark\\:hidden').addClass('hidden');
                $('.dark\\:block').removeClass('hidden');
            } else {
                document.documentElement.classList.remove('dark');
                $('#themeIcon').removeClass('fa-sun').addClass('fa-moon');
                $('.dark\\:hidden').removeClass('hidden');
                $('.dark\\:block').addClass('hidden');
            }

            // Sauvegarder dans les cookies
            document.cookie = `studybuddy_theme=${theme}; path=/; max-age=31536000`;

            // Sauvegarder dans la base de données si l'utilisateur est connecté
            <?php if ($isLoggedIn): ?>
            $.ajax({
                url: '../../model/update-theme.php',
                method: 'POST',
                data: {
                    theme: theme
                },
                success: function(response) {
                    try {
                        const result = JSON.parse(response);
                        if (!result.success) {
                            console.warn('Erreur sauvegarde thème:', result.message);
                        }
                    } catch (e) {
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

        // User dropdown responsive
        $('#userMenuButton').click(function(e) {
            e.stopPropagation();
            const dropdown = $('#userDropdown');
            const isHidden = dropdown.hasClass('hidden');

            // Fermer les autres dropdowns
            $('#notificationsDropdown').addClass('hidden');

            if (isHidden) {
                // Ajustement responsive
                if (window.innerWidth < 480) {
                    dropdown.css({
                        'right': '10px',
                        'left': 'auto',
                        'transform': 'none',
                        'width': 'calc(100vw - 40px)'
                    });
                } else {
                    dropdown.css({
                        'right': '0',
                        'left': 'auto',
                        'transform': 'none',
                        'width': ''
                    });
                }

                dropdown.removeClass('hidden');
            } else {
                dropdown.addClass('hidden');
            }
        });

        // Notifications dropdown responsive
        $('#notificationsButton').click(function(e) {
            e.stopPropagation();
            const dropdown = $('#notificationsDropdown');
            const isHidden = dropdown.hasClass('hidden');

            // Fermer les autres dropdowns
            $('#userDropdown').addClass('hidden');

            if (isHidden) {
                // Ajustement responsive
                if (window.innerWidth < 480) {
                    dropdown.css('width', 'calc(100vw - 40px)');
                }

                dropdown.removeClass('hidden');

                // Charger les notifications si la liste est vide
                if ($('#notificationsList').children().length === 1) {
                    loadNotifications();
                }
            } else {
                dropdown.addClass('hidden');
            }
        });

        // Close dropdowns when clicking outside
        $(document).click(function() {
            $('#userDropdown').addClass('hidden');
            $('#notificationsDropdown').addClass('hidden');
        });

        // Prévenir la fermeture au clic dans le dropdown
        $('#userDropdown, #notificationsDropdown').click(function(e) {
            e.stopPropagation();
        });

        // Logout
        $('#logoutButton').click(function() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.href = '../../model/logout.php';
            }
        });

        // Marquer toutes les notifications comme lues
        $('#markAllRead').click(function() {
            $.ajax({
                url: '../../model/mark-notification-read.php',
                method: 'POST',
                data: {
                    user_id: <?php echo $user_id ?? 0; ?>
                },
                success: function(response) {
                    $('#notificationBadge').addClass('hidden');
                    loadNotifications();
                    showNotification(
                        'Toutes les notifications ont été marquées comme lues.',
                        'success');
                },
                error: function() {
                    showNotification('Erreur lors de la mise à jour des notifications.',
                        'error');
                }
            });
        });

        // Fonction pour charger les notifications
        function loadNotifications() {
            $.ajax({
                url: '../../model/get-notifications.php',
                method: 'GET',
                data: {
                    user_id: <?php echo $user_id ?? 0; ?>
                },
                success: function(response) {
                    try {
                        const notifications = JSON.parse(response);
                        let html = '';

                        if (notifications.length === 0) {
                            html =
                                '<div class="p-4 text-center text-gray-500 dark:text-gray-400 text-sm">Aucune notification</div>';
                        } else {
                            notifications.forEach(notification => {
                                const timeAgo = getTimeAgo(notification.created_at);
                                const isRead = notification.is_read ? 'opacity-75' :
                                    'bg-blue-50 dark:bg-gray-700';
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
                        $('.notification-item').click(function() {
                            const notificationId = $(this).data('id');
                            markNotificationAsRead(notificationId);
                        });
                    } catch (e) {
                        $('#notificationsList').html(
                            '<div class="p-4 text-center text-red-500 text-sm">Erreur de chargement des notifications</div>'
                            );
                    }
                },
                error: function() {
                    $('#notificationsList').html(
                        '<div class="p-4 text-center text-red-500 text-sm">Erreur de connexion au serveur</div>'
                        );
                }
            });
        }

        // Fonction pour marquer une notification comme lue
        function markNotificationAsRead(notificationId) {
            $.ajax({
                url: '../../model/mark-notification-read.php',
                method: 'POST',
                data: {
                    notification_id: notificationId
                },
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
                    $(`.notification-item[data-id="${notificationId}"]`).removeClass(
                        'bg-blue-50 dark:bg-gray-700');
                    $(`.notification-item[data-id="${notificationId}"] .rounded-full`).remove();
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
            return past.toLocaleDateString('fr-FR', {
                day: 'numeric',
                month: 'short'
            });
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

        // Charger les notifications au chargement de la page si l'utilisateur est connecté
        <?php if ($isLoggedIn): ?>
        // Vérifier périodiquement les nouvelles notifications (toutes les 2 minutes)
        setInterval(function() {
            if ($('#notificationsDropdown').hasClass('hidden')) {
                checkNewNotifications();
            }
        }, 120000);

        function checkNewNotifications() {
            $.ajax({
                url: '../../model/check-new-notifications.php',
                method: 'GET',
                data: {
                    user_id: <?php echo $user_id; ?>
                },
                success: function(response) {
                    try {
                        const count = parseInt(response);
                        if (count > 0) {
                            const badge = $('#notificationBadge');
                            const currentCount = parseInt(badge.text() || 0);
                            badge.text(currentCount + count).removeClass('hidden');

                            // Animation du badge
                            badge.addClass('notification-dot');
                            setTimeout(() => {
                                badge.removeClass('notification-dot');
                            }, 2000);
                        }
                    } catch (e) {
                        console.warn('Erreur parsing notifications');
                    }
                },
                error: function() {
                    console.warn('Erreur vérification notifications');
                }
            });
        }
        <?php endif; ?>

        // Gestion du redimensionnement de la fenêtre
        let resizeTimer;
        $(window).resize(function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                // Fermer les dropdowns lors du redimensionnement
                $('#userDropdown, #notificationsDropdown').addClass('hidden');
            }, 250);
        });

        // Support tactile amélioré
        if ('ontouchstart' in window) {
            // Ajouter un délai pour éviter les fermetures accidentelles
            $('.clickable-item').on('touchstart', function(e) {
                e.stopPropagation();
            });
        }
    });
    </script>