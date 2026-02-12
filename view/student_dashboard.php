<!-- Header -->
<?php include 'partials/header.php'?>

<!-- Notifications Dropdown -->
<div id="notificationsDropdown" class="hidden absolute right-4 mt-2 w-full sm:w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700">
    <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Notifications</h3>
        </div>
    </div>
    <div class="max-h-64 sm:max-h-96 overflow-y-auto" id="notificationsList">
        <!-- Notifications chargées via JS -->
        <div class="p-4 text-center text-gray-500 text-sm">Chargement...</div>
    </div>
    <div class="p-3 sm:p-4 border-t border-gray-200 dark:border-gray-700 text-center">
        <a href="notifications" class="text-primary-600 dark:text-primary-400 font-semibold text-sm sm:text-base">Voir tout</a>
    </div>
</div>

<div class="flex flex-1 flex-col md:flex-row">
    <!-- Sidebar -->
    <?php include 'partials/sidebar.php'?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-0 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
            <!-- Welcome Section -->
            <div class="mb-6 sm:mb-8">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">
                    Bonjour, <span class="text-primary-600 dark:text-primary-400" id="userFirstName">...</span> ! 👋
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">
                    Voici votre activité récente et les sessions à venir
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-primary-600 text-white rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm sm:text-base">Sessions à venir</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="statsUpcoming">-</p>
                        </div>
                        <i class="fas fa-calendar-check text-lg sm:text-2xl text-blue-200"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Sessions ce mois</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsMonthly">-</p>
                        </div>
                        <i class="fas fa-chart-line text-lg sm:text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Mentors favoris</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsFavorites">-</p>
                        </div>
                        <i class="fas fa-star text-lg sm:text-2xl text-yellow-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Heures d'aide</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsHours">-</p>
                        </div>
                        <i class="fas fa-clock text-lg sm:text-2xl text-purple-500"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Left Column - Upcoming Sessions & Search -->
                <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                    <!-- Upcoming Sessions -->
                    <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-2 sm:gap-0">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Sessions à venir</h2>
                            <a href="sessions" class="text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 text-sm font-semibold transition-colors text-right">
                                Voir tout
                            </a>
                        </div>
                        <div class="space-y-3 sm:space-y-4" id="upcomingSessions">
                            <!-- Sessions will be populated by JavaScript -->
                            <div class="text-center text-gray-500 py-4 text-sm sm:text-base">Chargement des sessions...</div>
                        </div>
                    </section>

                    <!-- Search Mentors Block (Static for now, but clickable) -->
                    <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-4 sm:mb-6">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Besoin d'aide ?</h2>
                        </div>
                        
                        <!-- Quick Search -->
                        <div class="mb-4 sm:mb-6">
                            <form action="search" method="GET" class="relative">
                                <input type="text" name="q" placeholder="Rechercher par matière..." 
                                       class="w-full pl-10 pr-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm sm:text-base"></i>
                            </form>
                        </div>
                    </section>
                </div>

                <!-- Right Column - Calendar & Quick Actions -->
                <div class="space-y-6 sm:space-y-8">
                    <!-- Calendar -->
                    <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Calendrier</h2>
                        <div id="calendar"></div>
                    </section>

                    <!-- Quick Actions -->
                    <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Actions rapides</h2>
                        <div class="space-y-2 sm:space-y-3">
                            <a href="search" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg p-2 sm:p-3 transition-colors text-sm sm:text-base">
                                <i class="fas fa-search text-primary-500 w-4 sm:w-5"></i>
                                <span>Trouver un mentor</span>
                            </a>
                            <a href="messages" class="flex items-center space-x-3 text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg p-2 sm:p-3 transition-colors text-sm sm:text-base">
                                <i class="fas fa-comment text-primary-500 w-4 sm:w-5"></i>
                                <span>Messages</span>
                            </a>
                            <a href="become_mentor" class="flex items-center space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2 sm:p-3 transition-colors border border-blue-200 dark:border-blue-800 text-sm sm:text-base">
                                <i class="fas fa-hands-helping text-blue-500 w-4 sm:w-5"></i>
                                <span>Devenir mentor</span>
                            </a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'partials/footer.php'?>
<!-- JavaScript -->
<script>
    $(document).ready(function() {
        
        // --- GESTION DU DASHBOARD (Données Réelles) ---
        class DashboardManager {
            constructor() {
                this.init();
            }

            init() {
                this.fetchDashboardData();
                this.bindEvents();
            }

            fetchDashboardData() {
                // Appel à l'API PHP
                fetch('../model/api_dashboard.php')
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            this.updateUI(result.data);
                        } else {
                            console.error("Erreur API:", result.error);
                        }
                    })
                    .catch(error => console.error("Erreur Fetch:", error));
            }

            updateUI(data) {
                // 1. Infos Utilisateur
                if (data.user_info.first_name) {
                    $('#userFirstName').text(data.user_info.first_name);
                }

                // 2. Statistiques
                $('#statsUpcoming').text(data.stats.upcoming);
                $('#statsMonthly').text(data.stats.monthly);
                $('#statsFavorites').text(data.stats.favorites);
                $('#statsHours').text(data.stats.hours + 'h');

                // 3. Sessions à venir (Liste)
                this.renderUpcomingSessions(data.upcomingSessions);

                // 4. Calendrier (avec les mêmes données sessions)
                this.initializeCalendar(data.upcomingSessions);

                // 5. Notifications
                this.renderNotifications(data.notifications);
            }

            renderUpcomingSessions(sessions) {
                const container = $('#upcomingSessions');
                container.empty();

                if (sessions.length === 0) {
                    container.html('<div class="text-center text-gray-500 text-sm sm:text-base">Aucune session prévue.</div>');
                    return;
                }

                sessions.forEach(session => {
                    // Formatage de la date/heure pour l'affichage
                    const dateObj = new Date(session.session_date + 'T' + session.start_time);
                    const dateStr = dateObj.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long' });
                    const timeStr = session.start_time.substring(0, 5); // 14:00:00 -> 14:00

                    const linkBtn = session.meeting_link 
                        ? `<a href="${session.meeting_link}" target="_blank" class="bg-primary-500 text-white p-1 sm:p-2 rounded-lg hover:bg-primary-600 transition-colors text-sm sm:text-base"><i class="fas fa-video"></i></a>` 
                        : `<span class="text-gray-400 p-1 sm:p-2 text-sm sm:text-base"><i class="fas fa-video-slash"></i></span>`;

                    const html = `
                        <div class="session-card bg-gray-50 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 p-3 sm:p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3 sm:space-x-4">
                                    <div class="bg-primary-100 dark:bg-primary-900 text-primary-600 dark:text-primary-400 rounded-full p-2 sm:p-3 text-sm sm:text-base">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${session.subject_name}</h4>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">avec ${session.mentor_first_name} ${session.mentor_last_name}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                            <i class="far fa-calendar"></i> ${dateStr} à ${timeStr} (${session.duration_minutes} min)
                                        </p>
                                    </div>
                                </div>
                                <div class="flex space-x-1 sm:space-x-2 ml-2">
                                    ${linkBtn}
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            renderNotifications(notifs) {
                const container = $('#notificationsList');
                container.empty();
                
                // Badge sur la cloche (optionnel, si vous avez l'ID dans le header)
                const unreadCount = notifs.filter(n => n.is_read == 0).length;
                // $('#notificationBadge').text(unreadCount > 0 ? unreadCount : '').toggleClass('hidden', unreadCount === 0);

                if (notifs.length === 0) {
                    container.html('<div class="p-4 text-center text-sm text-gray-500">Aucune notification.</div>');
                    return;
                }

                notifs.forEach(n => {
                    const isReadClass = n.is_read == 1 ? 'opacity-60' : 'bg-blue-50 dark:bg-blue-900/20';
                    const html = `
                        <div class="p-3 sm:p-4 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer ${isReadClass}">
                            <div class="flex items-start space-x-2 sm:space-x-3">
                                <div class="text-primary-500 mt-1 text-sm sm:text-base"><i class="fas fa-bell"></i></div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-gray-800 dark:text-white text-xs sm:text-sm truncate">${n.title}</div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">${n.message}</div>
                                    <div class="text-xs text-gray-400 mt-1">${new Date(n.created_at).toLocaleDateString('fr-FR')}</div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            initializeCalendar(sessions) {
                const calendarEl = document.getElementById('calendar');
                
                // Transformation des données pour FullCalendar
                const events = sessions.map(s => ({
                    title: `${s.subject_name} (${s.mentor_first_name})`,
                    start: `${s.session_date}T${s.start_time}`,
                    // On calcule grossièrement la fin pour l'affichage
                    end: new Date(new Date(`${s.session_date}T${s.start_time}`).getTime() + s.duration_minutes*60000).toISOString(),
                    color: '#0ea5e9' // primary-500
                }));

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next',
                        center: 'title',
                        right: 'dayGridMonth,listWeek'
                    },
                    events: events,
                    height: 'auto',
                    locale: 'fr',
                    buttonText: {
                        today: "Aujourd'hui",
                        month: 'Mois',
                        week: 'Semaine',
                        day: 'Jour',
                        list: 'Liste'
                    },
                    eventClick: function(info) {
                        alert('Session : ' + info.event.title + '\nDébut : ' + info.event.start.toLocaleTimeString());
                    },
                    // Responsive configuration
                    windowResize: function(view) {
                        if (window.innerWidth < 640) {
                            calendar.setOption('headerToolbar', {
                                left: 'prev,next',
                                center: 'title',
                                right: ''
                            });
                        } else {
                            calendar.setOption('headerToolbar', {
                                left: 'prev,next',
                                center: 'title',
                                right: 'dayGridMonth,listWeek'
                            });
                        }
                    }
                });
                calendar.render();
                
                // Trigger initial responsive setup
                calendar.windowResize();
            }

            bindEvents() {
                // Toggle Notifications
                // On suppose que le bouton cloche a l'ID 'notificationsButton' dans header.php
                $('#notificationsButton').click((e) => {
                    e.stopPropagation();
                    $('#notificationsDropdown').toggleClass('hidden');
                    $('#userDropdown').addClass('hidden');
                });

                // Fermer au clic ailleurs
                $(document).click(() => {
                    $('#notificationsDropdown').addClass('hidden');
                });
            }
        }

        // Instanciation
        const dashboardManager = new DashboardManager();
    });
</script>

<!-- Styles additionnels pour le responsive -->
<style>
    /* Pour le calendrier sur mobile */
    @media (max-width: 640px) {
        .fc .fc-toolbar {
            flex-direction: column;
            gap: 0.5rem;
        }
        .fc .fc-toolbar-title {
            font-size: 1rem;
            margin: 0.5rem 0;
        }
        .fc .fc-button {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        .fc .fc-daygrid-day {
            min-height: 40px !important;
        }
        .fc .fc-daygrid-day-number {
            font-size: 0.75rem;
            padding: 2px !important;
        }
        .fc .fc-event {
            font-size: 0.7rem;
            padding: 1px 2px;
            margin: 1px 0;
        }
    }
    
    /* Pour le truncate des textes longs */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Amélioration du responsive pour les très petits écrans */
    @media (max-width: 360px) {
        .container {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        .text-sm {
            font-size: 0.75rem;
        }
        .text-xs {
            font-size: 0.7rem;
        }
    }
</style>
</body>
</html>