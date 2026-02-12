<?php include_once 'partials/header.php'; ?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php';
    
    // Inclure le script pour récupérer les paramètres de l'utilisateur
    $query = "SELECT * FROM users WHERE id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $_SESSION['user_id']);
    $stmt->execute();
    $userSettings = $stmt->fetch(PDO::FETCH_ASSOC);
    
    ?>


    <!-- Main Content -->
    <main class="flex-1 md:ml-0 ml-0 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <!-- Header Section -->
            <div class="mb-6 sm:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="order-2 sm:order-1">
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-2 flex items-center">
                            <i class="fas fa-cog text-primary-500 mr-2 sm:mr-3 text-xl sm:text-2xl"></i>
                            Paramètres
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-base sm:text-lg">
                            Gérez vos préférences et paramètres de compte
                        </p>
                    </div>
                    <div class="flex space-x-2 sm:space-x-3 order-1 sm:order-2">
                        <button class="reset-settings-btn bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-2 text-sm sm:text-base w-full sm:w-auto">
                            <i class="fas fa-undo text-xs sm:text-sm"></i>
                            <span>Réinitialiser</span>
                        </button>
                        <button class="save-settings-btn bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-2 text-sm sm:text-base w-full sm:w-auto">
                            <i class="fas fa-save text-xs sm:text-sm"></i>
                            <span>Enregistrer</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 sm:gap-8">
                <!-- Settings Navigation -->
                <div class="lg:col-span-1">
                    <!-- Mobile Navigation Toggle -->
                    <button id="mobileNavToggle" class="lg:hidden w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-100 dark:border-gray-700 mb-4 flex items-center justify-between">
                        <span class="font-semibold text-gray-800 dark:text-white">Navigation</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform duration-300" id="navToggleIcon"></i>
                    </button>
                    
                    <div id="settingsNav" class="lg:block hidden lg:block">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden mb-4 sm:mb-0">
                            <nav class="space-y-1 p-3 sm:p-4">
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold transition-colors text-sm sm:text-base" data-tab="notifications">
                                    <i class="fas fa-bell w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Notifications</span>
                                </button>
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm sm:text-base" data-tab="privacy">
                                    <i class="fas fa-shield-alt w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Confidentialité</span>
                                </button>
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm sm:text-base" data-tab="account">
                                    <i class="fas fa-user-cog w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Compte</span>
                                </button>
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm sm:text-base" data-tab="sessions">
                                    <i class="fas fa-desktop w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Sessions</span>
                                </button>
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm sm:text-base" data-tab="appearance">
                                    <i class="fas fa-palette w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Apparence</span>
                                </button>
                                <button class="settings-tab w-full flex items-center space-x-2 sm:space-x-3 p-3 text-left rounded-lg text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm sm:text-base" data-tab="advanced">
                                    <i class="fas fa-sliders-h w-4 sm:w-5 text-xs sm:text-sm"></i>
                                    <span>Avancé</span>
                                </button>
                            </nav>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mt-4 sm:mt-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Statut du Compte</h3>
                            <div class="space-y-2 sm:space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Email vérifié</span>
                                    <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-0.5 rounded-full font-semibold">
                                      <i class="fas fa-check mr-1 text-xs"></i> <?php if ($userSettings['is_verified']) {
                                           echo 'Oui';
                                       } else {
                                           echo 'Non';
                                       } ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Dernière activité</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-500 truncate"><?php echo htmlspecialchars(date('d/m/Y à H:i', strtotime($userSettings['last_login_at']))); ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Membre depuis</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-500 truncate"><?php echo htmlspecialchars(date('d/m/Y', strtotime($userSettings['created_at']))); ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Thème actuel</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-500"><?php
                                    if ($userSettings['theme'] === '2') {
                                        echo 'Sombre';
                                    } else {
                                        echo 'Clair';
                                    }
                                    ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Rôle utilisateur</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-500"><?php echo htmlspecialchars(ucfirst($userSettings['role'])); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Content -->
                <div class="lg:col-span-3">
                    <!-- Notifications Tab -->
                    <div id="notifications-tab" class="settings-content active">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-bell text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Paramètres de Notifications
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Email Notifications -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                                        <i class="fas fa-envelope text-blue-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                        Notifications Email
                                    </h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Nouvelles réservations</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Recevoir un email pour chaque nouvelle demande</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="notification_email" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Rappels de session</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Rappel 24h et 1h avant chaque session</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="notification_sms" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Nouveaux messages</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Notification pour les messages non lus</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="notification_push" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Avis et évaluations</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Recevoir les nouveaux avis et évaluations</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="avis" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Push Notifications -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                                        <i class="fas fa-mobile-alt text-green-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                        Notifications Push
                                    </h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Notifications navigateur</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Recevoir des notifications sur votre bureau</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="notification_browser" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sons de notification</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Jouer un son pour les nouvelles notifications</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="notification_sounds" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notification Frequency -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Fréquence des Notifications</h4>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4">
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="notification_frequency" value="immédiat" class="sr-only peer" checked>
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Immédiat</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Dès réception</div>
                                            </div>
                                        </label>
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="notification_frequency" value="quotidien" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Quotidien</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Résumé journalier</div>
                                            </div>
                                        </label>
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="notification_frequency" value="hebdomadaire" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Hebdomadaire</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Résumé hebdomadaire</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Privacy Tab -->
                    <div id="privacy-tab" class="settings-content hidden">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-shield-alt text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Confidentialité et Sécurité
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Profile Visibility -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Visibilité du Profil</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Profil public</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Votre profil est visible par tous les utilisateurs</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="public_profile" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Email visible</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Rendre votre email visible par les autres utilisateurs</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="email_visible" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Téléphone visible</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Rendre votre numéro visible par les mentors/étudiants</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="phone_visible" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Data Sharing -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Partage de Données</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Données d'usage anonymisées</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Contribuer à l'amélioration de StudyBuddy</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="donnees_anonymisees" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Recherche académique</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Partager des données anonymes pour la recherche</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="academic_research_consent" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Security -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Sécurité</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="flex items-center justify-between mb-2 sm:mb-3">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Authentification à deux facteurs</span>
                                                <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs px-2 py-0.5 rounded-full font-semibold">
                                                    Non activé
                                                </span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 sm:mb-3">
                                                Ajoutez une couche de sécurité supplémentaire à votre compte
                                            </p>
                                            <button id="enable2FABtn" class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold">
                                                Activer la 2FA
                                            </button>
                                        </div>

                                        <div class="p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="flex items-center justify-between mb-2 sm:mb-3">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sessions actives</span>
                                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-0.5 rounded-full font-semibold">
                                                    3 appareils
                                                </span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 sm:mb-3">
                                                Gérez vos sessions et déconnectez les appareils inconnus
                                            </p>
                                            <button class="bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors text-xs sm:text-sm font-semibold view-sessions-btn">
                                                Voir les sessions
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Tab -->
                    <div id="account-tab" class="settings-content hidden">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-user-cog text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Paramètres du Compte
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Account Information -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Informations du Compte</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Adresse email
                                            </label>
                                            <input type="email" id="email" name="email"
                                                   class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                        </div>
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Téléphone
                                            </label>
                                            <input type="tel" id="phone" name="phone"
                                                   class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                        </div>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Changer le Mot de Passe</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Mot de passe actuel
                                            </label>
                                            <input type="password" id="currentPassword"
                                                   class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                                            <div>
                                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                    Nouveau mot de passe
                                                </label>
                                                <input type="password" id="newPassword"
                                                       class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                            </div>
                                            <div>
                                                <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                    Confirmer le mot de passe
                                                </label>
                                                <input type="password" id="confirmPassword"
                                                       class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                            </div>
                                        </div>
                                        <button id="changePasswordBtn" class="bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold text-sm sm:text-base w-full sm:w-auto">
                                            Changer le mot de passe
                                        </button>
                                    </div>
                                </div>

                                <!-- Account Preferences -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Préférences du Compte</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Langue
                                            </label>
                                            <select name="language" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                                <option value="fr" selected>Français</option>
                                                <option value="en">English</option>
                                                <option value="es">Español</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Fuseau horaire
                                            </label>
                                            <select name="timezone" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                                <option value="Europe/Paris" selected>Europe/Paris (UTC+1)</option>
                                                <option value="Europe/London">Europe/London (UTC+0)</option>
                                                <option value="America/New_York">America/New_York (UTC-5)</option>
                                                <option value="Asia/Tokyo">Asia/Tokyo (UTC+9)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Format de date
                                            </label>
                                            <select name="date_format" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                                <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                                                <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                                <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Format horaire
                                            </label>
                                            <select name="time_format" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                                <option value="24h" selected>24 heures</option>
                                                <option value="12h">12 heures (AM/PM)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Data Management -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Gestion des Données</h4>
                                    <div class="space-y-2 sm:space-y-3">
                                        <button id="exportDataBtn" class="w-full flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-sm sm:text-base">
                                            <div>
                                                <span class="font-medium text-gray-800 dark:text-white">Exporter mes données</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Télécharger toutes mes données au format JSON</p>
                                            </div>
                                            <i class="fas fa-download text-gray-400 text-xs sm:text-sm"></i>
                                        </button>
                                        <button id="deleteDataBtn" class="w-full flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-sm sm:text-base">
                                            <div>
                                                <span class="font-medium text-gray-800 dark:text-white">Supprimer certaines données</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Supprimer des données spécifiques</p>
                                            </div>
                                            <i class="fas fa-trash text-gray-400 text-xs sm:text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sessions Tab -->
                    <div id="sessions-tab" class="settings-content hidden">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-desktop text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Gestion des Sessions
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Current Session -->
                                <div class="p-3 sm:p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg border border-primary-200 dark:border-primary-800">
                                    <div class="flex items-start sm:items-center space-x-3">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-primary-500 flex items-center justify-center shrink-0">
                                            <i class="fas fa-laptop text-white text-base sm:text-xl"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-semibold text-primary-700 dark:text-primary-300 text-sm sm:text-base">Session actuelle</h4>
                                            <p class="text-xs sm:text-sm text-primary-600 dark:text-primary-400">
                                                Cette session est active depuis votre appareil actuel
                                            </p>
                                            <p class="text-xs text-primary-500 dark:text-primary-500 mt-1 truncate">
                                                IP: <?php echo $_SERVER['REMOTE_ADDR']; ?>
                                            </p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full font-semibold shrink-0">
                                            Active
                                        </span>
                                    </div>
                                </div>

                                <!-- Other Sessions -->
                                <div>
                                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                                        <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">Autres sessions actives</h4>
                                        <span class="text-xs sm:text-sm text-gray-500" id="sessionsCount">Chargement...</span>
                                    </div>
                                    
                                    <div id="otherSessionsContainer" class="space-y-2 sm:space-y-3">
                                        <!-- Les autres sessions seront chargées ici -->
                                    </div>
                                </div>

                                <!-- Session Actions -->
                                <div class="p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-2 sm:mb-3 text-sm sm:text-base">Actions</h4>
                                    <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2 sm:gap-3">
                                        <button id="refreshSessionsBtn" class="bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors text-xs sm:text-sm">
                                            <i class="fas fa-sync-alt mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                            Actualiser
                                        </button>
                                        <button id="terminateAllOtherSessionsBtn" class="bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-red-200 dark:hover:bg-red-800 transition-colors text-xs sm:text-sm">
                                            <i class="fas fa-sign-out-alt mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                            Terminer toutes les autres sessions
                                        </button>
                                        <button id="viewSessionsHistoryBtn" class="bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors text-xs sm:text-sm">
                                            <i class="fas fa-history mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                            Voir l'historique complet
                                        </button>
                                    </div>
                                </div>

                                <!-- Session Security Info -->
                                <div class="p-3 sm:p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                                    <div class="flex items-start space-x-2 sm:space-x-3">
                                        <i class="fas fa-shield-alt text-yellow-500 mt-0.5 text-sm sm:text-base"></i>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-yellow-800 dark:text-yellow-200 text-sm sm:text-base">Sécurité des sessions</h4>
                                            <p class="text-xs sm:text-sm text-yellow-700 dark:text-yellow-400 mt-1">
                                                • Les sessions expirent automatiquement après 30 jours d'inactivité<br>
                                                • Vous recevrez une notification pour les nouvelles connexions<br>
                                                • Terminez les sessions des appareils que vous ne reconnaissez pas
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appearance Tab -->
                    <div id="appearance-tab" class="settings-content hidden">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-palette text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Apparence
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Theme Selection -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Thème</h4>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-4">
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="theme" value="1" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Clair</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Thème par défaut</div>
                                            </div>
                                        </label>
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="theme" value="2" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sombre</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Mode nuit</div>
                                            </div>
                                        </label>
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="theme" value="3" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Auto</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Suis le système</div>
                                            </div>
                                        </label>
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="theme" value="4" class="sr-only peer">
                                            <div class="w-full p-3 sm:p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-colors">
                                                <div class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Pastel</div>
                                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Couleurs douces</div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <!-- Theme Preview -->
                                    <div class="mt-4 sm:mt-6 theme-preview p-3 sm:p-4 rounded-lg bg-gray-100 dark:bg-gray-700">
                                        <div class="flex items-center space-x-2 sm:space-x-3">
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-primary-500"></div>
                                            <div class="flex-1">
                                                <div class="h-2 bg-gray-300 dark:bg-gray-600 rounded w-3/4 mb-1 sm:mb-2"></div>
                                                <div class="h-2 bg-gray-200 dark:bg-gray-500 rounded w-1/2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Font and Display -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Taille de police
                                        </label>
                                        <select name="font_size" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                            <option value="small">Petite</option>
                                            <option value="medium" selected>Moyenne</option>
                                            <option value="large">Grande</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Langue d'affichage
                                        </label>
                                        <select name="preferred_language" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                            <option value="fr" selected>Français</option>
                                            <option value="en">English</option>
                                            <option value="es">Español</option>
                                            <option value="de">Deutsch</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Display Options -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Options d'affichage</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Mode compact</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Réduire l'espacement des éléments</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="compact_mode" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Réduire les animations</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Désactiver les animations non essentielles</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="reduce_animations" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Contraste élevé</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Améliorer la lisibilité</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="high_contrast_mode" class="sr-only peer">
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sons d'interface</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Jouer des sons pour les actions</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="song" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Tab -->
                    <div id="advanced-tab" class="settings-content hidden">
                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6 flex items-center">
                                <i class="fas fa-sliders-h text-primary-500 mr-2 sm:mr-3 text-base sm:text-lg"></i>
                                Paramètres Avancés
                            </h3>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Dashboard Preferences -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Tableau de bord</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sessions actives</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Afficher la section des sessions actives</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="show_sessions_active" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sessions terminées</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Afficher l'historique des sessions</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="show_sessions_completed" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Sessions à venir</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Afficher les sessions programmées</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="show_sessions_upcoming" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Badge notifications</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Afficher le nombre de notifications non lues</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="show_notifications_badge" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Statistiques d'activité</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Afficher les graphiques d'activité</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="show_activity_stats" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sessions Management -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Gestion des sessions</h4>
                                    <div class="space-y-3 sm:space-y-4">
                                        <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="pr-3 sm:pr-4">
                                                <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base">Archivage automatique</span>
                                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Archiver les sessions terminées après 30 jours</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="auto_archive_completed" class="sr-only peer" checked>
                                                <div class="w-10 h-5 sm:w-11 sm:h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-5 sm:peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 sm:after:h-5 sm:after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                            </label>
                                        </div>

                                        <div>
                                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                                Rappel avant session (heures)
                                            </label>
                                            <select name="session_reminder_hours" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                                <option value="1">1 heure avant</option>
                                                <option value="3">3 heures avant</option>
                                                <option value="6">6 heures avant</option>
                                                <option value="12">12 heures avant</option>
                                                <option value="24" selected>24 heures avant</option>
                                                <option value="48">48 heures avant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Settings History -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Historique des modifications</h4>
                                    <div id="settingsHistory" class="bg-gray-50 dark:bg-gray-700 rounded-lg max-h-48 sm:max-h-60 overflow-y-auto p-3 sm:p-4">
                                        <!-- L'historique sera chargé ici -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 mt-4 sm:mt-6">
                        <h3 class="text-lg sm:text-xl font-bold text-red-800 dark:text-red-200 mb-3 sm:mb-4 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2 sm:mr-3 text-base sm:text-lg"></i>
                            Zone de Danger
                        </h3>
                        <div class="space-y-3 sm:space-y-4">
                            <div id="accountDeletionStatus" class="mb-3 sm:mb-4">
                                <!-- Le statut de suppression sera affiché ici -->
                            </div>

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
    </main>
</div>

<!-- Footer -->
<?php include 'partials/footer.php'?>

<!-- Settings Manager JavaScript -->
<script>
$(document).ready(function() {
    class SettingsManager {
        constructor() {
            this.settings = {};
            this.currentTab = 'notifications';
            this.initialize();
        }

        initialize() {
            this.loadSettings();
            this.bindEvents();
            this.initializeTheme();
            this.setupMobileNavigation();
        }

        setupMobileNavigation() {
            // Toggle mobile navigation
            $('#mobileNavToggle').click(function() {
                const nav = $('#settingsNav');
                const icon = $('#navToggleIcon');
                
                nav.slideToggle(300);
                icon.toggleClass('fa-chevron-down fa-chevron-up');
                
                // Update ARIA attribute for accessibility
                const isExpanded = nav.is(':visible');
                $('#mobileNavToggle').attr('aria-expanded', isExpanded);
            });

            // Close mobile nav when clicking outside
            $(document).click(function(e) {
                if ($(window).width() < 1024) {
                    if (!$(e.target).closest('#settingsNav, #mobileNavToggle').length && $('#settingsNav').is(':visible')) {
                        $('#settingsNav').slideUp(300);
                        $('#navToggleIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                    }
                }
            });
        }

        async loadSettings() {
            try {
                const response = await fetch('../model/profile/get-settings.php');
                const data = await response.json();
                
                if (data.success) {
                    this.settings = data.settings;
                    this.populateForm(data);
                    this.updateUI();
                } else {
                    this.showNotification(data.error || 'Erreur de chargement', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur de connexion', 'error');
            }
        }

        populateForm(data) {
            // Remplir le formulaire avec les données
            Object.keys(this.settings).forEach(key => {
                const element = $(`[name="${key}"]`);
                if (element.length) {
                    const value = this.settings[key];
                    
                    if (element.attr('type') === 'checkbox') {
                        element.prop('checked', Boolean(value));
                    } else if (element.attr('type') === 'radio') {
                        $(`[name="${key}"][value="${value}"]`).prop('checked', true);
                    } else {
                        element.val(value);
                    }
                }
            });

            // Mettre à jour les sessions actives
            if (data.sessions) {
                this.updateActiveSessions(data.sessions);
            }
            
            // Mettre à jour l'historique
            if (data.history) {
                this.updateHistory(data.history);
            }
            
            // Mettre à jour le statut de suppression
            if (data.accountDeletion?.requested) {
                this.updateDeletionStatus(data.accountDeletion);
            }
        }

        updateActiveSessions(sessions) {
            const container = $('#otherSessionsContainer');
            if (!container.length) return;

            if (sessions.length === 0) {
                container.html('<p class="text-gray-500 text-center py-4 text-sm">Aucune autre session active</p>');
                $('#sessionsCount').text('0 session');
                return;
            }

            const otherSessions = sessions.filter(s => !s.is_current);
            $('#sessionsCount').text(`${otherSessions.length} session${otherSessions.length > 1 ? 's' : ''}`);

            const html = otherSessions.map(session => `
                <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <span class="font-medium text-gray-700 dark:text-gray-300 text-sm truncate">
                                ${this.parseUserAgent(session.user_agent)}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 flex flex-wrap gap-1 sm:gap-2">
                            <span class="truncate">${session.ip_address}</span>
                            <span class="hidden sm:inline">•</span>
                            <span class="truncate">Dernière activité: ${session.last_activity}</span>
                        </div>
                    </div>
                    <button class="terminate-session-btn text-red-600 hover:text-red-800 shrink-0 ml-2" 
                            data-session-id="${session.session_id}">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            `).join('');

            container.html(html || '<p class="text-gray-500 text-center py-4 text-sm">Aucune autre session active</p>');
        }

        updateHistory(history) {
            const container = $('#settingsHistory');
            if (!container.length) return;

            if (history.length === 0) {
                container.html('<p class="text-gray-500 text-center py-4 text-sm">Aucun historique</p>');
                return;
            }

            const html = history.map(item => `
                <div class="p-2 sm:p-3 border-b border-gray-100 dark:border-gray-700 last:border-b-0">
                    <div class="flex justify-between items-start">
                        <span class="font-medium text-sm truncate pr-2">${this.formatSettingName(item.setting_name)}</span>
                        <span class="text-xs text-gray-500 shrink-0">${item.changed_at_formatted}</span>
                    </div>
                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-1 truncate">
                        <span class="line-through">${item.old_value || 'Non défini'}</span> 
                        → 
                        <span class="text-primary-600">${item.new_value || 'Non défini'}</span>
                    </div>
                </div>
            `).join('');

            container.html(html);
        }

        updateDeletionStatus(deletionData) {
            const container = $('#accountDeletionStatus');
            if (!container.length) return;

            const deleteDate = new Date(deletionData.scheduled);
            const formattedDate = deleteDate.toLocaleDateString('fr-FR', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            container.html(`
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3 sm:p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0">
                        <div class="flex-1 mb-2 sm:mb-0">
                            <div class="flex items-center space-x-2 text-red-700 dark:text-red-300">
                                <i class="fas fa-calendar-times text-sm"></i>
                                <span class="font-semibold text-sm">Suppression programmée</span>
                            </div>
                            <p class="text-xs sm:text-sm text-red-600 dark:text-red-400 mt-1">
                                Votre compte sera supprimé le ${formattedDate}
                            </p>
                        </div>
                        <button id="cancelDeletionBtn" class="bg-red-600 text-white px-3 py-1 rounded text-xs sm:text-sm hover:bg-red-700 w-full sm:w-auto">
                            Annuler
                        </button>
                    </div>
                </div>
            `);
        }

        parseUserAgent(userAgent) {
            if (!userAgent) return 'Appareil inconnu';
            
            if (userAgent.includes('Mobile')) {
                if (userAgent.includes('iPhone')) return 'iPhone';
                if (userAgent.includes('Android')) return 'Téléphone Android';
                return 'Mobile';
            }
            
            if (userAgent.includes('Windows')) return 'Windows';
            if (userAgent.includes('Mac')) return 'Mac';
            if (userAgent.includes('Linux')) return 'Linux';
            
            return 'Ordinateur';
        }

        formatSettingName(settingName) {
            const names = {
                'notification_email': 'Notifications email',
                'theme': 'Thème',
                'language': 'Langue',
                'timezone': 'Fuseau horaire'
            };
            
            return names[settingName] || settingName.replace(/_/g, ' ');
        }

        bindEvents() {
            const self = this;

            // Gestion des onglets
            $('.settings-tab').on('click', (e) => {
                const tab = $(e.currentTarget).data('tab');
                this.switchTab(tab);
                
                // Fermer le menu mobile si ouvert
                if ($(window).width() < 1024) {
                    $('#settingsNav').slideUp(300);
                    $('#navToggleIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });

            // Sauvegarde automatique
            $('.settings-content input, .settings-content select').on('change', (e) => {
                this.saveSettings();
            });

            // Bouton Enregistrer
            $('.save-settings-btn').on('click', () => {
                this.saveSettings();
                this.showNotification('Paramètres enregistrés', 'success');
            });

            // Bouton Réinitialiser
            $('.reset-settings-btn').on('click', () => {
                this.resetToDefaults();
            });

            // Gestion des sessions
            $(document).on('click', '.terminate-session-btn', (e) => {
                const sessionId = $(e.currentTarget).data('session-id');
                this.terminateSession(sessionId);
            });

            // Terminer toutes les sessions
            $('#terminateAllOtherSessionsBtn').on('click', () => {
                this.terminateAllSessions();
            });

            // Actualiser les sessions
            $('#refreshSessionsBtn').on('click', () => {
                this.loadActiveSessions();
                this.showNotification('Sessions actualisées', 'info');
            });

            // Voir les sessions depuis privacy tab
            $('.view-sessions-btn').on('click', () => {
                this.switchTab('sessions');
            });

            // Changement de mot de passe
            $('#changePasswordBtn').on('click', () => {
                this.changePassword();
            });

            // Export des données
            $('#exportDataBtn').on('click', () => {
                this.exportData();
            });

            // Désactiver le compte
            $('#deactivateAccountBtn').on('click', () => {
                this.deactivateAccount();
            });

            // Supprimer le compte
            $('#deleteAccountBtn').on('click', () => {
                this.requestAccountDeletion();
            });

            // Annuler la suppression
            $(document).on('click', '#cancelDeletionBtn', () => {
                this.cancelAccountDeletion();
            });

            // Prévisualisation du thème
            $('input[name="theme"]').on('change', (e) => {
                this.previewTheme($(e.currentTarget).val());
            });

            // Gestion du redimensionnement
            $(window).on('resize', () => {
                if ($(window).width() >= 1024) {
                    $('#settingsNav').show();
                    $('#navToggleIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });
        }

        switchTab(tab) {
            this.currentTab = tab;
            
            // Mettre à jour la navigation
            $('.settings-tab').removeClass('bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold')
                             .addClass('text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400');
            $(`.settings-tab[data-tab="${tab}"]`).removeClass('text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400')
                   .addClass('bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 font-semibold');
            
            // Afficher le contenu correspondant
            $('.settings-content').removeClass('active').addClass('hidden');
            $(`#${tab}-tab`).removeClass('hidden').addClass('active');
            
            // Charger les données spécifiques à l'onglet si nécessaire
            if (tab === 'sessions') {
                this.loadActiveSessions();
            }
        }

        async saveSettings() {
            const category = this.currentTab;
            const settings = {};
            
            // Récupérer les valeurs du formulaire actuel
            $(`#${category}-tab input, #${category}-tab select`).each((index, element) => {
                const $el = $(element);
                const name = $el.attr('name');
                
                if (name) {
                    if ($el.attr('type') === 'checkbox') {
                        settings[name] = $el.is(':checked');
                    } else if ($el.attr('type') === 'radio') {
                        if ($el.is(':checked')) {
                            settings[name] = $el.val();
                        }
                    } else {
                        settings[name] = $el.val();
                    }
                }
            });
            
            try {
                const response = await fetch('../model/profile/save-settings.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ category, settings })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Mettre à jour les paramètres en mémoire
                    Object.assign(this.settings, settings);
                    
                    // Appliquer les changements immédiats
                    this.applySettings();
                } else {
                    this.showNotification(data.error, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur de sauvegarde', 'error');
            }
        }

        applySettings() {
            // Appliquer le thème
            if (this.settings.theme) {
                this.applyTheme(this.settings.theme);
            }
            
            // Appliquer la taille de police
            if (this.settings.font_size) {
                this.applyFontSize(this.settings.font_size);
            }
        }

        applyTheme(theme) {
            document.documentElement.classList.remove('theme-1', 'theme-2', 'theme-3', 'theme-4');
            document.documentElement.classList.add(`theme-${theme}`);
            localStorage.setItem('theme', theme);
        }

        applyFontSize(size) {
            const sizes = {
                'small': '14px',
                'medium': '16px',
                'large': '18px'
            };
            
            document.documentElement.style.fontSize = sizes[size] || '16px';
            localStorage.setItem('fontSize', size);
        }

        previewTheme(theme) {
            const preview = $('.theme-preview');
            if (preview.length) {
                preview.removeClass('theme-1 theme-2 theme-3 theme-4');
                preview.addClass(`theme-${theme}`);
            }
        }

        initializeTheme() {
            // Vérifier le thème dans localStorage ou préférences système
            const savedTheme = localStorage.getItem('theme') || this.settings.theme || '1';
            this.applyTheme(savedTheme);
            
            // Mettre à jour le radio button
            $(`input[name="theme"][value="${savedTheme}"]`).prop('checked', true);
            
            // Vérifier la taille de police
            const savedFontSize = localStorage.getItem('fontSize') || this.settings.font_size || 'medium';
            this.applyFontSize(savedFontSize);
        }

        async loadActiveSessions() {
            try {
                const response = await fetch('../model/profile/manage-sessions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'list' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.updateActiveSessions(data.sessions);
                }
            } catch (error) {
                console.error('Erreur:', error);
            }
        }

        async terminateSession(sessionId) {
            if (!confirm('Terminer cette session ?')) return;
            
            try {
                const response = await fetch('../model/profile/manage-sessions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ 
                        action: 'terminate',
                        session_id: sessionId 
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Session terminée', 'success');
                    this.loadActiveSessions();
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur', 'error');
            }
        }

        async terminateAllSessions() {
            if (!confirm('Terminer toutes les autres sessions ? Vous serez déconnecté sur tous les autres appareils.')) return;
            
            try {
                const response = await fetch('../model/profile/manage-sessions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'terminate_all' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Sessions terminées', 'success');
                    this.loadActiveSessions();
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur', 'error');
            }
        }

        async changePassword() {
            const currentPassword = $('#currentPassword').val();
            const newPassword = $('#newPassword').val();
            const confirmPassword = $('#confirmPassword').val();
            
            if (!currentPassword || !newPassword || !confirmPassword) {
                this.showNotification('Veuillez remplir tous les champs', 'error');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                this.showNotification('Les mots de passe ne correspondent pas', 'error');
                return;
            }
            
            if (newPassword.length < 8) {
                this.showNotification('Le mot de passe doit contenir au moins 8 caractères', 'error');
                return;
            }
            
            try {
                const response = await fetch('../model/profile/update-password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Mot de passe changé avec succès', 'success');
                    $('#currentPassword, #newPassword, #confirmPassword').val('');
                } else {
                    this.showNotification(data.error, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur de connexion', 'error');
            }
        }

        async exportData() {
            if (!confirm('Générer un export de vos données ? Cela peut prendre quelques secondes.')) return;
            
            try {
                const response = await fetch('../model/profile/account-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'export_data' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Télécharger le fichier
                    window.location.href = data.download_url;
                    this.showNotification('Export généré', 'success');
                } else {
                    this.showNotification(data.error, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors de l\'export', 'error');
            }
        }

        async deactivateAccount() {
            if (!confirm('Désactiver votre compte ? Votre profil sera masqué mais vos données seront conservées.')) return;
            
            try {
                const response = await fetch('../model/profile/account-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'deactivate' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Compte désactivé', 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur', 'error');
            }
        }

        async requestAccountDeletion() {
            if (!confirm('SUPPRESSION DÉFINITIVE\n\nVotre compte et toutes vos données seront définitivement supprimés dans 30 jours.\nCette action est irréversible.\n\nConfirmez-vous la suppression ?')) return;
            
            try {
                const response = await fetch('../model/profile/account-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'request_deletion' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Suppression programmée', 'success');
                    this.updateDeletionStatus({
                        requested: true,
                        scheduled: data.delete_date
                    });
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur', 'error');
            }
        }

        async cancelAccountDeletion() {
            if (!confirm('Annuler la suppression programmée ?')) return;
            
            try {
                const response = await fetch('../model/profile/account-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ action: 'cancel_deletion' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('Suppression annulée', 'success');
                    $('#accountDeletionStatus').empty();
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur', 'error');
            }
        }

        resetToDefaults() {
            if (!confirm('Réinitialiser tous les paramètres aux valeurs par défaut ?')) return;
            
            // Réinitialiser les valeurs par défaut
            const defaults = {
                'notification_email': true,
                'notification_sms': false,
                'notification_push': true,
                'notification_sounds': true,
                'notification_browser': false,
                'notification_frequency': 'immédiat',
                'public_profile': true,
                'email_visible': false,
                'phone_visible': false,
                'donnees_anonymisees': true,
                'academic_research_consent': false,
                'theme': '1',
                'avis': true,
                'song': true,
                'language': 'fr',
                'timezone': 'Europe/Paris',
                'date_format': 'DD/MM/YYYY',
                'time_format': '24h',
                'compact_mode': false,
                'reduce_animations': false,
                'high_contrast_mode': false,
                'font_size': 'medium',
                'show_sessions_active': true,
                'show_sessions_completed': true,
                'show_sessions_upcoming': true,
                'show_notifications_badge': true,
                'show_activity_stats': true,
                'auto_archive_completed': true,
                'session_reminder_hours': 24
            };
            
            // Mettre à jour le formulaire
            Object.keys(defaults).forEach(key => {
                const element = $(`[name="${key}"]`);
                if (element.length) {
                    const value = defaults[key];
                    
                    if (element.attr('type') === 'checkbox') {
                        element.prop('checked', value);
                    } else if (element.attr('type') === 'radio') {
                        $(`[name="${key}"][value="${value}"]`).prop('checked', true);
                    } else {
                        element.val(value);
                    }
                }
            });
            
            this.showNotification('Paramètres réinitialisés', 'info');
            
            // Sauvegarder
            setTimeout(() => this.saveSettings(), 500);
        }

        showNotification(message, type = 'info') {
            const types = {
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
            }[type];
            
            const notification = $(`
                <div class="fixed top-4 right-3 left-3 sm:right-4 sm:left-auto ${types[type]} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 animate-slide-in max-w-sm mx-auto sm:mx-0">
                    <div class="flex items-center space-x-2 justify-center sm:justify-start">
                        <i class="fas ${icon} text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm truncate">${message}</span>
                    </div>
                </div>
            `);
            
            $('body').append(notification);
            
            setTimeout(() => {
                notification.addClass('animate-slide-out');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    }

    // Initialiser quand le document est prêt
    window.settingsManager = new SettingsManager();
});
</script>

<style>
    /* Thèmes */
    .theme-1 {
        --primary-50: #eff6ff;
        --primary-100: #dbeafe;
        --primary-500: #3b82f6;
        --primary-600: #2563eb;
    }

    .theme-2 {
        --primary-50: #1e293b;
        --primary-100: #334155;
        --primary-500: #60a5fa;
        --primary-600: #93c5fd;
    }

    .theme-3 {
        --primary-50: #fef3c7;
        --primary-100: #fde68a;
        --primary-500: #f59e0b;
        --primary-600: #d97706;
    }

    .theme-4 {
        --primary-50: #f0f9ff;
        --primary-100: #e0f2fe;
        --primary-500: #0ea5e9;
        --primary-600: #0284c7;
    }

    /* Animations */
    .animate-slide-in {
        animation: slideIn 0.3s ease-out;
    }

    .animate-slide-out {
        animation: slideOut 0.3s ease-in forwards;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateY(0);
            opacity: 1;
        }
        to {
            transform: translateY(-100%);
            opacity: 0;
        }
    }

    /* Taille de police */
    html {
        font-size: 16px;
    }

    html.font-small {
        font-size: 14px;
    }

    html.font-medium {
        font-size: 16px;
    }

    html.font-large {
        font-size: 18px;
    }

    /* Prévisualisation du thème */
    .theme-preview.theme-1 {
        background-color: #f3f4f6;
        border-color: #e5e7eb;
    }

    .theme-preview.theme-2 {
        background-color: #1f2937;
        border-color: #374151;
    }

    .theme-preview.theme-3 {
        background-color: #fef3c7;
        border-color: #fde68a;
    }

    .theme-preview.theme-4 {
        background-color: #f0f9ff;
        border-color: #e0f2fe;
    }

    .settings-content {
        transition: all 0.3s ease-in-out;
    }
    
    .settings-content.active {
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    input:checked + div {
        border-color: #3B82F6;
        background-color: #EFF6FF;
    }
    
    .dark input:checked + div {
        border-color: #1D4ED8;
        background-color: rgba(59, 130, 246, 0.1);
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .settings-content .grid-cols-4 {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .settings-content .md\:grid-cols-3 {
            grid-template-columns: repeat(1, 1fr);
        }
        
        .settings-content .p-4 {
            padding: 0.75rem;
        }
        
        .settings-content .space-y-6 {
            gap: 1rem;
        }
    }
    
    @media (max-width: 768px) {
        .settings-tab {
            padding: 0.75rem;
            font-size: 0.875rem;
        }
        
        .settings-tab i {
            font-size: 0.875rem;
        }
    }
</style>
</body>
</html>