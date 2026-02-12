    <!-- Header -->
    <?php include '../partials/headerMentor.php'; ?>

    <!-- Notifications Dropdown -->
    <div id="notificationsDropdown" class="hidden absolute right-4 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50 border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-gray-800 dark:text-white">Notifications</h3>
                <button class="text-primary-600 dark:text-primary-400 text-sm font-semibold">Tout marquer comme lu</button>
            </div>
        </div>
        <div class="max-h-96 overflow-y-auto" id="notificationsList"></div>
        <div class="p-4 border-t border-gray-200 dark:border-gray-700 text-center">
            <a href="notifications" class="text-primary-600 dark:text-primary-400 font-semibold">Voir toutes les notifications</a>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row flex-1 overflow-hidden">
        <!-- Sidebar -->
        <?php include 'partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-0 w-full transition-all duration-300 overflow-y-auto h-screen">
            <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
                <!-- Header Section -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2">
                        Mes Sessions de Mentorat
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">
                        Gérez vos sessions à venir, vos disponibilités et votre calendrier
                    </p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-xs sm:text-sm">Sessions cette semaine</p>
                                <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-weekly">-</p>
                            </div>
                            <i class="fas fa-calendar-week text-lg sm:text-xl md:text-2xl text-blue-200"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">En attente</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-pending">-</p>
                            </div>
                            <i class="fas fa-clock text-lg sm:text-xl md:text-2xl text-yellow-500"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Taux d'acceptation</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-rate">-</p>
                            </div>
                            <i class="fas fa-chart-line text-lg sm:text-xl md:text-2xl text-green-500"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Heures ce mois</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-hours">-</p>
                            </div>
                            <i class="fas fa-chart-bar text-lg sm:text-xl md:text-2xl text-purple-500"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8">
                    <!-- Left Column - Sessions & Requests -->
                    <div class="lg:col-span-2 space-y-4 sm:space-y-6 md:space-y-8">
                        <!-- Session Requests -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                    <i class="fas fa-clock text-yellow-500 mr-2"></i>
                                    Demandes en attente
                                </h2>
                                <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full font-semibold" id="newRequestsBadge">
                                    0 nouvelles
                                </span>
                            </div>
                            <!-- Container des demandes injecté par JS -->
                            <div class="space-y-3 sm:space-y-4" id="pendingRequestsContainer">
                                <div class="text-center py-4 sm:py-6">
                                    <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-yellow-500"></i>
                                </div>
                            </div>
                        </section>

                        <!-- Upcoming Sessions -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                    <i class="fas fa-calendar-check text-green-500 mr-2"></i>
                                    Sessions confirmées
                                </h2>
                                <a href="sessions" class="text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 text-xs sm:text-sm font-semibold transition-colors">
                                    Voir tout
                                </a>
                            </div>
                            <!-- Container des sessions injecté par JS -->
                            <div class="space-y-3 sm:space-y-4" id="upcomingSessionsContainer">
                                <div class="text-center py-4 sm:py-6">
                                    <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-green-500"></i>
                                </div>
                            </div>
                        </section>

                        <!-- Availability Management -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                    <i class="fas fa-calendar-plus text-primary-500 mr-2"></i>
                                    Mes disponibilités
                                </h2>
                                <button id="btnAddAvailability" class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors font-semibold text-xs sm:text-sm w-full sm:w-auto">
                                    <i class="fas fa-plus mr-1"></i>Ajouter
                                </button>
                            </div>

                            <!-- Liste des disponibilités injectée par JS -->
                            <div class="space-y-3 sm:space-y-4" id="availabilitiesContainer">
                                <div class="text-center py-3 sm:py-4 text-gray-500 text-sm">Chargement...</div>
                            </div>
                        </section>
                    </div>

                    <!-- Right Column - Calendar & Quick Stats -->
                    <div class="space-y-4 sm:space-y-6 md:space-y-8">
                        <!-- Calendar -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Calendrier</h2>
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-3 sm:p-4 min-h-[300px] sm:min-h-[400px] flex items-center justify-center">
                                <div class="text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar text-3xl sm:text-4xl mb-2"></i>
                                    <p class="text-sm sm:text-base">Intégration calendrier à venir</p>
                                </div>
                            </div>
                        </section>

                        <!-- Quick Actions -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Actions rapides</h2>
                            <div class="space-y-2 sm:space-y-3">
                                <button onclick="$('#availabilityModal').removeClass('hidden')" class="w-full flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg p-2 sm:p-3 transition-colors text-left">
                                    <i class="fas fa-calendar-plus text-primary-500 w-4 sm:w-5"></i>
                                    <span class="text-xs sm:text-sm">Ajouter une disponibilité</span>
                                </button>
                                <a href="messages" class="w-full flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg p-2 sm:p-3 transition-colors text-left">
                                    <i class="fas fa-comments text-primary-500 w-4 sm:w-5"></i>
                                    <span class="text-xs sm:text-sm">Messages</span>
                                </a>
                                <a href="profile" class="w-full flex items-center space-x-2 sm:space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2 sm:p-3 transition-colors text-left border border-blue-200 dark:border-blue-800">
                                    <i class="fas fa-user-edit text-blue-500 w-4 sm:w-5"></i>
                                    <span class="text-xs sm:text-sm">Modifier mon profil</span>
                                </a>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <div class="text-center">
                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">&copy; 2024 StudyBuddy.</p>
            </div>
        </div>
    </footer>

    <!-- Session Detail Modal -->
    <div id="sessionDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Détails de la session</h3>
                    <button onclick="$('#sessionDetailModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 sm:p-6" id="sessionModalContent"></div>
        </div>
    </div>

    <!-- Add Availability Modal -->
    <div id="availabilityModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Ajouter une disponibilité</h3>
                    <button onclick="$('#availabilityModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 sm:p-6">
                <form id="availabilityForm" class="space-y-3 sm:space-y-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Type</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                            <option value="recurring">Récurrente (hebdomadaire)</option>
                            <option value="one_time">Ponctuelle</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Jour</label>
                        <select name="day" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                            <option value="monday">Lundi</option>
                            <option value="tuesday">Mardi</option>
                            <option value="wednesday">Mercredi</option>
                            <option value="thursday">Jeudi</option>
                            <option value="friday">Vendredi</option>
                            <option value="saturday">Samedi</option>
                            <option value="sunday">Dimanche</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Début</label>
                            <input type="time" name="start" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Fin</label>
                            <input type="time" name="end" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Modalité</label>
                        <select name="modality" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                            <option value="online">En ligne</option>
                            <option value="in_person">En présentiel</option>
                            <option value="both">Les deux</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-primary-500 text-white py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold text-sm sm:text-base">
                        Ajouter la disponibilité
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript LOGIC -->
    <script>
        $(document).ready(function() {
            const apiUrl = '../../model/mentor/api_sessions.php';

            // 1. Charger les données au démarrage
            loadDashboardData();

            function loadDashboardData() {
                $.get(apiUrl, function(res) {
                    if (res.success) {
                        updateStats(res.stats);
                        renderRequests(res.requests);
                        renderSessions(res.sessions);
                        renderAvailabilities(res.availabilities);
                    }
                });
            }

            // 2. Mettre à jour les stats
            function updateStats(stats) {
                $('#stat-weekly').text(stats.weekly);
                $('#stat-pending').text(stats.pending);
                $('#stat-rate').text(stats.acceptance_rate + '%');
                $('#stat-hours').text(stats.monthly_hours + 'h');

                $('#newRequestsBadge').text(stats.pending + ' nouvelles');
                if (stats.pending === 0) $('#newRequestsBadge').fadeOut();
            }

            // 3. Afficher les demandes
            function renderRequests(requests) {
                const container = $('#pendingRequestsContainer');
                container.empty();

                if (requests.length === 0) {
                    container.html('<p class="text-center text-gray-500 py-3 sm:py-4 text-sm">Aucune demande en attente.</p>');
                    return;
                }

                requests.forEach(req => {
                    const timeAgo = Math.floor((new Date() - new Date(req.created_at)) / 3600000) + 'h';

                    const html = `
                        <div class="session-request bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0 mb-2 sm:mb-3">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <img src="../../${req.avatar || '../assets/default-avatar.png'}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${req.first_name} ${req.last_name}</h4>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">${req.subject}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Il y a ${timeAgo}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 sm:mb-3 italic">"${req.message}"</p>
                            <div class="flex flex-col sm:flex-row gap-1 sm:gap-2">
                                <button class="flex-1 bg-green-500 text-white py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-green-600 transition-colors font-semibold text-xs sm:text-sm btn-respond" data-id="${req.id}" data-action="confirmed">
                                    <i class="fas fa-check mr-1"></i>Accepter
                                </button>
                                <button class="flex-1 bg-red-500 text-white py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-red-600 transition-colors font-semibold text-xs sm:text-sm btn-respond" data-id="${req.id}" data-action="rejected">
                                    <i class="fas fa-times mr-1"></i>Refuser
                                </button>
                                <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-xs sm:text-sm">
                                    <i class="fas fa-comment"></i>
                                    <span class="sm:hidden ml-1">Message</span>
                                </button>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            // 4. Afficher les sessions confirmées
            function renderSessions(sessions) {
                const container = $('#upcomingSessionsContainer');
                container.empty();

                if (sessions.length === 0) {
                    container.html('<p class="text-center text-gray-500 py-3 sm:py-4 text-sm">Aucune session confirmée à venir.</p>');
                    return;
                }

                sessions.forEach(s => {
                    const date = new Date(s.session_date);
                    const dateStr = date.toLocaleDateString('fr-FR', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'short'
                    });
                    const timeStr = s.start_time.substring(0, 5);
                    const modalityIcon = s.modality === 'online' ? 'fa-video' : 'fa-map-marker-alt';
                    const modalityText = s.modality === 'online' ? 'En ligne' : 'Présentiel';

                    let buttons = '';
                    let statusBadge = '';
                    let statusColor = 'green';
                    let statusClass = '';

                    if (s.status === 'confirmed') {
                        statusBadge = '<span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">Confirmée</span>';
                        statusClass = 'blue';

                        if (s.modality === 'in_person') {
                            buttons = `
                                <button class="bg-primary-500 text-white px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 text-xs sm:text-sm btn-start-in-person" data-id="${s.id}" title="Commencer">
                                    <i class="fas fa-play mr-1"></i><span class="hidden sm:inline">Commencer</span>
                                </button>
                                <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 p-1.5 sm:p-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors btn-details" data-session='${JSON.stringify(s)}' title="Détails">
                                    <i class="fas fa-ellipsis-h text-xs sm:text-sm"></i>
                                </button>
                            `;
                        } else {
                            buttons = `
                                <a href="../video_room?session_id=${s.id}" class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg hover:bg-green-600 transition-colors" title="Rejoindre">
                                    <i class="fas fa-video"></i>
                                </a>
                                <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 p-1.5 sm:p-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors btn-details" data-session='${JSON.stringify(s)}' title="Détails">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            `;
                        }
                    } else if (s.status === 'in_progress') {
                        statusBadge = '<span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">En attente de confirmation</span>';
                        statusClass = 'purple';
                        buttons = `
                            <div class="flex items-center space-x-1 sm:space-x-2 flex-1">
                                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 px-2 sm:px-3 py-1 sm:py-2 rounded-lg text-xs sm:text-sm flex-1">
                                    <i class="fas fa-info-circle mr-1"></i>L'étudiant confirme sa présence
                                </div>
                                <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 p-1.5 sm:p-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors btn-details" data-session='${JSON.stringify(s)}' title="Détails">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        `;
                    } else if (s.status === 'completed') {
                        statusBadge = '<span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">Terminée</span>';
                        statusClass = 'green';
                        buttons = `
                            <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm btn-details" data-session='${JSON.stringify(s)}' title="Détails">
                                <span class="hidden sm:inline">Voir détails</span>
                                <span class="sm:hidden">Détails</span>
                            </button>
                        `;
                    }

                    const html = `
                        <div class="session-card bg-${statusClass}-50 dark:bg-${statusClass}-900/20 border border-${statusClass}-200 dark:border-${statusClass}-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3">
                                <div class="flex items-center space-x-2 sm:space-x-4 flex-1 min-w-0">
                                    <div class="bg-${statusClass}-100 dark:bg-${statusClass}-900 text-${statusClass}-600 dark:text-${statusClass}-400 rounded-full p-2 sm:p-3 flex-shrink-0">
                                        <i class="fas ${modalityIcon} text-sm sm:text-base"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                            <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${s.subject}</h4>
                                            ${statusBadge}
                                        </div>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">avec ${s.first_name} ${s.last_name}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate capitalize">${dateStr} à ${timeStr} • ${s.duration_minutes} min • ${modalityText}</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-1 sm:gap-2 w-full sm:w-auto mt-2 sm:mt-0">
                                    ${buttons}
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            // 5. Afficher les disponibilités
            function renderAvailabilities(list) {
                const container = $('#availabilitiesContainer');
                container.empty();

                if (list.length === 0) {
                    container.html('<p class="text-center text-gray-500 py-3 sm:py-4 text-sm">Aucune disponibilité définie.</p>');
                    return;
                }

                list.forEach(a => {
                    const days = {
                        monday: 'Lundi',
                        tuesday: 'Mardi',
                        wednesday: 'Mercredi',
                        thursday: 'Jeudi',
                        friday: 'Vendredi',
                        saturday: 'Samedi',
                        sunday: 'Dimanche'
                    };
                    const dayLabel = a.availability_type === 'recurring' ? `Récurrent - ${days[a.day_of_week]}` : `Ponctuel - ${a.day_of_week}`;

                    const colorClass = a.availability_type === 'recurring' ? 'blue' : 'orange';
                    const iconClass = a.availability_type === 'recurring' ? 'fa-redo' : 'fa-calendar-day';

                    const html = `
                        <div class="availability-item bg-${colorClass}-50 dark:bg-${colorClass}-900/20 border border-${colorClass}-200 dark:border-${colorClass}-800 rounded-lg p-3 sm:p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <i class="fas ${iconClass} text-${colorClass}-500 text-sm sm:text-base"></i>
                                    <span class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${dayLabel}</span>
                                </div>
                                <div class="flex space-x-1 sm:space-x-2">
                                    <button class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1 sm:gap-2 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                                <span class="bg-${colorClass}-100 dark:bg-${colorClass}-900 text-${colorClass}-800 dark:text-${colorClass}-200 px-2 py-0.5 sm:py-1 rounded">${a.start_time.substring(0,5)} - ${a.end_time.substring(0,5)}</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-0.5 sm:py-1 rounded">${a.modality === 'both' ? 'Mixte' : (a.modality === 'online' ? 'En ligne' : 'Présentiel')}</span>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            // ACTIONS

            // Commencer session présentielle
            $(document).on('click', '.btn-start-in-person', function() {
                const sessionId = $(this).data('id');

                if (!confirm('Commencer la session présentielle ?')) return;

                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'start_in_person',
                        session_id: sessionId
                    }),
                    success: function(res) {
                        if (res.success) {
                            showToast('Session démarrée !', 'success');
                            loadDashboardData();
                        } else {
                            showToast('Erreur : ' + res.error, 'error');
                        }
                    }
                });
            });

            // Répondre à une demande
            $(document).on('click', '.btn-respond', function() {
                const id = $(this).data('id');
                const status = $(this).data('action'); // confirmed ou rejected

                if (!confirm(status === 'confirmed' ? "Accepter cette session ?" : "Refuser cette demande ?")) return;

                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'respond_request',
                        id: id,
                        status: status
                    }),
                    success: function(res) {
                        if (res.success) {
                            showToast(status === 'confirmed' ? 'Session acceptée !' : 'Demande refusée.', 'success');
                            loadDashboardData(); // Rafraîchir tout
                        } else {
                            showToast('Erreur : ' + res.error, 'error');
                        }
                    }
                });
            });

            // Détails session
            $(document).on('click', '.btn-details', function() {
                const s = $(this).data('session');
                $('#sessionModalContent').html(`
                    <h4 class="font-bold text-base sm:text-lg mb-2">${s.subject}</h4>
                    <p class="text-sm sm:text-base mb-1"><strong>Étudiant:</strong> ${s.first_name} ${s.last_name}</p>
                    <p class="text-sm sm:text-base mb-1"><strong>Notes:</strong> "${s.student_notes || 'Aucune note'}"</p>
                    <p class="mt-2 text-sm sm:text-base"><strong>Objectifs:</strong> "${s.objectives || 'Non définis'}"</p>
                `);
                $('#sessionDetailModal').removeClass('hidden');
            });

            // Ajout Disponibilité
            $('#availabilityForm').submit(function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const data = Object.fromEntries(formData.entries());
                data.action = 'add_availability';

                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(res) {
                        if (res.success) {
                            $('#availabilityModal').addClass('hidden');
                            showToast('Disponibilité ajoutée !', 'success');
                            loadDashboardData();
                        } else {
                            showToast('Erreur: ' + res.error, 'error');
                        }
                    }
                });
            });

            function deleteAvailability(id) {
                if (!confirm("Supprimer cette disponibilité ?")) return;

                $.ajax({
                    url: '../../model/mentor/api_sessions.php',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'delete_availability',
                        id: id
                    }),
                    success: function(res) {
                        if (res.success) {
                            loadDashboardData();
                        } else {
                            alert("Erreur: " + res.error);
                        }
                    }
                });
            }

            // Utility Toast
            function showToast(message, type = 'info') {
                const colors = {
                    success: 'bg-green-500',
                    error: 'bg-red-500',
                    info: 'bg-blue-500'
                };
                const toast = $(`<div class="fixed bottom-4 right-4 ${colors[type]} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-y-0"><div class="flex items-center space-x-1 sm:space-x-2"><i class="fas fa-info-circle"></i><span class="text-xs sm:text-sm">${message}</span></div></div>`);
                $('body').append(toast);
                setTimeout(() => {
                    toast.addClass('translate-y-full opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // Bouton Ajouter Dispo (Ouverture Modal)
            $('#btnAddAvailability').click(() => $('#availabilityModal').removeClass('hidden'));

            // Fermeture Modals
            $('#closeSessionModal, #closeAvailabilityModal').click(() => {
                $('#sessionDetailModal, #availabilityModal').addClass('hidden');
            });

            // Mobile Menu
            $('#mobileMenuButton').click(() => {
                $('.sidebar').toggleClass('open');
                $('#mobileOverlay').toggleClass('hidden');
            });
            $('#mobileOverlay').click(() => {
                $('.sidebar').removeClass('open');
                $('#mobileOverlay').addClass('hidden');
            });
        });
    </script>
    </body>

    </html>