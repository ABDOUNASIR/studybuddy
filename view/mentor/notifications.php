<!-- Header -->
<?php include '../partials/headerMentor.php' ?>

<div class="flex flex-1 min-h-screen overflow-hidden">
    <!-- Sidebar -->
    <?php include 'partials/sidebar.php' ?>

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8 overflow-y-auto h-screen">
        <div class="max-w-4xl mx-auto">

            <!-- En-tête de page -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 md:mb-8 gap-4">
                <div class="text-center md:text-left">
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800 dark:text-white">Notifications</h1>
                    <p class="text-sm md:text-base text-gray-600 dark:text-gray-400 mt-1">Restez informé de vos sessions et activités</p>
                </div>
                <div class="flex space-x-2 md:space-x-3 w-full md:w-auto">
                    <button id="btnMarkAllRead" class="flex-1 md:flex-none bg-white dark:bg-gray-800 text-primary-600 border border-primary-600 px-3 md:px-4 py-2 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition-colors text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-check-double mr-2"></i>
                        <span class="hidden xs:inline">Tout marquer comme lu</span>
                        <span class="xs:hidden">Tout marquer</span>
                    </button>
                </div>
            </div>

            <!-- Filtres -->
            <div class="flex space-x-2 md:space-x-4 mb-4 md:mb-6 border-b border-gray-200 dark:border-gray-700 pb-2 overflow-x-auto custom-scrollbar">
                <button class="filter-btn active text-primary-600 border-b-2 border-primary-600 pb-2 font-medium text-sm md:text-base whitespace-nowrap px-2" data-filter="all">Toutes</button>
                <button class="filter-btn text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 pb-2 font-medium text-sm md:text-base whitespace-nowrap px-2" data-filter="unread">Non lues</button>
            </div>

            <!-- Liste des notifications -->
            <div id="notificationsContainer" class="space-y-3 md:space-y-4">
                <!-- Loader -->
                <div class="text-center py-8 md:py-10 text-gray-500">
                    <i class="fas fa-spinner fa-spin text-xl md:text-2xl mb-3"></i>
                    <p class="text-sm md:text-base">Chargement des notifications...</p>
                </div>
            </div>

            <!-- État vide (caché par défaut) -->
            <div id="emptyState" class="hidden flex flex-col items-center justify-center py-12 md:py-16 text-center bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl shadow-sm mx-2 md:mx-0">
                <div class="bg-gray-100 dark:bg-gray-700 rounded-full p-5 md:p-6 mb-4">
                    <i class="far fa-bell-slash text-3xl md:text-4xl text-gray-400"></i>
                </div>
                <h3 class="text-lg md:text-xl font-semibold text-gray-800 dark:text-white mb-2 px-4">Aucune notification</h3>
                <p class="text-sm md:text-base text-gray-500 dark:text-gray-400 max-w-sm px-4">Vous êtes à jour ! Revenez plus tard pour voir vos nouvelles activités.</p>
            </div>

        </div>
    </main>
</div>

<!-- Custom CSS pour le responsive -->
<style>
    /* Custom Scrollbar pour les filtres mobiles */
    .custom-scrollbar {
        scrollbar-width: thin;
        scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
    }

    .custom-scrollbar::-webkit-scrollbar {
        height: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(156, 163, 175, 0.5);
        border-radius: 4px;
    }

    /* Breakpoints personnalisés pour mobile */
    @media (max-width: 640px) {
        .xs\\:hidden {
            display: none;
        }

        .xs\\:inline {
            display: inline;
        }
    }

    @media (max-width: 480px) {
        .notification-item {
            margin-left: -8px;
            margin-right: -8px;
            border-radius: 12px;
        }
    }

    /* Améliorations responsive spécifiques */
    @media (max-width: 768px) {
        main {
            padding-left: 12px;
            padding-right: 12px;
        }

        .max-w-4xl {
            width: 100%;
        }
    }

    /* Support tactile amélioré */
    @media (hover: none) and (pointer: coarse) {

        .btn-mark-read,
        .btn-delete,
        .filter-btn {
            min-height: 44px;
            min-width: 44px;
        }

        .notification-item {
            padding: 16px 12px;
        }
    }

    /* Animation pour les nouveaux éléments */
    .notification-item {
        animation: fadeInUp 0.3s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Style pour les notifications non lues sur mobile */
    @media (max-width: 768px) {
        .notification-item:not(.opacity-75) {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
    }

    /* Optimisation de l'espace sur petits écrans */
    @media (max-width: 375px) {
        .flex.items-start.gap-4 {
            gap: 12px;
        }

        .w-12.h-12 {
            width: 40px;
            height: 40px;
        }

        .text-base {
            font-size: 15px;
        }

        .text-sm {
            font-size: 13px;
        }

        .text-xs {
            font-size: 11px;
        }
    }

    /* Amélioration de l'affichage des dates sur mobile */
    @media (max-width: 640px) {
        .notification-item .whitespace-nowrap {
            font-size: 11px;
        }

        .notification-item .pr-8 {
            padding-right: 4px;
        }
    }

    /* Support du dark mode mobile */
    @media (max-width: 768px) {
        .dark .notification-item {
            border-color: rgba(75, 85, 99, 0.5);
        }

        .dark .notification-item:hover {
            background-color: rgba(31, 41, 55, 0.8);
        }
    }

    /* Correction du z-index pour mobile */
    @media (max-width: 768px) {
        .btn-delete {
            opacity: 1 !important;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dark .btn-delete {
            background: rgba(31, 41, 55, 0.9);
        }
    }

    /* Amélioration des transitions pour mobile */
    @media (max-width: 768px) {
        .notification-item {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
    }
</style>

<script>
    $(document).ready(function() {

        class NotificationsPage {
            constructor() {
                this.apiUrl = '../../model/api_notifications.php';
                this.notifications = [];
                this.currentFilter = 'all';
                this.init();
                this.setupResponsive();
            }

            init() {
                this.loadNotifications();
                this.bindEvents();
            }

            // Configuration responsive
            setupResponsive() {
                // Ajuster les marges sur mobile
                if (window.innerWidth < 768) {
                    $('main').addClass('px-3');
                }

                // Redimensionnement
                $(window).on('resize', this.handleResize.bind(this));
            }

            handleResize() {
                // Réajuster si nécessaire
                if (window.innerWidth < 768) {
                    $('main').addClass('px-3');
                } else {
                    $('main').removeClass('px-3');
                }
            }

            // Charger les données depuis l'API
            loadNotifications() {
                fetch(this.apiUrl)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.notifications = data.notifications;
                            this.render();
                            this.updateBadge(data.unread_count);
                        }
                    })
                    .catch(err => console.error('Erreur API:', err));
            }

            // Afficher la liste
            render() {
                const container = $('#notificationsContainer');
                const emptyState = $('#emptyState');
                container.empty();

                // Filtrage local
                let filtered = this.notifications;
                if (this.currentFilter === 'unread') {
                    filtered = this.notifications.filter(n => n.is_read == 0);
                }

                if (filtered.length === 0) {
                    container.addClass('hidden');
                    emptyState.removeClass('hidden');
                    return;
                }

                container.removeClass('hidden');
                emptyState.addClass('hidden');

                filtered.forEach(notif => {
                    const isRead = notif.is_read == 1;
                    const bgColor = isRead ? 'bg-white dark:bg-gray-800 opacity-75' : 'bg-white dark:bg-gray-800 border-l-4 border-primary-500 shadow-md';
                    const iconData = this.getIconByType(notif.type);

                    // Format date adaptatif selon la taille d'écran
                    const date = this.formatDate(notif.created_at);

                    // Adapter le contenu pour mobile
                    const isMobile = window.innerWidth < 768;
                    const title = isMobile && notif.title.length > 50 ? notif.title.substring(0, 50) + '...' : notif.title;
                    const message = isMobile && notif.message.length > 80 ? notif.message.substring(0, 80) + '...' : notif.message;

                    const html = `
                        <div class="notification-item group relative p-4 md:p-5 rounded-xl transition-all duration-200 ${bgColor} hover:shadow-lg border border-gray-100 dark:border-gray-700" data-id="${notif.id}">
                            <div class="flex items-start gap-3 md:gap-4">
                                <!-- Icone -->
                                <div class="flex-shrink-0 w-10 h-10 md:w-12 md:h-12 rounded-full ${iconData.bg} flex items-center justify-center text-white">
                                    <i class="fas ${iconData.icon} text-base md:text-lg"></i>
                                </div>
                                
                                <!-- Contenu -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start flex-col md:flex-row gap-1 md:gap-2">
                                        <h3 class="text-sm md:text-base font-semibold text-gray-900 dark:text-white md:pr-8 leading-tight">
                                            ${title}
                                        </h3>
                                        <span class="text-xs text-gray-500 whitespace-nowrap">${date}</span>
                                    </div>
                                    <p class="text-xs md:text-sm text-gray-600 dark:text-gray-300 mt-1 mb-2 leading-relaxed">
                                        ${message}
                                    </p>
                                    
                                    <!-- Actions rapides -->
                                    <div class="flex flex-wrap items-center gap-2 md:gap-3 mt-2 md:mt-3">
                                        ${notif.action_url ? `
                                            <a href="${notif.action_url}" class="text-xs md:text-sm font-medium text-primary-600 hover:text-primary-700 hover:underline flex items-center gap-1">
                                                <i class="fas fa-external-link-alt text-xs"></i>
                                                <span>${isMobile ? 'Détails' : 'Voir les détails'}</span>
                                            </a>
                                        ` : ''}
                                        
                                        ${!isRead ? `
                                            <button class="btn-mark-read text-xs text-gray-500 hover:text-primary-600 flex items-center gap-1 transition-colors bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-md">
                                                <i class="fas fa-check text-xs"></i> 
                                                <span>${isMobile ? 'Lu' : 'Marquer comme lu'}</span>
                                            </button>
                                        ` : ''}
                                    </div>
                                </div>

                                <!-- Bouton Supprimer -->
                                <button class="btn-delete absolute top-3 md:top-4 right-3 md:right-4 text-gray-400 hover:text-red-500 ${isMobile ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'} transition-opacity p-1 md:p-1.5 bg-white dark:bg-gray-800 rounded-full shadow-sm" title="Supprimer">
                                    <i class="fas fa-trash-alt text-sm md:text-base"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            // Format de date adaptatif
            formatDate(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const diffTime = Math.abs(now - date);
                const diffHours = Math.floor(diffTime / (1000 * 60 * 60));
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                const isMobile = window.innerWidth < 768;

                if (diffHours < 1) {
                    return 'À l\'instant';
                } else if (diffHours < 24) {
                    return `Il y a ${diffHours}h`;
                } else if (diffDays === 1) {
                    return 'Hier';
                } else if (diffDays < 7) {
                    return `Il y a ${diffDays}j`;
                } else if (isMobile) {
                    return date.toLocaleDateString('fr-FR', {
                        day: 'numeric',
                        month: 'short'
                    });
                } else {
                    return date.toLocaleDateString('fr-FR', {
                        day: 'numeric',
                        month: 'long',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }
            }

            // Helper pour les icônes selon le type (ENUM SQL)
            getIconByType(type) {
                const map = {
                    'booking_request': {
                        icon: 'fa-calendar-plus',
                        bg: 'bg-blue-500'
                    },
                    'booking_confirmed': {
                        icon: 'fa-check-circle',
                        bg: 'bg-green-500'
                    },
                    'booking_cancelled': {
                        icon: 'fa-calendar-times',
                        bg: 'bg-red-500'
                    },
                    'message_received': {
                        icon: 'fa-envelope',
                        bg: 'bg-purple-500'
                    },
                    'review_received': {
                        icon: 'fa-star',
                        bg: 'bg-yellow-500'
                    },
                    'badge_earned': {
                        icon: 'fa-medal',
                        bg: 'bg-orange-500'
                    },
                    'mentor_validated': {
                        icon: 'fa-user-check',
                        bg: 'bg-teal-500'
                    },
                    'reminder': {
                        icon: 'fa-clock',
                        bg: 'bg-indigo-500'
                    },
                    'system': {
                        icon: 'fa-info-circle',
                        bg: 'bg-gray-500'
                    }
                };
                return map[type] || {
                    icon: 'fa-bell',
                    bg: 'bg-gray-500'
                };
            }

            updateBadge(count) {
                // Mettre à jour le badge dans le header si présent
                const badge = $('#notificationBadge');
                if (badge.length) {
                    if (count > 0) {
                        badge.text(count > 99 ? '99+' : count);
                        badge.removeClass('hidden');
                        // Adapter l'affichage du badge sur mobile
                        if (window.innerWidth < 768 && count > 9) {
                            badge.addClass('text-xs px-1.5');
                        }
                    } else {
                        badge.addClass('hidden');
                    }
                }
            }

            // Appels API pour les actions (POST)
            sendAction(action, id = null) {
                return fetch(this.apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: action,
                        id: id
                    })
                }).then(res => res.json());
            }

            bindEvents() {
                const self = this;

                // Filtres
                $('.filter-btn').click(function() {
                    $('.filter-btn').removeClass('active text-primary-600 border-b-2 border-primary-600').addClass('text-gray-500');
                    $(this).addClass('active text-primary-600 border-b-2 border-primary-600').removeClass('text-gray-500');
                    self.currentFilter = $(this).data('filter');
                    self.render();
                });

                // Tout marquer comme lu
                $('#btnMarkAllRead').click(function() {
                    const btn = $(this);
                    const originalText = btn.html();
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> <span class="hidden xs:inline">Traitement...</span><span class="xs:hidden">Attendez</span>');

                    self.sendAction('mark_all_read').then(res => {
                        if (res.success) {
                            self.notifications.forEach(n => n.is_read = 1);
                            self.render();
                            // Feedback visuel
                            btn.addClass('bg-green-50 text-green-600 border-green-600');
                            setTimeout(() => {
                                btn.removeClass('bg-green-50 text-green-600 border-green-600');
                            }, 2000);
                        }
                        btn.prop('disabled', false).html(originalText);
                    }).catch(() => {
                        btn.prop('disabled', false).html(originalText);
                    });
                });

                // Marquer un seul comme lu
                $(document).on('click', '.btn-mark-read', function(e) {
                    e.stopPropagation();
                    const item = $(this).closest('.notification-item');
                    const id = item.data('id');

                    // Feedback immédiat
                    item.addClass('opacity-75');
                    $(this).hide();

                    self.sendAction('mark_read', id).then(res => {
                        if (res.success) {
                            // Mettre à jour localement
                            const notif = self.notifications.find(n => n.id == id);
                            if (notif) notif.is_read = 1;

                            // Si filtre "non lues" actif, retirer de la vue
                            if (self.currentFilter === 'unread') {
                                item.fadeOut(300, function() {
                                    self.render();
                                });
                            }
                        }
                    });
                });

                // Supprimer
                $(document).on('click', '.btn-delete', function(e) {
                    e.stopPropagation();

                    // Confirmation adaptative
                    const confirmMessage = window.innerWidth < 768 ?
                        'Supprimer ?' :
                        'Supprimer cette notification ?';

                    if (!confirm(confirmMessage)) return;

                    const item = $(this).closest('.notification-item');
                    const id = item.data('id');

                    // Animation de suppression
                    item.css({
                        'transform': 'translateX(100px)',
                        'opacity': '0'
                    });

                    setTimeout(() => {
                        self.sendAction('delete', id).then(res => {
                            if (res.success) {
                                self.notifications = self.notifications.filter(n => n.id != id);
                                self.render();
                            }
                        });
                    }, 300);
                });

                // Clic sur toute la notification (pour mobile)
                $(document).on('click', '.notification-item', function(e) {
                    // Ne pas déclencher si on clique sur un bouton
                    if ($(e.target).is('button, a, .btn-mark-read, .btn-delete') ||
                        $(e.target).closest('button, a, .btn-mark-read, .btn-delete').length) {
                        return;
                    }

                    const id = $(this).data('id');
                    const notif = self.notifications.find(n => n.id == id);

                    // Si non lue, la marquer comme lue
                    if (notif && notif.is_read == 0) {
                        self.sendAction('mark_read', id).then(res => {
                            if (res.success) {
                                notif.is_read = 1;
                                self.render();
                            }
                        });
                    }

                    // Si action_url existe, naviguer
                    if (notif && notif.action_url) {
                        window.location.href = notif.action_url;
                    }
                });

                // Pull to refresh (simplifié pour mobile)
                let touchStartY = 0;
                let touchEndY = 0;

                $(document).on('touchstart', '#notificationsContainer', function(e) {
                    touchStartY = e.originalEvent.touches[0].clientY;
                });

                $(document).on('touchend', '#notificationsContainer', function(e) {
                    touchEndY = e.originalEvent.changedTouches[0].clientY;

                    // Pull down to refresh
                    if (touchStartY - touchEndY > 100 && window.innerWidth < 768) {
                        // Afficher un indicateur de chargement
                        const container = $('#notificationsContainer');
                        const refreshIndicator = $('<div class="text-center py-4 text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i> Actualisation...</div>');
                        container.prepend(refreshIndicator);

                        // Recharger les notifications
                        self.loadNotifications();

                        // Retirer l'indicateur après 2 secondes
                        setTimeout(() => {
                            refreshIndicator.fadeOut(300, function() {
                                $(this).remove();
                            });
                        }, 2000);
                    }
                });
            }
        }

        // Initialiser la page
        const notificationsPage = new NotificationsPage();

        // Rafraîchir automatiquement toutes les 60 secondes
        setInterval(() => {
            notificationsPage.loadNotifications();
        }, 60000);
    });
</script>
</body>

</html>