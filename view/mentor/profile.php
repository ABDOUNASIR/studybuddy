<?php include_once '../partials/headerMentor.php'; ?>
<?php

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login');
    exit();
}

$userId = $_SESSION['user_id'];
$userName = $user_name . ' ' . ($user_name);
$userRole = $user_role;
?>

<div class="flex flex-1 overflow-hidden">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-0 ml-0 transition-all duration-300 overflow-y-auto h-screen">
        <div class="container mx-auto px-4 py-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-3xl flex font-bold text-gray-800 dark:text-white mb-2">
                    <i class="fas fa-user-circle text-primary-500 mr-3"></i>
                    Mon Profil
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    Gérez vos informations personnelles et vos préférences
                </p>
                <div class="flex items-center justify-between mb-6">
                    <div id="notificationArea"></div>
                    <div class="flex space-x-3">
                        <button id="editModeBtn" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-6 py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold shadow-lg flex items-center space-x-2">
                            <i class="fas fa-edit"></i>
                            <span>Modifier</span>
                        </button>
                        <button id="saveProfileBtn" class="bg-primary-500 text-white px-6 py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center space-x-2">
                            <i class="fas fa-save"></i>
                            <span>Enregistrer</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left Column - Profile Info -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Profile Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <!-- Avatar -->
                        <div class="text-center mb-6">
                            <div class="relative inline-block">
                                <img id="profileAvatar"
                                    src=""
                                    alt="Photo de profil"
                                    class="w-32 h-32 rounded-full mx-auto border-4 border-primary-200 dark:border-primary-800 object-cover">
                                <button onclick="openAvatarModal()" class="absolute bottom-2 right-2 bg-primary-500 text-white p-2 rounded-full hover:bg-primary-600 transition-colors shadow-lg">
                                    <i class="fas fa-camera text-sm"></i>
                                </button>
                            </div>
                            <h2 id="profileName" class="text-xl font-bold text-gray-800 dark:text-white mt-4">Chargement...</h2>
                            <p id="profileRole" class="text-gray-600 dark:text-gray-400">Chargement...</p>
                            <div id="profileRating" class="flex items-center justify-center space-x-1 mt-2"></div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg p-2">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Sessions données</p>
                                        <p id="totalSessions" class="font-semibold text-gray-800 dark:text-white">0</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-lg p-2">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Heures de bénévolat</p>
                                        <p id="totalHours" class="font-semibold text-gray-800 dark:text-white">0h</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-lg p-2">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Étudiants aidés</p>
                                        <p id="studentsHelped" class="font-semibold text-gray-800 dark:text-white">0</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badges -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                            <i class="fas fa-award text-yellow-500 mr-2"></i>
                            Mes Badges
                        </h3>
                        <div id="badgesContainer" class="grid grid-cols-3 gap-3">
                            <!-- Badges chargés dynamiquement -->
                            <div class="text-center">
                                <div class="skeleton w-12 h-12 rounded-full mx-auto mb-2"></div>
                                <div class="skeleton h-3 w-full rounded"></div>
                            </div>
                        </div>
                        <button onclick="viewAllBadges()" class="w-full mt-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors text-sm font-semibold">
                            Voir tous mes badges
                        </button>
                    </div>
                </div>

                <!-- Right Column - Forms and Details -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Personal Information -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-user-edit text-primary-500 mr-3"></i>
                            Informations Personnelles
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Prénom *
                                    </label>
                                    <input type="text"
                                        id="firstName"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Date de naissance
                                    </label>
                                    <input type="date"
                                        id="dateOfBirth"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Téléphone
                                    </label>
                                    <input type="tel"
                                        id="phone"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Ville
                                    </label>
                                    <input type="text"
                                        id="city"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nom *
                                    </label>
                                    <input type="text"
                                        id="lastName"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Email *
                                    </label>
                                    <input type="email"
                                        id="email"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Numéro étudiant
                                    </label>
                                    <input type="text"
                                        id="studentId"
                                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Pays
                                    </label>
                                    <select id="country" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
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
                                        <!-- on ajoute tous les pays francophones -->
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
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-graduation-cap text-primary-500 mr-3"></i>
                            Informations Académiques
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Université *
                                </label>
                                <select id="university" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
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

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Domaine d'étude *
                                </label>
                                <select id="fieldOfStudy" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="">Sélectionnez un domaine</option>
                                    <option value="informatique">Informatique</option>
                                    <option value="mathematiques">Mathématiques</option>
                                    <option value="physique">Physique</option>
                                    <option value="economie">Économie</option>
                                    <option value="droit">Droit</option>
                                    <option value="medecine">Médecine</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Niveau d'étude *
                                </label>
                                <select id="yearOfStudy" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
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

                    <!-- Mentor Profile -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-chalkboard-teacher text-primary-500 mr-3"></i>
                                Profil Mentor
                            </h3>
                            <span id="verificationStatus" class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-sm px-3 py-1 rounded-full font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>
                                Vérifié
                            </span>
                        </div>

                        <!-- Bio -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Biographie
                            </label>
                            <textarea id="bio" rows="4"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
                                placeholder="Décrivez votre parcours, votre approche pédagogique..."></textarea>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                <span id="bioCount">0</span>/500 caractères
                            </p>
                        </div>

                        <!-- Compétences -->
                        <div id="skillsContainer">
                            <!-- Compétences chargées dynamiquement -->
                        </div>

                        <button onclick="openAddSkillModal()" class="w-full mt-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-semibold flex items-center justify-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Ajouter une compétence</span>
                        </button>
                    </div>

                    <!-- Preferences -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-cog text-primary-500 mr-3"></i>
                            Préférences
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Langue préférée
                                </label>
                                <select id="preferredLanguage" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="fr">Français</option>
                                    <option value="en">English</option>
                                    <option value="es">Español</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Fuseau horaire
                                </label>
                                <select id="timezone" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="Europe/Paris">Europe/Paris (UTC+1)</option>
                                    <option value="Europe/London">Europe/London (UTC+0)</option>
                                    <option value="America/New_York">America/New_York (UTC-5)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                                Notifications
                            </label>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="font-medium text-gray-800 dark:text-white">Notifications email</span>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Recevoir les notifications par email</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="notificationEmail" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="font-medium text-gray-800 dark:text-white">Notifications push</span>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Recevoir des notifications push</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="notificationPush" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-red-800 dark:text-red-200 mb-4 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            Zone de Danger
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="font-medium text-red-800 dark:text-red-200">Désactiver mon compte</span>
                                    <p class="text-sm text-red-700 dark:text-red-300">Votre profil sera masqué mais vos données conservées</p>
                                </div>
                                <button onclick="openDeactivateModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors font-semibold text-sm">
                                    Désactiver
                                </button>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="font-medium text-red-800 dark:text-red-200">Supprimer mon compte</span>
                                    <p class="text-sm text-red-700 dark:text-red-300">Cette action est irréversible</p>
                                </div>
                                <button onclick="openDeleteModal()" class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-900 transition-colors font-semibold text-sm">
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modals -->
<!-- Avatar Modal -->
<div id="avatarModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Modifier la photo de profil</h3>
                <button onclick="closeModal('avatarModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="avatarForm" enctype="multipart/form-data">
                <div class="text-center mb-6">
                    <img id="currentAvatar"
                        src=""
                        alt="Photo actuelle"
                        class="w-32 h-32 rounded-full mx-auto border-4 border-primary-200 dark:border-primary-800 object-cover mb-4">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Photo actuelle</p>
                </div>

                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-3"></i>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">Glissez-déposez ou cliquez pour uploader</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">JPG, PNG, GIF jusqu'à 5MB</p>
                        <input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar()">
                        <button type="button" onclick="document.getElementById('avatarInput').click()" class="mt-4 bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600">
                            Choisir un fichier
                        </button>
                    </div>


                    <button type="submit" class="w-full bg-primary-500 text-white py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold">
                        <i class="fas fa-upload mr-2"></i>
                        <span>Mettre à jour la photo</span>
                    </button>
                    <div id="avatarPreview" class="hidden">
                        <img id="previewImage" class="w-full rounded-lg mb-2">
                        <p id="previewName" class="text-sm text-gray-600 dark:text-gray-400"></p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Skill Modal -->
<div id="addSkillModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Ajouter une compétence</h3>
                <button onclick="closeModal('addSkillModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="addSkillForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Matière *
                        </label>
                        <select id="skillSubject" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Sélectionnez une matière</option>
                            <!-- Options chargées dynamiquement -->
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Niveau d'expertise *
                        </label>
                        <select id="skillLevel" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Sélectionnez un niveau</option>
                            <option value="beginner">Débutant</option>
                            <option value="intermediate">Intermédiaire</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Années d'expérience
                        </label>
                        <input type="number" id="skillExperience" min="0" max="50" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Description
                        </label>
                        <textarea id="skillDescription" rows="3" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Décrivez votre expérience dans cette matière..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary-500 text-white py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold">
                        <i class="fas fa-plus mr-2"></i>
                        <span>Ajouter la compétence</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Deactivate Account Modal -->
<div id="deactivateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Désactiver le compte</h3>
                <button onclick="closeModal('deactivateModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Attention</h3>
                            <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                                <p>Votre profil sera masqué et vous ne pourrez plus recevoir de nouvelles sessions.</p>
                                <p class="mt-1">Vous pourrez réactiver votre compte à tout moment en vous reconnectant.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Raison de la désactivation (optionnel)
                    </label>
                    <textarea id="deactivateReason" rows="3" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Pourquoi souhaitez-vous désactiver votre compte ?"></textarea>
                </div>

                <div class="flex space-x-3">
                    <button onclick="closeModal('deactivateModal')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold">
                        Annuler
                    </button>
                    <button onclick="confirmDeactivation()" class="flex-1 bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold">
                        Désactiver
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-red-600 dark:text-red-400">Supprimer le compte</h3>
                <button onclick="closeModal('deleteModal')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Action irréversible</h3>
                            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                <p>Cette action supprimera définitivement :</p>
                                <ul class="list-disc pl-5 mt-1 space-y-1">
                                    <li>Votre compte utilisateur</li>
                                    <li>Votre historique de sessions</li>
                                    <li>Tous vos messages et conversations</li>
                                    <li>Vos avis et évaluations</li>
                                </ul>
                                <p class="mt-2 font-semibold">Cette action ne peut pas être annulée.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Veuillez taper <span class="font-bold text-red-600">SUPPRIMER MON COMPTE</span> pour confirmer
                    </label>
                    <input type="text" id="deleteConfirmation" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="SUPPRIMER MON COMPTE">
                </div>

                <div class="flex space-x-3">
                    <button onclick="closeModal('deleteModal')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold">
                        Annuler
                    </button>
                    <button onclick="confirmDeletion()" id="confirmDeleteBtn" disabled class="flex-1 bg-red-800 text-white py-3 rounded-lg hover:bg-red-900 transition-colors font-semibold opacity-50">
                        Supprimer définitivement
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let profileData = {};
    let isEditMode = false;

    // Initialisation
    $(document).ready(function() {
        loadProfile();
        setupEventListeners();
    });

    // Charger le profil
    function loadProfile() {
        showLoading();

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=get_profile',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                hideLoading();

                if (response.success) {
                    profileData = response.profile;
                    renderProfile(profileData);
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                hideLoading();
                let serverMsg = '';
                try {
                    if (jqXHR.responseJSON && jqXHR.responseJSON.error) {
                        serverMsg = jqXHR.responseJSON.error;
                    } else if (jqXHR.responseText) {
                        serverMsg = jqXHR.responseText;
                    } else {
                        serverMsg = errorThrown || textStatus;
                    }
                } catch (e) {
                    serverMsg = errorThrown || textStatus;
                }
                showNotification('Erreur de connexion au serveur: ' + serverMsg, 'error');
            }
        });
    }

    // Afficher les données du profil
    function renderProfile(data) {
        // Avatar et nom
        $('#profileAvatar').attr('src', data.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.first_name + ' ' + data.last_name) + '&background=3b82f6&color=ffffff');
        $('#currentAvatar').attr('src', data.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.first_name + ' ' + data.last_name) + '&background=3b82f6&color=ffffff');
        $('#profileName').text(data.first_name + ' ' + data.last_name);
        $('#profileRole').text(formatRole(data.role));

        // Statistiques
        if (data.total_sessions) {
            $('#totalSessions').text(data.total_sessions);
            $('#totalHours').text(Math.round(data.total_hours) + 'h');
            $('#studentsHelped').text(data.total_students_helped || 0);

            // Rating
            if (data.average_rating) {
                const ratingHtml = generateStarRating(data.average_rating);
                $('#profileRating').html(ratingHtml + `<span class="text-gray-600 dark:text-gray-400 text-sm ml-2">${data.average_rating.toFixed(1)}/5</span>`);
            }
        }

        // Informations personnelles
        $('#firstName').val(data.first_name || '');
        $('#lastName').val(data.last_name || '');
        $('#email').val(data.email || '');
        $('#phone').val(data.phone || '');
        $('#dateOfBirth').val(data.date_of_birth || '');
        $('#city').val(data.city || '');
        $('#country').val(data.country || 'FR');
        $('#studentId').val(data.student_id || '');

        // Informations académiques
        // Essayer d'appliquer la valeur directement
        const uniValue = data.university || '';
        $('#university').val(uniValue);
        // Si la valeur ne correspond à aucune option (par ex. la DB stocke le libellé), essayer de matcher par texte
        if (uniValue && $('#university option[value="' + uniValue + '"]').length === 0) {
            const desired = uniValue.trim().toLowerCase();
            let matched = false;
            $('#university option').each(function() {
                const txt = $(this).text().trim().toLowerCase();
                if (txt === desired || txt.includes(desired) || desired.includes(txt)) {
                    $(this).prop('selected', true);
                    matched = true;
                    return false; // break
                }
            });
            if (!matched) {
                // laisser la sélection vide si aucun match
                $('#university').val('');
            }
        }
        $('#fieldOfStudy').val(data.field_of_study || '');
        $('#yearOfStudy').val(data.year_of_study || '');

        // Bio
        $('#bio').val(data.bio || '');
        updateBioCounter();

        // Préférences
        $('#preferredLanguage').val(data.preferred_language || 'fr');
        $('#timezone').val(data.timezone || 'Europe/Paris');
        $('#notificationEmail').prop('checked', data.notification_email == 1);
        $('#notificationPush').prop('checked', data.notification_push == 1);

        // Badges
        renderBadges(data.badges || []);

        // Compétences
        renderSkills(data.skills || []);

        // Statut de vérification
        if (!data.is_verified) {
            $('#verificationStatus')
                .removeClass('bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200')
                .addClass('bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200')
                .html('<i class="fas fa-clock mr-1"></i> En attente');
        }
    }

    // Ajouter une compétence (appelée depuis le formulaire modal)
    function addSkill() {
        const subjectId = parseInt($('#skillSubject').val());
        const expertiseLevel = $('#skillLevel').val();
        const years = parseInt($('#skillExperience').val()) || 0;
        const description = $('#skillDescription').val() || '';

        if (!subjectId) {
            showNotification('Veuillez sélectionner une matière', 'error');
            return;
        }

        const payload = {
            subject_id: subjectId,
            expertise_level: expertiseLevel,
            years_experience: years,
            description: description
        };

        // Désactiver le bouton pendant la requête
        const addBtn = $('#addSkillForm button[type="submit"]');
        const originalText = addBtn.html();
        addBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Ajout...');

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=add_skill',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function(response) {
                if (response.success) {
                    showNotification('Compétence ajoutée', 'success');
                    closeModal('addSkillModal');
                    loadProfile();
                } else {
                    showNotification('Erreur: ' + (response.error || 'Impossible d\'ajouter la compétence'), 'error');
                }
            },
            error: function(jqXHR) {
                let serverMsg = jqXHR.responseText || 'Erreur de connexion au serveur';
                try {
                    const json = JSON.parse(jqXHR.responseText);
                    serverMsg = json.error || serverMsg;
                } catch (e) {}
                showNotification('Erreur: ' + serverMsg, 'error');
            },
            complete: function() {
                addBtn.prop('disabled', false).html(originalText);
            }
        });
    }

    // Afficher les badges
    function renderBadges(badges) {
        const container = $('#badgesContainer');
        container.empty();

        if (badges.length === 0) {
            container.html(`
            <div class="col-span-3 text-center py-4">
                <i class="fas fa-award text-gray-400 text-2xl mb-2"></i>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Aucun badge encore</p>
            </div>
        `);
            return;
        }

        badges.slice(0, 6).forEach(badge => {
            container.append(`
            <div class="text-center">
                <div class="${badge.color ? `bg-[${badge.color}]` : 'bg-blue-100 dark:bg-blue-900'} rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2" style="${badge.color ? `background-color: ${badge.color}` : ''}">
                    <i class="${badge.icon || 'fas fa-award'} ${badge.text_color ? `text-[${badge.text_color}]` : 'text-blue-600 dark:text-blue-400'}"></i>
                </div>
                <p class="text-xs text-gray-600 dark:text-gray-400 truncate" title="${badge.name}">${badge.name}</p>
            </div>
        `);
        });
    }

    // Afficher les compétences
    function renderSkills(skills) {
        const container = $('#skillsContainer');
        container.empty();

        if (skills.length === 0) {
            container.html(`
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                    Mes Compétences
                </label>
                <div class="text-center p-8 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg">
                    <i class="fas fa-plus text-gray-400 text-3xl mb-3"></i>
                    <p class="text-gray-500 dark:text-gray-400">Ajoutez vos premières compétences</p>
                </div>
            </div>
        `);
            return;
        }

        container.html('<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Mes Compétences</label><div class="space-y-3" id="skillsList"></div>');

        skills.forEach(skill => {
            const levelIcons = {
                'beginner': '🔰 Débutant',
                'intermediate': '⚡ Intermédiaire',
                'expert': '👑 Expert'
            };

            $('#skillsList').append(`
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg skill-item" data-id="${skill.id}">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg p-2">
                        <i class="${skill.icon || 'fas fa-book'}"></i>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-800 dark:text-white">${skill.subject_name}</span>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="text-xs text-gray-600 dark:text-gray-400">${levelIcons[skill.expertise_level] || skill.expertise_level}</span>
                            ${skill.years_experience ? `<span class="text-xs text-gray-500 dark:text-gray-500">• ${skill.years_experience} ans</span>` : ''}
                        </div>
                        ${skill.description ? `<p class="text-sm text-gray-600 dark:text-gray-400 mt-1">${skill.description}</p>` : ''}
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button onclick="editSkill(${skill.id})" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="removeSkill(${skill.id})" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        });
    }

    // Sauvegarder le profil
    function saveProfile() {
        const button = $('#saveProfileBtn');
        const originalText = button.html();

        button.html('<i class="fas fa-spinner fa-spin mr-2"></i>Sauvegarde...');
        button.prop('disabled', true);

        const profileData = {
            first_name: $('#firstName').val(),
            last_name: $('#lastName').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            date_of_birth: $('#dateOfBirth').val(),
            city: $('#city').val(),
            country: $('#country').val(),
            student_id: $('#studentId').val(),
            university: $('#university').val(),
            field_of_study: $('#fieldOfStudy').val(),
            year_of_study: $('#yearOfStudy').val(),
            bio: $('#bio').val(),
            preferences: {
                preferred_language: $('#preferredLanguage').val(),
                timezone: $('#timezone').val(),
                notification_email: $('#notificationEmail').is(':checked') ? 1 : 0,
                notification_push: $('#notificationPush').is(':checked') ? 1 : 0
            }
        };

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=update_profile',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(profileData),
            success: function(response) {
                if (response.success) {
                    showNotification('Profil mis à jour avec succès', 'success');
                    loadProfile(); // Recharger pour les mises à jour
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
                button.html(originalText);
                button.prop('disabled', false);
            },
            error: function() {
                showNotification('Erreur de connexion au serveur', 'error');
                button.html(originalText);
                button.prop('disabled', false);
            }
        });
    }

    // Modifier l'avatar
    function updateAvatar() {
        const formData = new FormData($('#avatarForm')[0]);

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=update_avatar',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification('Photo de profil mise à jour avec succès', 'success');
                    $('#profileAvatar').attr('src', response.avatar_url);
                    closeModal('avatarModal');
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            },
            error: function() {
                showNotification('Erreur de connexion au serveur', 'error');
            }
        });
    }

    // Supprimer une compétence
    function removeSkill(skillId) {
        if (!confirm('Voulez-vous vraiment supprimer cette compétence ?')) return;

        $.ajax({
            url: `../../model/mentor/profile_api.php?action=remove_skill&skill_id=${skillId}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    showNotification('Compétence supprimée', 'success');
                    loadProfile(); // Recharger les compétences
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            }
        });
    }

    // Désactiver le compte
    function confirmDeactivation() {
        const reason = $('#deactivateReason').val();

        if (!confirm('Êtes-vous sûr de vouloir désactiver votre compte ?')) return;

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=deactivate_account',
            type: 'POST',
            data: {
                reason: reason
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = '../../auth/logout';
                    }, 2000);
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            }
        });
    }

    // Supprimer le compte
    function confirmDeletion() {
        const confirmation = $('#deleteConfirmation').val();
        const reason = 'Suppression demandée par l\'utilisateur';

        if (confirmation !== 'SUPPRIMER MON COMPTE') {
            showNotification('Veuillez taper exactement "SUPPRIMER MON COMPTE"', 'error');
            return;
        }

        if (!confirm('DERNIER AVERTISSEMENT : Cette action est IRREVERSIBLE ! Confirmez-vous la suppression définitive de votre compte ?')) {
            return;
        }

        $.ajax({
            url: '../../model/mentor/profile_api.php?action=request_deletion',
            type: 'POST',
            data: {
                reason: reason
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'warning');
                    setTimeout(() => {
                        window.location.href = '../../auth/logout.php';
                    }, 3000);
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            }
        });
    }

    // Fonctions utilitaires
    function formatRole(role) {
        const roles = {
            'student': 'Étudiant',
            'mentor': 'Mentor',
            'admin': 'Administrateur',
            'super_admin': 'Super Administrateur'
        };
        return roles[role] || role;
    }

    function generateStarRating(rating) {
        let stars = '';
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.5;

        for (let i = 0; i < fullStars; i++) {
            stars += '<i class="fas fa-star text-yellow-400"></i>';
        }

        if (halfStar) {
            stars += '<i class="fas fa-star-half-alt text-yellow-400"></i>';
        }

        const emptyStars = 5 - fullStars - (halfStar ? 1 : 0);
        for (let i = 0; i < emptyStars; i++) {
            stars += '<i class="far fa-star text-yellow-400"></i>';
        }

        return stars;
    }

    function updateBioCounter() {
        const length = $('#bio').val().length;
        $('#bioCount').text(length);

        if (length > 500) {
            $('#bioCount').addClass('text-red-600 dark:text-red-400');
        } else {
            $('#bioCount').removeClass('text-red-600 dark:text-red-400');
        }
    }

    function showNotification(message, type = 'info') {
        const colors = {
            'success': 'bg-green-500',
            'error': 'bg-red-500',
            'warning': 'bg-yellow-500',
            'info': 'bg-blue-500'
        };

        const icon = {
            'success': 'fa-check-circle',
            'error': 'fa-exclamation-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        };

        const notification = $(`
        <div class="fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-0">
            <div class="flex items-center space-x-2">
                <i class="fas ${icon[type]}"></i>
                <span>${message}</span>
            </div>
        </div>
    `);

        $('#notificationArea').append(notification);

        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    function showLoading() {
        $('input, select, textarea').prop('disabled', true);
        $('#saveProfileBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Chargement...');
    }

    function hideLoading() {
        $('input, select, textarea').prop('disabled', false);
        $('#saveProfileBtn').prop('disabled', false).html('<i class="fas fa-save mr-2"></i>Enregistrer');
    }

    function openAvatarModal() {
        $('#avatarModal').removeClass('hidden');
    }

    function openAddSkillModal() {
        // Charger les matières disponibles
        $.ajax({
            url: '../../model/mentor/get_subjects.php',
            type: 'GET',
            success: function(subjects) {
                const select = $('#skillSubject');
                select.empty();
                select.append('<option value="">Sélectionnez une matière</option>');

                subjects.forEach(subject => {
                    select.append(`<option value="${subject.id}">${subject.name}</option>`);
                });
            }
        });

        $('#addSkillModal').removeClass('hidden');
    }

    function openDeactivateModal() {
        $('#deactivateModal').removeClass('hidden');
    }

    function openDeleteModal() {
        $('#deleteModal').removeClass('hidden');
    }

    function closeModal(modalId) {
        $('#' + modalId).addClass('hidden');
    }

    function previewAvatar() {
        const file = $('#avatarInput')[0].files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImage').attr('src', e.target.result);
                $('#previewName').text(file.name);
                $('#avatarPreview').removeClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function viewAllBadges() {
        window.location.href = 'badges';
    }

    // Écouteurs d'événements
    function setupEventListeners() {
        // Sauvegarde
        $('#saveProfileBtn').on('click', saveProfile);

        // Compteur de bio
        $('#bio').on('input', updateBioCounter);

        // Validation de suppression
        $('#deleteConfirmation').on('input', function() {
            const btn = $('#confirmDeleteBtn');
            if ($(this).val() === 'SUPPRIMER MON COMPTE') {
                btn.prop('disabled', false).removeClass('opacity-50');
            } else {
                btn.prop('disabled', true).addClass('opacity-50');
            }
        });

        // Formulaire avatar
        $('#avatarForm').on('submit', function(e) {
            e.preventDefault();
            updateAvatar();
        });

        // Formulaire compétence
        $('#addSkillForm').on('submit', function(e) {
            e.preventDefault();
            addSkill();
        });

        // Mode édition
        $('#editModeBtn').on('click', function() {
            isEditMode = !isEditMode;
            const inputs = $('input, select, textarea');

            if (isEditMode) {
                inputs.prop('disabled', false);
                $(this).html('<i class="fas fa-eye mr-2"></i>Voir');
                $(this).removeClass('bg-gray-200 dark:bg-gray-700').addClass('bg-blue-500 text-white');
            } else {
                inputs.prop('disabled', true);
                $(this).html('<i class="fas fa-edit mr-2"></i>Modifier');
                $(this).removeClass('bg-blue-500 text-white').addClass('bg-gray-200 dark:bg-gray-700');
            }
        });
    }

    // Auto-sauvegarde
    let saveTimeout;
    $('input, select, textarea').on('input change', function() {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            if ($(this).attr('id') !== 'deleteConfirmation') {
                saveProfile();
            }
        }, 3000);
    });
</script>

<!-- Footer -->
<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-16">
    <div class="container mx-auto px-4 py-8">
        <div class="text-center">
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                &copy; 2024 StudyBuddy. Tous droits réservés. Plateforme d'entraide étudiante 100% gratuite.
            </p>
        </div>
    </div>
</footer>
</body>

</html>