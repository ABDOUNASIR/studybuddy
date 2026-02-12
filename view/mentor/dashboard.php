    <!-- Header -->
    <?php include '../partials/headerMentor.php'; ?>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <?php include 'partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 md:ml-0 transition-all duration-300 overflow-y-auto h-screen">
            <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
                <!-- Welcome Section -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">
                        Bonjour, <span class="text-blue-600 dark:text-blue-400" id="userFirstName">...</span> ! 🎓
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">
                        Voici votre activité de mentorat et les demandes en attente
                    </p>
                </div>

                <!-- Section dynamique Session en cours -->
                <section id="currentSessionContainer" class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700 mb-6 sm:mb-8 hidden">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Session en cours</h2>
                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 sm:p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center space-x-2 sm:space-x-3">
                                <div class="bg-green-100 dark:bg-green-800 text-green-600 dark:text-green-400 rounded-full p-1.5 sm:p-2">
                                    <i class="fas fa-video text-sm sm:text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">Session active</h3>
                                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate" id="currentSessionText">
                                        <!-- Rempli par JS -->
                                    </p>
                                </div>
                            </div>
                            <a href="#" id="joinSessionBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 sm:px-6 py-1.5 sm:py-2 rounded-lg font-semibold transition-colors text-sm sm:text-base flex items-center justify-center space-x-1 sm:space-x-2 w-full sm:w-auto mt-2 sm:mt-0">
                                <i class="fas fa-play text-xs sm:text-sm"></i>
                                <span>Rejoindre</span>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
                    <div class="stats-card text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-xs sm:text-sm">Sessions cette semaine</p>
                                <p class="text-xl sm:text-2xl font-bold mt-1" id="statsWeekly">-</p>
                            </div>
                            <i class="fas fa-calendar-check text-lg sm:text-2xl text-blue-200"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Heures de bénévolat</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsHours">-</p>
                            </div>
                            <i class="fas fa-clock text-lg sm:text-2xl text-green-500"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Demandes en attente</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsRequests">-</p>
                            </div>
                            <i class="fas fa-inbox text-lg sm:text-2xl text-orange-500"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Note moyenne</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsRating">-</p>
                            </div>
                            <i class="fas fa-star text-lg sm:text-2xl text-yellow-500"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                    <!-- Left Column - Sessions & Requests -->
                    <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                        <!-- Upcoming Sessions -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Mes prochaines sessions</h2>
                                <a href="sessions" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-semibold transition-colors self-start sm:self-auto">Voir tout</a>
                            </div>
                            <div class="space-y-3 sm:space-y-4" id="upcomingSessions">
                                <div class="text-center py-3 sm:py-4"><i class="fas fa-spinner fa-spin text-blue-500 text-sm sm:text-base"></i></div>
                            </div>
                        </section>

                        <!-- Pending Requests -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Demandes en attente</h2>
                                <a href="requests" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-semibold transition-colors self-start sm:self-auto">Gérer</a>
                            </div>
                            <div class="space-y-3 sm:space-y-4" id="pendingRequests">
                                <div class="text-center py-3 sm:py-4"><i class="fas fa-spinner fa-spin text-blue-500 text-sm sm:text-base"></i></div>
                            </div>
                        </section>

                        <!-- Performance Stats -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Mes performances</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 text-center">
                                <div class="p-3 sm:p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                    <div class="text-xl sm:text-2xl font-bold text-blue-600 dark:text-blue-400" id="perfHours">-</div>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Heures totales</div>
                                </div>
                                <div class="p-3 sm:p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                    <div class="text-xl sm:text-2xl font-bold text-green-600 dark:text-green-400">23</div>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Étudiants aidés</div>
                                </div>
                                <div class="p-3 sm:p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                                    <div class="text-xl sm:text-2xl font-bold text-yellow-600 dark:text-yellow-400" id="perfRating">-</div>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Note moyenne</div>
                                </div>
                                <div class="p-3 sm:p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                                    <div class="text-xl sm:text-2xl font-bold text-purple-600 dark:text-purple-400">98%</div>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Satisfaction</div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Right Column - Calendar & Quick Actions -->
                    <div class="space-y-6 sm:space-y-8">
                        <!-- Calendar -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Calendrier</h2>
                            <div id="calendar" class="h-[280px] sm:h-[350px]"></div>
                        </section>

                        <!-- Quick Actions -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Actions rapides</h2>
                            <div class="space-y-2 sm:space-y-3">
                                <a href="availability" class="flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2.5 sm:p-3 transition-colors text-sm sm:text-base">
                                    <i class="fas fa-clock text-blue-500 w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Gérer mes disponibilités</span>
                                </a>
                                <a href="requests" class="flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2.5 sm:p-3 transition-colors text-sm sm:text-base">
                                    <i class="fas fa-inbox text-blue-500 w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Voir les demandes</span>
                                </a>
                                <a href="messages" class="flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2.5 sm:p-3 transition-colors text-sm sm:text-base">
                                    <i class="fas fa-comments text-blue-500 w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Messages</span>
                                </a>
                                <a href="profile" class="flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg p-2.5 sm:p-3 transition-colors text-sm sm:text-base">
                                    <i class="fas fa-user-edit text-blue-500 w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Modifier mon profil</span>
                                </a>
                            </div>
                        </section>

                        <!-- Recent Reviews -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Avis récents</h2>
                            <div class="space-y-3 sm:space-y-4" id="recentReviews">
                                <div class="text-center py-3 sm:py-4 text-gray-500 text-sm sm:text-base">Chargement...</div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <!-- Session Details Modal -->
    <div id="sessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Détails de la session</h3>
                    <button id="closeSessionModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1"><i class="fas fa-times text-lg sm:text-xl"></i></button>
                </div>
            </div>
            <div class="p-4 sm:p-6" id="sessionModalContent"></div>
        </div>
    </div>

    <!-- Request Action Modal -->
    <div id="requestModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white" id="requestModalTitle">Traiter la demande</h3>
                    <button id="closeRequestModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1"><i class="fas fa-times text-lg sm:text-xl"></i></button>
                </div>
            </div>
            <div class="p-4 sm:p-6" id="requestModalContent"></div>
        </div>
    </div>

    <!-- JavaScript - CONNECTÉ À L'API -->
    <script>
        $(document).ready(function() {
            // Theme Management (Gardé tel quel)
            class ThemeManager {
                constructor() {
                    this.init();
                }
                init() {
                    this.loadTheme();
                    $('#themeToggle, #mobileThemeToggle').click(() => this.toggleTheme());
                }
                loadTheme() {
                    const saved = localStorage.getItem('studybuddy_theme');
                    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                        $('#themeIcon').removeClass('fa-moon').addClass('fa-sun');
                    }
                }
                toggleTheme() {
                    document.documentElement.classList.toggle('dark');
                    const isDark = document.documentElement.classList.contains('dark');
                    localStorage.setItem('studybuddy_theme', isDark ? 'dark' : 'light');
                    $('#themeIcon').toggleClass('fa-moon fa-sun');
                }
            }

            // Dashboard Logic - CONNECTÉE
            class MentorDashboard {
                constructor() {
                    this.apiUrl = '../../model/mentor/api_dashboard.php';
                    this.data = {};
                    this.init();
                }

                init() {
                    this.fetchDashboardData();
                    this.bindEvents();
                }

                fetchDashboardData() {
                    $.get(this.apiUrl, (response) => {
                        if (response.success) {
                            this.data = response.data;
                            this.updateDashboardUI();
                        } else {
                            console.error('Erreur:', response.error);
                            this.showErrorMessage();
                        }
                    }).fail(() => {
                        this.showErrorMessage();
                    });
                }

                showErrorMessage() {
                    $('#upcomingSessions').html('<p class="text-red-500 text-center py-2 text-sm">Erreur de chargement</p>');
                    $('#pendingRequests').html('<p class="text-red-500 text-center py-2 text-sm">Erreur de chargement</p>');
                    $('#recentReviews').html('<p class="text-red-500 text-center py-2 text-sm">Erreur de chargement</p>');
                }

                updateDashboardUI() {
                    // 1. Infos Perso
                    $('#userFirstName').text(this.data.userFirstName);

                    // 2. Stats
                    $('#statsWeekly').text(this.data.stats.weekly);
                    $('#statsHours').text(this.data.stats.hours + 'h');
                    $('#statsRequests').text(this.data.stats.requests);
                    $('#statsRating').text(this.data.stats.rating + '/5');

                    // Stats Performances
                    $('#perfHours').text(this.data.stats.hours);
                    $('#perfRating').text(this.data.stats.rating);

                    // 3. Session Active
                    if (this.data.currentSession) {
                        $('#currentSessionText').html(`avec ${this.data.currentSession.student_name} • ${this.data.currentSession.subject}`);
                        $('#joinSessionBtn').attr('href', `../video_room?session_id=${this.data.currentSession.id}`);
                        $('#currentSessionContainer').removeClass('hidden');
                    }

                    // 4. Listes
                    this.populateUpcomingSessions();
                    this.populatePendingRequests();
                    this.populateRecentReviews();
                    this.initializeCalendar();
                }

                populateUpcomingSessions() {
                    const container = $('#upcomingSessions');
                    container.empty();
                    if (this.data.upcomingSessions.length === 0) {
                        container.html('<p class="text-gray-500 text-center py-2 text-sm sm:text-base">Aucune session à venir.</p>');
                        return;
                    }
                    this.data.upcomingSessions.forEach(s => {
                        const date = new Date(s.date + 'T' + s.time).toLocaleDateString('fr-FR', {
                            day: 'numeric',
                            month: 'long'
                        });
                        container.append(`
                            <div class="session-card bg-gray-50 dark:bg-gray-700 rounded-lg sm:rounded-xl border border-gray-200 dark:border-gray-600 p-3 sm:p-4">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-2 sm:mb-3">
                                    <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                                        <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full p-1.5 sm:p-2 flex-shrink-0">
                                            <i class="fas fa-user-graduate text-xs sm:text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-semibold text-gray-800 dark:text-white truncate text-sm sm:text-base">${s.student}</h4>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">${s.subject}</p>
                                            <p class="text-xs text-gray-500">${date} à ${s.time.substring(0,5)} • ${s.duration}</p>
                                        </div>
                                    </div>
                                    <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full self-start sm:self-auto">Année ${s.studentLevel}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <a href="../video_room?session_id=${s.id}" class="flex-1 bg-blue-500 text-white text-center py-2 rounded-lg hover:bg-blue-600 transition text-sm font-semibold flex items-center justify-center space-x-1">
                                        <i class="fas fa-video text-xs sm:text-sm"></i>
                                        <span>Rejoindre</span>
                                    </a>
                                    <button class="bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-300 transition view-session text-sm" data-session='${JSON.stringify(s)}'><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                        `);
                    });
                }

                populatePendingRequests() {
                    const container = $('#pendingRequests');
                    container.empty();
                    if (this.data.pendingRequests.length === 0) {
                        container.html('<p class="text-gray-500 text-center py-2 text-sm sm:text-base">Aucune demande.</p>');
                        return;
                    }
                    this.data.pendingRequests.forEach(r => {
                        const date = new Date(r.requestedDate).toLocaleDateString('fr-FR', {
                            day: 'numeric',
                            month: 'short'
                        });
                        const urgencyColor = r.urgency === 'high' ? 'red' : 'orange';
                        container.append(`
                            <div class="request-card bg-white dark:bg-gray-800 rounded-lg sm:rounded-xl border border-${urgencyColor}-200 dark:border-${urgencyColor}-800 p-3 sm:p-4">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-2 sm:mb-3">
                                    <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                                        <div class="bg-${urgencyColor}-100 dark:bg-${urgencyColor}-900 text-${urgencyColor}-600 rounded-full p-1.5 sm:p-2 flex-shrink-0">
                                            <i class="fas fa-clock text-xs sm:text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-semibold text-gray-800 dark:text-white truncate text-sm sm:text-base">${r.student}</h4>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">${r.subject}</p>
                                        </div>
                                    </div>
                                    <span class="bg-${urgencyColor}-100 dark:bg-${urgencyColor}-900 text-${urgencyColor}-800 text-xs px-2 py-1 rounded-full self-start sm:self-auto">Année ${r.studentLevel}</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-1 sm:mb-2">Souhaité : ${date} à ${r.requestedTime.substring(0,5)}</p>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 sm:mb-3 italic truncate">"${r.message || ''}"</p>
                                <div class="flex gap-2">
                                    <button class="flex-1 bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition text-sm font-semibold accept-request" data-id="${r.id}"><i class="fas fa-check"></i></button>
                                    <button class="flex-1 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition text-sm font-semibold decline-request" data-id="${r.id}"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        `);
                    });
                }

                populateRecentReviews() {
                    const container = $('#recentReviews');
                    container.empty();
                    if (this.data.recentReviews.length === 0) {
                        container.html('<p class="text-gray-500 text-center text-sm py-2">Aucun avis récent.</p>');
                        return;
                    }
                    this.data.recentReviews.forEach(r => {
                        const stars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
                        container.append(`
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 sm:p-4">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-1 mb-2">
                                    <div class="min-w-0">
                                        <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${r.student}</div>
                                        <div class="text-yellow-400 text-xs sm:text-sm">${stars}</div>
                                    </div>
                                    <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-1 rounded self-start sm:self-auto mt-1 sm:mt-0">${r.subject}</span>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 line-clamp-2">"${r.comment}"</p>
                            </div>
                        `);
                    });
                }

                initializeCalendar() {
                    const calendarEl = document.getElementById('calendar');
                    if (!calendarEl) return;

                    const events = this.data.upcomingSessions.map(s => ({
                        title: s.subject + ' - ' + s.student,
                        start: s.date + 'T' + s.time,
                        color: '#3b82f6'
                    }));

                    const calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        headerToolbar: {
                            left: 'prev,next',
                            center: 'title',
                            right: 'listWeek'
                        },
                        events: events,
                        height: 'auto',
                        locale: 'fr',
                        contentHeight: 'auto',
                        aspectRatio: 1.3,
                        views: {
                            dayGridMonth: {
                                titleFormat: {
                                    year: 'numeric',
                                    month: 'long'
                                }
                            }
                        }
                    });
                    calendar.render();
                }

                handleRequestAction(action, id) {
                    if (!confirm(action === 'accept' ? "Accepter cette session ?" : "Refuser cette demande ?")) return;

                    $.ajax({
                        url: this.apiUrl,
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                            action: action,
                            request_id: id
                        }),
                        success: (res) => {
                            if (res.success) {
                                this.showToast(action === 'accept' ? 'Session confirmée !' : 'Demande refusée.', 'success');
                                this.fetchDashboardData();
                            } else {
                                this.showToast('Erreur: ' + res.error, 'error');
                            }
                        },
                        error: () => {
                            this.showToast('Erreur de connexion au serveur', 'error');
                        }
                    });
                }

                bindEvents() {
                    // Boutons Accepter/Refuser
                    $(document).on('click', '.accept-request', (e) => {
                        this.handleRequestAction('accept', $(e.currentTarget).data('id'));
                    });
                    $(document).on('click', '.decline-request', (e) => {
                        this.handleRequestAction('decline', $(e.currentTarget).data('id'));
                    });

                    // Modal Détails Session
                    $(document).on('click', '.view-session', (e) => {
                        const s = $(e.currentTarget).data('session');
                        $('#sessionModalContent').html(`
                            <h4 class="font-bold text-base sm:text-lg mb-2">${s.subject}</h4>
                            <p class="text-sm sm:text-base mb-1"><strong>Étudiant:</strong> ${s.student} (Année ${s.studentLevel})</p>
                            <p class="text-sm sm:text-base mb-1"><strong>Date:</strong> ${s.date} à ${s.time}</p>
                            <p class="text-sm sm:text-base mb-1"><strong>Durée:</strong> ${s.duration}</p>
                            <p class="mt-2 text-sm sm:text-base"><strong>Objectifs:</strong> ${s.objectives || 'Non définis'}</p>
                            <a href="../video_room?session_id=${s.id}" class="block mt-4 bg-blue-500 text-white text-center py-2 rounded hover:bg-blue-600 transition text-sm sm:text-base">Rejoindre la session</a>
                        `);
                        $('#sessionModal').removeClass('hidden');
                    });

                    // Fermeture Modals
                    $('#closeSessionModal').click(() => $('#sessionModal').addClass('hidden'));
                    $('#closeRequestModal').click(() => $('#requestModal').addClass('hidden'));

                    // Close modals on Escape key
                    $(document).keyup((e) => {
                        if (e.key === "Escape") {
                            $('#sessionModal').addClass('hidden');
                            $('#requestModal').addClass('hidden');
                        }
                    });
                }

                showToast(message, type = 'success') {
                    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
                    const toast = $(`
                        <div class="fixed bottom-4 sm:bottom-5 right-3 sm:right-5 ${bgColor} text-white px-3 sm:px-4 py-2 sm:py-3 rounded-lg shadow-lg flex items-center space-x-2 transform translate-y-20 transition-all duration-300 z-50 max-w-[90vw]">
                            <i class="fas ${type === 'success' ? 'fa-check' : 'fa-exclamation-triangle'} text-xs sm:text-sm"></i>
                            <span class="text-xs sm:text-sm font-medium">${message}</span>
                        </div>
                    `);
                    $('body').append(toast);
                    setTimeout(() => toast.removeClass('translate-y-20'), 100);
                    setTimeout(() => {
                        toast.addClass('translate-y-20 opacity-0');
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                }
            }

            const themeManager = new ThemeManager();
            const mentorDashboard = new MentorDashboard();

            // Handle responsive calendar
            function handleCalendarResponsive() {
                const calendarEl = document.getElementById('calendar');
                if (!calendarEl) return;

                const calendar = $(calendarEl).data('fullCalendar');
                if (calendar) {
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
                            right: 'listWeek'
                        });
                    }
                }
            }

            window.addEventListener('resize', handleCalendarResponsive);
            setTimeout(handleCalendarResponsive, 1000);
        });
    </script>
    </body>

    </html>