    <!-- Header -->
    <?php include 'partials/header.php'?>

    <div class="flex flex-1 min-h-screen flex-col lg:flex-row">
        <!-- Sidebar -->
        <?php include 'partials/sidebar.php'?>

        <!-- Main Content -->
        <main class="flex-1 p-3 sm:p-4 md:p-6 lg:p-8 overflow-x-hidden">
            <div class="max-w-4xl mx-auto w-full">
                
                <!-- En-tête de page -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-0 mb-6 md:mb-8">
                    <div class="w-full sm:w-auto">
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-0">Notifications</h1>
                        <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Restez informé de vos sessions et activités</p>
                    </div>
                    <div class="w-full sm:w-auto flex space-x-2 sm:space-x-3">
                        <button id="btnMarkAllRead" class="flex-1 sm:flex-none bg-white dark:bg-gray-800 text-primary-600 border border-primary-600 px-3 sm:px-4 py-2 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 transition-colors text-xs sm:text-sm font-medium whitespace-nowrap">
                            <i class="fas fa-check-double mr-1 sm:mr-2"></i>Tout marquer comme lu
                        </button>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="flex space-x-3 sm:space-x-4 mb-4 sm:mb-6 border-b border-gray-200 dark:border-gray-700 pb-2 overflow-x-auto hide-scrollbar">
                    <button class="filter-btn active text-primary-600 border-b-2 border-primary-600 pb-2 font-medium text-sm sm:text-base whitespace-nowrap flex-shrink-0" data-filter="all">Toutes</button>
                    <button class="filter-btn text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 pb-2 font-medium text-sm sm:text-base whitespace-nowrap flex-shrink-0" data-filter="unread">Non lues</button>
                    <button class="filter-btn text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 pb-2 font-medium text-sm sm:text-base whitespace-nowrap flex-shrink-0" data-filter="booking">Réservations</button>
                    <button class="filter-btn text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 pb-2 font-medium text-sm sm:text-base whitespace-nowrap flex-shrink-0" data-filter="message">Messages</button>
                </div>

                <!-- Liste des notifications -->
                <div id="notificationsContainer" class="space-y-3 sm:space-y-4">
                    <!-- Loader -->
                    <div class="text-center py-8 sm:py-10 text-gray-500">
                        <i class="fas fa-spinner fa-spin text-xl sm:text-2xl mb-2 sm:mb-3"></i>
                        <p class="text-sm sm:text-base">Chargement des notifications...</p>
                    </div>
                </div>

                <!-- État vide -->
                <div id="emptyState" class="hidden flex flex-col items-center justify-center py-12 sm:py-16 text-center bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-sm px-4">
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-full p-4 sm:p-6 mb-3 sm:mb-4">
                        <i class="far fa-bell-slash text-2xl sm:text-3xl lg:text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 dark:text-white mb-1.5 sm:mb-2">Aucune notification</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-xs sm:max-w-sm text-sm sm:text-base">Vous êtes à jour ! Revenez plus tard pour voir vos nouvelles activités.</p>
                </div>

            </div>
        </main>
    </div>
    <?php include 'partials/footer.php'?>
    <style>
        /* Optimisations responsive supplémentaires */
        @media (max-width: 639px) {
            .notification-item {
                padding: 1rem !important;
            }
            
            .notification-icon {
                width: 2.5rem !important;
                height: 2.5rem !important;
            }
            
            .notification-icon i {
                font-size: 1rem !important;
            }
        }
        
        @media (max-width: 479px) {
            .notification-item {
                padding: 0.875rem !important;
            }
            
            .notification-actions {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.5rem !important;
            }
        }
        
        /* Hide scrollbar but keep functionality */
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        
        /* Touch optimizations */
        .touch-target {
            min-height: 44px;
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Notification item hover effects */
        .notification-item {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .notification-item:hover {
            transform: translateY(-1px);
        }
        
        /* Badge for unread notifications */
        .unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #3b82f6;
            display: inline-block;
            margin-left: 4px;
            vertical-align: middle;
        }
        
        /* Responsive typography */
        .notification-title {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }
        
        .notification-message {
            font-size: 0.8125rem;
            line-height: 1.125rem;
        }
        
        .notification-time {
            font-size: 0.75rem;
        }
        
        @media (min-width: 640px) {
            .notification-title {
                font-size: 1rem;
                line-height: 1.5rem;
            }
            
            .notification-message {
                font-size: 0.875rem;
                line-height: 1.25rem;
            }
            
            .notification-time {
                font-size: 0.8125rem;
            }
        }
        
        /* Animation for new notifications */
        @keyframes highlight {
            0% { background-color: rgba(59, 130, 246, 0.1); }
            100% { background-color: transparent; }
        }
        
        .notification-highlight {
            animation: highlight 2s ease-out;
        }
        
        /* Mobile swipe actions */
        @media (max-width: 768px) {
            .notification-swipe-actions {
                position: absolute;
                right: 0;
                top: 0;
                bottom: 0;
                display: flex;
                align-items: center;
                padding-right: 1rem;
                background: linear-gradient(90deg, transparent, white 20%);
            }
            
            .dark .notification-swipe-actions {
                background: linear-gradient(90deg, transparent, #1f2937 20%);
            }
        }
    </style>

    <script>
        $(document).ready(function() {
            
            class NotificationsPage {
                constructor() {
                    this.apiUrl = '../model/api_notifications.php';
                    this.notifications = [];
                    this.currentFilter = 'all';
                    this.init();
                }

                init() {
                    this.loadNotifications();
                    this.bindEvents();
                    this.initSwipeActions();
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

                // Afficher la liste - version responsive
                render() {
                    const container = $('#notificationsContainer');
                    const emptyState = $('#emptyState');
                    container.empty();

                    // Filtrage local
                    let filtered = this.notifications;
                    if (this.currentFilter === 'unread') {
                        filtered = this.notifications.filter(n => n.is_read == 0);
                    } else if (this.currentFilter === 'booking') {
                        filtered = this.notifications.filter(n => 
                            n.type.includes('booking') || n.type.includes('booking_')
                        );
                    } else if (this.currentFilter === 'message') {
                        filtered = this.notifications.filter(n => 
                            n.type.includes('message') || n.type.includes('message_')
                        );
                    }

                    if (filtered.length === 0) {
                        container.addClass('hidden');
                        emptyState.removeClass('hidden');
                        return;
                    }

                    container.removeClass('hidden');
                    emptyState.addClass('hidden');

                    filtered.forEach((notif, index) => {
                        const isRead = notif.is_read == 1;
                        const bgColor = isRead ? 'bg-white dark:bg-gray-800 opacity-75' : 'bg-white dark:bg-gray-800 border-l-4 border-primary-500 shadow-sm';
                        const iconData = this.getIconByType(notif.type);
                        
                        // Format date responsive
                        const date = new Date(notif.created_at);
                        const now = new Date();
                        const diffHours = Math.floor((now - date) / (1000 * 60 * 60));
                        
                        let dateText;
                        if (diffHours < 1) {
                            dateText = 'À l\'instant';
                        } else if (diffHours < 24) {
                            dateText = `Il y a ${diffHours}h`;
                        } else if (diffHours < 48) {
                            dateText = 'Hier';
                        } else {
                            dateText = date.toLocaleDateString('fr-FR', {
                                day: 'numeric', 
                                month: 'short'
                            });
                        }

                        // Actions disponibles
                        const hasAction = notif.action_url && notif.action_url !== '#';
                        
                        const html = `
                            <div class="notification-item group relative p-4 sm:p-5 rounded-lg sm:rounded-xl transition-all duration-200 ${bgColor} hover:shadow-md border border-gray-100 dark:border-gray-700" data-id="${notif.id}">
                                <div class="flex items-start gap-3 sm:gap-4">
                                    <!-- Icone -->
                                    <div class="flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 rounded-full ${iconData.bg} flex items-center justify-center text-white notification-icon">
                                        <i class="fas ${iconData.icon} text-base sm:text-lg"></i>
                                    </div>
                                    
                                    <!-- Contenu -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-1 sm:gap-0">
                                            <div class="flex items-center gap-2">
                                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white notification-title truncate">
                                                    ${notif.title}
                                                </h3>
                                                ${!isRead ? '<span class="unread-dot flex-shrink-0"></span>' : ''}
                                            </div>
                                            <span class="text-xs text-gray-500 whitespace-nowrap notification-time">${dateText}</span>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1 mb-2 notification-message line-clamp-2">
                                            ${notif.message}
                                        </p>
                                        
                                        <!-- Actions rapides -->
                                        <div class="flex flex-col xs:flex-row xs:items-center gap-2 xs:gap-3 mt-2 notification-actions">
                                            ${hasAction ? `
                                                <a href="${notif.action_url}" class="inline-flex items-center text-xs sm:text-sm font-medium text-primary-600 hover:text-primary-700 hover:underline">
                                                    <i class="fas fa-external-link-alt mr-1 sm:mr-2 text-xs"></i>
                                                    <span>Voir les détails</span>
                                                </a>
                                            ` : ''}
                                            
                                            ${!isRead ? `
                                                <button class="btn-mark-read inline-flex items-center text-xs text-gray-500 hover:text-primary-600 gap-1 transition-colors touch-target">
                                                    <i class="fas fa-check text-xs"></i>
                                                    <span>Marquer comme lu</span>
                                                </button>
                                            ` : ''}
                                            
                                            <button class="btn-delete inline-flex items-center text-xs text-gray-500 hover:text-red-600 gap-1 transition-colors touch-target ml-auto">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                                <span class="hidden xs:inline">Supprimer</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Bouton Supprimer (visible au survol sur desktop) -->
                                    <button class="btn-delete-desktop hidden sm:block absolute top-4 right-4 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity p-1 touch-target" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                
                                <!-- Swipe actions indicator for mobile -->
                                <div class="sm:hidden absolute inset-y-0 right-0 w-16 flex items-center justify-end pr-4 notification-swipe-actions opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="btn-delete text-red-500 p-2 touch-target">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                        container.append(html);
                        
                        // Ajouter une animation highlight pour les nouvelles notifications
                        if (!isRead && index < 3) {
                            setTimeout(() => {
                                $(container.children().last()).addClass('notification-highlight');
                            }, index * 100);
                        }
                    });
                }

                // Helper pour les icônes selon le type
                getIconByType(type) {
                    const map = {
                        'booking_request': { icon: 'fa-calendar-plus', bg: 'bg-blue-500' },
                        'booking_confirmed': { icon: 'fa-check-circle', bg: 'bg-green-500' },
                        'booking_cancelled': { icon: 'fa-calendar-times', bg: 'bg-red-500' },
                        'message_received': { icon: 'fa-envelope', bg: 'bg-purple-500' },
                        'review_received': { icon: 'fa-star', bg: 'bg-yellow-500' },
                        'badge_earned': { icon: 'fa-medal', bg: 'bg-orange-500' },
                        'mentor_validated': { icon: 'fa-user-check', bg: 'bg-teal-500' },
                        'reminder': { icon: 'fa-clock', bg: 'bg-indigo-500' },
                        'system': { icon: 'fa-info-circle', bg: 'bg-gray-500' }
                    };
                    return map[type] || { icon: 'fa-bell', bg: 'bg-gray-500' };
                }

                updateBadge(count) {
                    // Mettre à jour le badge dans le header
                    const badge = $('#notificationBadge');
                    if (badge.length) {
                        if (count > 0) {
                            badge.text(count > 99 ? '99+' : count);
                            badge.removeClass('hidden');
                        } else {
                            badge.addClass('hidden');
                        }
                    }
                }

                // Appels API pour les actions
                sendAction(action, id = null) {
                    return fetch(this.apiUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ action: action, id: id })
                    }).then(res => res.json());
                }

                bindEvents() {
                    const self = this;

                    // Filtres - version touch optimisée
                    $('.filter-btn').on('click touchstart', function(e) {
                        if (e.type === 'touchstart') {
                            e.preventDefault();
                            $(this).trigger('click');
                        }
                    }).click(function() {
                        $('.filter-btn').removeClass('active text-primary-600 border-b-2 border-primary-600')
                                        .addClass('text-gray-500 dark:text-gray-400');
                        $(this).addClass('active text-primary-600 border-b-2 border-primary-600')
                               .removeClass('text-gray-500 dark:text-gray-400');
                        self.currentFilter = $(this).data('filter');
                        self.render();
                    });

                    // Tout marquer comme lu
                    $('#btnMarkAllRead').click(function() {
                        const btn = $(this);
                        const originalHtml = btn.html();
                        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1 sm:mr-2"></i> Traitement...');
                        
                        self.sendAction('mark_all_read').then(res => {
                            if(res.success) {
                                self.notifications.forEach(n => n.is_read = 1);
                                self.render();
                                self.updateBadge(0);
                                
                                // Feedback visuel
                                btn.addClass('bg-green-100 border-green-600 text-green-600');
                                setTimeout(() => {
                                    btn.removeClass('bg-green-100 border-green-600 text-green-600');
                                }, 2000);
                            }
                            btn.prop('disabled', false).html(originalHtml);
                        }).catch(() => {
                            btn.prop('disabled', false).html(originalHtml);
                        });
                    });

                    // Marquer un seul comme lu
                    $(document).on('click', '.btn-mark-read', function(e) {
                        e.stopPropagation();
                        const item = $(this).closest('.notification-item');
                        const id = item.data('id');
                        
                        self.sendAction('mark_read', id).then(res => {
                            if(res.success) {
                                // Mettre à jour localement
                                const notif = self.notifications.find(n => n.id == id);
                                if(notif) notif.is_read = 1;
                                
                                // Animation de feedback
                                item.addClass('bg-green-50 dark:bg-green-900/20');
                                setTimeout(() => {
                                    item.removeClass('bg-green-50 dark:bg-green-900/20');
                                    self.render();
                                }, 300);
                                
                                // Mettre à jour le badge
                                const unreadCount = self.notifications.filter(n => n.is_read == 0).length;
                                self.updateBadge(unreadCount);
                            }
                        });
                    });

                    // Supprimer (bouton mobile et desktop)
                    $(document).on('click', '.btn-delete, .btn-delete-desktop', function(e) {
                        e.stopPropagation();
                        const item = $(this).closest('.notification-item');
                        const id = item.data('id');

                        if(!confirm('Supprimer cette notification ?')) return;
                        
                        // Animation de suppression
                        item.addClass('opacity-50 translate-x-4');
                        setTimeout(() => {
                            item.fadeOut(300, function() {
                                self.sendAction('delete', id).then(res => {
                                    if(res.success) {
                                        self.notifications = self.notifications.filter(n => n.id != id);
                                        self.render();
                                        
                                        // Mettre à jour le badge
                                        const unreadCount = self.notifications.filter(n => n.is_read == 0).length;
                                        self.updateBadge(unreadCount);
                                    }
                                });
                            });
                        }, 200);
                    });

                    // Clic sur toute la notification pour la marquer comme lue
                    $(document).on('click', '.notification-item', function(e) {
                        if (!$(e.target).closest('button, a').length) {
                            const id = $(this).data('id');
                            const notif = self.notifications.find(n => n.id == id);
                            
                            if (notif && notif.is_read == 0) {
                                $(this).find('.btn-mark-read').trigger('click');
                            }
                            
                            // Ouvrir l'action si disponible
                            if (notif.action_url && notif.action_url !== '#') {
                                window.location.href = notif.action_url;
                            }
                        }
                    });

                    // Polling pour les nouvelles notifications (mobile uniquement)
                    if (window.innerWidth < 768) {
                        setInterval(() => {
                            self.loadNotifications();
                        }, 30000); // Toutes les 30 secondes
                    }
                }

                initSwipeActions() {
                    // Swipe to delete sur mobile
                    if (window.innerWidth < 768) {
                        let startX, startY;
                        
                        $(document).on('touchstart', '.notification-item', function(e) {
                            startX = e.touches[0].clientX;
                            startY = e.touches[0].clientY;
                        });
                        
                        $(document).on('touchmove', '.notification-item', function(e) {
                            if (!startX || !startY) return;
                            
                            const diffX = e.touches[0].clientX - startX;
                            const diffY = e.touches[0].clientY - startY;
                            
                            // Seulement swipe horizontal
                            if (Math.abs(diffX) > Math.abs(diffY)) {
                                e.preventDefault();
                                $(this).css('transform', `translateX(${Math.min(diffX, 0)}px)`);
                            }
                        });
                        
                        $(document).on('touchend', '.notification-item', function(e) {
                            if (!startX || !startY) return;
                            
                            const diffX = e.changedTouches[0].clientX - startX;
                            
                            if (diffX < -50) {
                                // Swipe gauche pour supprimer
                                $(this).find('.btn-delete').trigger('click');
                            }
                            
                            $(this).css('transform', '');
                            startX = null;
                            startY = null;
                        });
                    }
                }
            }

            // Initialiser la page
            const notificationsPage = new NotificationsPage();
            
            // Rafraîchir les notifications quand la page redevient visible
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    notificationsPage.loadNotifications();
                }
            });
            
            // Gérer le retour en ligne
            window.addEventListener('online', function() {
                notificationsPage.loadNotifications();
            });
        });
    </script>
</body>
</html>