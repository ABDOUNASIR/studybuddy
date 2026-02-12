<?php include_once 'partials/header.php'; ?>

<div class="flex flex-1 flex-col lg:flex-row">
    <!-- Sidebar -->
    <?php include_once 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 md:ml-0 ml-0 transition-all duration-300 w-full">
        <div class="container mx-auto px-3 sm:px-4 py-6 md:py-8">
            <!-- Header Section -->
            <div class="mb-6 md:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="order-2 sm:order-1">
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-2 flex items-center">
                            <i class="fas fa-book text-primary-500 mr-2 sm:mr-3 text-xl sm:text-2xl"></i>
                            Ressources Pédagogiques
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-base sm:text-lg">
                            Documents, exercices et supports partagés par notre communauté
                        </p>
                    </div>
                    <button class="bg-primary-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-2 order-1 sm:order-2 text-sm sm:text-base w-full sm:w-auto">
                        <i class="fas fa-plus text-xs sm:text-sm"></i>
                        <span>Proposer une ressource</span>
                    </button>
                </div>

                <!-- Search and Filters -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mb-6 sm:mb-8 border border-gray-100 dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 sm:gap-4">
                        <!-- Search -->
                        <div class="md:col-span-2">
                            <div class="relative">
                                <input type="text" 
                                       placeholder="Rechercher une ressource..." 
                                       class="w-full pl-10 sm:pl-12 pr-3 sm:pr-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-sm sm:text-base">
                                <i class="fas fa-search absolute left-3 sm:left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm sm:text-base"></i>
                            </div>
                        </div>

                        <!-- Subject Filter -->
                        <div>
                            <select class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                <option value="">Toutes les matières</option>
                                <option value="maths">Mathématiques</option>
                                <option value="physics">Physique</option>
                                <option value="programming">Programmation</option>
                                <option value="economics">Économie</option>
                                <option value="law">Droit</option>
                            </select>
                        </div>

                        <!-- Type Filter -->
                        <div>
                            <select class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm sm:text-base">
                                <option value="">Tous les types</option>
                                <option value="pdf">PDF</option>
                                <option value="video">Vidéo</option>
                                <option value="exercise">Exercices</option>
                                <option value="cheatsheet">Aide-mémoire</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-xs sm:text-sm">Ressources totales</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1">247</p>
                        </div>
                        <i class="fas fa-file-alt text-xl sm:text-2xl text-blue-200"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Matières couvertes</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1">15</p>
                        </div>
                        <i class="fas fa-graduation-cap text-xl sm:text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Téléchargements</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1">1.2k</p>
                        </div>
                        <i class="fas fa-download text-xl sm:text-2xl text-yellow-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Contributeurs</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1">89</p>
                        </div>
                        <i class="fas fa-users text-xl sm:text-2xl text-purple-500"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 sm:gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <!-- Featured Resources -->
                    <section class="mb-6 sm:mb-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 mb-4 sm:mb-6">
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white">Ressources en Vedette</h2>
                            <a href="#" class="text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 font-semibold transition-colors text-sm sm:text-base">
                                Voir tout
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                            <!-- Featured Resource 1 -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300">
                                <div class="p-4 sm:p-6">
                                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 sm:px-3 py-1 rounded-full font-semibold">
                                            PDF
                                        </span>
                                        <div class="flex items-center space-x-1 text-yellow-400">
                                            <i class="fas fa-star text-xs sm:text-sm"></i>
                                            <span class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-semibold">4.9</span>
                                        </div>
                                    </div>
                                    
                                    <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-1 sm:mb-2 line-clamp-2">
                                        Guide Complet d'Algèbre Linéaire
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4 line-clamp-2">
                                        Cours complet avec exercices corrigés pour maîtriser les bases de l'algèbre linéaire.
                                    </p>
                                    
                                    <div class="flex items-center justify-between text-xs sm:text-sm text-gray-500 dark:text-gray-500 mb-3 sm:mb-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-download text-xs"></i>
                                            <span>342</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-clock text-xs"></i>
                                            <span>45 pages</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                                                 alt="Thomas Martin" 
                                                 class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Thomas M.</span>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap">
                                            <i class="fas fa-download mr-1 text-xs"></i>
                                            Télécharger
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Resource 2 -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300">
                                <div class="p-4 sm:p-6">
                                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 sm:px-3 py-1 rounded-full font-semibold">
                                            Exercices
                                        </span>
                                        <div class="flex items-center space-x-1 text-yellow-400">
                                            <i class="fas fa-star text-xs sm:text-sm"></i>
                                            <span class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-semibold">4.7</span>
                                        </div>
                                    </div>
                                    
                                    <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-1 sm:mb-2 line-clamp-2">
                                        Annales de Physique L1
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4 line-clamp-2">
                                        Collection d'annales corrigées pour la préparation des examens de physique.
                                    </p>
                                    
                                    <div class="flex items-center justify-between text-xs sm:text-sm text-gray-500 dark:text-gray-500 mb-3 sm:mb-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-download text-xs"></i>
                                            <span>289</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-file text-xs"></i>
                                            <span>12 fichiers</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&h=40&fit=crop&crop=face" 
                                                 alt="Sophie Dubois" 
                                                 class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Sophie D.</span>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap">
                                            <i class="fas fa-download mr-1 text-xs"></i>
                                            Télécharger
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Resource 3 -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300">
                                <div class="p-4 sm:p-6">
                                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                                        <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-xs px-2 sm:px-3 py-1 rounded-full font-semibold">
                                            Aide-mémoire
                                        </span>
                                        <div class="flex items-center space-x-1 text-yellow-400">
                                            <i class="fas fa-star text-xs sm:text-sm"></i>
                                            <span class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-semibold">4.8</span>
                                        </div>
                                    </div>
                                    
                                    <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-1 sm:mb-2 line-clamp-2">
                                        Syntaxe Python Essentielle
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-3 sm:mb-4 line-clamp-2">
                                        Référence rapide des commandes Python avec exemples pour débutants.
                                    </p>
                                    
                                    <div class="flex items-center justify-between text-xs sm:text-sm text-gray-500 dark:text-gray-500 mb-3 sm:mb-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-download text-xs"></i>
                                            <span>512</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-clock text-xs"></i>
                                            <span>8 pages</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=face" 
                                                 alt="Alexandre Petit" 
                                                 class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">Alexandre P.</span>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap">
                                            <i class="fas fa-download mr-1 text-xs"></i>
                                            Télécharger
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Resources by Subject -->
                    <section class="mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Ressources par Matière</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            <!-- Mathematics -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-4 sm:p-6">
                                <div class="flex items-center space-x-3 sm:space-x-4 mb-4">
                                    <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg sm:rounded-xl p-2 sm:p-3">
                                        <i class="fas fa-calculator text-lg sm:text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg">Mathématiques</h3>
                                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">67 ressources disponibles</p>
                                    </div>
                                </div>
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Algèbre Linéaire</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">23 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Analyse</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">18 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Probabilités</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">12 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Programming -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-4 sm:p-6">
                                <div class="flex items-center space-x-3 sm:space-x-4 mb-4">
                                    <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-lg sm:rounded-xl p-2 sm:p-3">
                                        <i class="fas fa-laptop-code text-lg sm:text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg">Programmation</h3>
                                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">89 ressources disponibles</p>
                                    </div>
                                </div>
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Python</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">34 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Algorithmes</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">22 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="pr-2">
                                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base block">Web Development</span>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">18 documents</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Recent Resources -->
                    <section>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Ressources Récentes</h2>

                        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                <!-- Resource 1 -->
                                <div class="p-4 sm:p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div class="flex items-start space-x-3 sm:space-x-4">
                                            <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg p-2 sm:p-3 shrink-0">
                                                <i class="fas fa-file-pdf text-sm sm:text-base"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base mb-1 line-clamp-2">
                                                    Cours d'Électromagnétisme
                                                </h3>
                                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-2 line-clamp-2">
                                                    Cours complet sur les lois de Maxwell et leurs applications
                                                </p>
                                                <div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-4 text-xs sm:text-sm text-gray-500 dark:text-gray-500">
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-user-graduate text-xs"></i>
                                                        <span>Marie Laurent</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-clock text-xs"></i>
                                                        <span>Il y a 2 heures</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-download text-xs"></i>
                                                        <span>45 téléchargements</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap self-end sm:self-center">
                                            Télécharger
                                        </button>
                                    </div>
                                </div>

                                <!-- Resource 2 -->
                                <div class="p-4 sm:p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div class="flex items-start space-x-3 sm:space-x-4">
                                            <div class="bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-lg p-2 sm:p-3 shrink-0">
                                                <i class="fas fa-code text-sm sm:text-base"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base mb-1 line-clamp-2">
                                                    Exercices SQL Avancés
                                                </h3>
                                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-2 line-clamp-2">
                                                    Série d'exercices sur les jointures complexes et sous-requêtes
                                                </p>
                                                <div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-4 text-xs sm:text-sm text-gray-500 dark:text-gray-500">
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-user-graduate text-xs"></i>
                                                        <span>Thomas Martin</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-clock text-xs"></i>
                                                        <span>Il y a 1 jour</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-download text-xs"></i>
                                                        <span>67 téléchargements</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap self-end sm:self-center">
                                            Télécharger
                                        </button>
                                    </div>
                                </div>

                                <!-- Resource 3 -->
                                <div class="p-4 sm:p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div class="flex items-start space-x-3 sm:space-x-4">
                                            <div class="bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-lg p-2 sm:p-3 shrink-0">
                                                <i class="fas fa-chart-bar text-sm sm:text-base"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h3 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base mb-1 line-clamp-2">
                                                    Fiches de Macroéconomie
                                                </h3>
                                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm mb-2 line-clamp-2">
                                                    Résumés visuels des concepts clés de macroéconomie L2
                                                </p>
                                                <div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-4 text-xs sm:text-sm text-gray-500 dark:text-gray-500">
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-user-graduate text-xs"></i>
                                                        <span>Sophie Dubois</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-clock text-xs"></i>
                                                        <span>Il y a 2 jours</span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <i class="fas fa-download text-xs"></i>
                                                        <span>89 téléchargements</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-600 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap self-end sm:self-center">
                                            Télécharger
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Load More -->
                            <div class="p-4 sm:p-6 border-t border-gray-200 dark:border-gray-700 text-center">
                                <button class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-semibold text-sm sm:text-base w-full sm:w-auto">
                                    <i class="fas fa-sync-alt mr-2 text-xs sm:text-sm"></i>Charger plus de ressources
                                </button>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="space-y-4 sm:space-y-6">
                    <!-- Upload Guidelines -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                            <i class="fas fa-info-circle text-primary-500 mr-2 text-xs sm:text-sm"></i>
                            Guide de Partage
                        </h3>
                        <ul class="space-y-2 sm:space-y-3 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-start space-x-2">
                                <i class="fas fa-check text-green-500 mt-0.5 text-xs sm:text-sm"></i>
                                <span class="flex-1">Partagez vos propres documents</span>
                            </li>
                            <li class="flex items-start space-x-2">
                                <i class="fas fa-check text-green-500 mt-0.5 text-xs sm:text-sm"></i>
                                <span class="flex-1">Vérifiez la qualité avant upload</span>
                            </li>
                            <li class="flex items-start space-x-2">
                                <i class="fas fa-check text-green-500 mt-0.5 text-xs sm:text-sm"></i>
                                <span class="flex-1">Respectez les droits d'auteur</span>
                            </li>
                            <li class="flex items-start space-x-2">
                                <i class="fas fa-check text-green-500 mt-0.5 text-xs sm:text-sm"></i>
                                <span class="flex-1">Ajoutez une description claire</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Top Contributors -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                            <i class="fas fa-trophy text-yellow-500 mr-2 text-xs sm:text-sm"></i>
                            Top Contributeurs
                        </h3>
                        <div class="space-y-2 sm:space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                                         alt="Thomas Martin" 
                                         class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                    <span class="text-xs sm:text-sm font-medium text-gray-800 dark:text-white">Thomas M.</span>
                                </div>
                                <span class="bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold whitespace-nowrap">
                                    42 ressources
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&h=40&fit=crop&crop=face" 
                                         alt="Sophie Dubois" 
                                         class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                    <span class="text-xs sm:text-sm font-medium text-gray-800 dark:text-white">Sophie D.</span>
                                </div>
                                <span class="bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold whitespace-nowrap">
                                    38 ressources
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=face" 
                                         alt="Alexandre Petit" 
                                         class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                    <span class="text-xs sm:text-sm font-medium text-gray-800 dark:text-white">Alexandre P.</span>
                                </div>
                                <span class="bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 text-xs px-2 py-0.5 sm:py-1 rounded-full font-semibold whitespace-nowrap">
                                    31 ressources
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Resource Categories -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">Catégories</h3>
                        <div class="space-y-2">
                            <a href="#" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-xs sm:text-sm">
                                <span>Cours Complets</span>
                                <span class="bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">89</span>
                            </a>
                            <a href="#" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-xs sm:text-sm">
                                <span>Exercices Corrigés</span>
                                <span class="bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">67</span>
                            </a>
                            <a href="#" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-xs sm:text-sm">
                                <span>Aides-mémoire</span>
                                <span class="bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">45</span>
                            </a>
                            <a href="#" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-xs sm:text-sm">
                                <span>Annales d'examens</span>
                                <span class="bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">78</span>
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

<script>
    // Gestion des téléchargements - adapté pour mobile
    $(document).ready(function() {
        $('.bg-primary-500').on('click', function() {
            const resourceCard = $(this).closest('.bg-white, .bg-gray-800');
            const resourceTitle = resourceCard.find('h3').text();
            
            // Toast responsive
            const toast = $(`
                <div class="fixed bottom-3 left-3 right-3 sm:bottom-4 sm:right-4 sm:left-auto bg-green-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-y-full max-w-sm mx-auto sm:mx-0">
                    <div class="flex items-center space-x-2 justify-center sm:justify-start">
                        <i class="fas fa-check-circle text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm truncate">Téléchargement de "${resourceTitle}" commencé</span>
                    </div>
                </div>
            `);
            
            $('body').append(toast);
            
            // Animation d'apparition
            setTimeout(() => {
                toast.removeClass('translate-y-full');
            }, 100);
            
            // Disparition après 3 secondes
            setTimeout(() => {
                toast.addClass('translate-y-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        });

        // Filtres interactifs
        $('input[type="text"], select').on('input change', function() {
            // Simulation de recherche/filtrage
            console.log('Recherche/filtre appliqué:', $(this).val());
        });
    });
</script>
</body>
</html>