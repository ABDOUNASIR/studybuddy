<?php include 'partials/header.php'; ?>

<div class="flex flex-col lg:flex-row flex-1">
    <?php include 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 w-full transition-all duration-300">
        <div class="container mx-auto px-3 sm:px-4 py-6 md:py-8">
            <!-- Header -->
            <div class="mb-6 md:mb-8">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2">
                    Mes <span class="text-primary-600 dark:text-primary-400">Mentors Favoris</span> ⭐
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Retrouvez vos mentors préférés et réservez facilement</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 md:mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Total Favoris</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsTotal">-</p>
                        </div>
                        <i class="fas fa-star text-lg sm:text-xl md:text-2xl text-yellow-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">En ligne</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsOnline">-</p>
                        </div>
                        <i class="fas fa-circle text-lg sm:text-xl md:text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Sessions</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsSessions">-</p>
                        </div>
                        <i class="fas fa-calendar-check text-lg sm:text-xl md:text-2xl text-blue-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Note Moyenne</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="statsRating">-</p>
                        </div>
                        <i class="fas fa-chart-line text-lg sm:text-xl md:text-2xl text-purple-500"></i>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl md:rounded-2xl shadow-lg p-4 md:p-6 border border-gray-100 dark:border-gray-700 mb-4 md:mb-6">
                <div class="flex flex-col gap-4">
                    <!-- Search -->
                    <div class="w-full">
                        <div class="relative max-w-md">
                            <input type="text" id="searchInput" placeholder="Rechercher..." class="w-full pl-10 pr-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm sm:text-base">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    
                    <!-- Filter Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button class="filter-tag active bg-primary-500 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-medium" data-filter="all">Tous</button>
                        <button class="filter-tag bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-medium hover:bg-gray-300" data-filter="online">En ligne</button>
                        <button class="filter-tag bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-medium hover:bg-gray-300" data-filter="available">Disponible</button>
                    </div>
                    
                    <!-- Sort Dropdown -->
                    <div class="w-full sm:w-auto">
                        <select id="sortSelect" class="w-full sm:w-auto px-3 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm sm:text-base">
                            <option value="recent">Plus récents</option>
                            <option value="rating">Meilleures notes</option>
                            <option value="sessions">Plus de sessions</option>
                            <option value="name">Alphabétique</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6" id="favoritesGrid">
                <div class="col-span-full text-center py-8 sm:py-12">
                    <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i>
                </div>
            </div>

            <!-- Empty State -->
            <div id="emptyFavorites" class="hidden text-center py-8 sm:py-16">
                <div class="bg-yellow-100 dark:bg-yellow-900 rounded-full w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 flex items-center justify-center mx-auto mb-4 sm:mb-6">
                    <i class="fas fa-star text-xl sm:text-2xl md:text-3xl text-yellow-500"></i>
                </div>
                <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-600 dark:text-gray-400 mb-3 sm:mb-4">Aucun mentor favori</h3>
                <a href="search" class="bg-primary-500 text-white px-6 py-2 sm:px-8 sm:py-3 rounded-lg hover:bg-primary-600 transition font-semibold shadow-lg text-sm sm:text-base inline-block">
                    Découvrir des mentors
                </a>
            </div>
        </div>
    </main>
</div>

<!-- Modals (Quick Session & Details) -->
<div id="quickSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto p-4 sm:p-6" id="quickSessionContent"></div>
</div>

<?php include 'partials/footer.php'?>
<script>
    $(document).ready(function() {
        const apiUrl = '../model/student/api_favorite.php';
        let allFavorites = [];

        loadFavorites();

        // 1. Charger Données
        function loadFavorites() {
            const sort = $('#sortSelect').val();
            $.get(`${apiUrl}?action=list&sort=${sort}`, function(res) {
                if (res.success) {
                    allFavorites = res.favorites;
                    updateStats(res.stats);
                    renderFavorites(allFavorites);
                }
            });
        }

        // 2. Afficher Stats
        function updateStats(stats) {
            $('#statsTotal').text(stats.total);
            $('#statsOnline').text(stats.online);
            $('#statsSessions').text(stats.sessions_count);
            $('#statsRating').text(stats.avg_rating + '/5');
        }

        // 3. Afficher Grille
        function renderFavorites(list) {
            const container = $('#favoritesGrid');
            container.empty();

            if (list.length === 0) {
                $('#emptyFavorites').removeClass('hidden');
                container.addClass('hidden');
                return;
            }

            $('#emptyFavorites').addClass('hidden');
            container.removeClass('hidden');

            list.forEach(m => {
                // Statut
                const statusClass = m.status === 'online' ? 'availability-online' : 'availability-offline';
                const statusText = m.status === 'online' ? 'En ligne' : 'Hors ligne';
                const statusColor = m.status === 'online' ? 'text-green-500' : 'text-gray-500';

                // Subjects
                const subjects = m.subjects_list ? m.subjects_list.split(',').slice(0, 3).map(s => `<span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-0.5 sm:py-1 rounded mr-1 mb-1 inline-block truncate max-w-[80px] sm:max-w-none" title="${s.trim()}">${s.trim()}</span>`).join('') : '';

                // Rating
                const rating = parseFloat(m.average_rating) || 0;
                const stars = '★'.repeat(Math.floor(rating)) + '☆'.repeat(5 - Math.ceil(rating));

                // Date
                const lastSession = m.last_session_date ? moment(m.last_session_date).fromNow() : 'Jamais';

                const html = `
                    <div class="mentor-card bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden group">
                        <div class="p-4 sm:p-6">
                            <div class="flex items-start justify-between mb-3 sm:mb-4">
                                <div class="flex items-center space-x-2 sm:space-x-3 flex-1 min-w-0">
                                    <img src="${m.avatar ? '../'+m.avatar : '../assets/default-avatar.png'}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-primary-200 flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-bold text-gray-800 dark:text-white group-hover:text-primary-500 transition text-sm sm:text-base truncate" title="${m.first_name} ${m.last_name}">${m.first_name} ${m.last_name}</h3>
                                        <div class="flex items-center text-xs sm:text-sm mt-1">
                                            <span class="availability-dot ${statusClass} w-2 h-2 sm:w-2.5 sm:h-2.5"></span>
                                            <span class="${statusColor} font-medium ml-1 truncate">${statusText}</span>
                                            ${m.isAvailable ? '<span class="ml-2 bg-green-100 text-green-800 text-[10px] xs:text-xs px-1.5 py-0.5 rounded-full truncate max-w-[50px] xs:max-w-none">Dispo</span>' : ''}
                                        </div>
                                    </div>
                                </div>
                                <button class="text-yellow-500 hover:text-red-500 text-lg sm:text-xl remove-favorite transition flex-shrink-0" data-id="${m.id}" data-name="${m.first_name}" title="Retirer des favoris">
                                    <i class="fas fa-star"></i>
                                </button>
                            </div>

                            <div class="flex items-center justify-between mb-2 sm:mb-3">
                                <span class="text-primary-600 dark:text-primary-400 text-xs sm:text-sm font-medium truncate max-w-[120px] sm:max-w-none" title="${m.university}">${m.university || 'Université'}</span>
                                <div class="text-yellow-400 text-xs sm:text-sm" title="${rating}/5">
                                    ${stars} <span class="text-gray-500 ml-1 text-[10px] xs:text-xs">(${rating.toFixed(1)})</span>
                                </div>
                            </div>

                            <div class="mb-3 sm:mb-4 min-h-[2rem] flex flex-wrap gap-1 overflow-hidden">
                                ${subjects}
                                ${m.subjects_list && m.subjects_list.split(',').length > 3 ? 
                                    '<span class="text-gray-500 text-xs">+ ' + (m.subjects_list.split(',').length - 3) + ' autres</span>' : ''}
                            </div>

                            <div class="flex justify-between text-xs text-gray-600 dark:text-gray-400 mb-3 sm:mb-4 bg-gray-50 dark:bg-gray-700 p-2 rounded">
                                <div class="flex flex-col items-center text-center flex-1">
                                    <i class="fas fa-clock text-primary-500 text-xs sm:text-sm mb-1"></i>
                                    <span class="text-[10px] xs:text-xs">${m.total_hours || 0}h</span>
                                </div>
                                <div class="flex flex-col items-center text-center flex-1">
                                    <i class="fas fa-users text-primary-500 text-xs sm:text-sm mb-1"></i>
                                    <span class="text-[10px] xs:text-xs">${m.total_students_helped || 0} aidés</span>
                                </div>
                                <div class="flex flex-col items-center text-center flex-1">
                                    <i class="fas fa-history text-primary-500 text-xs sm:text-sm mb-1"></i>
                                    <span class="text-[10px] xs:text-xs truncate w-full" title="${lastSession}">${lastSession}</span>
                                </div>
                            </div>

                            ${m.notes ? `<div class="bg-yellow-50 dark:bg-yellow-900/20 p-2 rounded text-xs text-gray-600 dark:text-gray-400 italic mb-3 sm:mb-4 line-clamp-2" title="${m.notes}">"${m.notes}"</div>` : ''}

                            <div class="flex space-x-2">
                                <button class="flex-1 bg-primary-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition font-semibold text-xs sm:text-sm quick-book" data-mentor='${JSON.stringify(m).replace(/'/g, "&#39;")}'>
                                    <i class="fas fa-bolt mr-1 text-xs"></i>
                                    <span class="hidden xs:inline">Réserver</span>
                                    <span class="xs:hidden">Book</span>
                                </button>
                                <a href="messages?mentor=${m.id}" class="bg-gray-100 dark:bg-gray-700 text-gray-600 px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg hover:bg-gray-200 text-sm" title="Message">
                                    <i class="fas fa-comment"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
                container.append(html);
            });
        }

        // 4. Filtres et Recherche
        let searchTimeout;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const term = $(this).val().toLowerCase();
                const filtered = allFavorites.filter(m => 
                    m.first_name.toLowerCase().includes(term) || 
                    m.last_name.toLowerCase().includes(term) ||
                    (m.subjects_list && m.subjects_list.toLowerCase().includes(term)) ||
                    (m.university && m.university.toLowerCase().includes(term))
                );
                renderFavorites(filtered);
            }, 300);
        });

        $('.filter-tag').click(function() {
            $('.filter-tag').removeClass('active bg-primary-500 text-white').addClass('bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300');
            $(this).addClass('active bg-primary-500 text-white').removeClass('bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300');
            
            const filter = $(this).data('filter');
            let filtered = allFavorites;

            if (filter === 'online') filtered = allFavorites.filter(m => m.status === 'online');
            if (filter === 'available') filtered = allFavorites.filter(m => m.isAvailable);
            
            renderFavorites(filtered);
        });

        $('#sortSelect').change(loadFavorites);

        // 5. Actions
        $(document).on('click', '.remove-favorite', function(e) {
            e.stopPropagation();
            const id = $(this).data('id');
            const name = $(this).data('name');
            if (confirm(`Retirer ${name} des favoris ?`)) {
                $.ajax({
                    url: apiUrl, method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'remove', mentor_id: id }),
                    success: function() { 
                        loadFavorites();
                        // Notification
                        showNotification(`${name} retiré des favoris`, 'info');
                    }
                });
            }
        });

        $(document).on('click', '.quick-book', function(e) {
            const m = $(this).data('mentor');
            let nextSlot = "Aucun créneau disponible";
            
            if (m.availabilities && m.availabilities.length > 0) {
                const a = m.availabilities[0];
                const days = {monday:'Lundi', tuesday:'Mardi', wednesday:'Mercredi', thursday:'Jeudi', friday:'Vendredi', saturday:'Samedi', sunday:'Dimanche'};
                nextSlot = (a.availability_type === 'recurring' ? days[a.day_of_week] : a.specific_date) + ` ${a.start_time.substring(0,5)}-${a.end_time.substring(0,5)}`;
            }

            $('#quickSessionContent').html(`
                <div class="text-center">
                    <h3 class="text-lg sm:text-xl font-bold mb-2 dark:text-white">Réserver avec ${m.first_name}</h3>
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg mb-4">
                        <p class="text-sm text-blue-800 dark:text-blue-200 font-semibold">Prochain créneau :</p>
                        <p class="text-base sm:text-lg font-bold text-blue-600 dark:text-blue-400">${nextSlot}</p>
                    </div>
                    <a href="booking?mentor_id=${m.id}" class="block w-full bg-primary-500 text-white py-2 rounded font-bold mb-2 hover:bg-primary-600">
                        Voir disponibilités
                    </a>
                    <button onclick="$('#quickSessionModal').addClass('hidden')" class="w-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300 py-2 rounded font-bold hover:bg-gray-300 dark:hover:bg-gray-600">
                        Fermer
                    </button>
                </div>
            `);
            $('#quickSessionModal').removeClass('hidden');
        });

        // Fonction de notification
        function showNotification(message, type = 'info') {
            const bgColor = type === 'success' ? 'bg-green-500' : 
                           type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const notification = $(`
                <div class="fixed top-4 right-4 ${bgColor} text-white px-4 py-2 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform max-w-[calc(100vw-40px)]">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-info-circle"></i>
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

        // Support tactile amélioré
        if ('ontouchstart' in window) {
            $('.filter-tag, .remove-favorite, .quick-book').on('touchstart', function() {
                $(this).addClass('active-scale');
            }).on('touchend', function() {
                $(this).removeClass('active-scale');
            });
        }
    });
</script>
</body>
</html>