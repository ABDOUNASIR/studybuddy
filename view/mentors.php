<?php 
include_once 'partials/header.php';
?>

<div class="flex flex-1 flex-col lg:flex-row">
    <?php include_once 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 transition-all duration-300 overflow-x-hidden">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            
            <!-- Header -->
            <div class="mb-6 sm:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6 mb-4 sm:mb-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">
                            <i class="fas fa-users text-primary-500 mr-2 sm:mr-3"></i>Tous les Mentors
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-base sm:text-lg">Découvrez notre communauté d'experts</p>
                    </div>
                    <div class="flex space-x-2 sm:space-x-3">
                        <button class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold shadow-lg flex items-center space-x-1 sm:space-x-2 text-sm sm:text-base whitespace-nowrap">
                            <i class="fas fa-map-marker-alt text-xs sm:text-sm"></i>
                            <span>Proches</span>
                        </button>
                        <button class="bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center space-x-1 sm:space-x-2 text-sm sm:text-base whitespace-nowrap">
                            <i class="fas fa-random text-xs sm:text-sm"></i>
                            <span>Suggestions</span>
                        </button>
                    </div>
                </div>

                <!-- Stats Summary -->
                <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Mentors actifs</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-mentors">-</p>
                        </div>
                        <div class="bg-blue-100 text-blue-600 rounded-full p-2 sm:p-3">
                            <i class="fas fa-user-check text-lg sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Matières</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-subjects">-</p>
                        </div>
                        <div class="bg-green-100 text-green-600 rounded-full p-2 sm:p-3">
                            <i class="fas fa-graduation-cap text-lg sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Note moyenne</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-rating">-</p>
                        </div>
                        <div class="bg-yellow-100 text-yellow-600 rounded-full p-2 sm:p-3">
                            <i class="fas fa-star text-lg sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">En ligne</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-online">-</p>
                        </div>
                        <div class="bg-green-100 text-green-600 rounded-full p-2 sm:p-3">
                            <i class="fas fa-circle text-lg sm:text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mb-6 sm:mb-8 border border-gray-100 dark:border-gray-700">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4">
                    <div class="lg:col-span-4 sm:col-span-2 relative">
                        <input type="text" id="search-input" placeholder="Rechercher un mentor, une matière..." class="w-full pl-10 sm:pl-12 pr-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                        <i class="fas fa-search absolute left-3 sm:left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm sm:text-base"></i>
                    </div>
                    <div class="lg:col-span-2">
                        <select id="filter-subject" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="">Toutes matières</option>
                            <option value="">Sélectionnez un domaine</option>
                            <option value="informatique">Informatique</option>
                            <option value="mathematiques">Mathématiques</option>
                            <option value="physique">Physique</option>
                            <option value="economie">Économie</option>
                            <option value="droit">Droit</option>
                            <option value="medecine">Médecine</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <select id="filter-uni" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="">Universités</option>
                            <option value="">Sélectionnez votre université</option>
                            <option value="IUT FOTSO VICTOR DE BANDJOUN">IUT FOTSO VICTOR DE BANDJOUN</option>
                            <option value="Université de Dschang">Université de Dschang</option>
                            <option value="Université de Yaoundé I">Université de Yaoundé I</option>
                            <option value="Université de Douala">Université de Douala</option>
                            <option value="Université de Lomé">Université de Lomé</option>
                            <option value="Université Félix Houphouët-Boigny">Université Félix Houphouët-Boigny</option>
                            <option value="Université de Dakar">Université de Dakar</option>
                            <option value="Université d'Antananarivo">Université d'Antananarivo</option>    
                            <option value="Université de Ouagadougou">Université de Ouagadougou</option>
                            <!-- les universités camerounaises -->
                            <option value="Université de Ngaoundéré">Université de Ngaoundéré</option>
                            <option value="Université de Buea">Université de Buea</option>
                            <option value="Université de Maroua">Université de Maroua</option>
                            <option value="Université de Bamenda">Université de Bamenda</option>
                            <option value="Université de Bertoua">Université de Bertoua</option>
                            <option value="Université de Ebolowa">Université de Ebolowa</option>
                            <option value="Université de Kribi">Université de Kribi</option>
                            <option value="autres">Autres</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <select id="filter-rating" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="0">Note min.</option>
                            <option value="4">4+ étoiles</option>
                            <option value="4.5">4.5+ étoiles</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <select id="filter-avail" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="">Disponibilité</option>
                            <option value="available">Avec créneaux</option>
                        </select>
                    </div>
                </div>

                <!-- Advanced Filters Toggle -->
                <div class="mt-3 sm:mt-4 flex flex-col xs:flex-row xs:justify-between xs:items-center gap-2 sm:gap-0">
                    <button class="text-primary-600 font-semibold text-xs sm:text-sm flex items-center space-x-1 order-2 xs:order-1" onclick="$('#advancedFilters').slideToggle()">
                        <i class="fas fa-sliders-h text-xs sm:text-sm"></i>
                        <span>Filtres avancés</span>
                    </button>
                    <div class="flex items-center space-x-2 sm:space-x-3 order-1 xs:order-2 mb-2 xs:mb-0">
                        <span class="text-xs sm:text-sm text-gray-500 whitespace-nowrap">Vue:</span>
                        <div class="flex space-x-1">
                            <button class="view-toggle p-1.5 sm:p-2 rounded bg-gray-200 text-gray-700 active" data-view="grid" title="Vue grille">
                                <i class="fas fa-th-large text-xs sm:text-sm"></i>
                            </button>
                            <button class="view-toggle p-1.5 sm:p-2 rounded hover:bg-gray-100 text-gray-500" data-view="list" title="Vue liste">
                                <i class="fas fa-list text-xs sm:text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="advancedFilters" class="hidden mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-200 dark:border-gray-700 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <!-- Ajoutez d'autres filtres ici si besoin -->
                    <div>
                        <label class="block text-xs sm:text-sm mb-1 dark:text-gray-300">Trier par</label>
                        <select id="filter-sort" class="w-full px-3 sm:px-4 py-2 border rounded dark:bg-gray-700 dark:text-white text-sm sm:text-base">
                            <option value="relevance">Pertinence</option>
                            <option value="rating">Note</option>
                            <option value="experience">Expérience</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Results Grid -->
            <div id="mentorsGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
                <div class="col-span-full text-center py-8 sm:py-12">
                    <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i>
                </div>
            </div>

            <!-- Results List (Hidden by default) -->
            <div id="mentorsList" class="hidden space-y-3 sm:space-y-4"></div>

            <!-- Load More -->
            <div class="text-center mt-8 sm:mt-12" id="loadMoreContainer">
                <button id="loadMore" class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-semibold shadow-sm text-sm sm:text-base">
                    <i class="fas fa-sync-alt mr-1 sm:mr-2"></i>Charger plus
                </button>
            </div>

        </div>
    </main>
</div>

<!-- Modal Détails Mentor -->
<div id="mentorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-2 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-full sm:max-w-4xl w-full max-h-[90vh] overflow-y-auto m-2 sm:m-0">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Profil du Mentor</h3>
            <button onclick="$('#mentorModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>
        <div class="p-4 sm:p-6" id="mentorModalContent"></div>
    </div>
</div>

<!-- Modal Réservation Rapide -->
<div id="quickSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-2 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-full sm:max-w-md w-full p-4 sm:p-6 m-2 sm:m-0">
        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 dark:text-white">Réserver une session</h3>
        <div id="quickSessionContent"></div>
    </div>
</div>

<?php include 'partials/footer.php'?>

<style>
    /* Breakpoints personnalisés et améliorations */
    @media (max-width: 639px) {
        .xs\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        
        /* Optimisation des filtres sur mobile */
        .lg\:col-span-2 {
            grid-column: span 2 / span 2;
        }
    }
    
    @media (max-width: 479px) {
        .xs\:grid-cols-2 {
            grid-template-columns: 1fr;
        }
        
        .sm\:grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 767px) {
        /* Optimisation des cartes mentors sur tablette */
        .mentor-card {
            padding: 1rem;
        }
        
        .mentor-avatar {
            width: 2.5rem;
            height: 2.5rem;
        }
    }
    
    /* Truncation pour les textes longs */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Optimisation pour le tactile */
    .touch-friendly {
        padding: 0.75rem;
        font-size: 16px; /* Empêche le zoom sur iOS */
    }
</style>

<script>
    const apiUrl = '../model/student/api_mentors.php';
    let offset = 0;
    const limit = 12;
    let currentView = 'grid';

    $(document).ready(function() {
        loadStats();
        loadMentors(true);

        // Filters Event - version mobile optimisée
        $('#search-input').on('input', debounce(() => loadMentors(true), 500));
        $('select[id^="filter-"]').on('change', () => loadMentors(true));
        
        // Load More
        $('#loadMore').click(() => loadMentors(false));

        // Toggle View
        $('.view-toggle').click(function() {
            $('.view-toggle').removeClass('active bg-gray-200 text-gray-700').addClass('hover:bg-gray-100 text-gray-500');
            $(this).addClass('active bg-gray-200 text-gray-700');
            currentView = $(this).data('view');
            toggleView();
        });
        
        // Optimisation pour les écrans tactiles
        if('ontouchstart' in window) {
            $('select, input').addClass('touch-friendly');
            // Augmenter la taille des boutons tactiles
            $('.view-toggle').addClass('min-h-[40px] min-w-[40px]');
        }
    });

    function debounce(func, wait) {
        let timeout;
        return function() { 
            clearTimeout(timeout); 
            timeout = setTimeout(() => func.apply(this, arguments), wait); 
        };
    }

    function toggleView() {
        if(currentView === 'grid') {
            $('#mentorsGrid').removeClass('hidden');
            $('#mentorsList').addClass('hidden');
        } else {
            $('#mentorsGrid').addClass('hidden');
            $('#mentorsList').removeClass('hidden');
        }
    }

    function loadStats() {
        $.get(apiUrl + '?action=stats', function(res) {
            if(res.success) {
                $('#stat-mentors').text(res.stats.active_mentors);
                $('#stat-subjects').text(res.stats.subjects_count);
                $('#stat-rating').text(parseFloat(res.stats.avg_rating).toFixed(1) + '/5');
                $('#stat-online').text(res.stats.online_now);
            }
        });
    }

    function loadMentors(reset) {
        if(reset) {
            offset = 0;
            $('#mentorsGrid').html('<div class="col-span-full text-center py-8 sm:py-12"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i></div>');
            $('#mentorsList').html('<div class="text-center py-8 sm:py-12"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-primary-500"></i></div>');
        }

        const filters = {
            search: $('#search-input').val(),
            subject: $('#filter-subject').val(),
            university: $('#filter-uni').val(),
            rating: $('#filter-rating').val(),
            availability: $('#filter-avail').val(),
            sort: $('#filter-sort').val()
        };

        const queryString = $.param(filters) + `&offset=${offset}&limit=${limit}`;

        $.get(apiUrl + '?action=list&' + queryString, function(res) {
            if(res.success) {
                if(reset) {
                    $('#mentorsGrid').empty();
                    $('#mentorsList').empty();
                }

                if(res.mentors.length === 0 && offset === 0) {
                    const emptyHtml = '<div class="col-span-full text-center py-8 sm:py-12 text-gray-500 text-sm sm:text-base">Aucun mentor trouvé.</div>';
                    $('#mentorsGrid').html(emptyHtml);
                    $('#mentorsList').html(emptyHtml);
                    $('#loadMoreContainer').hide();
                    return;
                }

                if(res.mentors.length < limit) $('#loadMoreContainer').hide();
                else $('#loadMoreContainer').show();

                offset += res.mentors.length;
                renderMentors(res.mentors);
            }
        });
    }

    function renderMentors(mentors) {
        mentors.forEach(m => {
            const stars = '★'.repeat(Math.floor(m.average_rating || 0)) + '☆'.repeat(5 - Math.floor(m.average_rating || 0));
            const subjects = m.subjects_list ? m.subjects_list.split(',').slice(0,3).map(s => `<span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1 inline-block">${s.trim()}</span>`).join('') : '';
            const isFavClass = m.is_favorite ? 'text-yellow-500 fas' : 'text-gray-400 far';
            
            // GRID CARD - version responsive
            const gridHtml = `
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300 mentor-card">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-start justify-between mb-3 sm:mb-4">
                            <div class="flex items-center space-x-2 sm:space-x-3">
                                <div class="relative">
                                    <img src="${m.avatar ? '../'+m.avatar : '../assets/default-avatar.png'}" class="w-10 h-10 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-primary-200 mentor-avatar">
                                    <div class="absolute bottom-0 right-0 w-2 h-2 sm:w-3 sm:h-3 ${m.status === 'online' ? 'bg-green-500' : 'bg-gray-400'} rounded-full border-2 border-white"></div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-gray-800 dark:text-white cursor-pointer hover:text-primary-500 text-sm sm:text-base line-clamp-1" onclick="showMentorDetails(${m.id})">${m.first_name} ${m.last_name}</h3>
                                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 line-clamp-1">${m.university || 'Université'}</p>
                                </div>
                            </div>
                            <button class="hover:text-yellow-500 transition-colors flex-shrink-0 ml-1" onclick="toggleFavorite(this, ${m.id})" title="Ajouter aux favoris">
                                <i class="${isFavClass} fa-star text-lg sm:text-xl"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between mb-3 sm:mb-4">
                            <div class="text-yellow-400 text-xs sm:text-sm">
                                ${stars} 
                                <span class="text-gray-500 ml-1">(${m.average_rating || 0})</span>
                            </div>
                            <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 whitespace-nowrap">
                                <i class="fas fa-users mr-1 text-xs sm:text-sm"></i>${m.total_students_helped || 0} aidés
                            </div>
                        </div>
                        <div class="mb-3 sm:mb-4 flex flex-wrap gap-1">${subjects}</div>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-3 sm:mb-4 line-clamp-2">${m.bio || 'Aucune description.'}</p>
                        <div class="flex space-x-2">
                            <a href="profil?mentor_profil=${m.id}" class="flex-1 text-center bg-primary-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition font-semibold text-xs sm:text-sm whitespace-nowrap">
                                Profil
                            </a>
                            <a href="messages?mentor=${m.id}" class="bg-gray-100 dark:bg-gray-700 text-gray-600 p-1.5 sm:p-2 rounded-lg hover:bg-gray-200 flex items-center justify-center" title="Message">
                                <i class="fas fa-comment text-xs sm:text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;
            $('#mentorsGrid').append(gridHtml);

            // LIST ITEM - version responsive
            const listHtml = `
                <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                    <div class="flex items-center space-x-3 sm:space-x-4 min-w-0">
                        <img src="${m.avatar ? '../'+m.avatar : '../assets/default-avatar.png'}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-gray-800 dark:text-white text-sm sm:text-base line-clamp-1">${m.first_name} ${m.last_name}</h4>
                            <p class="text-xs sm:text-sm text-gray-500 line-clamp-1">${m.university || 'Université'} • ${m.total_students_helped || 0} aidés</p>
                        </div>
                    </div>
                    <div class="hidden sm:block min-w-0 flex-1">${subjects}</div>
                    <div class="flex items-center justify-between sm:justify-end space-x-2 sm:space-x-3 w-full sm:w-auto">
                        <div class="text-yellow-400 text-xs sm:text-sm font-bold whitespace-nowrap">
                            <i class="fas fa-star"></i> ${m.average_rating || 0}
                        </div>
                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm hover:bg-primary-600 whitespace-nowrap" onclick="showMentorDetails(${m.id})">
                            Voir
                        </button>
                    </div>
                </div>
            `;
            $('#mentorsList').append(listHtml);
        });
    }

    function toggleFavorite(btn, id) {
        $.ajax({
            url: apiUrl, 
            method: 'POST', 
            contentType: 'application/json',
            data: JSON.stringify({ action: 'toggle_favorite', mentor_id: id }),
            success: function(res) {
                if(res.success) {
                    const icon = $(btn).find('i');
                    if(res.status === 'added') {
                        icon.removeClass('far text-gray-400').addClass('fas text-yellow-500');
                    } else {
                        icon.removeClass('fas text-yellow-500').addClass('far text-gray-400');
                    }
                }
            }
        });
    }

    function showMentorDetails(id) {
        $.get(apiUrl + '?action=details&id=' + id, function(res) {
            if(res.success) {
                const m = res.mentor;
                $('#mentorModalContent').html(`
                    <div class="space-y-4 sm:space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                            <img src="${m.avatar ? '../'+m.avatar : '../assets/default-avatar.png'}" class="w-16 h-16 sm:w-24 sm:h-24 rounded-full border-4 border-primary-100 object-cover mx-auto sm:mx-0">
                            <div class="text-center sm:text-left">
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white">${m.first_name} ${m.last_name}</h3>
                                <p class="text-primary-600 font-medium text-sm sm:text-base">${m.university || 'Université non spécifiée'}</p>
                                <div class="flex flex-wrap items-center justify-center sm:justify-start mt-2 space-x-2 sm:space-x-4 text-xs sm:text-sm text-gray-600">
                                    <span class="flex items-center">
                                        <i class="fas fa-star text-yellow-400 mr-1"></i> ${m.average_rating || 0}/5
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-clock mr-1"></i> ${m.total_hours || 0}h données
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-users mr-1"></i> ${m.total_students_helped || 0} aidés
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-3 sm:p-4 rounded-xl">
                            <h4 class="font-bold mb-2 dark:text-white text-sm sm:text-base">À propos</h4>
                            <p class="text-gray-600 dark:text-gray-300 text-xs sm:text-sm leading-relaxed">${m.bio || 'Aucune biographie disponible.'}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                            <button onclick="$('#mentorModal').addClass('hidden')" class="px-3 sm:px-4 py-2 bg-gray-200 rounded-lg text-sm sm:text-base">
                                Fermer
                            </button>
                            <a href="messages?mentor=${id}" class="px-3 sm:px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 text-sm sm:text-base text-center">
                                Contacter
                            </a>
                        </div>
                    </div>
                `);
                $('#mentorModal').removeClass('hidden');
            }
        });
    }
</script>
</body>
</html>