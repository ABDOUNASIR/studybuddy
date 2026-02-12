<?php 
// Inclusion Header & Sidebar
include_once 'partials/header.php'; 
?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-0 ml-0 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <!-- Header Section -->
            <div class="text-center mb-6 sm:mb-8">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">
                    Trouvez le mentor parfait <span class="text-primary-600 dark:text-primary-400">pour vous</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto px-2 sm:px-0">
                    Des étudiants expérimentés prêts à vous aider bénévolement dans toutes les matières
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Filter Toggle for Mobile -->
                    <button id="filterToggle" class="lg:hidden w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-100 dark:border-gray-700 mb-4 flex items-center justify-between">
                        <span class="font-semibold text-gray-800 dark:text-white">Filtres</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform duration-300" id="filterIcon"></i>
                    </button>
                    
                    <div id="filterCard" class="filter-card bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700 lg:sticky lg:top-8 hidden lg:block">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4">Filtres</h3>
                        
                        <!-- Search Input -->
                        <div class="mb-4 sm:mb-6">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Recherche</label>
                            <div class="relative">
                                <input type="text" id="searchInput" placeholder="Matière, nom, université..." 
                                       class="w-full pl-9 sm:pl-10 pr-3 sm:pr-4 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                            </div>
                        </div>

                        <!-- Matière (Dynamique) -->
                        <div class="mb-4 sm:mb-6">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Matière</label>
                            <select id="subjectFilter" class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                <option value="">Toutes les matières</option>
                                <!-- Peuplé par JS -->
                            </select>
                        </div>

                        <!-- Niveau d'expertise -->
                        <div class="mb-4 sm:mb-6">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Niveau d'expertise</label>
                            <div class="space-y-1 sm:space-y-2">
                                <label class="flex items-center"><input type="checkbox" name="expertise" value="beginner" class="rounded text-primary-600 filter-cb w-4 h-4 sm:w-auto sm:h-auto" checked><span class="ml-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">Débutant</span></label>
                                <label class="flex items-center"><input type="checkbox" name="expertise" value="intermediate" class="rounded text-primary-600 filter-cb w-4 h-4 sm:w-auto sm:h-auto" checked><span class="ml-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">Intermédiaire</span></label>
                                <label class="flex items-center"><input type="checkbox" name="expertise" value="expert" class="rounded text-primary-600 filter-cb w-4 h-4 sm:w-auto sm:h-auto" checked><span class="ml-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">Expert</span></label>
                            </div>
                        </div>

                        <!-- Note minimale -->
                        <div class="mb-4 sm:mb-6">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Note minimale</label>
                            <select id="ratingFilter" class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                <option value="0" selected>Toutes notes</option>
                                <option value="3">3+ étoiles</option>
                                <option value="4">4+ étoiles</option>
                                <option value="4.5">4.5+ étoiles</option>
                            </select>
                        </div>

                        <button id="resetFilters" class="w-full bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-medium text-sm sm:text-base">
                            <i class="fas fa-redo mr-2 text-xs sm:text-sm"></i>Réinitialiser
                        </button>
                    </div>
                </div>

                <!-- Results Section -->
                <div class="lg:col-span-3">
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700 mb-4 sm:mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white"><span id="resultsCount">0</span> mentors trouvés</h2>
                            </div>
                            <div class="flex items-center space-x-2 sm:space-x-4">
                                <select id="sortOptions" class="px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-xs sm:text-sm w-full sm:w-auto">
                                    <option value="relevance">Pertinence</option>
                                    <option value="rating">Meilleures notes</option>
                                    <option value="experience">Plus d'expérience</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Loading -->
                    <div id="loadingSpinner" class="text-center py-8 sm:py-12 hidden">
                        <div class="inline-block animate-spin rounded-full h-10 w-10 sm:h-12 sm:w-12 border-b-2 border-primary-500"></div>
                        <p class="text-gray-600 dark:text-gray-400 mt-3 sm:mt-4 text-sm sm:text-base">Recherche...</p>
                    </div>

                    <!-- Grid Results -->
                    <div id="searchResults" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <!-- Injecté par JS -->
                    </div>

                    <!-- No Results -->
                    <div id="noResults" class="hidden text-center py-8 sm:py-12">
                        <i class="fas fa-search text-3xl sm:text-4xl text-gray-300 dark:text-gray-600 mb-3 sm:mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400 text-sm sm:text-base">Aucun mentor trouvé avec ces critères</p>
                        <button id="resetFilters2" class="mt-3 sm:mt-4 bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors text-sm sm:text-base">
                            Réinitialiser les filtres
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Réservation -->
<div id="sessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full max-h-[85vh] sm:max-h-[90vh] overflow-y-auto mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Réserver une session</h3>
            <button onclick="$('#sessionModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>
        <div class="p-4 sm:p-6" id="sessionModalContent"></div>
    </div>
</div>
<?php include 'partials/footer.php'?>
<script>
    const searchApi = '../model/student/api_search.php';
    const sessionsApi = '../model/session/api_sessions.php';
    const favoritesApi = '../model/student/api_favorites.php';

    $(document).ready(function() {
        // 1. Toggle filters on mobile
        $('#filterToggle').click(function() {
            const filterCard = $('#filterCard');
            const icon = $('#filterIcon');
            
            filterCard.slideToggle(300);
            icon.toggleClass('fa-chevron-down fa-chevron-up');
            
            // Update ARIA attribute for accessibility
            const isExpanded = filterCard.is(':visible');
            $('#filterToggle').attr('aria-expanded', isExpanded);
        });

        // 2. Close filters when clicking outside on mobile
        $(document).click(function(e) {
            if ($(window).width() < 1024) {
                if (!$(e.target).closest('#filterCard, #filterToggle').length && $('#filterCard').is(':visible')) {
                    $('#filterCard').slideUp(300);
                    $('#filterIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            }
        });

        // 3. Init: Charger les matières
        $.get(searchApi + '?action=init', function(res) {
            if(res.success) {
                const select = $('#subjectFilter');
                res.subjects.forEach(sub => {
                    select.append(`<option value="${sub.name}">${sub.name}</option>`);
                });
                // Lancer la recherche par défaut
                performSearch();
            }
        });

        // 4. Fonction de Recherche Principale
        function performSearch() {
            $('#loadingSpinner').removeClass('hidden');
            $('#searchResults').addClass('hidden');
            $('#noResults').addClass('hidden');

            // Collecter filtres
            const filters = {
                search: $('#searchInput').val(),
                subject: $('#subjectFilter').val(),
                rating: $('#ratingFilter').val(),
                sort: $('#sortOptions').val(),
                expertise: []
            };
            $('input[name="expertise"]:checked').each(function() { 
                filters.expertise.push($(this).val()); 
            });

            // Appel API
            $.ajax({
                url: searchApi,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(filters),
                success: function(res) {
                    $('#loadingSpinner').addClass('hidden');
                    $('#searchResults').removeClass('hidden');
                    
                    if(res.success) {
                        displayMentors(res.mentors);
                    } else {
                        console.error(res.error);
                    }
                },
                error: function() {
                    $('#loadingSpinner').addClass('hidden');
                    $('#searchResults').html(`
                        <div class="col-span-2 text-center py-8 sm:py-12">
                            <i class="fas fa-exclamation-triangle text-3xl sm:text-4xl text-red-500 mb-3 sm:mb-4"></i>
                            <p class="text-red-600 dark:text-red-400 text-sm sm:text-base">Erreur de connexion au serveur</p>
                        </div>
                    `);
                }
            });
        }

        // 5. Affichage des Mentors (optimisé pour mobile)
        function displayMentors(mentors) {
            const container = $('#searchResults');
            container.empty();
            $('#resultsCount').text(mentors.length);

            if (mentors.length === 0) {
                $('#noResults').removeClass('hidden');
                return;
            }

            mentors.forEach(m => {
                // Etoiles
                const rating = parseFloat(m.average_rating) || 0;
                const stars = '★'.repeat(Math.floor(rating)) + (rating % 1 ? '½' : '') + '☆'.repeat(5 - Math.ceil(rating));
                
                // Matières (badges) - limité à 2 sur mobile
                const subjectsArray = m.subjects_list ? m.subjects_list.split(',').slice(0, $(window).width() < 768 ? 2 : 3) : [];
                const subjects = subjectsArray.map(s => `<span class="bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 text-xs px-2 py-0.5 sm:py-1 rounded-full mr-1 mb-1 inline-block">${s}</span>`).join('');
                
                // Afficher "+X autres" s'il y a plus de matières
                const totalSubjects = m.subjects_list ? m.subjects_list.split(',').length : 0;
                const extraSubjects = totalSubjects - subjectsArray.length;
                const extraBadge = extraSubjects > 0 ? `<span class="text-xs text-gray-500 dark:text-gray-400">+${extraSubjects}</span>` : '';

                // Disponibilités
                let availText = '<span class="text-gray-400 italic text-xs">Aucune disponibilité</span>';
                if (m.availabilities && m.availabilities.length > 0) {
                    const dayMap = {monday:'Lun', tuesday:'Mar', wednesday:'Mer', thursday:'Jeu', friday:'Ven', saturday:'Sam', sunday:'Dim'};
                    availText = m.availabilities.map(a => {
                        const day = a.availability_type === 'recurring' ? dayMap[a.day_of_week] : new Date(a.specific_date).toLocaleDateString('fr-FR', {day:'numeric', month:'short'});
                        return `${day} ${a.start_time.substring(0,5)}`;
                    }).slice(0, 2).join(', ');
                    if (m.availabilities.length > 2) {
                        availText += '...';
                    }
                }

                const html = `
                    <div class="mentor-card bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="p-4 sm:p-6">
                            <div class="flex items-start space-x-3 sm:space-x-4 mb-3 sm:mb-4">
                                <img src="${m.avatar ? '../'+m.avatar : '../assets/default-avatar.png'}" 
                                     class="w-12 h-12 sm:w-16 sm:h-16 rounded-full object-cover border-2 border-primary-200 dark:border-primary-800">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-base sm:text-lg text-gray-800 dark:text-white truncate">${m.first_name} ${m.last_name}</h3>
                                    <p class="text-primary-600 dark:text-primary-400 text-xs sm:text-sm truncate">${m.university || 'Université non renseignée'}</p>
                                    <div class="text-yellow-400 text-xs sm:text-sm mt-1" title="${rating}/5">
                                        ${stars} 
                                        <span class="text-gray-500 dark:text-gray-400 text-xs">(${m.total_students_helped || 0} aidés)</span>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4 line-clamp-2">${m.bio || 'Aucune description disponible.'}</p>
                            
                            <div class="mb-3 sm:mb-4 flex flex-wrap items-center gap-1">
                                ${subjects}
                                ${extraBadge}
                            </div>
                            
                            <div class="text-xs text-gray-500 dark:text-gray-400 mb-3 sm:mb-4 bg-gray-50 dark:bg-gray-700 p-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-primary-500 mr-1"></i>
                                ${availText}
                            </div>
                            
                            <div class="flex space-x-2">
                                <button class="flex-1 bg-primary-500 text-white py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition font-semibold text-xs sm:text-sm book-btn" 
                                    data-mentor='${JSON.stringify(m).replace(/'/g, "&#39;")}'>
                                    <i class="fas fa-calendar-plus mr-1 text-xs sm:text-sm"></i>Réserver
                                </button>
                                <button class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 p-2 sm:p-2.5 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 favorite-btn" 
                                    data-mentor-id="${m.id}">
                                    <i class="far fa-star text-xs sm:text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.append(html);
            });
        }

        // 6. Modal Réservation (optimisé pour mobile)
        $(document).on('click', '.book-btn', function() {
            const m = $(this).data('mentor');
            
            // Générer les options de créneaux
            let options = '';
            if (m.availabilities) {
                m.availabilities.forEach(a => {
                    const label = (a.availability_type === 'recurring') ? a.day_of_week : a.specific_date;
                    const date = a.specific_date || '';
                    const modality = a.modality || 'online';
                    options += `<option value="${a.id}" data-date="${date}" data-day="${a.day_of_week || ''}" data-start="${a.start_time}" data-end="${a.end_time}" data-modality="${modality}">${label} (${a.start_time.substring(0,5)}-${a.end_time.substring(0,5)})</option>`;
                });
            }

            $('#sessionModalContent').html(`
                <div class="text-center mb-4">
                    <img src="../${m.avatar || '../uploads/avatar.jfif'}" 
                         class="w-12 h-12 sm:w-16 sm:h-16 rounded-full mx-auto mb-2">
                    <h4 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg">Réserver avec ${m.first_name}</h4>
                </div>
                <form id="bookForm" class="space-y-3 sm:space-y-4">
                    <input type="hidden" id="bookMentorId" value="${m.id}">
                    <input type="hidden" id="bookMentorName" value="${m.first_name} ${m.last_name}">
                    <div>
                        <label class="block text-xs sm:text-sm text-gray-600 dark:text-gray-300 mb-1">Matière</label>
                        <select id="bookSubject" class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                            ${m.subjects_list ? m.subjects_list.split(',').map(s => `<option>${s.trim()}</option>`).join('') : '<option>Sujet non spécifié</option>'}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm text-gray-600 dark:text-gray-300 mb-1">Créneau Disponible</label>
                        <select id="bookSlot" class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                            ${options || '<option disabled>Aucun créneau disponible</option>'}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm text-gray-600 dark:text-gray-300 mb-1">Message / Objectif</label>
                        <textarea class="w-full px-3 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base" 
                                  rows="3" 
                                  placeholder="Ex: Besoin d'aide sur les équations..."></textarea>
                    </div>
                    <div class="flex space-x-2 sm:space-x-3 pt-2">
                        <button type="button" onclick="$('#sessionModal').addClass('hidden')" 
                                class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-medium text-sm sm:text-base">
                            Annuler
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition-colors font-semibold text-sm sm:text-base">
                            Confirmer
                        </button>
                    </div>
                </form>
            `);
            $('#sessionModal').removeClass('hidden');
            
            // Fermer le modal en cliquant à l'extérieur
            $('#sessionModal').on('click', function(e) {
                if ($(e.target).attr('id') === 'sessionModal') {
                    $(this).addClass('hidden');
                }
            });
        });

        // Handle booking form submit
        $(document).on('submit', '#bookForm', function(e) {
            e.preventDefault();
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            // Afficher le loader
            submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Envoi...');
            submitBtn.prop('disabled', true);
            
            const mentorId = $('#bookMentorId').val();
            const subject = $('#bookSubject').val();
            const slot = $('#bookSlot option:selected');
            let sessionDate = slot.data('date') || null;
            const dayOfWeek = slot.data('day') || null;
            const startTime = slot.data('start') || null;
            const endTime = slot.data('end') || null;
            const modality = slot.data('modality') || 'online';
            const message = $(this).find('textarea').val();

            // If slot is recurring (no specific date) compute next date for that weekday
            if (!sessionDate && dayOfWeek) {
                const dayMap = { sunday:0, monday:1, tuesday:2, wednesday:3, thursday:4, friday:5, saturday:6 };
                const target = dayMap[(dayOfWeek || '').toLowerCase()];
                if (typeof target === 'number') {
                    const today = new Date();
                    const todayNum = today.getDay();
                    let delta = (target - todayNum + 7) % 7;
                    delta = delta === 0 ? 7 : delta; // Toujours prendre la semaine prochaine si même jour
                    const next = new Date(today.getFullYear(), today.getMonth(), today.getDate() + delta);
                    const y = next.getFullYear();
                    const m = String(next.getMonth() + 1).padStart(2, '0');
                    const d = String(next.getDate()).padStart(2, '0');
                    sessionDate = `${y}-${m}-${d}`;
                }
            }

            if (!mentorId || !startTime || !endTime || !sessionDate) {
                alert('Veuillez choisir un créneau valide.');
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
                return;
            }

            // Calculer la durée en minutes
            const dur = (function(s,e){
                const toMin = t => { const parts = t.split(':'); return parseInt(parts[0])*60 + parseInt(parts[1]); };
                return toMin(endTime) - toMin(startTime);
            })(startTime, endTime);

            const payload = {
                action: 'create',
                mentor_id: mentorId,
                subject: subject,
                session_date: sessionDate,
                start_time: startTime,
                end_time: endTime,
                duration_minutes: dur,
                modality: modality,
                student_notes: message
            };

            $.ajax({
                url: sessionsApi,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                success: function(res) {
                    if (res.success) {
                        // Toast de confirmation
                        const toast = $(`
                            <div class="fixed top-4 right-3 left-3 sm:right-4 sm:left-auto bg-green-500 text-white px-4 sm:px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform -translate-y-full max-w-sm mx-auto sm:mx-0">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-check-circle"></i>
                                    <span class="text-sm sm:text-base">Réservation envoyée avec succès !</span>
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
                        
                        $('#sessionModal').addClass('hidden');
                    } else {
                        alert('Erreur: ' + (res.error || 'Impossible de réserver'));
                    }
                },
                error: function() {
                    alert('Erreur serveur lors de la réservation.');
                },
                complete: function() {
                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }
            });
        });

        // 7. Events Listeners optimisés
        let searchTimeout;
        $('#searchInput').on('input', function() { 
            clearTimeout(searchTimeout); 
            searchTimeout = setTimeout(performSearch, 500); 
        });
        
        $('#subjectFilter, #ratingFilter, #sortOptions, .filter-cb').on('change', performSearch);
        
        // Favorite toggle from search results
        $(document).on('click', '.favorite-btn', function(e) {
            e.stopPropagation();
            const btn = $(this);
            const icon = btn.find('i');
            const mentorId = btn.data('mentor-id');

            btn.prop('disabled', true);
            
            if (icon.hasClass('far')) {
                // Add
                $.ajax({
                    url: favoritesApi,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'add', mentor_id: mentorId }),
                    success(res) {
                        if (res.success) {
                            icon.removeClass('far').addClass('fas text-yellow-500');
                        } else {
                            alert('Erreur ajout favoris: ' + (res.error || '')); 
                        }
                    },
                    error() { alert('Erreur serveur'); },
                    complete: () => btn.prop('disabled', false)
                });
            } else {
                // Remove
                $.ajax({
                    url: favoritesApi,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'remove', mentor_id: mentorId }),
                    success(res) {
                        if (res.success) {
                            icon.removeClass('fas text-yellow-500').addClass('far');
                        } else {
                            alert('Erreur retrait favoris: ' + (res.error || ''));
                        }
                    },
                    error() { alert('Erreur serveur'); },
                    complete: () => btn.prop('disabled', false)
                });
            }
        });

        // Reset filters
        $('#resetFilters, #resetFilters2').click(function() {
            $('#searchInput').val('');
            $('select').prop('selectedIndex', 0);
            $('.filter-cb').prop('checked', true);
            performSearch();
            if ($(window).width() < 1024) {
                $('#filterCard').slideUp(300);
                $('#filterIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
        });

        // 8. Optimisation pour le redimensionnement
        $(window).on('resize', function() {
            if ($(this).width() >= 1024) {
                $('#filterCard').show();
                $('#filterIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
        });
    });
</script>
</body>
</html>