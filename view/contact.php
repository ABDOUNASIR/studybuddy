<?php
// view/contact.php
// Page de contact - Support, assistance et relations publiques
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Leaflet pour la carte -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
    /* Styles personnalisés */
    .hero-contact {
        background: linear-gradient(135deg, #0B4F2E 0%, #0A5C4E 30%, #0B3B5C 70%, #1E1A3C 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-contact::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iYSIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoMzApIj48cGF0aCBkPSJNMzAgMzBhMjAgMjAgMCAwIDEgMjAgMjAgMjAgMjAgMCAwIDEtMjAgMjAgMjAgMjAgMCAwIDEtMjAtMjAgMjAgMjAgMCAwIDEgMjAtMjB6IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDMiLz48L3BhdHRlcm4+PC9kZWZzPjxwYXRoIGQ9Ik0wIDBoNjAwdjYwMEgweiIgZmlsbD0idXJsKCNhKSIvPjwvc3ZnPg==');
        opacity: 0.4;
    }

    .contact-card {
        transition: all 0.4s ease;
        border: 1px solid rgba(229, 231, 235, 0.5);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
    }

    .contact-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: #10b981;
        box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.3);
        background: white;
    }

    .form-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .faq-item {
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s;
    }

    .faq-item:hover {
        background-color: #f9fafb;
    }

    .faq-question {
        cursor: pointer;
        transition: color 0.2s;
    }

    .faq-question:hover {
        color: #10b981;
    }

    .faq-answer {
        display: none;
        padding: 1rem 0;
        color: #4b5563;
        line-height: 1.6;
    }

    .faq-answer.active {
        display: block;
    }

    .mobile-menu {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .mobile-menu.open {
        transform: translateX(0);
    }

    #map {
        height: 400px;
        width: 100%;
        border-radius: 1rem;
        z-index: 1;
    }

    .leaflet-container {
        border-radius: 1rem;
    }

    .success-message {
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .typing-indicator {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid #e5e7eb;
        border-top-color: #10b981;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .statut-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .statut-disponible {
        background: #d1fae5;
        color: #065f46;
    }

    .statut-occupe {
        background: #fee2e2;
        color: #991b1b;
    }

    .statut-hors-ligne {
        background: #f3f4f6;
        color: #4b5563;
    }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased overflow-x-hidden">

    <!-- ========================================= -->
    <!-- HEADER - BARRE DE NAVIGATION -->
    <!-- ========================================= -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="../" class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-gray-800">StudyBuddy</span>
                        <span class="hidden sm:inline ml-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">
                            Contact
                        </span>
                    </div>
                </a>

                <!-- Navigation desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="../" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Accueil
                    </a>
                    <a href="about" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        À propos
                    </a>
                    <a href="docs" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Guide
                    </a>
                    <a href="contact" class="text-green-600 font-medium border-b-2 border-green-500 pb-1">
                        Contact
                    </a>
                </div>

                <!-- Boutons d'action -->
                <div class="hidden md:flex items-center space-x-3">
                    <a href="auth/login"
                        class="px-4 py-2 text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Se connecter
                    </a>
                    <a href="auth/register"
                        class="bg-green-500 text-white px-5 py-2 rounded-lg hover:bg-green-600 transition-colors shadow-md">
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
        <div id="mobile-menu" class="mobile-menu fixed top-0 left-0 w-64 h-full bg-white shadow-2xl z-50 md:hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-8">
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

                <div class="space-y-6">
                    <div class="space-y-3">
                        <a href="../" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-home w-6 text-green-500"></i>
                            Accueil
                        </a>
                        <a href="about" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-info-circle w-6 text-blue-500"></i>
                            À propos
                        </a>
                        <a href="docs" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-book w-6 text-purple-500"></i>
                            Guide
                        </a>
                        <a href="contact"
                            class="block py-2 text-green-600 font-medium bg-green-50 -mx-2 px-2 rounded-lg">
                            <i class="fas fa-envelope w-6 text-green-600"></i>
                            Contact
                        </a>
                    </div>

                    <hr class="border-gray-200">

                    <div class="space-y-3">
                        <a href="auth/login"
                            class="block w-full py-2 text-center text-green-600 border border-green-500 rounded-lg hover:bg-green-50">
                            Se connecter
                        </a>
                        <a href="auth/register"
                            class="block w-full py-2 text-center bg-green-500 text-white rounded-lg hover:bg-green-600">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================= -->
    <!-- HERO SECTION - CONTACT -->
    <!-- ========================================= -->
    <section class="hero-contact text-white py-20 md:py-28 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-6 py-2 mb-6">
                    <i class="fas fa-headset text-green-300 mr-2"></i>
                    <span class="font-medium">Support & Assistance - Réponse sous 24h</span>
                </div>

                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Comment pouvons-nous
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-green-300">
                        vous aider ?
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-green-100 mb-10 max-w-2xl mx-auto">
                    Une question, un problème, une suggestion ? Notre équipe est là pour vous accompagner.
                </p>

                <!-- Statut du support -->
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-6 py-3">
                    <span class="relative flex h-3 w-3 mr-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="text-sm font-medium">Support en ligne - Réponse habituelle : 2h</span>
                </div>
            </div>
        </div>

        <!-- Vague décorative -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-full h-auto">
                <path fill="#ffffff" fill-opacity="1"
                    d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                </path>
            </svg>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CANAUX DE CONTACT - 4 CARTES -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Nos canaux</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                    Choisissez le mode de contact qui vous convient
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Support, partenariat, presse, ou simple question : nous sommes à votre écoute.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Support technique -->
                <div class="contact-card bg-white rounded-2xl p-6 text-center group" data-aos="fade-up"
                    data-aos-delay="100">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-transform">
                        <i class="fas fa-headset text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Support technique</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Problème de connexion, bug, dysfonctionnement
                    </p>
                    <div class="space-y-2">
                        <a href="mailto:support@studybuddy.com" class="block text-blue-600 font-medium hover:underline">
                            support@studybuddy.com
                        </a>
                        <p class="text-xs text-gray-500">
                            ⏱️ Réponse sous 4h
                        </p>
                    </div>
                </div>

                <!-- Assistance utilisateur -->
                <div class="contact-card bg-white rounded-2xl p-6 text-center group" data-aos="fade-up"
                    data-aos-delay="200">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-transform">
                        <i class="fas fa-circle-question text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Assistance</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Inscription, réservation, fonctionnement
                    </p>
                    <div class="space-y-2">
                        <a href="mailto:help@studybuddy.com" class="block text-green-600 font-medium hover:underline">
                            help@studybuddy.com
                        </a>
                        <p class="text-xs text-gray-500">
                            ⏱️ Réponse sous 2h
                        </p>
                    </div>
                </div>

                <!-- Partenariats -->
                <div class="contact-card bg-white rounded-2xl p-6 text-center group" data-aos="fade-up"
                    data-aos-delay="300">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-transform">
                        <i class="fas fa-handshake text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Partenariats</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Universités, associations, entreprises
                    </p>
                    <div class="space-y-2">
                        <a href="mailto:partenariat@studybuddy.com"
                            class="block text-purple-600 font-medium hover:underline">
                            partenariat@studybuddy.com
                        </a>
                        <p class="text-xs text-gray-500">
                            ⏱️ Réponse sous 48h
                        </p>
                    </div>
                </div>

                <!-- Presse & Médias -->
                <div class="contact-card bg-white rounded-2xl p-6 text-center group" data-aos="fade-up"
                    data-aos-delay="400">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-transform">
                        <i class="fas fa-newspaper text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Presse & Médias</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Interviews, communiqués, articles
                    </p>
                    <div class="space-y-2">
                        <a href="mailto:presse@studybuddy.com"
                            class="block text-orange-600 font-medium hover:underline">
                            presse@studybuddy.com
                        </a>
                        <p class="text-xs text-gray-500">
                            ⏱️ Réponse sous 24h
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statut détaillé du support -->
            <div class="mt-12 bg-gray-50 rounded-2xl p-6" data-aos="fade-up">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-clock text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">État du support</h4>
                            <p class="text-sm text-gray-600">Nos équipes sont actuellement disponibles</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <span class="statut-badge statut-disponible">
                            <span class="relative flex h-2 w-2 mr-2">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            Support technique : 2 agents en ligne
                        </span>
                        <span class="statut-badge statut-disponible">
                            Assistance : 4 agents en ligne
                        </span>
                        <span class="statut-badge statut-hors-ligne">
                            Partenariats : hors ligne (réponse sous 48h)
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- FORMULAIRE DE CONTACT PRINCIPAL -->
    <!-- ========================================= -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden" data-aos="zoom-in">
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        <!-- Colonne formulaire -->
                        <div class="p-8 lg:p-10">
                            <div class="mb-8">
                                <span
                                    class="text-green-600 font-semibold text-sm uppercase tracking-wider">Formulaire</span>
                                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mt-2">
                                    Envoyez-nous un message
                                </h2>
                                <p class="text-gray-600 mt-2">
                                    Tous les champs marqués d'un <span class="text-red-500">*</span> sont obligatoires.
                                </p>
                            </div>

                            <form id="contactForm" class="space-y-5">
                                <!-- Civilité et nom -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Civilité
                                        </label>
                                        <select
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                            <option>M.</option>
                                            <option>Mme</option>
                                            <option>Mx</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Prénom <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" placeholder="Votre prénom" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Nom <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" placeholder="Votre nom" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Adresse email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" placeholder="votre@email.fr" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                </div>

                                <!-- Téléphone (optionnel) -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Téléphone <span class="text-gray-400 text-xs">(optionnel)</span>
                                    </label>
                                    <input type="tel" placeholder="+237 6XX XX XX XX"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                </div>

                                <!-- Catégorie -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Sujet de votre message <span class="text-red-500">*</span>
                                    </label>
                                    <select required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        <option value="" disabled selected>-- Sélectionnez un sujet --</option>
                                        <option value="support">🔧 Support technique</option>
                                        <option value="assistance">❓ Assistance utilisateur</option>
                                        <option value="mentor">🎓 Devenir mentor</option>
                                        <option value="partenariat">🤝 Partenariat</option>
                                        <option value="presse">📰 Presse & médias</option>
                                        <option value="reclamation">⚠️ Réclamation</option>
                                        <option value="suggestion">💡 Suggestion</option>
                                        <option value="autre">📬 Autre</option>
                                    </select>
                                </div>

                                <!-- Message -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre message <span class="text-red-500">*</span>
                                    </label>
                                    <textarea rows="5" placeholder="Décrivez votre demande en quelques lignes..."
                                        required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"></textarea>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Soyez précis, cela nous aidera à traiter votre demande plus rapidement.
                                    </p>
                                </div>

                                <!-- Pièce jointe -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Pièce jointe <span class="text-gray-400 text-xs">(optionnel, max 10 Mo)</span>
                                    </label>
                                    <div
                                        class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-500 transition-colors">
                                        <input type="file"
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-sm text-gray-600">
                                            Glissez-déposez votre fichier ici ou <span
                                                class="text-green-600 font-medium">cliquez pour parcourir</span>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Formats acceptés : PDF, JPG, PNG, DOC (max 10 Mo)
                                        </p>
                                    </div>
                                </div>

                                <!-- reCAPTCHA -->
                                <div class="flex justify-center my-4">
                                    <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI">
                                    </div>
                                </div>

                                <!-- Consentement RGPD -->
                                <div class="flex items-start">
                                    <input type="checkbox" id="rgpd"
                                        class="mt-1 mr-3 rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <label for="rgpd" class="text-sm text-gray-600">
                                        J'accepte que mes données soient traitées pour répondre à ma demande.
                                        <a href="#" class="text-green-600 hover:underline">Politique de
                                            confidentialité</a>.
                                        <span class="text-red-500">*</span>
                                    </label>
                                </div>

                                <!-- Bouton d'envoi -->
                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-4 px-6 rounded-xl font-bold hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Envoyer le message
                                    </button>
                                    <p class="text-xs text-gray-500 text-center mt-3">
                                        En soumettant ce formulaire, vous acceptez d'être contacté par notre équipe.
                                    </p>
                                </div>
                            </form>

                            <!-- Message de succès (simulé) -->
                            <div id="successMessage"
                                class="hidden mt-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-start success-message">
                                <i class="fas fa-check-circle text-green-600 text-xl mr-3 mt-0.5"></i>
                                <div>
                                    <h4 class="font-bold text-green-800">Message envoyé !</h4>
                                    <p class="text-sm text-green-700">
                                        Merci de nous avoir contactés. Nous vous répondrons dans les plus brefs délais.
                                        Un email de confirmation a été envoyé à votre adresse.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne informations et horaires -->
                        <div class="bg-gradient-to-br from-green-600 to-blue-700 p-8 lg:p-10 text-white">
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold mb-4">Informations de contact</h3>
                                <p class="text-green-100 mb-6">
                                    Notre équipe est disponible du lundi au vendredi pour vous répondre dans les
                                    meilleurs délais.
                                </p>

                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-map-marker-alt text-white"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium">Siège social</p>
                                            <p class="text-sm text-green-100">
                                                IUT VF BANDJOUN<br>
                                                Bandjoun, Cameroun
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-phone-alt text-white"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium">Téléphone</p>
                                            <p class="text-sm text-green-100">
                                                +237698032857
                                            </p>
                                            <p class="text-xs text-green-200 mt-1">
                                                Lun-Ven, 9h-18h
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-envelope text-white"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium">Email général</p>
                                            <p class="text-sm text-green-100">
                                                contact@studybuddy.com
                                            </p>
                                            <p class="text-xs text-green-200 mt-1">
                                                Réponse sous 24h
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-white/20 pt-6">
                                <h4 class="font-bold mb-4">Horaires d'ouverture</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span>Lundi - Jeudi</span>
                                        <span class="font-medium">9h00 - 18h00</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Vendredi</span>
                                        <span class="font-medium">9h00 - 17h00</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Samedi - Dimanche</span>
                                        <span class="font-medium text-yellow-300">Fermé</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-white/20 mt-6 pt-6">
                                <h4 class="font-bold mb-4">Suivez-nous</h4>
                                <div class="flex space-x-3">
                                    <a href="#"
                                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-green-600 transition-colors">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-green-600 transition-colors">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-green-600 transition-colors">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-green-600 transition-colors">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-green-600 transition-colors">
                                        <i class="fab fa-github"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Badge de satisfaction -->
                            <div class="mt-8 bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                                <div class="flex items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-star text-yellow-300 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium">Satisfaction client</p>
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold mr-2">4.8</span>
                                            <span class="text-yellow-300">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                            </span>
                                        </div>
                                        <p class="text-xs text-green-200">Basé sur 850+ avis</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CARTE INTERACTIVE - LOCALISATION -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Notre
                        localisation</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                        Venez nous rencontrer
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Notre espace de coworking est ouvert aux étudiants et partenaires.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Carte -->
                    <div class="lg:col-span-2 h-[400px] rounded-2xl overflow-hidden shadow-xl" data-aos="fade-right">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.3999238313463!2d10.423624373683056!3d5.355786835633214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x105f926572f15d8b%3A0x44727adf8de047aa!2sIUT%20Fotso%20Victor%20Bandjoun!5e0!3m2!1sfr!2scm!4v1770870507709!5m2!1sfr!2scm"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Infos pratiques -->
                    <div class="bg-gray-50 rounded-2xl p-6" data-aos="fade-left">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Informations pratiques</h3>

                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-train text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">Accès transports</p>
                                    <p class="text-sm text-gray-600">
                                        Métro : Ligne 7 - Station "Censier Daubenton"<br>
                                        RER B : Station "Luxembourg"<br>
                                        Bus : 21, 27, 38, 47
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-clock text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">Horaires d'accueil</p>
                                    <p class="text-sm text-gray-600">
                                        Sur rendez-vous uniquement<br>
                                        Lun-Ven : 10h-12h / 14h-17h
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-wheelchair text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">Accessibilité</p>
                                    <p class="text-sm text-gray-600">
                                        Locaux accessibles aux personnes à mobilité réduite
                                    </p>
                                </div>
                            </div>

                            <div class="bg-white p-4 rounded-xl mt-4">
                                <p class="text-sm font-medium text-gray-800 mb-2">À proximité</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                        bafoussam
                                    </span>
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                        📚 Bibliothèque
                                    </span>
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                        ☕ Cafés & restaurants
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="https://www.google.com/maps/dir//9C4G%2B8F8+IUT+Fotso+Victor+Bandjoun,+Unnamed+Road,+Bandjoun/@5.3557868,10.4236244,17z/data=!4m16!1m7!3m6!1s0x105f926572f15d8b:0x44727adf8de047aa!2sIUT+Fotso+Victor+Bandjoun!8m2!3d5.3557815!4d10.4261993!16s%2Fg%2F11c2jfrnvy!4m7!1m0!1m5!1m1!1s0x105f926572f15d8b:0x44727adf8de047aa!2m2!1d10.4261993!2d5.3557815?entry=ttu&g_ep=EgoyMDI2MDIwOS4wIKXMDSoASAFQAw%3D%3D"
                            class="mt-6 inline-flex items-center text-green-600 font-medium hover:text-green-700">
                            <i class="fas fa-directions mr-2"></i>
                            Obtenir l'itinéraire
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- FAQ CONTACT - QUESTIONS FRÉQUENTES -->
    <!-- ========================================= -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">FAQ Contact</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                        Questions fréquentes
                    </h2>
                    <p class="text-xl text-gray-600">
                        Avant de nous contacter, consultez nos réponses aux questions les plus courantes.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8" data-aos="fade-up">
                    <div class="space-y-2">
                        <!-- Question 1 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">Quels sont les délais de réponse ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p>Nos délais de réponse varient selon le service :</p>
                                <ul class="list-disc pl-5 mt-2 space-y-1">
                                    <li>Support technique : 2-4 heures</li>
                                    <li>Assistance utilisateur : 1-2 heures</li>
                                    <li>Partenariats : 24-48 heures</li>
                                    <li>Presse : 24 heures</li>
                                </ul>
                                <p class="mt-2">En période de forte affluence (rentrée scolaire, examens), les délais
                                    peuvent être légèrement allongés.</p>
                            </div>
                        </div>

                        <!-- Question 2 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">Comment devenir mentor ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p>Pour devenir mentor :</p>
                                <ol class="list-decimal pl-5 mt-2 space-y-1">
                                    <li>Créez un compte étudiant sur StudyBuddy</li>
                                    <li>Dans votre tableau de bord, cliquez sur "Devenir mentor"</li>
                                    <li>Remplissez le formulaire avec vos informations académiques</li>
                                    <li>Téléchargez votre carte étudiante et un CV</li>
                                    <li>Notre équipe vérifiera votre dossier sous 24-48h</li>
                                </ol>
                                <p class="mt-2 text-green-600">👉 <a href="auth/register?role=mentor"
                                        class="underline">Commencer le processus</a></p>
                            </div>
                        </div>

                        <!-- Question 3 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">Puis-je annuler une session ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p>Oui, vous pouvez annuler une session jusqu'à 2 heures avant le début. Passé ce délai,
                                    l'annulation est considérée comme tardive et affecte votre taux de fiabilité.</p>
                                <p class="mt-2">Pour annuler : rendez-vous dans "Mes sessions" et cliquez sur le bouton
                                    d'annulation.</p>
                                <p class="mt-2 bg-yellow-50 p-3 rounded-lg text-sm">⚠️ En cas d'absence non justifiée,
                                    votre compte pourra être temporairement restreint.</p>
                            </div>
                        </div>

                        <!-- Question 4 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">La plateforme est-elle vraiment gratuite
                                    ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p><strong>Oui, 100% gratuite et le restera toujours.</strong></p>
                                <p class="mt-2">StudyBuddy est une association à but non lucratif. Nous fonctionnons
                                    grâce à des dons et des subventions. Aucune commission n'est prélevée sur les
                                    sessions et aucun abonnement n'est requis.</p>
                                <p class="mt-2">Si vous souhaitez nous soutenir, vous pouvez <a href="#"
                                        class="text-green-600 underline">faire un don</a> ou <a href="#partenariat"
                                        class="text-green-600 underline">devenir partenaire</a>.</p>
                            </div>
                        </div>

                        <!-- Question 5 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">Comment signaler un comportement inapproprié
                                    ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p>Vous pouvez signaler un utilisateur, un message ou une session de trois façons :</p>
                                <ul class="list-disc pl-5 mt-2 space-y-1">
                                    <li>Bouton "Signaler" présent sur chaque profil</li>
                                    <li>Bouton "Signaler" dans les conversations</li>
                                    <li>Via ce formulaire de contact (choisir "Réclamation")</li>
                                </ul>
                                <p class="mt-2">Notre équipe de modération traite les signalements sous 24h.</p>
                            </div>
                        </div>

                        <!-- Question 6 -->
                        <div class="faq-item p-4 rounded-lg">
                            <div class="faq-question flex justify-between items-center">
                                <span class="font-medium text-gray-800">Puis-je supprimer mon compte ?</span>
                                <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                            </div>
                            <div class="faq-answer mt-3 text-gray-600">
                                <p>Oui, vous pouvez supprimer votre compte définitivement :</p>
                                <ol class="list-decimal pl-5 mt-2 space-y-1">
                                    <li>Connectez-vous à votre compte</li>
                                    <li>Allez dans "Paramètres" > "Confidentialité"</li>
                                    <li>Cliquez sur "Supprimer mon compte"</li>
                                    <li>Confirmez votre choix</li>
                                </ol>
                                <p class="mt-2 text-sm text-gray-500">Note : La suppression est définitive et toutes vos
                                    données seront anonymisées.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                        <p class="text-gray-600 mb-4">Vous ne trouvez pas votre réponse ?</p>
                        <a href="#contactForm"
                            class="inline-flex items-center bg-green-500 text-white px-6 py-3 rounded-xl font-medium hover:bg-green-600 transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Contactez-nous directement
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- NEWSLETTER & RESTER INFORMÉ -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div
                    class="bg-gradient-to-r from-green-600 to-blue-600 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mt-20 -mr-20"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -mb-20 -ml-20"></div>

                    <div class="relative z-10">
                        <div class="text-center mb-8">
                            <i class="fas fa-envelope-open-text text-5xl mb-4 text-green-200"></i>
                            <h3 class="text-3xl font-bold mb-2">Restez informé</h3>
                            <p class="text-green-100 max-w-lg mx-auto">
                                Recevez nos actualités, nouvelles fonctionnalités et événements.
                                Pas de spam, désinscription immédiate.
                            </p>
                        </div>

                        <form class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
                            <input type="email" placeholder="Votre adresse email"
                                class="flex-1 px-5 py-4 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit"
                                class="bg-white text-green-700 px-6 py-4 rounded-xl font-bold hover:bg-gray-100 transition-colors shadow-lg whitespace-nowrap">
                                <i class="fas fa-paper-plane mr-2"></i>
                                S'abonner
                            </button>
                        </form>

                        <p class="text-xs text-green-200 text-center mt-4">
                            En vous abonnant, vous acceptez de recevoir nos communications.
                            <a href="#" class="underline hover:text-white">Politique de confidentialité</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- FOOTER -->
    <!-- ========================================= -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-2 rounded-lg">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span class="text-xl font-bold">StudyBuddy</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-4">
                        L'entraide étudiante, gratuite et solidaire.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Découvrir</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="about" class="hover:text-white transition-colors">À propos</a></li>
                        <li><a href="documentation" class="hover:text-white transition-colors">Guide</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Mentors</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Témoignages</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Aide & Contact</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="contact" class="hover:text-white transition-colors">Contact</a></li>
                        <li><a href="#faq" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Support technique</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Devenir mentor</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Légal</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Mentions légales</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Politique de confidentialité</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">CGU</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Accessibilité</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; 2024-2026 StudyBuddy - Tous droits réservés.</p>
                <p class="mt-2 text-xs">
                    StudyBuddy est une association à but non lucratif déclarée (loi 1901).
                    SIREN : 923 456 789 - Code APE : 9499Z
                </p>
            </div>
        </div>
    </footer>

    <!-- ========================================= -->
    <!-- SCRIPTS -->
    <!-- ========================================= -->
    <script>
    // Initialisation de la carte Leaflet
    window.addEventListener('load', function() {
        if (document.getElementById('map')) {
            var map = L.map('map').setView([48.8405, 2.3522], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Marqueur personnalisé
            var customIcon = L.divIcon({
                className: 'custom-marker',
                html: '<div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center text-white text-2xl shadow-xl border-4 border-white"><i class="fas fa-graduation-cap"></i></div>',
                iconSize: [48, 48],
                iconAnchor: [24, 48],
                popupAnchor: [0, -48]
            });

            var marker = L.marker([48.8405, 2.3522], {
                icon: customIcon
            }).addTo(map);

            marker.bindPopup(`
                    <div class="text-center">
                        <h3 class="font-bold text-gray-800">StudyBuddy</h3>
                        <p class="text-sm text-gray-600">123 Avenue de l'Université<br>75005 Paris</p>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=48.8405,2.3522" target="_blank" class="text-green-600 text-xs font-medium">Itinéraire →</a>
                    </div>
                `).openPopup();
        }
    });

    // FAQ Accordéon
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const icon = question.querySelector('.fa-chevron-down');

            question.addEventListener('click', function() {
                // Fermer les autres
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        const otherAnswer = otherItem.querySelector('.faq-answer');
                        const otherIcon = otherItem.querySelector('.fa-chevron-down');
                        otherAnswer.classList.remove('active');
                        otherAnswer.style.display = 'none';
                        otherIcon.style.transform = 'rotate(0deg)';
                    }
                });

                // Toggle current
                if (answer.classList.contains('active')) {
                    answer.classList.remove('active');
                    answer.style.display = 'none';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    answer.classList.add('active');
                    answer.style.display = 'block';
                    icon.style.transform = 'rotate(180deg)';
                }
            });
        });
    });

    // Menu mobile
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menu-toggle');
        const closeMenu = document.getElementById('close-menu');
        const mobileMenu = document.getElementById('mobile-menu');

        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                mobileMenu.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeMenu) {
            closeMenu.addEventListener('click', function() {
                mobileMenu.classList.remove('open');
                document.body.style.overflow = 'auto';
            });
        }

        // Fermer le menu au clic sur un lien
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('open');
                document.body.style.overflow = 'auto';
            });
        });
    });

    // Simulation d'envoi du formulaire
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.getElementById('contactForm');
        const successMessage = document.getElementById('successMessage');

        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Simuler l'envoi
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="typing-indicator mr-2"></span> Envoi en cours...';
                submitBtn.disabled = true;

                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    contactForm.reset();
                    successMessage.classList.remove('hidden');

                    // Faire défiler jusqu'au message
                    successMessage.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Cacher après 10 secondes
                    setTimeout(() => {
                        successMessage.classList.add('hidden');
                    }, 10000);
                }, 1500);
            });
        }
    });

    // Gestion des cookies (bannière simulée)
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier si le consentement a déjà été donné
        if (!localStorage.getItem('cookies-accepted')) {
            const cookieBanner = document.createElement('div');
            cookieBanner.className =
                'fixed bottom-0 left-0 right-0 bg-gray-900 text-white p-4 z-50 animate-slideUp';
            cookieBanner.innerHTML = `
                    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between">
                        <div class="flex items-center mb-4 md:mb-0">
                            <i class="fas fa-cookie-bite text-yellow-400 text-2xl mr-3"></i>
                            <p class="text-sm">Nous utilisons des cookies pour améliorer votre expérience. En continuant, vous acceptez notre <a href="#" class="underline hover:text-green-400">politique de confidentialité</a>.</p>
                        </div>
                        <div class="flex space-x-3">
                            <button id="accept-cookies" class="bg-green-500 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition-colors">Accepter</button>
                            <button id="decline-cookies" class="bg-gray-700 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-600 transition-colors">Refuser</button>
                        </div>
                    </div>
                `;

            document.body.appendChild(cookieBanner);

            document.getElementById('accept-cookies').addEventListener('click', function() {
                localStorage.setItem('cookies-accepted', 'true');
                cookieBanner.remove();
            });

            document.getElementById('decline-cookies').addEventListener('click', function() {
                localStorage.setItem('cookies-accepted', 'false');
                cookieBanner.remove();
            });
        }
    });

    // Animation d'apparition au scroll (simplifiée)
    window.addEventListener('scroll', function() {
        const elements = document.querySelectorAll('[data-aos]');
        elements.forEach(el => {
            const rect = el.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            if (rect.top < windowHeight - 100) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }
        });
    });
    </script>

    <style>
    /* Animations */
    [data-aos] {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    [data-aos].aos-animate {
        opacity: 1;
        transform: translateY(0);
    }

    .animate-slideUp {
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            transform: translateY(100%);
        }

        to {
            transform: translateY(0);
        }
    }

    .custom-marker {
        background: transparent;
        border: none;
    }
    </style>
</body>

</html>