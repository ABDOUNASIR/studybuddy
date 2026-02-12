<?php include_once 'partials/header.php'; ?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-6 md:py-8">
            <!-- Header Section -->
            <div class="mb-6 md:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="order-2 sm:order-1">
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-2 flex items-center">
                            <i class="fas fa-user-circle text-primary-500 mr-2 sm:mr-3 text-xl sm:text-2xl"></i>
                            Mon Profil
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-base sm:text-lg">
                            Gérez vos informations personnelles et vos préférences
                        </p>
                    </div>
                    <div class="flex space-x-2 sm:space-x-3 order-1 sm:order-2">
                        <button id="editProfileBtn" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-2 text-sm sm:text-base w-full sm:w-auto">
                            <i class="fas fa-edit text-xs sm:text-sm"></i>
                            <span>Modifier</span>
                        </button>
                        <button id="saveProfileBtn" class="bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-2 text-sm sm:text-base hidden w-full sm:w-auto">
                            <i class="fas fa-save text-xs sm:text-sm"></i>
                            <span>Enregistrer</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loadingProfile" class="text-center py-8 sm:py-12">
                <div class="inline-block loading-spinner mb-4 w-8 h-8 sm:w-12 sm:h-12"></div>
                <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">Chargement de votre profil...</p>
            </div>

            <!-- Profile Content (Hidden by default) -->
            <div id="profileContent" class="hidden">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 md:gap-8">
                    <!-- Left Column - Profile Info -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Profile Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <!-- Avatar -->
                            <div class="text-center mb-4 sm:mb-6">
                                <div class="relative inline-block">
                                    <img src="<?php echo htmlspecialchars($user_avatar); ?>" 
                                         alt="Photo de profil" 
                                         class="w-24 h-24 sm:w-32 sm:h-32 rounded-full mx-auto border-4 border-primary-200 dark:border-primary-800 object-cover"
                                         id="profileAvatar">
                                    <button id="changeAvatarBtn" class="absolute bottom-1 right-1 sm:bottom-2 sm:right-2 bg-primary-500 text-white p-1.5 sm:p-2 rounded-full hover:bg-primary-600 transition-colors shadow-lg">
                                        <i class="fas fa-camera text-xs sm:text-sm"></i>
                                    </button>
                                </div>
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mt-3 sm:mt-4" id="profileName">Chargement...</h2>
                                <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base" id="profileRole">Chargement...</p>
                                <div class="flex items-center justify-center space-x-1 mt-1 sm:mt-2" id="profileRating">
                                    <!-- Rating will be loaded here -->
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="space-y-3 sm:space-y-4">
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg p-2">
                                            <i class="fas fa-calendar-check text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Sessions données</p>
                                            <p class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base" id="sessionsCount">0</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-lg p-2">
                                            <i class="fas fa-clock text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Heures de bénévolat</p>
                                            <p class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base" id="volunteerHours">0h</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-lg p-2">
                                            <i class="fas fa-users text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Étudiants aidés</p>
                                            <p class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base" id="studentsHelped">0</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Badges -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-base sm:text-lg">
                                <i class="fas fa-award text-yellow-500 mr-2 text-sm sm:text-base"></i>
                                Mes Badges
                            </h3>
                            <div class="grid grid-cols-3 sm:grid-cols-3 gap-2 sm:gap-3" id="badgesContainer">
                                <!-- Badges will be loaded here -->
                                <div class="col-span-3 text-center py-4">
                                    <div class="inline-block loading-spinner w-6 h-6 sm:w-8 sm:h-8"></div>
                                    <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm mt-2">Chargement des badges...</p>
                                </div>
                            </div>
                            <button class="w-full mt-3 sm:mt-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors text-xs sm:text-sm font-semibold">
                                Voir tous mes badges
                            </button>
                        </div>
                    </div>

                    <!-- Right Column - Forms and Details -->
                    <div class="lg:col-span-3 space-y-6">
                        <!-- Personal Information -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-user-edit text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Informations Personnelles
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <!-- Left Column -->
                                <div class="space-y-3 sm:space-y-4">
                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Prénom *
                                        </label>
                                        <input type="text" 
                                               id="first_name"
                                               name="first_name"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Date de naissance
                                        </label>
                                        <input type="date" 
                                               id="date_of_birth"
                                               name="date_of_birth"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Téléphone
                                        </label>
                                        <input type="tel" 
                                               id="phone"
                                               name="phone"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Ville
                                        </label>
                                        <input type="text" 
                                               id="city"
                                               name="city"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="space-y-3 sm:space-y-4">
                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Nom *
                                        </label>
                                        <input type="text" 
                                               id="last_name"
                                               name="last_name"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Email *
                                        </label>
                                        <input type="email" 
                                               id="email"
                                               name="email"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Numéro étudiant
                                        </label>
                                        <input type="text" 
                                               id="student_id"
                                               name="student_id"
                                               disabled
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Pays
                                        </label>
                                        <select id="country"
                                                name="country"
                                                disabled
                                                class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                            <!-- Options du pays (inchangées) -->
                                            <option value="Cameroon">Cameroun</option>
                                            <option value="Cote d'Ivoire">Côte d'Ivoire</option>
                                            <option value="benin">Bénin</option>
                                            <option value="Senegal">Sénégal</option>
                                            <option value="Madagascar">Madagascar</option>
                                            <option value="Burkina Faso">Burkina Faso</option>
                                            <option value="Niger">Niger</option>
                                            <option value="Togo">Togo</option>
                                            <option value="Mali">Mali</option>
                                            <option value="Guinea">Guinée</option>
                                            <option value="Rwanda">Rwanda</option>
                                            <option value="Democratic Republic of the Congo">République Démocratique du Congo</option>
                                            <option value="Chad">Tchad</option>
                                            <option value="Burundi">Burundi</option>
                                            <option value="Central African Republic">République Centrafricaine</option>
                                            <option value="Republic of the Congo">République du Congo</option>
                                            <option value="Gabon">Gabon</option>
                                            <option value="Equatorial Guinea">Guinée Équatoriale</option>
                                            <option value="Sao Tome and Principe">Sao Tomé-et-Principe</option>
                                            <option value="Djibouti">Djibouti</option>
                                            <option value="Comoros">Comores</option>
                                            <option value="Mauritius">Île Maurice</option>
                                            <option value="Seychelles">Seychelles</option>
                                            <option value="Nigeria">Nigéria</option>
                                            <option value="Ghana">Ghana</option>
                                            <option value="Algeria">Algérie</option>
                                            <option value="Morocco">Maroc</option>
                                            <option value="Tunisia">Tunisie</option>
                                            <option value="Lebanon">Liban</option>
                                            <option value="Sweden">Suède</option>
                                            <option value="Canada">Canada</option>
                                            <option value="United States">États-Unis</option>
                                            <option value="United Kingdom">Royaume-Uni</option>
                                            <option value="Italy">Italie</option>
                                            <option value="Spain">Espagne</option>
                                            <option value="Portugal">Portugal</option>
                                            <option value="France">France</option>
                                            <option value="Belgium">Belgique</option>
                                            <option value="Switzerland">Suisse</option>
                                            <option value="Luxembourg">Luxembourg</option>
                                            <option value="autres">Autres</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-graduation-cap text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Informations Académiques
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Université *
                                    </label>
                                    <input type="text" id="university"
                                            name="university"
                                            disabled
                                            class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Domaine d'étude *
                                    </label>
                                    <input type="text"
                                           id="field_of_study"
                                           name="field_of_study"
                                           disabled
                                           class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Niveau d'étude *
                                    </label>
                                    <select id="year_of_study"
                                            name="year_of_study"
                                            disabled
                                            class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                        <option value="">Sélectionnez un niveau</option>
                                        <option value="1">Licence 1</option>
                                        <option value="2">Licence 2</option>
                                        <option value="3">Licence 3</option>
                                        <option value="4">Master 1</option>
                                        <option value="5">Master 2</option>
                                        <option value="6">Doctorat</option>
                                        <option value="professorat">Professeur</option>
                                        <option value="autres">Autres</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Mentor Profile (Conditional) -->
                        <div id="mentorProfileSection" class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700 hidden">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 sm:mb-6 gap-3">
                                <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                    <i class="fas fa-chalkboard-teacher text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                    Profil Mentor
                                </h3>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full font-semibold w-fit">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Vérifié
                                </span>
                            </div>

                            <!-- Bio -->
                            <div class="mb-4 sm:mb-6">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                    Biographie
                                </label>
                                <textarea id="bio"
                                          name="bio"
                                          rows="4"
                                          disabled
                                          class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base"
                                          placeholder="Décrivez votre parcours, votre approche pédagogique..."></textarea>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-500 mt-1 sm:mt-2" id="bioCounter">
                                    0/1000 caractères
                                </p>
                            </div>

                            <!-- Competences -->
                            <div class="mb-4 sm:mb-6">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">
                                    Mes Compétences
                                </label>
                                <div class="space-y-3" id="competencesContainer">
                                    <!-- Competences will be loaded here -->
                                    <div class="text-center py-4">
                                        <div class="inline-block loading-spinner w-6 h-6 sm:w-8 sm:h-8"></div>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm mt-2">Chargement des compétences...</p>
                                    </div>
                                </div>
                                <button id="addCompetenceBtn" class="w-full mt-3 sm:mt-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 sm:py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-semibold flex items-center justify-center space-x-2 text-sm sm:text-base hidden">
                                    <i class="fas fa-plus text-xs sm:text-sm"></i>
                                    <span>Ajouter une compétence</span>
                                </button>
                            </div>
                        </div>

                        <!-- Preferences -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-cog text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Préférences
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Langue préférée
                                    </label>
                                    <select id="preferred_language"
                                            name="preferred_language"
                                            disabled
                                            class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                        <option value="fr">Français</option>
                                        <option value="en">English</option>
                                        <option value="es">Español</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Fuseau horaire
                                    </label>
                                    <select id="timezone"
                                            name="timezone"
                                            disabled
                                            class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed text-sm sm:text-base">
                                        <option value="Europe/Paris">Europe/Paris (UTC+1)</option>
                                        <option value="Europe/London">Europe/London (UTC+0)</option>
                                        <option value="America/New_York">America/New_York (UTC-5)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Notifications -->
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 sm:mb-4">
                                    Notifications
                                </label>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="pr-4">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Notifications email</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Recevoir les notifications par email</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" 
                                                   id="notification_email"
                                                   name="notification_email"
                                                   disabled
                                                   class="sr-only peer">
                                            <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600 disabled:cursor-not-allowed"></div>
                                        </label>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div class="pr-4">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Rappels de session</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Rappel 24h avant les sessions</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" 
                                                   id="notification_sms"
                                                   name="notification_sms"
                                                   disabled
                                                   class="sr-only peer">
                                            <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600 disabled:cursor-not-allowed"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Danger Zone -->
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                            <h3 class="text-lg sm:text-xl font-bold text-red-800 dark:text-red-200 mb-3 sm:mb-4 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Zone de Danger
                            </h3>
                            <div class="space-y-3 sm:space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0">
                                    <div class="mb-2 sm:mb-0">
                                        <span class="font-medium text-red-800 dark:text-red-200 text-sm sm:text-base">Désactiver mon compte</span>
                                        <p class="text-xs sm:text-sm text-red-700 dark:text-red-300">Votre profil sera masqué mais vos données conservées</p>
                                    </div>
                                    <button id="deactivateAccountBtn" class="bg-red-600 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-700 transition-colors font-semibold text-xs sm:text-sm w-full sm:w-auto">
                                        Désactiver
                                    </button>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0">
                                    <div class="mb-2 sm:mb-0">
                                        <span class="font-medium text-red-800 dark:text-red-200 text-sm sm:text-base">Supprimer mon compte</span>
                                        <p class="text-xs sm:text-sm text-red-700 dark:text-red-300">Cette action est irréversible</p>
                                    </div>
                                    <button id="deleteAccountBtn" class="bg-red-800 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-900 transition-colors font-semibold text-xs sm:text-sm w-full sm:w-auto">
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Footer -->
<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-8 sm:mt-16">
    <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-8">
        <div class="text-center">
            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                &copy; 2024 StudyBuddy. Tous droits réservés. Plateforme d'entraide étudiante 100% gratuite.
            </p>
        </div>
    </div>
</footer>

<!-- Modals -->
<!-- Edit Avatar Modal -->
<div id="avatarModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Modifier la photo de profil</h3>
                <button id="closeAvatarModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-lg sm:text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <div class="text-center mb-4 sm:mb-6">
                <img src="<?php echo htmlspecialchars($user_avatar); ?>" 
                     alt="Photo actuelle" 
                     class="w-24 h-24 sm:w-32 sm:h-32 rounded-full mx-auto border-4 border-primary-200 dark:border-primary-800 object-cover mb-3 sm:mb-4"
                     id="currentAvatar">
                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Photo actuelle</p>
            </div>
            
            <div class="space-y-3">
                <label for="avatarUpload" class="block w-full bg-primary-500 text-white py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center justify-center space-x-2 cursor-pointer text-sm sm:text-base">
                    <i class="fas fa-upload"></i>
                    <span>Télécharger une nouvelle photo</span>
                </label>
                <input type="file" 
                       id="avatarUpload" 
                       accept="image/*" 
                       class="hidden">
                
                <button id="removeAvatarBtn" class="w-full bg-red-500 text-white py-2 sm:py-3 rounded-lg hover:bg-red-600 transition-colors font-semibold flex items-center justify-center space-x-2 text-sm sm:text-base">
                    <i class="fas fa-trash"></i>
                    <span>Supprimer la photo</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Competence Modal -->
<div id="competenceModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Ajouter une compétence</h3>
                <button id="closeCompetenceModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-lg sm:text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <div class="space-y-3 sm:space-y-4">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                        Matière
                    </label>
                    <select id="subjectSelect" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                        <option value="">Sélectionnez une matière</option>
                        <!-- Subjects will be loaded dynamically -->
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                        Niveau d'expertise
                    </label>
                    <select id="expertiseLevel" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                        <option value="beginner">Débutant</option>
                        <option value="intermediate">Intermédiaire</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                        Description (optionnel)
                    </label>
                    <textarea id="competenceDescription" 
                              rows="3"
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base"
                              placeholder="Décrivez votre expérience dans cette matière..."></textarea>
                </div>
                
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                        Années d'expérience
                    </label>
                    <input type="number" 
                           id="yearsExperience"
                           min="0"
                           max="50"
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                </div>
            </div>
            
            <div class="flex space-x-2 sm:space-x-3 mt-4 sm:mt-6">
                <button id="cancelCompetenceBtn" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold text-sm sm:text-base">
                    Annuler
                </button>
                <button id="saveCompetenceBtn" class="flex-1 bg-primary-500 text-white py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold text-sm sm:text-base">
                    Ajouter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteAccountModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full mx-2">
        <div class="p-4 sm:p-6 border-b border-red-200 dark:border-red-800">
            <div class="flex items-center space-x-2 sm:space-x-3 text-red-600 dark:text-red-400">
                <i class="fas fa-exclamation-triangle text-lg sm:text-xl"></i>
                <h3 class="text-lg sm:text-xl font-bold">Confirmation de suppression</h3>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <p class="text-gray-700 dark:text-gray-300 mb-3 sm:mb-4 text-sm sm:text-base">
                Êtes-vous sûr de vouloir supprimer définitivement votre compte ? Cette action est irréversible et supprimera toutes vos données.
            </p>
            <div class="space-y-3 sm:space-y-4">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                        Tapez "SUPPRIMER" pour confirmer
                    </label>
                    <input type="text" 
                           id="deleteConfirmation"
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-red-300 dark:border-red-700 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base"
                           placeholder="SUPPRIMER">
                </div>
                
                <div class="flex space-x-2 sm:space-x-3">
                    <button id="cancelDeleteBtn" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold text-sm sm:text-base">
                        Annuler
                    </button>
                    <button id="confirmDeleteBtn" class="flex-1 bg-red-600 text-white py-2 sm:py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold text-sm sm:text-base disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Supprimer définitivement
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'partials/footer.php'?>
<!-- File Input for Avatar (hidden) -->
<input type="file" id="avatarFileInput" accept="image/*" class="hidden">

<script>
$(document).ready(function() {
    // Variables globales
    let userData = {};
    let isEditing = false;
    let originalData = {};
    
    // JavaScript reste inchangé (logique identique)
    // 1. Theme Management
    function setTheme(theme) {
        if (theme === 2) {
            document.documentElement.classList.add('dark');
            $('#themeIcon').removeClass('fa-moon').addClass('fa-sun');
        } else {
            document.documentElement.classList.remove('dark');
            $('#themeIcon').removeClass('fa-sun').addClass('fa-moon');
        }
        
        // Sauvegarder dans les cookies
        document.cookie = `studybuddy_theme=${theme}; path=/; max-age=31536000`;
        
        // Sauvegarder dans la BD si connecté
        $.ajax({
            url: '../model/update-theme.php',
            method: 'POST',
            data: { theme: theme },
            success: function(response) {
                console.log('Thème sauvegardé');
            }
        });
    }
    
    // 2. Toggle theme
    $('#themeToggle').click(function() {
        const currentTheme = document.documentElement.classList.contains('dark') ? 2 : 1;
        const newTheme = currentTheme === 1 ? 2 : 1;
        setTheme(newTheme);
    });
    
    // 3. Charger le profil
    function loadProfileData() {
        $.ajax({
            url: '../model/profile/get-profile.php',
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#loadingProfile').show();
                $('#profileContent').hide();
            },
            success: function(response) {
                if (response.success) {
                    userData = response;
                    originalData = JSON.parse(JSON.stringify(response.user));
                    populateProfileForm(response);
                    updateProfileDisplay(response);
                    $('#loadingProfile').hide();
                    $('#profileContent').show();
                    
                    // Afficher la section mentor si nécessaire
                    if (response.user.role === 'mentor') {
                        $('#mentorProfileSection').show();
                        $('#addCompetenceBtn').show();
                    }
                } else {
                    showNotification(response.error || 'Erreur lors du chargement du profil', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion au serveur', 'error');
                $('#loadingProfile').html(`
                    <div class="text-red-500">
                        <i class="fas fa-exclamation-triangle text-3xl sm:text-4xl mb-3 sm:mb-4"></i>
                        <p class="text-sm sm:text-base">Impossible de charger le profil. Veuillez réessayer.</p>
                        <button onclick="location.reload()" class="mt-3 sm:mt-4 bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-sm sm:text-base">
                            Recharger
                        </button>
                    </div>
                `);
            }
        });
    }
    
    // 4. Remplir le formulaire (inchangé)
    function populateProfileForm(data) {
        const user = data.user;
        
        // Informations personnelles
        $('#first_name').val(user.first_name || '');
        $('#last_name').val(user.last_name || '');
        $('#email').val(user.email || '');
        $('#phone').val(user.phone || '');
        $('#date_of_birth').val(user.date_of_birth || '');
        $('#city').val(user.city || '');
        $('#country').val(user.country || 'FR');
        $('#student_id').val(user.student_id || '');
        
        // Informations académiques
        $('#university').val(user.university || '');
        $('#field_of_study').val(user.field_of_study || '');
        $('#year_of_study').val(user.year_of_study || '');
        
        // Biographie (mentor)
        $('#bio').val(user.bio || '');
        updateBioCounter();
        
        // Préférences
        $('#preferred_language').val(user.preferred_language || 'fr');
        $('#timezone').val(user.timezone || 'Europe/Paris');
        $('#notification_email').prop('checked', user.notification_email || false);
        $('#notification_sms').prop('checked', user.notification_sms || false);
    }
    
    // 5. Mettre à jour l'affichage (inchangé)
    function updateProfileDisplay(data) {
        const user = data.user;
        
        // Mettre à jour la carte de profil
        $('#profileName').text(`${user.first_name} ${user.last_name}`);
        $('#profileRole').text(user.role === 'mentor' ? 'Étudiant & Mentor' : 'Étudiant');
        
        // Mettre à jour l'avatar
        if (user.avatar) {
            const avatarUrl = user.avatar.startsWith('http') ? user.avatar : `../${user.avatar}?t=${Date.now()}`;
            $('#profileAvatar').attr('src', avatarUrl);
            $('#headerAvatar').attr('src', avatarUrl);
            $('#currentAvatar').attr('src', avatarUrl);
        }
        
        // Mettre à jour les statistiques
        if (data.stats) {
            $('#sessionsCount').text(data.stats.total_sessions || 0);
            $('#volunteerHours').text(`${data.stats.total_hours || 0}h`);
            $('#studentsHelped').text(data.stats.total_students_helped || 0);
        }
        
        // Mettre à jour la note moyenne
        if (data.stats && data.stats.average_rating) {
            updateRatingDisplay(data.stats.average_rating);
        }
        
        // Mettre à jour les badges
        updateBadgesDisplay(data.badges || []);
        
        // Mettre à jour les compétences
        if (user.role === 'mentor' && data.competences) {
            updateCompetencesDisplay(data.competences);
        }
        
        // Mettre à jour le header
        $('#userName').text(`${user.first_name} ${user.last_name}`);
        $('#dropdownUserName').text(`${user.first_name} ${user.last_name}`);
        $('#dropdownUserEmail').text(user.email || '');
        $('#userRole').text(user.role === 'mentor' ? 'Mentor' : 'Étudiant');
    }
    
    // 6. Mettre à jour l'affichage des notes (inchangé)
    function updateRatingDisplay(rating) {
        const starsContainer = $('#profileRating');
        starsContainer.empty();
        
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        for (let i = 1; i <= 5; i++) {
            if (i <= fullStars) {
                starsContainer.append('<i class="fas fa-star text-yellow-400 text-xs sm:text-sm"></i>');
            } else if (hasHalfStar && i === fullStars + 1) {
                starsContainer.append('<i class="fas fa-star-half-alt text-yellow-400 text-xs sm:text-sm"></i>');
            } else {
                starsContainer.append('<i class="far fa-star text-yellow-400 text-xs sm:text-sm"></i>');
            }
        }
        
        starsContainer.append(`<span class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm ml-1 sm:ml-2">${rating.toFixed(1)}/5</span>`);
    }
    
    // 7. Mettre à jour les badges (inchangé)
    function updateBadgesDisplay(badges) {
        const container = $('#badgesContainer');
        container.empty();
        
        if (badges.length === 0) {
            container.html(`
                <div class="col-span-3 text-center py-4">
                    <i class="fas fa-award text-2xl sm:text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                    <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm">Aucun badge pour le moment</p>
                </div>
            `);
            return;
        }
        
        badges.slice(0, 6).forEach(badge => {
            const iconColor = badge.color || '#3B82F6';
            const textColor = badge.text_color || '#FFFFFF';
            
            container.append(`
                <div class="text-center" title="${badge.description || badge.name}">
                    <div class="rounded-full w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center mx-auto mb-2" style="background-color: ${iconColor}; color: ${textColor};">
                        <i class="${badge.icon || 'fas fa-award'} text-sm sm:text-base"></i>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 truncate px-1" title="${badge.name}">${badge.name}</p>
                </div>
            `);
        });
    }
    
    // 8. Mettre à jour les compétences (inchangé)
    function updateCompetencesDisplay(competences) {
        const container = $('#competencesContainer');
        container.empty();
        
        if (competences.length === 0) {
            container.html(`
                <div class="text-center py-4">
                    <i class="fas fa-book text-2xl sm:text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                    <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm">Aucune compétence ajoutée</p>
                </div>
            `);
            return;
        }
        
        competences.forEach(competence => {
            const expertiseLevel = competence.expertise_level;
            const starCount = getExpertiseStarCount(expertiseLevel);
            const stars = getExpertiseStars(starCount);
            
            container.append(`
                <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg" data-id="${competence.id}">
                    <div class="flex items-center space-x-3 pr-2">
                        <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg p-2">
                            <i class="${competence.icon || 'fas fa-book'} text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base block truncate">${competence.subject_name}</span>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-xs text-gray-600 dark:text-gray-400">${getExpertiseText(expertiseLevel)}</span>
                                ${stars}
                            </div>
                            ${competence.description ? `<p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">${competence.description}</p>` : ''}
                        </div>
                    </div>
                    <div class="flex space-x-1 sm:space-x-2 shrink-0">
                        <button class="edit-competence text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-competence text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `);
        });
    }
    
    // 9. Gestion des niveaux d'expertise (inchangé)
    function getExpertiseStarCount(level) {
        const levels = {
            'beginner': 1,
            'intermediate': 2,
            'expert': 3
        };
        return levels[level] || 1;
    }
    
    function getExpertiseText(level) {
        const texts = {
            'beginner': 'Débutant',
            'intermediate': 'Intermédiaire',
            'expert': 'Expert'
        };
        return texts[level] || level;
    }
    
    function getExpertiseStars(count) {
        let stars = '<div class="flex space-x-1">';
        for (let i = 0; i < 3; i++) {
            if (i < count) {
                stars += '<div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-blue-500 rounded-full"></div>';
            } else {
                stars += '<div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-gray-300 dark:bg-gray-600 rounded-full"></div>';
            }
        }
        stars += '</div>';
        return stars;
    }
    
    // 10. Gestion de l'édition du profil (inchangé)
    $('#editProfileBtn').click(function() {
        if (!isEditing) {
            enableFormEditing();
            $('#editProfileBtn').hide();
            $('#saveProfileBtn').show();
            isEditing = true;
        }
    });
    
    $('#saveProfileBtn').click(function() {
        saveProfile();
    });
    
    // 11. Activer/désactiver l'édition (inchangé)
    function enableFormEditing() {
        $('input:not([type="checkbox"]), select, textarea').prop('disabled', false);
        $('input[type="checkbox"]').prop('disabled', false);
        
        // Stocker les données originales
        originalData = {
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            phone: $('#phone').val(),
            date_of_birth: $('#date_of_birth').val(),
            city: $('#city').val(),
            country: $('#country').val(),
            student_id: $('#student_id').val(),
            university: $('#university').val(),
            field_of_study: $('#field_of_study').val(),
            year_of_study: $('#year_of_study').val(),
            bio: $('#bio').val()
        };
    }
    
    function disableFormEditing() {
        $('input:not([type="checkbox"]), select, textarea').prop('disabled', true);
        $('input[type="checkbox"]').prop('disabled', true);
    }
    
    // 12. Sauvegarder le profil (inchangé)
    function saveProfile() {
        const profileData = {
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            phone: $('#phone').val(),
            date_of_birth: $('#date_of_birth').val(),
            city: $('#city').val(),
            country: $('#country').val(),
            student_id: $('#student_id').val(),
            university: $('#university').val(),
            field_of_study: $('#field_of_study').val(),
            year_of_study: $('#year_of_study').val(),
            bio: $('#bio').val()
        };
        
        // Validation basique
        if (!profileData.first_name || !profileData.last_name) {
            showNotification('Le prénom et le nom sont obligatoires', 'error');
            return;
        }
        
        const saveBtn = $('#saveProfileBtn');
        const originalHtml = saveBtn.html();
        saveBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Sauvegarde...');
        saveBtn.prop('disabled', true);
        
        $.ajax({
            url: '../model/profile/update-profile.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(profileData),
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    
                    // Mettre à jour les données affichées
                    if (response.user) {
                        $('#profileName').text(response.user.name);
                        $('#userName').text(response.user.name);
                        $('#dropdownUserName').text(response.user.name);
                    }
                    
                    // Recharger les données
                    loadProfileData();
                    
                    // Réinitialiser le bouton
                    saveBtn.html(originalHtml);
                    saveBtn.prop('disabled', false);
                    $('#editProfileBtn').show();
                    $('#saveProfileBtn').hide();
                    isEditing = false;
                } else {
                    showNotification(response.error || 'Erreur lors de la sauvegarde', 'error');
                    saveBtn.html(originalHtml);
                    saveBtn.prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion au serveur', 'error');
                saveBtn.html(originalHtml);
                saveBtn.prop('disabled', false);
            }
        });
    }
    
    // 13. Gestion de l'avatar (inchangé)
    $('#changeAvatarBtn').click(function() {
        $('#avatarModal').removeClass('hidden');
    });
    
    $('#closeAvatarModal').click(function() {
        $('#avatarModal').addClass('hidden');
    });
    
    $('#avatarUpload').click(function() {
        $('#avatarFileInput').click();
    });
    
    $('#avatarFileInput').change(function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validation
        const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            showNotification('Format d\'image non supporté (JPG, PNG, GIF, WebP uniquement)', 'error');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) {
            showNotification('L\'image est trop volumineuse (max 5MB)', 'error');
            return;
        }
        
        // Aperçu
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#currentAvatar').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
        
        // Upload
        const formData = new FormData();
        formData.append('avatar', file);
        
        $.ajax({
            url: '../model/profile/update-avatar.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    showNotification(result.message, 'success');
                    // Mettre à jour toutes les images d'avatar
                    if (result.avatar_url) {
                        $('#profileAvatar').attr('src', result.avatar_url);
                        $('#headerAvatar').attr('src', result.avatar_url);
                        $('#currentAvatar').attr('src', result.avatar_url);
                    }
                    $('#avatarModal').addClass('hidden');
                } else {
                    showNotification(result.error, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur:', error);
                showNotification('Erreur lors de l\'upload', 'error');
            }
        });
    });
    
    $('#removeAvatarBtn').click(function() {
        if (confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')) {
            // Mettre à jour avec l'avatar par défaut
            const defaultAvatar = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop&crop=face';
            $('#profileAvatar').attr('src', defaultAvatar);
            $('#headerAvatar').attr('src', defaultAvatar);
            $('#currentAvatar').attr('src', defaultAvatar);
            
            // TODO: Appeler l'API pour supprimer l'avatar
            showNotification('Avatar supprimé', 'success');
            $('#avatarModal').addClass('hidden');
        }
    });
    
    // 14. Gestion des compétences (inchangé)
    $('#addCompetenceBtn').click(function() {
        loadSubjects();
        $('#competenceModal').removeClass('hidden');
    });
    
    $('#closeCompetenceModal').click(function() {
        $('#competenceModal').addClass('hidden');
    });
    
    $('#cancelCompetenceBtn').click(function() {
        $('#competenceModal').addClass('hidden');
    });

   function loadSubjects() {
    $.ajax({
        url: '../model/profile/get-subjects.php',
        method: 'GET',
        success: function(subjects) { // 'response' renommé en 'subjects' pour clarté
            const select = $('#subjectSelect');
            select.empty();
            select.append('<option value="">Sélectionnez une matière</option>');
            
            // 'subjects' est déjà un tableau d'objets JavaScript
            subjects.forEach(subject => {
                select.append(`<option value="${subject.id}">${subject.name}: ${subject.description}</option>`);
            });
        }
    });
}
    
    $('#saveCompetenceBtn').click(function() {
        const competenceData = {
            subject_id: $('#subjectSelect').val(),
            expertise_level: $('#expertiseLevel').val(),
            description: $('#competenceDescription').val(),
            years_experience: $('#yearsExperience').val()
        };
        
        if (!competenceData.subject_id) {
            showNotification('Veuillez sélectionner une matière', 'error');
            return;
        }
        
        $.ajax({
            url: '../model/profile/add-competence.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(competenceData),
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    showNotification(result.message, 'success');
                    $('#competenceModal').addClass('hidden');
                    // Recharger les compétences
                    loadProfileData();
                } else {
                    showNotification(result.error, 'error');
                }
            }
        });
    });
    
    // 15. Compteur de caractères pour la bio (inchangé)
    function updateBioCounter() {
        const length = $('#bio').val().length;
        const maxLength = 1000;
        $('#bioCounter').text(`${length}/${maxLength} caractères`);
        
        if (length > maxLength) {
            $('#bioCounter').addClass('text-red-600 dark:text-red-400');
        } else {
            $('#bioCounter').removeClass('text-red-600 dark:text-red-400');
        }
    }
    
    $('#bio').on('input', updateBioCounter);
    
    // 16. Sauvegarde automatique des préférences (inchangé)
    $('#preferred_language, #timezone').change(function() {
        savePreferences();
    });
    
    $('#notification_email, #notification_sms').change(function() {
        savePreferences();
    });
    
    function savePreferences() {
        const preferencesData = {
            preferred_language: $('#preferred_language').val(),
            timezone: $('#timezone').val(),
            notification_email: $('#notification_email').is(':checked'),
            notification_sms: $('#notification_sms').is(':checked')
        };
        
        $.ajax({
            url: '../model/profile/update-preferences.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(preferencesData),
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    // Notification silencieuse
                    console.log('Préférences sauvegardées');
                } else {
                    showNotification(result.error, 'error');
                }
            }
        });
    }
    
    // 17. Gestion des zones de danger (inchangé)
    $('#deactivateAccountBtn').click(function() {
        if (confirm('Êtes-vous sûr de vouloir désactiver votre compte ? Vous pourrez le réactiver en vous reconnectant.')) {
            $.ajax({
                url: '../model/profile/deactivate-account.php',
                method: 'POST',
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        showNotification(result.message, 'success');
                        setTimeout(() => {
                            window.location.href = '../model/logout.php';
                        }, 2000);
                    } else {
                        showNotification(result.error, 'error');
                    }
                }
            });
        }
    });
    
    $('#deleteAccountBtn').click(function() {
        $('#deleteAccountModal').removeClass('hidden');
    });
    
    $('#cancelDeleteBtn').click(function() {
        $('#deleteAccountModal').addClass('hidden');
        $('#deleteConfirmation').val('');
        $('#confirmDeleteBtn').prop('disabled', true);
    });
    
    $('#deleteConfirmation').on('input', function() {
        const isConfirmed = $(this).val() === 'SUPPRIMER';
        $('#confirmDeleteBtn').prop('disabled', !isConfirmed);
    });
    
    $('#confirmDeleteBtn').click(function() {
        if ($('#deleteConfirmation').val() !== 'SUPPRIMER') return;
        
        $.ajax({
            url: '../model/profile/delete-account.php',
            method: 'POST',
            data: { password: prompt('Veuillez entrer votre mot de passe pour confirmer la suppression :') },
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    showNotification(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = '../model/logout.php';
                    }, 2000);
                } else {
                    showNotification(result.error, 'error');
                    $('#deleteAccountModal').addClass('hidden');
                    $('#deleteConfirmation').val('');
                    $('#confirmDeleteBtn').prop('disabled', true);
                }
            }
        });
    });
    
    // 18. Gestion des notifications (adapté pour mobile)
    function showNotification(message, type = 'info') {
        const bgColor = type === 'success' ? 'bg-green-500' : 
                       type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        const icon = type === 'success' ? 'fa-check-circle' : 
                    type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle';
        
        const notification = $(`
            <div class="fixed top-4 right-3 left-3 sm:right-4 sm:left-auto ${bgColor} text-white px-4 sm:px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full sm:translate-x-full transition-transform max-w-sm mx-auto sm:mx-0">
                <div class="flex items-center space-x-2">
                    <i class="fas ${icon}"></i>
                    <span class="text-sm sm:text-base">${message}</span>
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
    
    // 19. Logout (inchangé)
    $('#logoutButton').click(function() {
        if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
            window.location.href = '../model/logout.php';
        }
    });
    
    // 20. User dropdown (inchangé)
    $('#userMenuButton').click(function(e) {
        e.stopPropagation();
        $('#userDropdown').toggleClass('hidden');
    });
    
    $(document).click(function() {
        $('#userDropdown').addClass('hidden');
    });
    
    // 21. Initialisation (inchangé)
    function initializeTheme() {
        const themeCookie = document.cookie.split('; ').find(row => row.startsWith('studybuddy_theme'));
        const theme = themeCookie ? parseInt(themeCookie.split('=')[1]) : 1;
        setTheme(theme);
    }
    
    // Charger les données au démarrage
    initializeTheme();
    loadProfileData();
});
</script>
</body>
</html>