<!-- Header -->
<?php include 'partials/header.php'?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include 'partials/sidebar.php'?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-0 ml-0 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <!-- Header Section -->
            <div class="mb-6 sm:mb-8">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2">
                    Mes Sessions <span class="text-primary-600 dark:text-primary-400">d'aide</span>
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">
                    Gérez vos sessions de mentorat passées, à venir et annulées
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">À venir</p>
                            <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsUpcoming">-</p>
                        </div>
                        <i class="fas fa-clock text-xl sm:text-2xl text-blue-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Terminées</p>
                            <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsCompleted">-</p>
                        </div>
                        <i class="fas fa-check-circle text-xl sm:text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Heures totales</p>
                            <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsHours">-</p>
                        </div>
                        <i class="fas fa-chart-line text-xl sm:text-2xl text-purple-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm" id="statsMentorsLabel">Mentors</p>
                            <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsMentors">-</p>
                        </div>
                        <i class="fas fa-users text-xl sm:text-2xl text-orange-500"></i>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 mb-4 sm:mb-6 overflow-hidden">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex overflow-x-auto hide-scrollbar" id="sessionTabs">
                        <button class="tab-button flex-shrink-0 px-3 sm:px-6 py-3 font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 border-b-2 border-transparent active-tab text-xs sm:text-sm" data-tab="upcoming">
                            <i class="fas fa-clock mr-1 sm:mr-2 text-xs sm:text-sm"></i><span class="hidden sm:inline">Sessions à venir</span><span class="sm:hidden">À venir</span>
                        </button>
                        <button class="tab-button flex-shrink-0 px-3 sm:px-6 py-3 font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 border-b-2 border-transparent text-xs sm:text-sm" data-tab="to_confirm">
                            <i class="fas fa-question-circle mr-1 sm:mr-2 text-xs sm:text-sm"></i><span class="hidden sm:inline">À confirmer</span><span class="sm:hidden">Confirmer</span>
                        </button>
                        <button class="tab-button flex-shrink-0 px-3 sm:px-6 py-3 font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 border-b-2 border-transparent text-xs sm:text-sm" data-tab="pending">
                            <i class="fas fa-hourglass-half mr-1 sm:mr-2 text-xs sm:text-sm"></i><span class="hidden sm:inline">En attente</span><span class="sm:hidden">Attente</span>
                        </button>
                        <button class="tab-button flex-shrink-0 px-3 sm:px-6 py-3 font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 border-b-2 border-transparent text-xs sm:text-sm" data-tab="completed">
                            <i class="fas fa-check-circle mr-1 sm:mr-2 text-xs sm:text-sm"></i><span class="hidden sm:inline">Terminées</span><span class="sm:hidden">Terminées</span>
                        </button>
                        <button class="tab-button flex-shrink-0 px-3 sm:px-6 py-3 font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 border-b-2 border-transparent text-xs sm:text-sm" data-tab="cancelled">
                            <i class="fas fa-times-circle mr-1 sm:mr-2 text-xs sm:text-sm"></i><span class="hidden sm:inline">Annulées</span><span class="sm:hidden">Annulées</span>
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Sessions Content -->
            <div id="sessionsContainer" class="space-y-3 sm:space-y-6 min-h-[200px] sm:min-h-[300px]">
                <!-- Les cartes seront injectées ici via JS -->
                <div class="text-center py-8 sm:py-12">
                    <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i>
                    <p class="mt-3 sm:mt-4 text-gray-500 dark:text-gray-400 text-sm sm:text-base">Chargement des sessions...</p>
                </div>
            </div>

            <!-- Empty State Template (Hidden) -->
            <div id="emptyStateTemplate" class="hidden text-center py-8 sm:py-12">
                <div class="bg-gray-100 dark:bg-gray-800 rounded-full w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-calendar-times text-2xl sm:text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-600 dark:text-gray-400 mb-1 sm:mb-2">Aucune session trouvée</h3>
                <p class="text-gray-500 dark:text-gray-500 mb-4 sm:mb-6 text-sm sm:text-base">Vous n'avez pas de sessions dans cette catégorie.</p>
                <a href="search" class="bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold inline-block text-sm sm:text-base">
                    <i class="fas fa-search mr-2 text-xs sm:text-sm"></i>Trouver un mentor
                </a>
            </div>
        </div>
    </main>
</div>

<!-- Modal Détails -->
<div id="sessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-2xl w-full max-h-[85vh] sm:max-h-[90vh] overflow-y-auto mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Détails de la session</h3>
            <button onclick="$('#sessionModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>
        <div class="p-4 sm:p-6" id="sessionModalContent">
            <!-- Contenu injecté JS -->
        </div>
    </div>
</div>

<!-- Modal Annulation -->
<div id="cancelModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Annuler la session</h3>
        </div>
        <div class="p-4 sm:p-6">
            <p class="text-gray-600 dark:text-gray-400 mb-3 sm:mb-4 text-sm sm:text-base">Êtes-vous sûr ? Cette action est irréversible.</p>
            <input type="hidden" id="cancelSessionId">
            <div class="mb-3 sm:mb-4">
                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Raison</label>
                <select id="cancelReason" class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                    <option value="schedule">Problème d'emploi du temps</option>
                    <option value="preparation">Manque de préparation</option>
                    <option value="emergency">Urgence personnelle</option>
                    <option value="other">Autre raison</option>
                </select>
            </div>
            <div class="flex space-x-2 sm:space-x-3">
                <button onclick="$('#cancelModal').addClass('hidden')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm sm:text-base">Retour</button>
                <button id="confirmCancelBtn" class="flex-1 bg-red-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-red-600 transition-colors text-sm sm:text-base">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Terminer Session Présentielle -->
<div id="endSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Terminer la session</h3>
        </div>
        <div class="p-4 sm:p-6">
            <p class="text-gray-600 dark:text-gray-400 mb-4 sm:mb-6 text-sm sm:text-base">Une notification sera envoyée à l'étudiant pour confirmer la réalisation de la session.</p>
            <input type="hidden" id="endSessionId">
            <div class="flex space-x-2 sm:space-x-3">
                <button onclick="$('#endSessionModal').addClass('hidden')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm sm:text-base">Annuler</button>
                <button id="confirmEndBtn" class="flex-1 bg-green-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-green-600 transition-colors text-sm sm:text-base">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Approuver Session Présentielle (Étudiant) -->
<div id="approveSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Confirmer votre présence</h3>
        </div>
        <div class="p-4 sm:p-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
                <p class="text-gray-700 dark:text-gray-300 mb-2 sm:mb-3 text-xs sm:text-sm">
                    <strong>Action:</strong> En confirmant votre présence, vous validez que vous avez assisté à cette session de mentorat.
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-2 sm:mb-3 text-xs sm:text-sm">
                    Cette confirmation permettra au mentor de mettre à jour ses statistiques:
                </p>
                <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 text-xs sm:text-sm space-y-1">
                    <li>Nombre total de sessions données</li>
                    <li>Nombre d'étudiants aidés</li>
                    <li>Heures totales de mentorat</li>
                </ul>
            </div>
            <input type="hidden" id="approveSessionId">
            <div class="flex space-x-2 sm:space-x-3">
                <button onclick="$('#approveSessionModal').addClass('hidden')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm sm:text-base">Annuler</button>
                <button id="confirmApproveBtn" class="flex-1 bg-green-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-green-600 transition-colors text-sm sm:text-base">Confirmer</button>
            </div>
        </div>
    </div>
</div>
<?php include 'partials/footer.php'?>
<style>
    .active-tab { border-bottom-color: #0ea5e9 !important; color: #0ea5e9 !important; background-color: rgba(14, 165, 233, 0.05); }
    .hide-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    .hide-scrollbar::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }
</style>

<script>
    $(document).ready(function() {
        class SessionManager {
            constructor() {
                this.apiUrl = '../model/session/api_sessions.php';
                this.currentTab = 'upcoming';
                this.init();
            }

            init() {
                this.loadStats();
                this.loadSessions(this.currentTab);
                this.bindEvents();
                this.setupResponsive();
            }

            setupResponsive() {
                // Ajuster le layout des cartes en fonction de la taille d'écran
                $(window).on('resize', () => {
                    if (this.currentTab) {
                        // Recharger les sessions pour ajuster le layout
                        setTimeout(() => this.loadSessions(this.currentTab), 100);
                    }
                });
            }

            loadStats() {
                fetch(`${this.apiUrl}?action=stats`)
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            $('#statsUpcoming').text(data.stats.upcoming);
                            $('#statsCompleted').text(data.stats.completed);
                            $('#statsHours').text(data.stats.hours + 'h');
                            $('#statsMentors').text(data.stats.mentors);
                            
                            // Adapter le label sur mobile
                            if ($(window).width() < 640) {
                                $('#statsMentorsLabel').text('Mentors');
                            }
                        }
                    });
            }

            loadSessions(tab) {
                $('#sessionsContainer').html('<div class="text-center py-8 sm:py-12"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i><p class="mt-3 sm:mt-4 text-gray-500 dark:text-gray-400 text-sm sm:text-base">Chargement...</p></div>');
                
                fetch(`${this.apiUrl}?action=list&tab=${tab}`)
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            this.renderSessions(data.sessions, tab);
                        }
                    });
            }

            renderSessions(sessions, tab) {
                const container = $('#sessionsContainer');
                container.empty();

                if(sessions.length === 0) {
                    const emptyHtml = $('#emptyStateTemplate').clone().removeClass('hidden').removeAttr('id');
                    container.append(emptyHtml);
                    return;
                }

                sessions.forEach(session => {
                    const dateObj = new Date(session.session_date);
                    const dateStr = this.formatDateForDisplay(dateObj);
                    const timeStr = session.start_time.substring(0, 5);
                    const isMobile = $(window).width() < 768;
                    
                    // Badge status logic
                    let statusBadge = '';
                    let buttons = '';
                    let iconClass = 'fa-video text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-900';
                    
                    if(session.status === 'confirmed') {
                        statusBadge = '<span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">Confirmée</span>';
                        
                        // Si c'est une session présentielle et utilisateur est mentor
                        if(session.modality === 'in_person' && session.is_mentor) {
                            buttons = `
                                <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 text-xs sm:text-sm btn-start-in-person" data-id="${session.id}">
                                    <i class="fas fa-play mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? '' : 'Commencer'}
                                </button>
                                <button class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 text-xs sm:text-sm btn-cancel" data-id="${session.id}">
                                    <i class="fas fa-times mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? '' : 'Annuler'}
                                </button>
                            `;
                        } else if(session.modality === 'in_person') {
                            // Étudiant - session présentielle
                            buttons = `
                                <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 text-xs sm:text-sm">${isMobile ? 'Présentiel' : 'En personne'}</button>
                                <button class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 text-xs sm:text-sm btn-cancel" data-id="${session.id}">
                                    <i class="fas fa-times mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? '' : 'Annuler'}
                                </button>
                            `;
                        } else {
                            // Online
                            buttons = `
                                <a href="video_room?session_id=${session.id}" class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 text-xs sm:text-sm">
                                    <i class="fas fa-video mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? 'Rejoindre' : 'Rejoindre'}
                                </a>
                                <button class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 text-xs sm:text-sm btn-cancel" data-id="${session.id}">
                                    <i class="fas fa-times mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? '' : 'Annuler'}
                                </button>
                            `;
                        }
                    } else if (session.status === 'pending') {
                        statusBadge = '<span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">En attente</span>';
                        iconClass = 'fa-hourglass-half text-yellow-600 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-900';
                        buttons = `
                            <button class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 text-xs sm:text-sm btn-cancel" data-id="${session.id}">
                                <i class="fas fa-times mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? '' : 'Annuler'}
                            </button>
                        `;
                    } else if (session.status === 'in_progress') {
                        statusBadge = '<span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">En cours</span>';
                        iconClass = 'fa-hourglass-half text-purple-600 dark:text-purple-400 bg-purple-100 dark:bg-purple-900';
                        
                        if(session.is_mentor) {
                            // Mentor seulement
                            buttons = `
                                <button class="bg-green-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-green-600 text-xs sm:text-sm btn-end-in-person" data-id="${session.id}">
                                    <i class="fas fa-stop mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? 'Terminer' : 'Terminer'}
                                </button>
                            `;
                        } else if(session.modality === 'in_person') {
                            // Étudiant - confirmer sa présence avec modal
                            buttons = `
                                <button class="bg-green-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-green-600 text-xs sm:text-sm btn-approve-in-person" data-id="${session.id}">
                                    <i class="fas fa-thumbs-up mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? 'Approuver' : 'Approuver'}
                                </button>
                                <button class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 text-xs sm:text-sm btn-reject-in-person" data-id="${session.id}">
                                    <i class="fas fa-times mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? 'Absent' : 'Non présent'}
                                </button>
                            `;
                        }
                    } else if (session.status === 'completed') {
                        statusBadge = '<span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">Terminée</span>';
                        iconClass = 'fa-check text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-900';
                        buttons = `
                            <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 text-xs sm:text-sm btn-details" data-session='${JSON.stringify(session)}'>
                                <i class="fas fa-eye mr-1 sm:mr-2 text-xs sm:text-sm"></i>${isMobile ? 'Détails' : 'Voir détails'}
                            </button>
                        `;
                    } else {
                        statusBadge = '<span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold">Annulée</span>';
                        iconClass = 'fa-times text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900';
                    }

                    // Format date for mobile
                    const displayDate = isMobile ? 
                        dateObj.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' }) : 
                        dateStr;

                    const card = `
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-4 sm:p-6 transition-all hover:shadow-xl cursor-pointer card-session" data-session='${JSON.stringify(session)}'>
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                <div class="flex items-start space-x-3 sm:space-x-4 mb-3 sm:mb-4 lg:mb-0">
                                    <div class="rounded-full p-2 sm:p-3 ${iconClass}">
                                        <i class="fas ${iconClass.split(' ')[0]} text-base sm:text-lg"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-3 mb-2 gap-1 sm:gap-0">
                                            <h3 class="font-bold text-base sm:text-lg text-gray-800 dark:text-white truncate capitalize">${session.subject_name}</h3>
                                            ${statusBadge}
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-1 sm:gap-2 lg:gap-4 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                                            <div class="flex items-center truncate">
                                                <i class="fas fa-user mr-1 sm:mr-2 text-xs sm:text-sm"></i> 
                                                <span class="truncate">${session.is_mentor ? session.mentor_first_name + ' ' + session.mentor_last_name + (isMobile ? '' : ' (Étudiant)') : session.mentor_first_name + ' ' + session.mentor_last_name}</span>
                                            </div>
                                            <div class="flex items-center capitalize truncate">
                                                <i class="fas fa-calendar mr-1 sm:mr-2 text-xs sm:text-sm"></i> 
                                                <span class="truncate">${displayDate}</span>
                                            </div>
                                            <div class="flex items-center truncate">
                                                <i class="fas fa-clock mr-1 sm:mr-2 text-xs sm:text-sm"></i> 
                                                <span class="truncate">${timeStr} (${session.duration_minutes} min)</span>
                                            </div>
                                            ${session.modality === 'in_person' ? 
                                                `<div class="flex items-center truncate"><i class="fas fa-map-marker-alt mr-1 sm:mr-2 text-xs sm:text-sm"></i> ${isMobile ? 'Présentiel' : 'En personne'}</div>` : 
                                                ''}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-2 sm:space-x-2 mt-3 sm:mt-0 lg:mt-0 stop-propagation">
                                    ${buttons}
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(card);
                });
            }

            formatDateForDisplay(date) {
                const isMobile = $(window).width() < 768;
                if (isMobile) {
                    return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
                }
                return date.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'short' });
            }

            bindEvents() {
                const self = this;

                // Click Onglets
                $('.tab-button').click(function() {
                    $('.tab-button').removeClass('active-tab');
                    $(this).addClass('active-tab');
                    self.currentTab = $(this).data('tab');
                    self.loadSessions(self.currentTab);
                });

                // Click Annuler (Ouvrir Modal)
                $(document).on('click', '.btn-cancel', function(e) {
                    e.stopPropagation();
                    $('#cancelSessionId').val($(this).data('id'));
                    $('#cancelModal').removeClass('hidden');
                });

                // Commencer session présentielle (Mentor)
                $(document).on('click', '.btn-start-in-person', function(e) {
                    e.stopPropagation();
                    const sessionId = $(this).data('id');
                    
                    if(confirm('Commencer la session présentielle ?')) {
                        fetch(self.apiUrl, {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({ action: 'start_in_person', session_id: sessionId })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                self.loadSessions(self.currentTab);
                                self.loadStats();
                                self.showToast('Session démarrée avec succès', 'success');
                            } else {
                                self.showToast('Erreur: ' + (data.error || 'Impossible de commencer'), 'error');
                            }
                        });
                    }
                });

                // Click bouton Détails
                $(document).on('click', '.btn-details', function(e) {
                    e.stopPropagation();
                    const session = $(this).data('session');
                    self.showSessionDetails(session);
                });

                // Confirmer présence à session présentielle (Étudiant)
                $(document).on('click', '.btn-confirm-in-person', function(e) {
                    e.stopPropagation();
                    const sessionId = $(this).data('id');
                    
                    if(confirm('Confirmer que vous avez assisté à cette session ?')) {
                        fetch(self.apiUrl, {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({ action: 'confirm_in_person', session_id: sessionId })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                self.loadSessions(self.currentTab);
                                self.loadStats();
                                self.showToast('Présence confirmée', 'success');
                            } else {
                                self.showToast('Erreur: ' + (data.error || 'Impossible de confirmer'), 'error');
                            }
                        });
                    }
                });

                // Approuver présence à session présentielle (Étudiant - Modal)
                $(document).on('click', '.btn-approve-in-person', function(e) {
                    e.stopPropagation();
                    const sessionId = $(this).data('id');
                    
                    $('#approveSessionId').val(sessionId);
                    $('#approveSessionModal').removeClass('hidden');
                });

                // Confirmer approbation de session
                $('#confirmApproveBtn').click(function() {
                    const sessionId = $('#approveSessionId').val();
                    
                    fetch(self.apiUrl, {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ action: 'confirm_in_person', session_id: sessionId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            $('#approveSessionModal').addClass('hidden');
                            self.loadSessions(self.currentTab);
                            self.loadStats();
                            self.showToast('Présence confirmée', 'success');
                        } else {
                            self.showToast('Erreur: ' + (data.error || 'Impossible de confirmer'), 'error');
                        }
                    });
                });

                // Refuser présence à session présentielle (Étudiant)
                $(document).on('click', '.btn-reject-in-person', function(e) {
                    e.stopPropagation();
                    const sessionId = $(this).data('id');
                    
                    if(confirm('Indiquer que vous n\'avez pas assisté à cette session ?')) {
                        fetch(self.apiUrl, {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({ action: 'reject_in_person', session_id: sessionId })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                self.loadSessions(self.currentTab);
                                self.loadStats();
                                self.showToast('Absence signalée', 'info');
                            } else {
                                self.showToast('Erreur: ' + (data.error || 'Impossible de refuser'), 'error');
                            }
                        });
                    }
                });

                // Terminer session présentielle (Mentor)
                $(document).on('click', '.btn-end-in-person', function(e) {
                    e.stopPropagation();
                    const sessionId = $(this).data('id');
                    
                    $('#endSessionId').val(sessionId);
                    $('#endSessionModal').removeClass('hidden');
                });

                // Confirmer fin de session
                $('#confirmEndBtn').click(function() {
                    const sessionId = $('#endSessionId').val();
                    
                    fetch(self.apiUrl, {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ action: 'end_in_person', session_id: sessionId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            $('#endSessionModal').addClass('hidden');
                            self.loadSessions(self.currentTab);
                            self.loadStats();
                            self.showToast('Session terminée', 'success');
                        } else {
                            self.showToast('Erreur: ' + (data.error || 'Impossible de terminer'), 'error');
                        }
                    });
                });

                // Confirmer Annulation
                $('#confirmCancelBtn').click(function() {
                    const id = $('#cancelSessionId').val();
                    const reason = $('#cancelReason').val();
                    
                    fetch(self.apiUrl, {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ action: 'cancel', session_id: id, reason: reason })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            $('#cancelModal').addClass('hidden');
                            self.loadSessions(self.currentTab);
                            self.loadStats();
                            self.showToast('Session annulée', 'info');
                        } else {
                            self.showToast('Erreur: ' + (data.error || 'Impossible d\'annuler'), 'error');
                        }
                    });
                });

                // Click Carte (Détails)
                $(document).on('click', '.card-session', function(e) {
                    if($(e.target).closest('.stop-propagation').length || 
                       $(e.target).hasClass('stop-propagation') ||
                       $(e.target).is('a')) return;

                    const session = $(this).data('session');
                    self.showSessionDetails(session);
                });

                // Fermer les modals en cliquant à l'extérieur
                $('.fixed.inset-0').on('click', function(e) {
                    if ($(e.target).attr('id') === 'sessionModal' || 
                        $(e.target).attr('id') === 'cancelModal' ||
                        $(e.target).attr('id') === 'endSessionModal' ||
                        $(e.target).attr('id') === 'approveSessionModal') {
                        $(this).addClass('hidden');
                    }
                });
            }

            showSessionDetails(session) {
                const dateObj = new Date(session.session_date);
                const isMobile = $(window).width() < 768;
                
                $('#sessionModalContent').html(`
                    <div class="space-y-3 sm:space-y-4 text-gray-800 dark:text-white">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Matière</label>
                                <p class="font-medium text-sm sm:text-base">${session.subject_name}</p>
                            </div>
                            <div>
                                <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Mentor</label>
                                <p class="font-medium text-sm sm:text-base">${session.mentor_first_name} ${session.mentor_last_name}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Date</label>
                                <p class="font-medium text-sm sm:text-base">${isMobile ? dateObj.toLocaleDateString('fr-FR') : dateObj.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}</p>
                            </div>
                            <div>
                                <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Heure</label>
                                <p class="font-medium text-sm sm:text-base">${session.start_time.substring(0,5)} - ${session.end_time.substring(0,5)}</p>
                            </div>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Statut</label>
                            <p class="font-medium text-sm sm:text-base capitalize">${session.status.replace('_', ' ')}</p>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Modalité</label>
                            <p class="font-medium text-sm sm:text-base">${session.modality === 'in_person' ? 'En personne' : 'En ligne'}</p>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Description</label>
                            <p class="mt-1 text-sm sm:text-base">${session.description || 'Aucune description'}</p>
                        </div>
                        ${session.meeting_link ? `
                            <div>
                                <label class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 block mb-1">Lien de la session</label>
                                <a href="video_room?session_id=${session.id}" class="block text-primary-500 hover:underline text-sm sm:text-base">
                                    <i class="fas fa-video mr-2 text-xs sm:text-sm"></i>Rejoindre la salle
                                </a>
                            </div>
                        ` : ''}
                    </div>
                `);
                $('#sessionModal').removeClass('hidden');
            }

            showToast(message, type = 'info') {
                const bgColor = type === 'success' ? 'bg-green-500' : 
                              type === 'error' ? 'bg-red-500' : 'bg-blue-500';
                const icon = type === 'success' ? 'fa-check-circle' : 
                            type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle';
                
                const toast = $(`
                    <div class="fixed top-4 right-3 left-3 sm:right-4 sm:left-auto ${bgColor} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform -translate-y-full max-w-sm mx-auto sm:mx-0">
                        <div class="flex items-center space-x-2">
                            <i class="fas ${icon} text-xs sm:text-sm"></i>
                            <span class="text-xs sm:text-sm truncate">${message}</span>
                        </div>
                    </div>
                `);
                
                $('body').append(toast);
                
                setTimeout(() => {
                    toast.removeClass('-translate-y-full');
                }, 100);
                
                setTimeout(() => {
                    toast.addClass('-translate-y-full');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }
        }

        const sessionManager = new SessionManager();
    });
</script>
</body>
</html>