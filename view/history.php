<?php 
include_once 'partials/header.php';
?>

<div class="flex flex-1 flex-col lg:flex-row">
    <?php include_once 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 transition-all duration-300 overflow-x-hidden">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <!-- Header Section -->
            <div class="mb-6 sm:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6 mb-4 sm:mb-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">
                            <i class="fas fa-history text-primary-500 mr-2 sm:mr-3"></i>
                            Historique des Sessions
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-base sm:text-lg">
                            Retrouvez l'historique complet de vos sessions de mentorat
                        </p>
                    </div>
                    <div class="flex space-x-2 sm:space-x-3">
                        <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold shadow-lg flex items-center space-x-1 sm:space-x-2 text-sm sm:text-base whitespace-nowrap">
                            <i class="fas fa-download text-xs sm:text-sm"></i>
                            <span>Exporter</span>
                        </button>
                    </div>
                </div>

                <!-- Stats Summary -->
                <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Sessions totales</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-total">-</p>
                            </div>
                            <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full p-2 sm:p-3">
                                <i class="fas fa-calendar-check text-lg sm:text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Heures totales</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-hours">-</p>
                            </div>
                            <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full p-2 sm:p-3">
                                <i class="fas fa-clock text-lg sm:text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Note moyenne</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-rating">-</p>
                            </div>
                            <div class="bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-400 rounded-full p-2 sm:p-3">
                                <i class="fas fa-star text-lg sm:text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Mentors différents</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-mentors">-</p>
                            </div>
                            <div class="bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full p-2 sm:p-3">
                                <i class="fas fa-users text-lg sm:text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mb-6 sm:mb-8 border border-gray-100 dark:border-gray-700">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Période</label>
                        <select id="filter-period" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="all">Toutes les périodes</option>
                            <option value="month">Ce mois</option>
                            <option value="3months">3 derniers mois</option>
                            <option value="year">Cette année</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Matière</label>
                        <input type="text" id="filter-subject" placeholder="Maths, Anglais..." class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Statut</label>
                        <select id="filter-status" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="">Tous</option>
                            <option value="completed">Terminées</option>
                            <option value="cancelled">Annulées</option>
                            <option value="confirmed">Confirmées (Passées)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Note</label>
                        <select id="filter-rating" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="0">Toutes</option>
                            <option value="5">5 étoiles</option>
                            <option value="4">4+ étoiles</option>
                        </select>
                    </div>
                </div>

                <!-- Advanced Filters Toggle -->
                <div class="mt-3 sm:mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 hidden" id="advancedFilters">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Type</label>
                        <select id="filter-type" class="w-full px-3 sm:px-4 py-2 sm:py-3 border rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="">Tous</option>
                            <option value="online">En ligne</option>
                            <option value="in_person">En présentiel</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col xs:flex-row xs:justify-between xs:items-center gap-2 sm:gap-0 mt-3 sm:mt-4">
                    <button class="text-primary-600 hover:text-primary-700 font-semibold text-xs sm:text-sm flex items-center space-x-1 sm:space-x-1 order-2 xs:order-1" onclick="$('#advancedFilters').slideToggle()">
                        <i class="fas fa-sliders-h text-xs sm:text-sm"></i>
                        <span>Filtres avancés</span>
                    </button>
                    <button id="resetFilters" class="text-gray-600 hover:text-gray-700 text-xs sm:text-sm flex items-center space-x-1 sm:space-x-1 order-1 xs:order-2">
                        <i class="fas fa-redo text-xs sm:text-sm"></i>
                        <span>Réinitialiser</span>
                    </button>
                </div>
            </div>

            <!-- Sessions Timeline -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="border-b border-gray-200 dark:border-gray-700 p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Liste des Sessions</h3>
                    <select id="filter-sort" class="border-0 bg-transparent text-gray-600 dark:text-gray-400 text-sm sm:text-base px-0 py-1 sm:py-0">
                        <option value="recent">Plus récentes</option>
                        <option value="oldest">Plus anciennes</option>
                        <option value="rating">Meilleures notes</option>
                    </select>
                </div>

                <div id="historyContainer" class="divide-y divide-gray-200 dark:divide-gray-700">
                    <div class="text-center py-8 sm:py-12">
                        <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i>
                    </div>
                </div>

                <div class="p-4 sm:p-6 border-t border-gray-200 dark:border-gray-700 text-center">
                    <button id="loadMore" class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-200 transition-colors font-semibold text-sm sm:text-base">
                        <i class="fas fa-sync-alt mr-1 sm:mr-2"></i>Charger plus
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Détails -->
<div id="sessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-2 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-full sm:max-w-lg w-full max-h-[90vh] overflow-y-auto m-2 sm:m-0">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Détails de la Session</h3>
            <button onclick="$('#sessionModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>
        <div class="p-4 sm:p-6" id="sessionModalContent"></div>
    </div>
</div>

<?php include 'partials/footer.php'?>
<style>
    /* Breakpoints personnalisés */
    @media (max-width: 639px) {
        .xs\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    
    @media (max-width: 479px) {
        .xs\:grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }
    
    /* Amélioration responsive pour les cartes de session */
    @media (max-width: 767px) {
        .session-card-actions {
            margin-top: 0.75rem;
            justify-content: flex-start;
        }
    }
</style>

<script>
    const apiUrl = '../model/student/api_history.php';
    let offset = 0;
    const limit = 10;

    $(document).ready(function() {
        loadStats();
        loadHistory(true); // true = reset list

        // Events - version mobile optimisée
        $('select[id^="filter-"], #filter-subject').on('change input', function() {
            // Debounce pour l'input text
            if(this.id === 'filter-subject') {
                clearTimeout(window.searchTimeout);
                window.searchTimeout = setTimeout(() => loadHistory(true), 500);
            } else {
                loadHistory(true);
            }
        });

        $('#resetFilters').click(function() {
            $('select').prop('selectedIndex', 0);
            $('input').val('');
            loadHistory(true);
        });

        $('#loadMore').click(() => loadHistory(false));
        
        // Optimisation pour les écrans tactiles
        if('ontouchstart' in window) {
            $('select, input').addClass('touch-friendly');
        }
    });

    function loadStats() {
        $.get(apiUrl + '?action=stats', function(res) {
            if(res.success) {
                $('#stat-total').text(res.stats.total_sessions);
                $('#stat-hours').text(res.stats.total_hours + 'h');
                $('#stat-rating').text(res.stats.avg_rating + '/5');
                $('#stat-mentors').text(res.stats.unique_mentors);
            }
        });
    }

    function loadHistory(reset) {
        if(reset) {
            offset = 0;
            $('#historyContainer').html('<div class="text-center py-8 sm:py-12"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i></div>');
        }

        const filters = {
            period: $('#filter-period').val(),
            subject: $('#filter-subject').val(),
            status: $('#filter-status').val(),
            rating: $('#filter-rating').val(),
            type: $('#filter-type').val(),
            sort: $('#filter-sort').val()
        };

        const queryString = $.param(filters) + `&offset=${offset}&limit=${limit}`;

        $.get(apiUrl + '?action=list&' + queryString, function(res) {
            if(res.success) {
                if(reset) $('#historyContainer').empty();
                
                if(res.history.length === 0 && offset === 0) {
                    $('#historyContainer').html('<div class="text-center py-8 sm:py-12 text-gray-500 text-sm sm:text-base">Aucune session trouvée.</div>');
                    $('#loadMore').hide();
                    return;
                }

                if(res.history.length < limit) $('#loadMore').hide();
                else $('#loadMore').show();

                offset += res.history.length;
                renderSessions(res.history);
            }
        });
    }

    function renderSessions(sessions) {
        const container = $('#historyContainer');
        
        sessions.forEach(s => {
            const date = new Date(s.session_date).toLocaleDateString('fr-FR', {day: 'numeric', month: 'short', year: 'numeric'});
            
            // Badge Statut - taille responsive
            let statusBadge = '<span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full text-xs">Inconnu</span>';
            let iconBox = '<div class="bg-gray-100 rounded-lg sm:rounded-xl p-2 sm:p-3"><i class="fas fa-question text-sm sm:text-base"></i></div>';
            
            if(s.status === 'completed') {
                statusBadge = '<span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full text-xs">Terminée</span>';
                iconBox = '<div class="bg-green-100 text-green-600 rounded-lg sm:rounded-xl p-2 sm:p-3"><i class="fas fa-check-circle text-sm sm:text-lg"></i></div>';
            } else if(s.status === 'cancelled' || s.status === 'rejected') {
                statusBadge = '<span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full text-xs">Annulée</span>';
                iconBox = '<div class="bg-red-100 text-red-600 rounded-lg sm:rounded-xl p-2 sm:p-3"><i class="fas fa-times-circle text-sm sm:text-lg"></i></div>';
            }

            // Etoiles - taille responsive
            const rating = s.rating ? `<div class="flex items-center text-yellow-400 text-xs sm:text-sm"><i class="fas fa-star mr-1 text-xs sm:text-sm"></i>${s.rating}/5</div>` : '<span class="text-xs text-gray-400">Non noté</span>';

            const html = `
                <div class="p-4 sm:p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors session-card">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-0">
                        <div class="flex items-start space-x-3 sm:space-x-4 flex-1">
                            ${iconBox}
                            <div class="flex-1 min-w-0"> <!-- min-w-0 pour éviter le débordement -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0 mb-2">
                                    <h4 class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg truncate">${s.subject_name}</h4>
                                    <div class="flex-shrink-0">
                                        ${statusBadge}
                                    </div>
                                </div>
                                <div class="flex flex-col space-y-2 sm:space-y-0 sm:flex-row sm:items-center sm:space-x-4 text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-3">
                                    <span class="flex items-center"><i class="fas fa-user-graduate mr-1 sm:mr-2 text-xs sm:text-sm"></i>Avec ${s.mentor_first_name} ${s.mentor_last_name}</span>
                                    <span class="flex items-center"><i class="fas fa-clock mr-1 sm:mr-2 text-xs sm:text-sm"></i>${date}, ${s.start_time.substring(0,5)} (${s.duration_minutes} min)</span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-6">
                                    <div class="flex-shrink-0">
                                        ${rating}
                                    </div>
                                    ${s.comment ? `<div class="text-xs sm:text-sm text-gray-500 italic truncate"><i class="fas fa-comment mr-1 sm:mr-2 text-xs sm:text-sm"></i>"${s.comment.substring(0, 80)}${s.comment.length > 80 ? '...' : ''}"</div>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-0 sm:ml-4 justify-end sm:justify-start session-card-actions">
                            <button onclick="viewDetails(${s.id})" class="bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 p-2 rounded-lg hover:bg-gray-300 transition-colors" title="Voir détails">
                                <i class="fas fa-eye text-sm sm:text-base"></i>
                            </button>
                            <a href="search?subject=${encodeURIComponent(s.subject_name)}" class="bg-primary-500 text-white p-2 rounded-lg hover:bg-primary-600 transition-colors" title="Réserver à nouveau">
                                <i class="fas fa-redo text-sm sm:text-base"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;
            container.append(html);
        });
    }

    function viewDetails(id) {
        $.get(apiUrl + '?action=details&id=' + id, function(res) {
            if(res.success) {
                const s = res.session;
                $('#sessionModalContent').html(`
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="bg-primary-100 text-primary-600 p-2 sm:p-3 rounded-full">
                                <i class="fas fa-book text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-base sm:text-lg font-bold">${s.subject_name}</h4>
                                <p class="text-xs sm:text-sm text-gray-600">Avec ${s.first_name} ${s.last_name}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 xs:grid-cols-2 gap-3 sm:gap-4 text-xs sm:text-sm bg-gray-50 dark:bg-gray-700 p-3 sm:p-4 rounded-lg">
                            <div><strong class="block text-xs sm:text-sm">Date:</strong> ${new Date(s.session_date).toLocaleDateString()}</div>
                            <div><strong class="block text-xs sm:text-sm">Durée:</strong> ${s.duration_minutes} min</div>
                            <div><strong class="block text-xs sm:text-sm">Type:</strong> ${s.modality === 'online' ? 'En ligne' : 'Présentiel'}</div>
                            <div><strong class="block text-xs sm:text-sm">Statut:</strong> ${s.status}</div>
                        </div>
                        <div>
                            <h5 class="font-semibold mb-1 text-sm sm:text-base">Objectifs :</h5>
                            <p class="text-xs sm:text-sm text-gray-600 italic">"${s.objectives || 'Non spécifiés'}"</p>
                        </div>
                        ${s.rating ? `
                        <div class="border-t pt-4">
                            <h5 class="font-semibold mb-1 text-sm sm:text-base">Votre avis :</h5>
                            <div class="text-yellow-500 mb-1 text-base sm:text-lg">${'★'.repeat(s.rating)}</div>
                            <p class="text-xs sm:text-sm text-gray-600">"${s.comment}"</p>
                        </div>` : ''}
                    </div>
                `);
                $('#sessionModal').removeClass('hidden');
            }
        });
    }
</script>
</body>
</html>