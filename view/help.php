<?php include_once 'partials/header.php'; ?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-0 transition-all duration-300 overflow-x-hidden">
        <div class="container mx-auto px-3 sm:px-4 py-6 sm:py-8">
            <!-- Header Section -->
            <div class="text-center mb-8 sm:mb-12">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">
                    <i class="fas fa-question-circle text-primary-500 mr-2 sm:mr-3"></i>
                    Centre d'Aide
                </h1>
                <p class="text-base sm:text-lg md:text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto px-2 sm:px-4">
                    Trouvez rapidement des réponses à vos questions ou contactez notre équipe de support
                </p>
            </div>

            <!-- Quick Help Cards -->
            <div class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8 sm:mb-12">
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 text-center border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                    <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                        <i class="fas fa-search text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-1 sm:mb-2 text-sm sm:text-base">FAQ</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                        Réponses aux questions fréquentes
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 text-center border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                    <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                        <i class="fas fa-book text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-1 sm:mb-2 text-sm sm:text-base">Guides</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                        Tutoriels pas à pas
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 text-center border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                    <div class="bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                        <i class="fas fa-comments text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-1 sm:mb-2 text-sm sm:text-base">Contact</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                        Support personnalisé
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 text-center border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                    <div class="bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-400 rounded-full w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                        <i class="fas fa-bug text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-1 sm:mb-2 text-sm sm:text-base">Signaler</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                        Problème technique
                    </p>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                <!-- Main Content -->
                <div class="lg:flex-1 lg:max-w-2xl">
                    <!-- Search Section -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mb-6 sm:mb-8 border border-gray-100 dark:border-gray-700">
                        <div class="relative">
                            <input type="text" 
                                   placeholder="Rechercher dans l'aide..." 
                                   class="w-full pl-10 sm:pl-12 pr-4 py-3 sm:py-4 border border-gray-300 dark:border-gray-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-base sm:text-lg">
                            <i class="fas fa-search absolute left-3 sm:left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-base sm:text-lg"></i>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <section class="mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Questions Fréquentes</h2>

                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <!-- FAQ Item 1 -->
                            <div class="border-b border-gray-200 dark:border-gray-700">
                                <button class="faq-question w-full flex items-center justify-between p-4 sm:p-6 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg pr-4">
                                        Comment réserver une session avec un mentor ?
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 flex-shrink-0"></i>
                                </button>
                                <div class="faq-answer hidden px-4 sm:px-6 pb-4 sm:pb-6">
                                    <div class="text-gray-600 dark:text-gray-400 space-y-2 sm:space-y-3">
                                        <p>Pour réserver une session :</p>
                                        <ol class="list-decimal list-inside space-y-1 sm:space-y-2 ml-3 sm:ml-4">
                                            <li>Allez dans "Rechercher un mentor" depuis votre tableau de bord</li>
                                            <li>Utilisez les filtres pour trouver un mentor correspondant à vos besoins</li>
                                            <li>Consultez les disponibilités du mentor</li>
                                            <li>Cliquez sur "Réserver" et choisissez un créneau</li>
                                            <li>Remplissez les détails de votre session et confirmez</li>
                                        </ol>
                                        <p class="text-xs sm:text-sm text-primary-600 dark:text-primary-400">
                                            <i class="fas fa-lightbulb mr-1"></i>
                                            Les mentors ont 24h pour accepter ou refuser votre demande.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 2 -->
                            <div class="border-b border-gray-200 dark:border-gray-700">
                                <button class="faq-question w-full flex items-center justify-between p-4 sm:p-6 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg pr-4">
                                        Comment devenir mentor sur StudyBuddy ?
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 flex-shrink-0"></i>
                                </button>
                                <div class="faq-answer hidden px-4 sm:px-6 pb-4 sm:pb-6">
                                    <div class="text-gray-600 dark:text-gray-400 space-y-2 sm:space-y-3">
                                        <p>Pour devenir mentor :</p>
                                        <ul class="list-disc list-inside space-y-1 sm:space-y-2 ml-3 sm:ml-4">
                                            <li>Cliquez sur "Devenir mentor" dans votre sidebar</li>
                                            <li>Remplissez le formulaire de candidature</li>
                                            <li>Téléchargez votre carte étudiante pour vérification</li>
                                            <li>Indiquez vos matières de compétence et niveau d'expertise</li>
                                            <li>Définissez vos disponibilités</li>
                                        </ul>
                                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3 sm:p-4 mt-2 sm:mt-3">
                                            <p class="text-yellow-800 dark:text-yellow-200 text-xs sm:text-sm">
                                                <i class="fas fa-clock mr-1"></i>
                                                La validation de votre profil peut prendre jusqu'à 48h.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 3 -->
                            <div class="border-b border-gray-200 dark:border-gray-700">
                                <button class="faq-question w-full flex items-center justify-between p-4 sm:p-6 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg pr-4">
                                        Problèmes techniques avec les sessions vidéo
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 flex-shrink-0"></i>
                                </button>
                                <div class="faq-answer hidden px-4 sm:px-6 pb-4 sm:pb-6">
                                    <div class="text-gray-600 dark:text-gray-400 space-y-3 sm:space-y-4">
                                        <p>Si vous rencontrez des problèmes lors des sessions vidéo :</p>
                                        
                                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3 sm:p-4">
                                            <h4 class="font-semibold text-red-800 dark:text-red-200 mb-1 sm:mb-2 text-sm">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Solutions rapides
                                            </h4>
                                            <ul class="list-disc list-inside space-y-1 text-red-700 dark:text-red-300 text-xs sm:text-sm">
                                                <li>Vérifiez votre connexion internet</li>
                                                <li>Autorisez l'accès à votre caméra/microphone</li>
                                                <li>Utilisez Chrome ou Firefox pour une meilleure compatibilité</li>
                                                <li>Rafraîchissez la page</li>
                                            </ul>
                                        </div>

                                        <p>Si le problème persiste :</p>
                                        <ol class="list-decimal list-inside space-y-1 sm:space-y-2 ml-3 sm:ml-4">
                                            <li>Contactez immédiatement votre mentor/étudiant par message</li>
                                            <li>Signalez le problème via le bouton "Aide technique" dans la session</li>
                                            <li>Notre équipe vous assistera dans les plus brefs délais</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 4 -->
                            <div class="border-b border-gray-200 dark:border-gray-700">
                                <button class="faq-question w-full flex items-center justify-between p-4 sm:p-6 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg pr-4">
                                        Annulation et modification de réservation
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 flex-shrink-0"></i>
                                </button>
                                <div class="faq-answer hidden px-4 sm:px-6 pb-4 sm:pb-6">
                                    <div class="text-gray-600 dark:text-gray-400 space-y-2 sm:space-y-3">
                                        <p><strong>Annulation par l'étudiant :</strong></p>
                                        <ul class="list-disc list-inside space-y-1 ml-3 sm:ml-4">
                                            <li>Plus de 24h avant : annulation gratuite</li>
                                            <li>Moins de 24h avant : contactez le mentor pour accord</li>
                                            <li>En cas d'urgence, contactez le support</li>
                                        </ul>

                                        <p><strong>Annulation par le mentor :</strong></p>
                                        <ul class="list-disc list-inside space-y-1 ml-3 sm:ml-4">
                                            <li>Le mentor doit proposer un nouveau créneau</li>
                                            <li>Vous pouvez accepter le nouveau créneau ou annuler</li>
                                            <li>En cas d'annulation répétée, signalez-le au support</li>
                                        </ul>

                                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 sm:p-4 mt-2 sm:mt-3">
                                            <p class="text-green-800 dark:text-green-200 text-xs sm:text-sm">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Toute annulation abusive peut entraîner une restriction d'accès.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 5 -->
                            <div class="border-b border-gray-200 dark:border-gray-700">
                                <button class="faq-question w-full flex items-center justify-between p-4 sm:p-6 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="font-semibold text-gray-800 dark:text-white text-base sm:text-lg pr-4">
                                        Système de notation et avis
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300 flex-shrink-0"></i>
                                </button>
                                <div class="faq-answer hidden px-4 sm:px-6 pb-4 sm:pb-6">
                                    <div class="text-gray-600 dark:text-gray-400 space-y-3 sm:space-y-4">
                                        <p>Notre système de notation permet de maintenir la qualité de la plateforme :</p>
                                        
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 sm:p-4">
                                                <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-1 sm:mb-2 text-sm">
                                                    <i class="fas fa-user-graduate mr-1"></i>
                                                    Pour les étudiants
                                                </h4>
                                                <ul class="list-disc list-inside space-y-1 text-blue-700 dark:text-blue-300 text-xs sm:text-sm">
                                                    <li>Notez la clarté des explications</li>
                                                    <li>Évaluez la patience du mentor</li>
                                                    <li>Jugez l'expertise dans la matière</li>
                                                    <li>Laissez un commentaire constructif</li>
                                                </ul>
                                            </div>

                                            <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 sm:p-4">
                                                <h4 class="font-semibold text-purple-800 dark:text-purple-200 mb-1 sm:mb-2 text-sm">
                                                    <i class="fas fa-chalkboard-teacher mr-1"></i>
                                                    Pour les mentors
                                                </h4>
                                                <ul class="list-disc list-inside space-y-1 text-purple-700 dark:text-purple-300 text-xs sm:text-sm">
                                                    <li>Évaluez la préparation de l'étudiant</li>
                                                    <li>Notez le respect des horaires</li>
                                                    <li>Feedback sur l'attitude générale</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-500">
                                            Les avis sont modérés pour assurer leur pertinence et respect.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Contact Section -->
                    <section class="mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Contactez Notre Support</h2>

                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <form id="supportForm" class="space-y-4 sm:space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Prénom *
                                        </label>
                                        <input type="text" 
                                               required
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                            Nom *
                                        </label>
                                        <input type="text" 
                                               required
                                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Email *
                                    </label>
                                    <input type="email" 
                                           required
                                           class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Type de demande *
                                    </label>
                                    <select class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                        <option value="">Sélectionnez une option</option>
                                        <option value="technical">Problème technique</option>
                                        <option value="booking">Problème de réservation</option>
                                        <option value="mentor">Devenir mentor</option>
                                        <option value="payment">Problème de compte</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Sujet *
                                    </label>
                                    <input type="text" 
                                           required
                                           class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
                                        Description détaillée *
                                    </label>
                                    <textarea rows="4" 
                                              required
                                              class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base placeholder-gray-500 dark:placeholder-gray-400"
                                              placeholder="Décrivez votre problème ou demande en détail..."></textarea>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           id="urgent"
                                           class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="urgent" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Demande urgente (réponse sous 2h)
                                    </label>
                                </div>

                                <button type="submit" 
                                        class="w-full bg-primary-500 text-white py-3 sm:py-4 rounded-lg hover:bg-primary-600 transition-colors font-semibold text-sm sm:text-lg">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Envoyer ma demande
                                </button>

                                <p class="text-center text-gray-500 dark:text-gray-500 text-xs sm:text-sm">
                                    <i class="fas fa-clock mr-1"></i>
                                    Temps de réponse moyen : 4 heures
                                </p>
                            </form>
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="lg:w-80 xl:w-96 space-y-4 sm:space-y-6">
                    <!-- Quick Help -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                            <i class="fas fa-life-ring text-primary-500 mr-2"></i>
                            Aide Rapide
                        </h3>
                        <div class="space-y-2 sm:space-y-3">
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 sm:p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                                <i class="fas fa-video w-4 sm:w-5"></i>
                                <span>Problème de session vidéo</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 sm:p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                                <i class="fas fa-calendar-times w-4 sm:w-5"></i>
                                <span>Annuler une réservation</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 sm:p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                                <i class="fas fa-star w-4 sm:w-5"></i>
                                <span>Problème de notation</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 sm:p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                                <i class="fas fa-comment-slash w-4 sm:w-5"></i>
                                <span>Message non reçu</span>
                            </a>
                        </div>
                    </div>

                    <!-- Support Status -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Statut du Support</h3>
                        <div class="space-y-3 sm:space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Temps de réponse</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full font-semibold">
                                    Normal
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Plateforme</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full font-semibold">
                                    Opérationnelle
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Sessions vidéo</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full font-semibold">
                                    Stable
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                        <h3 class="font-bold text-red-800 dark:text-red-200 mb-2 sm:mb-3 flex items-center text-sm sm:text-base">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Urgence
                        </h3>
                        <p class="text-red-700 dark:text-red-300 text-xs sm:text-sm mb-3 sm:mb-4">
                            Pour tout problème urgent concernant la sécurité ou un comportement inapproprié.
                        </p>
                        <button class="w-full bg-red-600 text-white py-2 sm:py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold text-xs sm:text-sm">
                            <i class="fas fa-phone-alt mr-2"></i>
                            Contacter l'urgence
                        </button>
                    </div>

                    <!-- Community Help -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Communauté</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4">
                            Rejoignez notre communauté d'entraide pour des conseils entre étudiants.
                        </p>
                        <div class="space-y-2 sm:space-y-3">
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 p-2 sm:p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors text-sm">
                                <i class="fab fa-discord"></i>
                                <span>Serveur Discord</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 p-2 sm:p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors text-sm">
                                <i class="fab fa-facebook"></i>
                                <span>Groupe Facebook</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 sm:space-x-3 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 p-2 sm:p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors text-sm">
                                <i class="fab fa-whatsapp"></i>
                                <span>Groupe WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Footer -->
<?php include 'partials/footer.php'?>

<style>
    /* Améliorations responsive supplémentaires */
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
</style>

<script>
    $(document).ready(function() {
        // Gestion des FAQ (logique inchangée)
        $('.faq-question').on('click', function() {
            const answer = $(this).next('.faq-answer');
            const icon = $(this).find('i');
            
            // Fermer toutes les autres réponses
            $('.faq-answer').not(answer).slideUp(300);
            $('.faq-question').not(this).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            
            // Basculer la réponse actuelle
            answer.slideToggle(300);
            icon.toggleClass('fa-chevron-down fa-chevron-up');
        });

        // Gestion du formulaire de contact (logique inchangée)
        $('#supportForm').on('submit', function(e) {
            e.preventDefault();
            
            const button = $(this).find('button[type="submit"]');
            const originalText = button.html();
            
            button.html('<i class="fas fa-spinner fa-spin mr-2"></i>Envoi en cours...');
            button.prop('disabled', true);
            
            setTimeout(() => {
                const successMessage = $(`
                    <div class="fixed top-4 right-4 bg-green-500 text-white px-4 sm:px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 max-w-xs sm:max-w-sm">
                        <div class="flex items-center space-x-2 text-sm sm:text-base">
                            <i class="fas fa-check-circle"></i>
                            <span>Votre demande a été envoyée !</span>
                        </div>
                    </div>
                `);
                
                $('body').append(successMessage);
                
                $(this)[0].reset();
                button.html(originalText);
                button.prop('disabled', false);
                
                setTimeout(() => {
                    successMessage.fadeOut(300, function() {
                        $(this).remove();
                    });
                }, 5000);
            }, 2000);
        });

        // Recherche en temps réel dans les FAQ (logique inchangée)
        $('input[type="text"]').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            
            if (searchTerm.length > 2) {
                $('.faq-question').each(function() {
                    const question = $(this).text().toLowerCase();
                    const faqItem = $(this).parent();
                    
                    if (question.includes(searchTerm)) {
                        faqItem.show();
                        faqItem.find('.faq-answer').slideDown(300);
                        faqItem.find('.faq-question i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                    } else {
                        faqItem.hide();
                    }
                });
            } else {
                $('.faq-question').parent().show();
                $('.faq-answer').slideUp(300);
                $('.faq-question i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
        });

        // Bouton urgence (logique inchangée)
        $('.bg-red-600').on('click', function() {
            if (confirm('Cette fonction est réservée aux urgences (sécurité, comportement inapproprié). Confirmez-vous que votre demande est urgente ?')) {
                window.location.href = 'tel:+237698032857';
            }
        });
    });
</script>
</body>
</html>