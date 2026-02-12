<?php
// view/documentation.php
// Documentation utilisateur - Guide complet de la plateforme
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide utilisateur - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    /* Styles personnalisés */
    .sidebar {
        transition: transform 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            transform: translateX(-100%);
            z-index: 50;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.open {
            transform: translateX(0);
        }
    }

    .guide-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }

    .guide-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04);
        border-color: #10b981;
    }

    .toc-item {
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }

    .toc-item:hover {
        border-left-color: #10b981;
        background-color: #f0fdf4;
    }

    .toc-item.active {
        border-left-color: #10b981;
        background-color: #ecfdf5;
        color: #10b981;
        font-weight: 600;
    }

    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border-radius: 9999px;
        font-weight: bold;
        margin-right: 12px;
    }

    .tip-box {
        background-color: #f0f9ff;
        border-left: 4px solid #3b82f6;
        padding: 16px;
        border-radius: 8px;
        margin: 20px 0;
    }

    .warning-box {
        background-color: #fefce8;
        border-left: 4px solid #eab308;
        padding: 16px;
        border-radius: 8px;
        margin: 20px 0;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-student {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-mentor {
        background: #dcfce7;
        color: #166534;
    }

    .badge-admin {
        background: #fef3c7;
        color: #92400e;
    }

    .role-card {
        transition: all 0.3s ease;
    }

    .role-card:hover {
        transform: scale(1.02);
    }

    .faq-item {
        border-bottom: 1px solid #e5e7eb;
        padding: 16px 0;
    }

    .faq-item:last-child {
        border-bottom: none;
    }

    .video-demo {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        border-radius: 12px;
        padding: 24px;
        color: white;
    }

    .progress-bar {
        height: 6px;
        background: #e5e7eb;
        border-radius: 9999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #3b82f6);
        border-radius: 9999px;
        transition: width 0.3s ease;
    }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased">

    <!-- ========================================= -->
    <!-- HEADER - BARRE DE NAVIGATION -->
    <!-- ========================================= -->
    <header class="bg-white shadow-sm sticky top-0 z-40">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-gray-800">StudyBuddy</span>
                        <span class="hidden sm:inline ml-2 px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                            Guide utilisateur
                        </span>
                    </div>
                </div>

                <!-- Navigation desktop -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="../" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-home mr-1"></i>Accueil
                    </a>
                    <a href="#pourquoi" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-question-circle mr-1"></i>Pourquoi ?
                    </a>
                    <a href="#comment" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-rocket mr-1"></i>Comment ça marche ?
                    </a>
                    <a href="#roles" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-users mr-1"></i>Rôles
                    </a>
                    <a href="#faq" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-question mr-1"></i>FAQ
                    </a>
                </div>

                <!-- Boutons d'action -->
                <div class="hidden md:flex items-center space-x-3">
                    <a href="auth/login"
                        class="px-4 py-2 text-green-600 font-medium hover:text-green-700 transition-colors">
                        Se connecter
                    </a>
                    <a href="auth/register"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors shadow-md">
                        <i class="fas fa-user-plus mr-2"></i>S'inscrire
                    </a>
                </div>

                <!-- Menu mobile button -->
                <button id="menu-toggle" class="md:hidden text-gray-600 p-2">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Menu mobile -->
        <div id="mobile-menu" class="sidebar md:hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-2 rounded-lg">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">StudyBuddy</span>
                    </div>
                    <button id="close-menu" class="text-gray-600 p-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <a href="../" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-home mr-2"></i>Accueil
                    </a>
                    <a href="#pourquoi" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-question-circle mr-2"></i>Pourquoi StudyBuddy ?
                    </a>
                    <a href="#comment" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-rocket mr-2"></i>Comment ça marche ?
                    </a>
                    <a href="#etudiant" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-user-graduate mr-2"></i>Espace étudiant
                    </a>
                    <a href="#mentor" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>Espace mentor
                    </a>
                    <a href="#faq" class="block py-2 text-gray-600 hover:text-green-600">
                        <i class="fas fa-question mr-2"></i>FAQ
                    </a>
                    <hr class="border-gray-200">
                    <a href="auth/login" class="block py-2 text-green-600 font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                    </a>
                    <a href="auth/register"
                        class="block bg-green-500 text-white text-center py-3 rounded-lg hover:bg-green-600">
                        <i class="fas fa-user-plus mr-2"></i>S'inscrire
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================= -->
    <!-- BANNIÈRE HERO -->
    <!-- ========================================= -->
    <section class="bg-gradient-to-r from-green-600 to-blue-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-4xl mx-auto">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-6 py-2 mb-6">
                    <i class="fas fa-book-open mr-2"></i>
                    <span class="font-medium">Guide complet - Plateforme d'entraide étudiante</span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Bienvenue sur StudyBuddy
                </h1>

                <p class="text-xl md:text-2xl text-green-100 mb-8 max-w-3xl mx-auto">
                    La plateforme qui connecte les étudiants pour s'entraider gratuitement.
                    Découvrez comment tirer le meilleur parti de votre expérience.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#comment"
                        class="bg-white text-green-600 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition-colors shadow-lg flex items-center">
                        <i class="fas fa-play-circle mr-2"></i>
                        Découvrir la plateforme
                    </a>
                    <a href="auth/register"
                        class="border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-green-600 transition-colors flex items-center">
                        <i class="fas fa-user-plus mr-2"></i>
                        Créer un compte gratuit
                    </a>
                </div>

                <!-- Statistiques rapides -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 text-white">
                    <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                        <div class="text-3xl font-bold mb-1">2,500+</div>
                        <div class="text-sm text-green-100">Heures de mentorat</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                        <div class="text-3xl font-bold mb-1">850+</div>
                        <div class="text-sm text-green-100">Étudiants aidés</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                        <div class="text-3xl font-bold mb-1">4.8/5</div>
                        <div class="text-sm text-green-100">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CONTENU PRINCIPAL - 2 COLONNES -->
    <!-- ========================================= -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- ========================================= -->
            <!-- SIDEBAR - SOMMAIRE INTERACTIF -->
            <!-- ========================================= -->
            <aside class="lg:w-1/4">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-list-ul text-green-500 mr-2"></i>
                            Sommaire
                        </h3>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-600">
                            Guide complet
                        </span>
                    </div>

                    <div class="space-y-1 text-sm">
                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer active" data-target="presentation">
                            <i class="fas fa-flag text-green-500 mr-2"></i>
                            Présentation
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="pourquoi">
                            <i class="fas fa-question-circle text-blue-500 mr-2"></i>
                            Pourquoi StudyBuddy ?
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="comment">
                            <i class="fas fa-rocket text-purple-500 mr-2"></i>
                            Comment ça marche ?
                        </div>

                        <div class="pl-6 mt-1 mb-1 border-l-2 border-gray-200 space-y-1">
                            <div class="toc-item px-3 py-1.5 rounded-lg cursor-pointer text-xs"
                                data-target="inscription">
                                <i class="fas fa-user-plus mr-2"></i>
                                S'inscrire
                            </div>
                            <div class="toc-item px-3 py-1.5 rounded-lg cursor-pointer text-xs" data-target="recherche">
                                <i class="fas fa-search mr-2"></i>
                                Trouver un mentor
                            </div>
                            <div class="toc-item px-3 py-1.5 rounded-lg cursor-pointer text-xs"
                                data-target="reservation">
                                <i class="fas fa-calendar-plus mr-2"></i>
                                Réserver une session
                            </div>
                            <div class="toc-item px-3 py-1.5 rounded-lg cursor-pointer text-xs" data-target="visio">
                                <i class="fas fa-video mr-2"></i>
                                Visioconférence
                            </div>
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="etudiant">
                            <i class="fas fa-user-graduate text-green-600 mr-2"></i>
                            Espace étudiant
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="mentor">
                            <i class="fas fa-chalkboard-teacher text-blue-600 mr-2"></i>
                            Espace mentor
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="badges">
                            <i class="fas fa-medal text-yellow-500 mr-2"></i>
                            Badges et récompenses
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="faq">
                            <i class="fas fa-question-circle text-orange-500 mr-2"></i>
                            FAQ - Questions fréquentes
                        </div>

                        <div class="toc-item px-3 py-2 rounded-lg cursor-pointer" data-target="contact">
                            <i class="fas fa-headset text-red-500 mr-2"></i>
                            Aide et contact
                        </div>
                    </div>

                    <!-- Progression de lecture -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between text-xs text-gray-600 mb-2">
                            <span>Progression du guide</span>
                            <span id="progress-percent">0%</span>
                        </div>
                        <div class="progress-bar">
                            <div id="progress-fill" class="progress-fill" style="width: 0%"></div>
                        </div>
                    </div>

                    <!-- Besoin d'aide ? -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="bg-green-50 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-headset text-green-600 text-xl mr-2"></i>
                                <h4 class="font-bold text-gray-800">Besoin d'aide ?</h4>
                            </div>
                            <p class="text-xs text-gray-600 mb-3">
                                Notre équipe est là pour vous accompagner.
                            </p>
                            <a href="#contact"
                                class="text-sm text-green-600 hover:text-green-700 font-medium flex items-center">
                                Contacter le support
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ========================================= -->
            <!-- CONTENU PRINCIPAL - GUIDES UTILISATEUR -->
            <!-- ========================================= -->
            <main class="lg:w-3/4">
                <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">

                    <!-- ========================================= -->
                    <!-- PRÉSENTATION GÉNÉRALE -->
                    <!-- ========================================= -->
                    <section id="presentation" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-graduation-cap text-green-600 text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-800">StudyBuddy</h1>
                                <p class="text-gray-600">L'entraide étudiante, gratuite et solidaire</p>
                            </div>
                        </div>

                        <div class="prose max-w-none text-gray-700 leading-relaxed">
                            <p class="text-lg mb-4">
                                <span class="font-bold text-green-600">StudyBuddy</span> est une plateforme gratuite qui
                                permet aux étudiants
                                de s'entraider dans leurs études. Que vous ayez besoin d'un coup de pouce en
                                mathématiques,
                                en programmation, en langues ou dans toute autre matière, vous pouvez trouver un mentor
                                étudiant prêt à vous aider bénévolement.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <div class="text-green-600 text-2xl mb-2">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800 mb-2">100% gratuit</h3>
                                    <p class="text-sm text-gray-600">
                                        Aucun frais caché. Le mentorat est basé sur le bénévolat et la solidarité
                                        étudiante.
                                    </p>
                                </div>

                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <div class="text-blue-600 text-2xl mb-2">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800 mb-2">Mentors vérifiés</h3>
                                    <p class="text-sm text-gray-600">
                                        Tous nos mentors sont des étudiants vérifiés par notre équipe.
                                    </p>
                                </div>

                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <div class="text-purple-600 text-2xl mb-2">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800 mb-2">Flexibilité</h3>
                                    <p class="text-sm text-gray-600">
                                        Réservez des sessions selon vos disponibilités, en ligne ou en présentiel.
                                    </p>
                                </div>

                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <div class="text-yellow-600 text-2xl mb-2">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800 mb-2">Communauté</h3>
                                    <p class="text-sm text-gray-600">
                                        Rejoignez une communauté bienveillante d'étudiants qui s'entraident.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- POURQUOI STUDYBUDDY ? -->
                    <!-- ========================================= -->
                    <section id="pourquoi" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-question-circle text-green-600"></i>
                            </span>
                            Pourquoi choisir StudyBuddy ?
                        </h2>

                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-1">Parce que l'entraide est gratuite</h3>
                                    <p class="text-gray-600">
                                        Contrairement aux plateformes de tutorat payantes, StudyBuddy est entièrement
                                        gratuite.
                                        Les mentors sont des bénévoles qui partagent leurs connaissances par solidarité.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-1">Parce que vous êtes entre étudiants</h3>
                                    <p class="text-gray-600">
                                        Les mentors sont des étudiants comme vous, qui connaissent les mêmes
                                        difficultés,
                                        les mêmes examens et la même pédagogie universitaire.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-1">Parce que c'est simple et rapide</h3>
                                    <p class="text-gray-600">
                                        Inscription en 2 minutes, recherche intuitive, réservation instantanée.
                                        Pas de paperasse, pas d'attente.
                                    </p>
                                </div>
                            </div>

                            <div class="tip-box">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-lightbulb text-blue-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-gray-700">
                                            <span class="font-bold">À savoir :</span> 85% des étudiants qui utilisent
                                            StudyBuddy
                                            améliorent leurs notes en moins d'un mois !
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- COMMENT ÇA MARCHE ? - ÉTAPES CLÉS -->
                    <!-- ========================================= -->
                    <section id="comment" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-rocket text-blue-600"></i>
                            </span>
                            Comment ça marche ?
                        </h2>

                        <div id="inscription" class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="step-number">1</span>
                                Créer son compte
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 ml-8">
                                <div class="bg-white border border-gray-200 rounded-lg p-5 guide-card">
                                    <div class="text-green-600 text-2xl mb-3">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-800 mb-2">Inscription rapide</h4>
                                    <ul class="text-sm text-gray-600 space-y-2">
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Remplissez le formulaire d'inscription
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Indiquez votre université et filière
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Choisissez votre rôle (étudiant ou mentor)
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-5 guide-card">
                                    <div class="text-blue-600 text-2xl mb-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-800 mb-2">Vérification</h4>
                                    <ul class="text-sm text-gray-600 space-y-2">
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Confirmez votre email
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Si mentor : envoi des justificatifs
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-chevron-right text-green-500 mr-2 mt-1 text-xs"></i>
                                            Validation sous 24-48h
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div id="recherche" class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="step-number">2</span>
                                Trouver un mentor
                            </h3>

                            <div class="ml-8">
                                <div class="bg-white border border-gray-200 rounded-lg p-6 guide-card">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="text-center">
                                            <div
                                                class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-search text-green-600"></i>
                                            </div>
                                            <h5 class="font-medium text-gray-800 mb-1">1. Filtrez</h5>
                                            <p class="text-xs text-gray-600">Par matière, niveau, disponibilité</p>
                                        </div>
                                        <div class="text-center">
                                            <div
                                                class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-user-check text-blue-600"></i>
                                            </div>
                                            <h5 class="font-medium text-gray-800 mb-1">2. Consultez</h5>
                                            <p class="text-xs text-gray-600">Profils, avis, notes des mentors</p>
                                        </div>
                                        <div class="text-center">
                                            <div
                                                class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-star text-purple-600"></i>
                                            </div>
                                            <h5 class="font-medium text-gray-800 mb-1">3. Favoris</h5>
                                            <p class="text-xs text-gray-600">Ajoutez vos mentors préférés</p>
                                        </div>
                                    </div>

                                    <div class="mt-4 bg-gray-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-700">
                                            <i class="fas fa-filter text-green-500 mr-1"></i>
                                            <span class="font-medium">Astuce :</span> Utilisez les filtres pour trouver
                                            rapidement un mentor disponible dans votre matière.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="reservation" class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="step-number">3</span>
                                Réserver une session
                            </h3>

                            <div class="ml-8">
                                <div class="bg-white border border-gray-200 rounded-lg p-6 guide-card">
                                    <div class="flex flex-col md:flex-row gap-6">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-800 mb-3">Étapes de réservation</h4>
                                            <ol class="space-y-3">
                                                <li class="flex items-start">
                                                    <span
                                                        class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-2 flex-shrink-0">1</span>
                                                    <span class="text-sm text-gray-700">Choisissez un créneau dans
                                                        l'agenda du mentor</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span
                                                        class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-2 flex-shrink-0">2</span>
                                                    <span class="text-sm text-gray-700">Indiquez le sujet de la session
                                                        et vos objectifs</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span
                                                        class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-2 flex-shrink-0">3</span>
                                                    <span class="text-sm text-gray-700">Confirmez la réservation</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span
                                                        class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-2 flex-shrink-0">4</span>
                                                    <span class="text-sm text-gray-700">Recevez une confirmation par
                                                        email</span>
                                                </li>
                                            </ol>
                                        </div>

                                        <div class="flex-1 bg-yellow-50 rounded-lg p-4">
                                            <h5 class="font-bold text-gray-800 mb-2 flex items-center">
                                                <i class="fas fa-clock text-yellow-600 mr-2"></i>
                                                Politique d'annulation
                                            </h5>
                                            <ul class="text-xs text-gray-600 space-y-2">
                                                <li class="flex items-start">
                                                    <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                                                    Annulation gratuite jusqu'à 2h avant
                                                </li>
                                                <li class="flex items-start">
                                                    <i
                                                        class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-0.5"></i>
                                                    Annulation tardive : impact sur votre fiabilité
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-times-circle text-red-500 mr-2 mt-0.5"></i>
                                                    Absence non justifiée : pénalité
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="visio" class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="step-number">4</span>
                                Participer à la session
                            </h3>

                            <div class="ml-8">
                                <div class="video-demo">
                                    <div class="flex items-center mb-4">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-video text-white text-xl"></i>
                                        </div>
                                        <h4 class="text-white font-bold">Visioconférence intégrée</h4>
                                    </div>

                                    <p class="text-gray-300 text-sm mb-4">
                                        StudyBuddy utilise Jitsi Meet pour des sessions vidéo de qualité,
                                        sans installation nécessaire.
                                    </p>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="bg-white/10 rounded-lg p-3">
                                            <i class="fas fa-check-circle text-green-400 mr-2"></i>
                                            <span class="text-sm text-white">Partage d'écran</span>
                                        </div>
                                        <div class="bg-white/10 rounded-lg p-3">
                                            <i class="fas fa-check-circle text-green-400 mr-2"></i>
                                            <span class="text-sm text-white">Chat en direct</span>
                                        </div>
                                        <div class="bg-white/10 rounded-lg p-3">
                                            <i class="fas fa-check-circle text-green-400 mr-2"></i>
                                            <span class="text-sm text-white">Tableau blanc</span>
                                        </div>
                                        <div class="bg-white/10 rounded-lg p-3">
                                            <i class="fas fa-check-circle text-green-400 mr-2"></i>
                                            <span class="text-sm text-white">Enregistrement (mentor)</span>
                                        </div>
                                    </div>

                                    <p class="text-xs text-gray-400 mt-4">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Le lien de visioconférence est automatiquement généré et envoyé par email.
                                    </p>
                                </div>

                                <div class="mt-4 bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-800">
                                        <i class="fas fa-mobile-alt mr-2"></i>
                                        <span class="font-medium">Bon à savoir :</span> La visioconférence fonctionne
                                        sur ordinateur, tablette et mobile, sans téléchargement.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- ESPACE ÉTUDIANT -->
                    <!-- ========================================= -->
                    <section id="etudiant" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-user-graduate text-green-600"></i>
                            </span>
                            Espace étudiant
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-search text-green-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Rechercher un mentor</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Utilisez notre moteur de recherche avancé pour trouver le mentor idéal.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Filtres par matière, niveau, disponibilité
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Consultation des profils et avis
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Système de favoris
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-calendar-alt text-blue-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Gérer ses sessions</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Visualisez et gérez toutes vos sessions depuis votre tableau de bord.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Sessions à venir, passées, annulées
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Historique complet
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Possibilité d'annulation
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-star text-purple-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Laisser un avis</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Après chaque session, évaluez votre mentor pour aider la communauté.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Note sur 5 étoiles
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Commentaire détaillé
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Critères spécifiques (clarté, patience, expertise)
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-bell text-yellow-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Notifications</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Restez informé en temps réel de vos sessions et messages.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Rappels de sessions (email et push)
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Notifications de messages
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Alertes de confirmation
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-6 bg-gradient-to-r from-green-50 to-blue-50 rounded-xl p-6">
                            <div class="flex flex-col md:flex-row items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-gray-800 mb-2">Devenir mentor ?</h4>
                                    <p class="text-sm text-gray-600">
                                        Vous êtes étudiant et souhaitez aider les autres ? Postulez pour devenir mentor
                                        !
                                    </p>
                                </div>
                                <a href="auth/register?role=mentor"
                                    class="mt-4 md:mt-0 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-medium">
                                    <i class="fas fa-hands-helping mr-2"></i>
                                    Devenir mentor
                                </a>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- ESPACE MENTOR -->
                    <!-- ========================================= -->
                    <section id="mentor" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chalkboard-teacher text-blue-600"></i>
                            </span>
                            Espace mentor
                        </h2>

                        <div class="warning-box mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-shield-alt text-yellow-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-bold">Devenir mentor est un engagement :</span> vous vous
                                        engagez
                                        à aider bénévolement d'autres étudiants. C'est une expérience enrichissante qui
                                        valorise votre parcours !
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-check-circle text-green-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Processus de vérification</h3>
                                </div>
                                <ol class="text-sm text-gray-600 space-y-2 list-decimal pl-5">
                                    <li>Remplir le formulaire mentor</li>
                                    <li>Fournir carte étudiante et CV</li>
                                    <li>Attendre la vérification (24-48h)</li>
                                    <li>Recevoir une confirmation par email</li>
                                    <li>Compléter votre profil public</li>
                                </ol>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-clock text-blue-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Gestion des disponibilités</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Indiquez vos créneaux disponibles pour que les étudiants puissent réserver.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Disponibilités récurrentes (hebdomadaires)
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Créneaux ponctuels
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Maximum 10 sessions par semaine
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-graduation-cap text-purple-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Compétences et matières</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Définissez les matières que vous enseignez et votre niveau d'expertise.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Ajoutez plusieurs matières
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Indiquez votre niveau (débutant, intermédiaire, expert)
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Années d'expérience
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-xl p-6 guide-card">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-chart-line text-yellow-600"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Statistiques et impact</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">
                                    Suivez votre impact en temps réel dans votre tableau de bord.
                                </p>
                                <ul class="text-xs text-gray-500 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Nombre de sessions données
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Heures de bénévolat cumulées
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Étudiants aidés
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                        Note moyenne et avis
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-600 mb-1">24-48h</div>
                                <div class="text-xs text-gray-600">Délai de vérification</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600 mb-1">10 max</div>
                                <div class="text-xs text-gray-600">Sessions/semaine</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-purple-600 mb-1">+30</div>
                                <div class="text-xs text-gray-600">Badges disponibles</div>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- BADGES ET RÉCOMPENSES -->
                    <!-- ========================================= -->
                    <section id="badges" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-medal text-yellow-600"></i>
                            </span>
                            Badges et récompenses
                        </h2>

                        <p class="text-gray-700 mb-6">
                            StudyBuddy valorise l'engagement des mentors à travers un système de badges.
                            Plus vous aidez, plus vous gagnez de reconnaissances !
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-baby"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Premier Pas</h4>
                                <p class="text-xs text-gray-500 mt-1">1ère session donnée</p>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Engagé</h4>
                                <p class="text-xs text-gray-500 mt-1">5 sessions complétées</p>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-hand-holding-heart"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Dévoué</h4>
                                <p class="text-xs text-gray-500 mt-1">20 sessions complétées</p>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-crown"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Expert</h4>
                                <p class="text-xs text-gray-500 mt-1">50 sessions complétées</p>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-star"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Mentor Étoile</h4>
                                <p class="text-xs text-gray-500 mt-1">Note moyenne ≥ 4.5/5</p>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-4 text-center guide-card">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-red-400 to-red-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-2xl">
                                    <i class="fas fa-shapes"></i>
                                </div>
                                <h4 class="font-bold text-gray-800">Polyvalent</h4>
                                <p class="text-xs text-gray-500 mt-1">5 matières différentes</p>
                            </div>
                        </div>

                        <div class="mt-6 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg p-5">
                            <div class="flex items-start">
                                <i class="fas fa-trophy text-yellow-600 text-2xl mr-4"></i>
                                <div>
                                    <h4 class="font-bold text-gray-800 mb-1">Badges spéciaux</h4>
                                    <p class="text-sm text-gray-600">
                                        Des badges exclusifs sont décernés lors d'événements spéciaux ou pour des
                                        contributions exceptionnelles (Mentor du mois, Bienveillant, etc.).
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- FAQ - QUESTIONS FRÉQUENTES -->
                    <!-- ========================================= -->
                    <section id="faq" class="mb-12 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-question-circle text-orange-600"></i>
                            </span>
                            Questions fréquentes
                        </h2>

                        <div class="space-y-2">
                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">StudyBuddy est-il vraiment gratuit ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Oui, StudyBuddy est 100% gratuit et le restera toujours. La plateforme est portée
                                        par des bénévoles et des dons optionnels. Aucune commission n'est prélevée sur
                                        les sessions.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">Comment devenir mentor ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Inscrivez-vous en tant qu'étudiant, puis dans votre tableau de bord, cliquez sur
                                        "Devenir mentor". Vous devrez fournir votre carte étudiante et un CV. L'équipe
                                        vérifiera votre demande sous 24-48h.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">Puis-je annuler une session ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Oui, jusqu'à 2 heures avant le début de la session. Passé ce délai, l'annulation
                                        est considérée comme tardive et affecte votre taux de fiabilité. Les absences
                                        non justifiées sont pénalisées.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">Comment se passe une session en visio
                                        ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Le lien de visioconférence est automatiquement généré et envoyé par email. Vous
                                        n'avez rien à installer : ça fonctionne directement dans votre navigateur
                                        (Chrome, Firefox, Safari).</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">Comment signaler un problème ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Utilisez le bouton "Signaler" présent sur chaque profil, session ou message.
                                        Notre équipe de modération traite les signalements dans les 24h. Pour les
                                        urgences, contactez-nous directement.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question w-full text-left flex justify-between items-center py-3">
                                    <span class="font-medium text-gray-800">Les mentors sont-ils qualifiés ?</span>
                                    <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                                </button>
                                <div class="faq-answer hidden mt-2 text-gray-600 text-sm pl-4">
                                    <p>Tous les mentors sont vérifiés manuellement par notre équipe. Ils doivent fournir
                                        une preuve de leur inscription universitaire. Leurs compétences sont également
                                        évaluées par les avis des étudiants.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <p class="text-gray-600 mb-4">Vous ne trouvez pas votre réponse ?</p>
                            <a href="#contact"
                                class="inline-flex items-center text-green-600 font-medium hover:text-green-700">
                                <i class="fas fa-headset mr-2"></i>
                                Contacter le support
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </section>

                    <!-- ========================================= -->
                    <!-- AIDE ET CONTACT -->
                    <!-- ========================================= -->
                    <section id="contact" class="mb-6 pt-6 border-t-2 border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-headset text-red-600"></i>
                            </span>
                            Besoin d'aide ?
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-gray-50 rounded-xl p-6 text-center guide-card">
                                <div
                                    class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-envelope text-green-600 text-xl"></i>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Email</h3>
                                <p class="text-sm text-gray-600 mb-2">Réponse sous 24h</p>
                                <a href="mailto:support@studybuddy.com"
                                    class="text-green-600 font-medium text-sm hover:underline">
                                    support@studybuddy.com
                                </a>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-6 text-center guide-card">
                                <div
                                    class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-comment-dots text-blue-600 text-xl"></i>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Chat en direct</h3>
                                <p class="text-sm text-gray-600 mb-2">Lun-Ven, 9h-18h</p>
                                <a href="#" class="text-blue-600 font-medium text-sm hover:underline">
                                    Démarrer une conversation
                                </a>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-6 text-center guide-card">
                                <div
                                    class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-question-circle text-purple-600 text-xl"></i>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Centre d'aide</h3>
                                <p class="text-sm text-gray-600 mb-2">Tutoriels et guides</p>
                                <a href="#" class="text-purple-600 font-medium text-sm hover:underline">
                                    Consulter la base de connaissances
                                </a>
                            </div>
                        </div>

                        <div class="mt-8 bg-gradient-to-r from-green-600 to-blue-600 rounded-xl p-6 text-white">
                            <div class="flex flex-col md:flex-row items-center justify-between">
                                <div>
                                    <h3 class="text-xl font-bold mb-2">Prêt à commencer ?</h3>
                                    <p class="text-green-100">Rejoignez des milliers d'étudiants qui s'entraident déjà.
                                    </p>
                                </div>
                                <div class="mt-4 md:mt-0 flex space-x-4">
                                    <a href="auth/register"
                                        class="bg-white text-green-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-user-plus mr-2"></i>
                                        S'inscrire
                                    </a>
                                    <a href="auth/login"
                                        class="border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-green-600 transition-colors">
                                        Se connecter
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Fin de la documentation -->
                    <div class="mt-8 text-center text-gray-500 text-sm border-t border-gray-200 pt-6">
                        <p>© 2024-2026 StudyBuddy - Plateforme d'entraide étudiante gratuite</p>
                        <p class="mt-1">Version 2.5.0 - Dernière mise à jour : 12 Février 2026</p>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- FOOTER -->
    <!-- ========================================= -->
    <?php include 'partials/footer.php'; ?>

    <!--=========================================-->
    <!-- SCRIPTS JAVASCRIPT -->
    <!-- ========================================= -->
    <script>
    $(document).ready(function() {
        // Menu mobile
        $('#menu-toggle').click(function() {
            $('#mobile-menu').addClass('open');
            $('body').css('overflow', 'hidden');
        });

        $('#close-menu').click(function() {
            $('#mobile-menu').removeClass('open');
            $('body').css('overflow', 'auto');
        });

        // Navigation dans le sommaire
        $('.toc-item').click(function() {
            var target = $(this).data('target');

            $('.toc-item').removeClass('active');
            $(this).addClass('active');

            $('html, body').animate({
                scrollTop: $('#' + target).offset().top - 100
            }, 500);
        });

        // Surlignage automatique de la section active
        $(window).scroll(function() {
            var scrollPos = $(document).scrollTop() + 200;

            $('.doc-section').each(function() {
                var section = $(this);
                if (section.offset().top <= scrollPos && section.offset().top + section
                    .height() > scrollPos) {
                    var id = section.attr('id');
                    $('.toc-item').removeClass('active');
                    $('.toc-item[data-target="' + id + '"]').addClass('active');
                }
            });

            // Progression de lecture
            var scrollTop = $(window).scrollTop();
            var docHeight = $(document).height();
            var winHeight = $(window).height();
            var scrollPercent = (scrollTop / (docHeight - winHeight)) * 100;

            $('#progress-fill').css('width', scrollPercent + '%');
            $('#progress-percent').text(Math.round(scrollPercent) + '%');
        });

        // FAQ Accordéon
        $('.faq-question').click(function() {
            var answer = $(this).siblings('.faq-answer');
            var icon = $(this).find('.fa-chevron-down');

            answer.slideToggle(200);
            icon.toggleClass('rotate-180');

            // Fermer les autres
            $('.faq-answer').not(answer).slideUp(200);
            $('.faq-question .fa-chevron-down').not(icon).removeClass('rotate-180');
        });

        // Animation des cartes au survol
        $('.guide-card').hover(
            function() {
                $(this).addClass('shadow-lg');
            },
            function() {
                $(this).removeClass('shadow-lg');
            }
        );

        // Fermer le menu mobile au clic sur un lien
        $('#mobile-menu a').click(function() {
            $('#mobile-menu').removeClass('open');
            $('body').css('overflow', 'auto');
        });

        // Gestion du redimensionnement
        $(window).resize(function() {
            if ($(window).width() > 768) {
                $('#mobile-menu').removeClass('open');
                $('body').css('overflow', 'auto');
            }
        });
    });
    </script>

    <style>
    .rotate-180 {
        transform: rotate(180deg);
    }
    </style>
</body>

</html>