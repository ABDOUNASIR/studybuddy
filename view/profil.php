<?php 
include_once 'partials/header.php';
$mentorId = isset($_GET['mentor_profil']) ? (int)$_GET['mentor_profil'] : 0;
?>

<div class="flex flex-1 flex-col lg:flex-row">
    <?php include_once 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 transition-all duration-300 overflow-x-hidden">
        <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6 lg:py-8" id="profileContainer" style="display:none;">
            
            <!-- Profile Header Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden mb-6 sm:mb-8 relative">

                <!-- Cover Image -->
                <div class="h-32 sm:h-40 md:h-48 bg-gradient-to-r from-blue-500 to-purple-600"></div>

                <!-- Action Menu -->
                <div class="absolute top-3 sm:top-4 right-3 sm:right-4 z-10">
                    <div class="relative">
                        <button id="actionToggle" onclick="$('#actionMenu').toggleClass('hidden')" class="bg-black/30 hover:bg-black/50 text-white p-1.5 sm:p-2 rounded-lg transition-colors backdrop-blur-sm touch-target">
                            <i class="fas fa-ellipsis-v px-1 sm:px-2 text-sm sm:text-base"></i>
                        </button>
                        <div id="actionMenu" class="hidden absolute right-0 mt-1 sm:mt-2 w-40 sm:w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
                            <a href="#" onclick="copyLink()" class="block px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <i class="fas fa-link mr-1.5 sm:mr-2 text-blue-500 text-xs sm:text-sm"></i> Partager
                            </a>
                            <a href="#" onclick="openReportModal()" class="block px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <i class="fas fa-flag mr-1.5 sm:mr-2 text-xs sm:text-sm"></i> Signaler
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="px-4 sm:px-6 lg:px-8 pb-4 sm:pb-6 lg:pb-8">
                    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 sm:gap-6 -mt-12 sm:-mt-16">
                        <!-- Avatar + Infos -->
                        <div class="flex flex-col xs:flex-row items-center xs:items-end gap-3 sm:gap-4 lg:gap-6 text-center xs:text-left">
                            <!-- Avatar -->
                            <div class="relative">
                                <img id="mentorAvatar"
                                    class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 lg:w-32 lg:h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover shadow-md">
                                <span
                                    class="absolute bottom-1 sm:bottom-2 right-1 sm:right-2 w-3 h-3 sm:w-4 sm:h-4 md:w-5 md:h-5 bg-green-500 rounded-full border-2 border-white dark:border-gray-800"
                                    title="En ligne"></span>
                            </div>

                            <!-- Infos -->
                            <div class="pb-0 xs:pb-1 sm:pb-2 max-w-full">
                                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 dark:text-white flex justify-center xs:justify-start items-center gap-1 sm:gap-2">
                                    <span id="mentorName" class="truncate">Chargement...</span>
                                    <i class="fas fa-check-circle text-blue-500 text-sm sm:text-base lg:text-lg"></i>
                                </h1>

                                <p id="mentorTitle"
                                    class="text-gray-600 dark:text-gray-400 text-sm sm:text-base lg:text-lg mt-1 truncate">
                                    ...
                                </p>

                                <div class="flex flex-wrap justify-center xs:justify-start items-center gap-1.5 sm:gap-2 mt-1.5 sm:mt-2 text-xs sm:text-sm">
                                    <div class="flex text-yellow-400 text-xs sm:text-sm" id="headerStars"></div>
                                    <span id="headerRating" class="text-gray-600 dark:text-gray-400"></span>
                                    <span class="text-gray-400 hidden xs:inline">•</span>
                                    <span class="text-gray-600 dark:text-gray-400 flex items-center truncate">
                                        <i class="fas fa-map-marker-alt mr-1 text-xs sm:text-sm"></i>
                                        <span id="mentorLocation" class="truncate"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col xs:flex-row gap-2 sm:gap-3 w-full xs:w-auto justify-center xs:justify-end mt-3 xs:mt-0">
                            <button id="btnFavorite"
                                class="bg-gray-100 dark:bg-gray-700 px-4 sm:px-5 lg:px-6 py-2 sm:py-2.5 lg:py-3 rounded-lg font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-sm">
                                <i class="far fa-star text-xs sm:text-sm"></i> <span class="hidden xs:inline">Favoris</span>
                            </button>

                            <button id="btnBook"
                                class="bg-primary-500 text-white px-4 sm:px-5 lg:px-6 py-2 sm:py-2.5 lg:py-3 rounded-lg font-semibold hover:bg-primary-600 shadow-lg flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-sm">
                                <i class="fas fa-calendar-plus text-xs sm:text-sm"></i> <span class="hidden xs:inline">Réserver</span>
                            </button>

                            <a id="btnMessage"
                                class="bg-gray-100 dark:bg-gray-700 p-2 sm:p-2.5 lg:p-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 flex items-center justify-center touch-target">
                                <i class="fas fa-comment-dots text-base sm:text-lg lg:text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                <!-- Left Sidebar -->
                <div class="lg:col-span-1 space-y-4 sm:space-y-6">
                    <!-- Stats -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Statistiques</h3>
                        <div class="space-y-3 sm:space-y-4">
                            <div class="flex justify-between items-center p-2.5 sm:p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <div class="text-blue-600 dark:text-blue-400 text-sm sm:text-base"><i class="fas fa-calendar-check"></i></div>
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Sessions</span>
                                </div>
                                <span class="font-bold text-gray-800 dark:text-white text-sm sm:text-base" id="statSessions">-</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 sm:p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <div class="text-green-600 dark:text-green-400 text-sm sm:text-base"><i class="fas fa-clock"></i></div>
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Heures</span>
                                </div>
                                <span class="font-bold text-gray-800 dark:text-white text-sm sm:text-base" id="statHours">-</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 sm:p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <div class="text-purple-600 dark:text-purple-400 text-sm sm:text-base"><i class="fas fa-users"></i></div>
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Aidés</span>
                                </div>
                                <span class="font-bold text-gray-800 dark:text-white text-sm sm:text-base" id="statStudents">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Badges -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-3 sm:mb-4">
                            <h3 class="font-bold text-gray-800 dark:text-white text-sm sm:text-base">Badges</h3>
                            <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs px-2 py-1 rounded-full font-semibold" id="badgesCount">0</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 sm:gap-3" id="badgesGrid"></div>
                    </div>
                    
                    <!-- Infos -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Informations</h3>
                        <ul class="space-y-2.5 sm:space-y-3 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><i class="fas fa-university w-5 sm:w-6 text-center text-gray-400 text-xs sm:text-sm"></i> <span id="infoUniv" class="ml-2 truncate"></span></li>
                            <li class="flex items-center"><i class="fas fa-book-reader w-5 sm:w-6 text-center text-gray-400 text-xs sm:text-sm"></i> <span id="infoField" class="ml-2 truncate"></span></li>
                            <li class="flex items-center"><i class="fas fa-layer-group w-5 sm:w-6 text-center text-gray-400 text-xs sm:text-sm"></i> <span id="infoLevel" class="ml-2"></span></li>
                        </ul>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-4 sm:space-y-6">
                    <!-- Tabs -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="border-b border-gray-200 dark:border-gray-700 px-4 sm:px-6 overflow-x-auto hide-scrollbar">
                            <nav class="flex space-x-4 sm:space-x-8 min-w-max">
                                <button class="profile-tab active py-3 sm:py-4 px-1 sm:px-2 border-b-2 border-primary-500 text-primary-600 font-semibold text-sm sm:text-base whitespace-nowrap" onclick="switchTab('about')">À propos</button>
                                <button class="profile-tab py-3 sm:py-4 px-1 sm:px-2 text-gray-500 hover:text-gray-700 font-semibold border-b-2 border-transparent text-sm sm:text-base whitespace-nowrap" onclick="switchTab('reviews')">Avis (<span id="reviewsCountTab">0</span>)</button>
                                <button class="profile-tab py-3 sm:py-4 px-1 sm:px-2 text-gray-500 hover:text-gray-700 font-semibold border-b-2 border-transparent text-sm sm:text-base whitespace-nowrap" onclick="switchTab('availability')">Disponibilités</button>
                            </nav>
                        </div>

                        <!-- Tab: About -->
                        <div id="about-tab" class="profile-content p-4 sm:p-6 lg:p-8">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Biographie</h3>
                            <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-6 sm:mb-8 text-sm sm:text-base" id="mentorBio"></p>

                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Approche Pédagogique</h3>
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 sm:p-6 rounded-xl border-l-4 border-blue-500 mb-6 sm:mb-8">
                                <p class="text-gray-700 dark:text-gray-300 italic text-sm sm:text-base" id="mentorApproach"></p>
                            </div>
                            
                            <h4 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Matières Enseignées</h4>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2" id="subjectsList"></div>
                        </div>

                        <!-- Tab: Reviews -->
                        <div id="reviews-tab" class="profile-content hidden p-4 sm:p-6 lg:p-8">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 sm:gap-0 mb-6 sm:mb-8">
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Avis des Étudiants</h3>
                                    <div class="flex items-center mt-1">
                                        <span class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mr-2" id="avgRatingBig">-</span>
                                        <div class="flex text-yellow-400 text-xs sm:text-sm" id="avgStarsBig"></div>
                                    </div>
                                </div>
                                <button onclick="openReviewModal()" class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition shadow-lg flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm">
                                    <i class="fas fa-pen text-xs sm:text-sm"></i> Écrire un avis
                                </button>
                            </div>
                            <div class="space-y-4 sm:space-y-6" id="reviewsList"></div>
                        </div>

                        <!-- Tab: Availability -->
                        <div id="availability-tab" class="profile-content hidden p-4 sm:p-6 lg:p-8">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Créneaux Disponibles</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4" id="availabilitiesGrid"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loadingState" class="text-center py-12 sm:py-16 lg:py-20">
            <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl lg:text-4xl text-primary-500"></i>
        </div>

    </main>
</div>

<!-- MODAL SIGNALEMENT -->
<div id="reportModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-3 sm:p-4 backdrop-blur-sm">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-full sm:max-w-md w-full p-4 sm:p-6 m-2 sm:m-0">
        <h3 class="text-lg sm:text-xl font-bold text-red-600 mb-3 sm:mb-4 flex items-center"><i class="fas fa-exclamation-triangle mr-1.5 sm:mr-2"></i>Signaler ce profil</h3>
        <form id="reportForm">
            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 sm:mb-2">Raison</label>
            <select name="reason" class="w-full border rounded-lg p-1.5 sm:p-2 mb-3 sm:mb-4 dark:bg-gray-700 dark:text-white text-xs sm:text-base" required>
                <option value="harassment">Harcèlement</option>
                <option value="spam">Spam / Publicité</option>
                <option value="fake">Faux profil</option>
                <option value="inappropriate">Comportement inapproprié</option>
                <option value="other">Autre</option>
            </select>
            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 sm:mb-2">Détails</label>
            <textarea name="details" rows="3" class="w-full border rounded-lg p-1.5 sm:p-2 mb-4 sm:mb-6 dark:bg-gray-700 dark:text-white text-xs sm:text-base" placeholder="Décrivez le problème..." required></textarea>
            <div class="flex justify-end gap-2 sm:gap-3">
                <button type="button" onclick="$('#reportModal').addClass('hidden')" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-200 rounded-lg text-xs sm:text-base">Annuler</button>
                <button type="submit" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-xs sm:text-base">Envoyer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL AVIS -->
<div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-3 sm:p-4 backdrop-blur-sm">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-full sm:max-w-md w-full p-4 sm:p-6 m-2 sm:m-0">
        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Noter ce mentor</h3>
        <form id="reviewForm">
            <div class="flex justify-center mb-3 sm:mb-4 text-2xl sm:text-3xl text-gray-300 gap-1 sm:gap-2 cursor-pointer" id="starInput">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
            </div>
            <input type="hidden" name="rating" id="ratingValue" required>
            
            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 sm:mb-2">Commentaire</label>
            <textarea name="comment" rows="3" class="w-full border rounded-lg p-1.5 sm:p-2 mb-4 sm:mb-6 dark:bg-gray-700 dark:text-white text-xs sm:text-base" placeholder="Partagez votre expérience..." required></textarea>
            <div class="flex justify-end gap-2 sm:gap-3">
                <button type="button" onclick="$('#reviewModal').addClass('hidden')" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-200 rounded-lg text-xs sm:text-base">Annuler</button>
                <button type="submit" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 text-xs sm:text-base">Publier</button>
            </div>
        </form>
    </div>
</div>
<?php include 'partials/footer.php'?>
<style>
    /* Responsive optimizations */
    @media (max-width: 639px) {
        .profile-content {
            padding: 1rem !important;
        }
        
        .notification-item {
            padding: 0.875rem !important;
        }
        
        .notification-actions {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 0.5rem !important;
        }
    }
    
    @media (max-width: 479px) {
        .xs\:hidden {
            display: none !important;
        }
        
        .xs\:flex-row {
            flex-direction: row !important;
        }
        
        .xs\:text-left {
            text-align: left !important;
        }
        
        .xs\:justify-start {
            justify-content: flex-start !important;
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
    
    /* Truncate text for small screens */
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Responsive line clamp */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Badge responsive grid */
    #badgesGrid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    
    @media (max-width: 479px) {
        #badgesGrid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    
    /* Subjects responsive */
    #subjectsList span {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        margin-bottom: 0.25rem;
    }
    
    @media (min-width: 640px) {
        #subjectsList span {
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
        }
    }
    
    /* Avatar responsive sizes */
    .avatar-xs {
        width: 2rem;
        height: 2rem;
    }
    
    .avatar-sm {
        width: 2.5rem;
        height: 2.5rem;
    }
    
    .avatar-md {
        width: 3rem;
        height: 3rem;
    }
    
    /* Tab responsive */
    .profile-tab {
        white-space: nowrap;
        padding: 0.75rem 0.5rem;
        font-size: 0.875rem;
    }
    
    @media (min-width: 640px) {
        .profile-tab {
            padding: 1rem 0.5rem;
            font-size: 1rem;
        }
    }
    
    /* Review cards responsive */
    .review-card {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    @media (min-width: 640px) {
        .review-card {
            padding: 1.5rem;
        }
    }
    
    /* Availability cards responsive */
    .availability-card {
        padding: 0.75rem;
        border-radius: 0.5rem;
    }
    
    @media (min-width: 640px) {
        .availability-card {
            padding: 1rem;
            border-radius: 0.75rem;
        }
    }
    
    /* Modal responsive */
    .modal-content {
        max-height: 85vh;
        overflow-y: auto;
    }
    
    /* Loading spinner responsive */
    #loadingState i {
        font-size: 2rem;
    }
    
    @media (min-width: 640px) {
        #loadingState i {
            font-size: 3rem;
        }
    }
    
    @media (min-width: 1024px) {
        #loadingState i {
            font-size: 4rem;
        }
    }
    
    /* Action menu responsive */
    #actionMenu {
        min-width: 160px;
    }
    
    @media (min-width: 640px) {
        #actionMenu {
            min-width: 192px;
        }
    }
    
    /* Button responsive */
    .btn-responsive {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
    
    @media (min-width: 640px) {
        .btn-responsive {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    }
    
    /* Stats cards responsive */
    .stat-card {
        padding: 0.75rem;
    }
    
    @media (min-width: 640px) {
        .stat-card {
            padding: 1rem;
        }
    }
</style>

<script>
    const mentorId = <?php echo $mentorId; ?>;
    const apiUrl = '../model/student/api_mentor_profile.php';

    $(document).ready(function() {
        if(mentorId > 0) loadProfile();
        else window.location.href = 'search';

        // FAVORIS - version mobile optimisée
        $('#btnFavorite').click(function() {
            const btn = $(this);
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');
            
            $.ajax({
                url: apiUrl, 
                method: 'POST', 
                contentType: 'application/json',
                data: JSON.stringify({ action: 'toggle_favorite', mentor_id: mentorId }),
                success: function(res) { 
                    if(res.success) updateFavoriteBtn(res.is_favorite); 
                    btn.prop('disabled', false).html(originalHtml);
                },
                error: function() {
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        // SIGNALEMENT
        window.openReportModal = function() { 
            $('#reportModal').removeClass('hidden'); 
            $('#actionMenu').addClass('hidden'); 
        };
        
        $('#reportForm').submit(function(e) {
            e.preventDefault();
            const btn = $(this).find('button[type="submit"]');
            const originalText = btn.text();
            btn.prop('disabled', true).text('Envoi...');
            
            const data = { 
                action: 'report_user', 
                mentor_id: mentorId, 
                reason: $('select[name="reason"]').val(), 
                details: $('textarea[name="details"]').val() 
            };
            
            $.ajax({
                url: apiUrl, 
                method: 'POST', 
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    $('#reportModal').addClass('hidden');
                    showToast(res.success ? "Signalement envoyé." : ("Erreur : " + res.error), res.success ? 'success' : 'error');
                    btn.prop('disabled', false).text(originalText);
                },
                error: function() {
                    btn.prop('disabled', false).text(originalText);
                }
            });
        });

        // AVIS
        window.openReviewModal = function() { 
            $('#reviewModal').removeClass('hidden'); 
        };
        
        // Gestion Etoiles Input - version mobile
        $('#starInput i').hover(function() {
            if (window.innerWidth > 768) { // Desktop seulement
                const val = $(this).data('value');
                $('#starInput i').each((i, el) => $(el).toggleClass('text-yellow-400', $(el).data('value') <= val));
            }
        }, function() {
            if (window.innerWidth > 768) { // Desktop seulement
                const current = $('#ratingValue').val();
                $('#starInput i').each((i, el) => $(el).toggleClass('text-yellow-400 text-gray-300', $(el).data('value') <= current));
            }
        }).click(function() {
            const val = $(this).data('value');
            $('#ratingValue').val(val);
            $('#starInput i').each((i, el) => $(el).toggleClass('text-yellow-400 text-gray-300', $(el).data('value') <= val));
        });

        $('#reviewForm').submit(function(e) {
            e.preventDefault();
            const btn = $(this).find('button[type="submit"]');
            const originalText = btn.text();
            
            const data = { 
                action: 'submit_review', 
                mentor_id: mentorId, 
                rating: $('#ratingValue').val(), 
                comment: $('textarea[name="comment"]').val() 
            };
            
            if(!data.rating) { 
                showToast("Veuillez sélectionner une note.", 'error'); 
                return; 
            }

            btn.prop('disabled', true).text('Publication...');
            
            $.ajax({
                url: apiUrl, 
                method: 'POST', 
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        $('#reviewModal').addClass('hidden');
                        showToast("Avis publié !", 'success');
                        loadProfile(); // Recharger pour voir l'avis
                    } else {
                        showToast(res.error, 'error');
                    }
                    btn.prop('disabled', false).text(originalText);
                },
                error: function() {
                    btn.prop('disabled', false).text(originalText);
                }
            });
        });

        // PARTAGE
        window.copyLink = function() {
            navigator.clipboard.writeText(window.location.href);
            showToast('Lien copié !', 'success');
            $('#actionMenu').addClass('hidden');
        };

        // UI ACTIONS
        $('#btnMessage').attr('href', 'messages?mentor=' + mentorId);
        $('#btnBook').click(function() { 
            window.location.href = 'search?mentor=' + mentorId; 
        });

        // Fermeture modals au clic extérieur
        $(window).click(function(e) {
            if($(e.target).is('#reportModal')) $('#reportModal').addClass('hidden');
            if($(e.target).is('#reviewModal')) $('#reviewModal').addClass('hidden');
            if(!$(e.target).closest('#actionMenu').length && !$(e.target).closest('#actionToggle').length) $('#actionMenu').addClass('hidden');
        });
        
        // Touche Echap pour fermer les modals
        $(document).keydown(function(e) {
            if (e.key === 'Escape') {
                $('#reportModal').addClass('hidden');
                $('#reviewModal').addClass('hidden');
                $('#actionMenu').addClass('hidden');
            }
        });
    });

    function loadProfile() {
        $('#loadingState').show();
        $.get(apiUrl + '?id=' + mentorId, function(res) {
            if(res.success) {
                renderProfile(res.profile);
                $('#loadingState').hide();
                $('#profileContainer').fadeIn();
            } else {
                showToast("Erreur: " + res.error, 'error');
                setTimeout(() => {
                    window.location.href = 'search';
                }, 2000);
            }
        }).fail(function() {
            showToast("Erreur de connexion", 'error');
            $('#loadingState').hide();
        });
    }

    function renderProfile(p) {
        // Header
        $('#mentorName').text(p.first_name + ' ' + p.last_name);
        $('#mentorTitle').text(p.university + ' • ' + p.field_of_study);
        $('#mentorLocation').text((p.city || 'Ville') + ', ' + (p.country || 'Pays'));
        $('#mentorAvatar').attr('src', p.avatar ? '../'+p.avatar : '../../assets/default-avatar.png');
        
        const rating = parseFloat(p.average_rating) || 0;
        $('#headerRating').text(rating + '/5 (' + p.reviews.length + ' avis)');
        $('#headerStars').html(getStarsHtml(rating));
        
        updateFavoriteBtn(p.is_favorite > 0);

        // Stats
        $('#statSessions').text(p.total_sessions || 0);
        $('#statHours').text(p.total_hours || 0);
        $('#statStudents').text(p.total_students_helped || 0);

        // Informations
        $('#infoUniv').text(p.university);
        $('#infoField').text(p.field_of_study);
        $('#infoLevel').text('Année ' + p.year_of_study);

        // Badges
        $('#badgesCount').text(p.badges.length);
        const badgesGrid = $('#badgesGrid').empty();
        if (p.badges.length > 0) {
            p.badges.forEach(b => {
                badgesGrid.append(`
                    <div class="text-center group relative">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full mx-auto flex items-center justify-center text-white mb-1" style="background-color: ${b.color}">
                            <i class="${b.icon} text-xs sm:text-sm"></i>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 line-clamp-1">${b.name}</p>
                    </div>
                `);
            });
        } else {
            badgesGrid.html('<p class="col-span-3 text-gray-500 dark:text-gray-400 text-xs sm:text-sm text-center py-2">Aucun badge</p>');
        }

        // About tab
        $('#mentorBio').text(p.bio || "Aucune biographie disponible.");
        $('#mentorApproach').text(p.teaching_approach || "Non spécifiée.");
        
        $('#subjectsList').empty();
        if(p.subjects_list) {
            p.subjects_list.split(',').forEach(s => {
                $('#subjectsList').append(`<span class="bg-blue-100 text-blue-800 px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">${s.trim()}</span>`);
            });
        }

        // Reviews Tab
        $('#reviewsCountTab').text(p.reviews.length);
        $('#avgRatingBig').text(rating.toFixed(1));
        $('#avgStarsBig').html(getStarsHtml(rating));
        
        const reviewsList = $('#reviewsList').empty();
        if(p.reviews.length === 0) {
            reviewsList.html('<p class="text-gray-500 dark:text-gray-400 italic text-center text-sm sm:text-base">Aucun avis pour le moment.</p>');
        } else {
            p.reviews.forEach(r => {
                const date = new Date(r.created_at);
                const now = new Date();
                const diffDays = Math.floor((now - date) / (1000 * 60 * 60 * 24));
                let dateText = diffDays < 1 ? "Aujourd'hui" : 
                              diffDays === 1 ? "Hier" : 
                              diffDays < 7 ? `Il y a ${diffDays} jours` : 
                              date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
                
                reviewsList.append(`
                    <div class="review-card border-b border-gray-100 dark:border-gray-700 pb-4 sm:pb-6">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between mb-3 gap-2">
                            <div class="flex items-center space-x-2 sm:space-x-3">
                                <img src="../${r.avatar || '../assets/default-avatar.png'}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
                                <div>
                                    <div class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">${r.first_name} ${r.last_name}</div>
                                    <div class="text-xs text-gray-500">${dateText}</div>
                                </div>
                            </div>
                            <div class="text-yellow-400 text-xs sm:text-sm">${getStarsHtml(r.rating)}</div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 text-sm sm:text-base line-clamp-3">"${r.comment}"</p>
                    </div>
                `);
            });
        }

        // Availabilities Tab
        const availGrid = $('#availabilitiesGrid').empty();
        if(p.availabilities.length === 0) {
            availGrid.html('<p class="text-gray-500 dark:text-gray-400 italic text-sm sm:text-base">Aucune disponibilité affichée.</p>');
        } else {
            const days = {
                monday:'Lundi', tuesday:'Mardi', wednesday:'Mercredi', 
                thursday:'Jeudi', friday:'Vendredi', saturday:'Samedi', sunday:'Dimanche'
            };
            
            p.availabilities.forEach(a => {
                const label = a.availability_type === 'recurring' ? days[a.day_of_week] : new Date(a.specific_date).toLocaleDateString();
                availGrid.append(`
                    <div class="availability-card bg-gray-50 dark:bg-gray-700 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-0">
                        <span class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">${label}</span>
                        <span class="text-primary-600 dark:text-primary-400 font-mono text-xs sm:text-sm">${a.start_time.substring(0,5)} - ${a.end_time.substring(0,5)}</span>
                    </div>
                `);
            });
        }
    }

    function getStarsHtml(rating) {
        let html = '';
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        for(let i = 1; i <= 5; i++) {
            if(i <= fullStars) {
                html += '<i class="fas fa-star"></i>';
            } else if(i === fullStars + 1 && hasHalfStar) {
                html += '<i class="fas fa-star-half-alt"></i>';
            } else {
                html += '<i class="far fa-star text-gray-300"></i>';
            }
        }
        return html;
    }

    function updateFavoriteBtn(isFav) {
        const btn = $('#btnFavorite');
        if(isFav) { 
            btn.html('<i class="fas fa-star text-yellow-500"></i> <span class="hidden xs:inline">Favori</span>'); 
            btn.addClass('bg-yellow-50 text-yellow-600 border-yellow-200'); 
        } else { 
            btn.html('<i class="far fa-star"></i> <span class="hidden xs:inline">Favoris</span>'); 
            btn.removeClass('bg-yellow-50 text-yellow-600 border-yellow-200'); 
        }
    }

    window.switchTab = function(tabName) {
        $('.profile-tab').removeClass('border-primary-500 text-primary-600 dark:text-primary-400 active')
                        .addClass('border-transparent text-gray-500 dark:text-gray-400');
        $(`button[onclick="switchTab('${tabName}')"]`).addClass('border-primary-500 text-primary-600 dark:text-primary-400 active')
                                                    .removeClass('border-transparent text-gray-500 dark:text-gray-400');
        $('.profile-content').addClass('hidden');
        $(`#${tabName}-tab`).removeClass('hidden');
    }

    // Toast utility - version responsive
    function showToast(message, type = 'info') {
        const colors = { 
            success: 'bg-green-500', 
            error: 'bg-red-500', 
            info: 'bg-blue-500',
            warning: 'bg-yellow-500'
        };
        
        const icon = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            info: 'fa-info-circle',
            warning: 'fa-exclamation-triangle'
        };
        
        // Supprimer les anciens toasts
        $('.toast-notification').remove();
        
        const toast = $(`
            <div class="toast-notification fixed bottom-4 right-4 left-4 sm:left-auto ${colors[type] || colors.info} text-white px-4 py-3 rounded-lg shadow-lg z-50 max-w-sm sm:max-w-md">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas ${icon[type] || icon.info} text-sm sm:text-base"></i>
                    <span class="text-xs sm:text-sm flex-1">${message}</span>
                    <button class="text-white/80 hover:text-white" onclick="$(this).closest('.toast-notification').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        
        $('body').append(toast);
        
        // Animation d'entrée
        toast.hide().fadeIn(300);
        
        // Auto-dismiss après 3 secondes
        setTimeout(() => {
            toast.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
</script>
</body>
</html>