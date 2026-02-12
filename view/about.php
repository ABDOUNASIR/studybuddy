<?php
// view/about.php
// Page À propos - Mission, équipe, valeurs et impact
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- AOS - Animate on Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
    /* Styles personnalisés */
    .hero-about {
        background: linear-gradient(135deg, #0B4F2E 0%, #0A5C4E 50%, #0B3B5C 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-about::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iYSIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoMzApIj48cGF0aCBkPSJNMzAgMzBhMjAgMjAgMCAwIDEgMjAgMjAgMjAgMjAgMCAwIDEtMjAgMjAgMjAgMjAgMCAwIDEtMjAtMjAgMjAgMjAgMCAwIDEgMjAtMjB6IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDMiLz48L3BhdHRlcm4+PC9kZWZzPjxwYXRoIGQ9Ik0wIDBoNjAwdjYwMEgweiIgZmlsbD0idXJsKCNhKSIvPjwvc3ZnPg==');
        opacity: 0.4;
    }

    .value-card {
        transition: all 0.4s ease;
        border: 1px solid rgba(229, 231, 235, 0.5);
        backdrop-filter: blur(10px);
    }

    .value-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: #10b981;
        box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.25);
    }

    .team-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .team-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.2);
    }

    .team-card:hover .team-social {
        opacity: 1;
        transform: translateY(0);
    }

    .team-social {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }

    .timeline-item {
        position: relative;
        padding-left: 2rem;
        padding-bottom: 2rem;
        border-left: 3px solid #e5e7eb;
    }

    .timeline-item:last-child {
        border-left-color: transparent;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -0.5rem;
        top: 0;
        width: 1rem;
        height: 1rem;
        background: linear-gradient(135deg, #10b981, #3b82f6);
        border-radius: 50%;
        border: 2px solid white;
    }

    .timeline-item::after {
        content: '';
        position: absolute;
        left: -0.45rem;
        top: 0.45rem;
        width: 0.9rem;
        height: 0.9rem;
        background: white;
        border-radius: 50%;
        opacity: 0.5;
    }

    .stats-counter {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #10b981, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
    }

    .mobile-menu {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .mobile-menu.open {
        transform: translateX(0);
    }

    .gradient-border {
        position: relative;
        border-radius: 1rem;
        background: white;
    }

    .gradient-border::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, #10b981, #3b82f6, #8b5cf6);
        border-radius: 1.1rem;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gradient-border:hover::before {
        opacity: 1;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        pointer-events: none;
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
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-gray-800">StudyBuddy</span>
                        <span class="hidden sm:inline ml-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                            À propos
                        </span>
                    </div>
                </a>

                <!-- Navigation desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Accueil
                    </a>
                    <a href="about.php" class="text-green-600 font-medium border-b-2 border-green-500 pb-1">
                        À propos
                    </a>
                    <a href="documentation.php"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Guide
                    </a>
                    <a href="#contact" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Contact
                    </a>
                </div>

                <!-- Boutons d'action -->
                <div class="hidden md:flex items-center space-x-3">
                    <a href="auth/login.php"
                        class="px-4 py-2 text-gray-600 hover:text-green-600 font-medium transition-colors">
                        Se connecter
                    </a>
                    <a href="auth/register.php"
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
                        <a href="index.php" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-home w-6 text-green-500"></i>
                            Accueil
                        </a>
                        <a href="about.php"
                            class="block py-2 text-green-600 font-medium bg-green-50 -mx-2 px-2 rounded-lg">
                            <i class="fas fa-info-circle w-6 text-green-600"></i>
                            À propos
                        </a>
                        <a href="documentation.php" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-book w-6 text-blue-500"></i>
                            Guide
                        </a>
                        <a href="#contact" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-envelope w-6 text-purple-500"></i>
                            Contact
                        </a>
                    </div>

                    <hr class="border-gray-200">

                    <div class="space-y-3">
                        <a href="auth/login.php"
                            class="block w-full py-2 text-center text-green-600 border border-green-500 rounded-lg hover:bg-green-50">
                            Se connecter
                        </a>
                        <a href="auth/register.php"
                            class="block w-full py-2 text-center bg-green-500 text-white rounded-lg hover:bg-green-600">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================= -->
    <!-- HERO SECTION - MISSION PRINCIPALE -->
    <!-- ========================================= -->
    <section class="hero-about text-white py-20 md:py-28 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up" data-aos-duration="1000">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-6 py-2 mb-6">
                    <i class="fas fa-heart text-red-300 mr-2"></i>
                    <span class="font-medium">Ensemble, rendons l'éducation accessible à tous</span>
                </div>

                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Notre mission :
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-green-300">
                        démocratiser l'entraide étudiante
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-green-100 mb-10 max-w-2xl mx-auto">
                    StudyBuddy est né d'un constat simple : l'éducation ne devrait pas être un luxe,
                    et l'entraide est la plus belle forme de solidarité.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#story"
                        class="bg-white text-green-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition-colors shadow-lg flex items-center">
                        <i class="fas fa-play-circle mr-2"></i>
                        Découvrir notre histoire
                    </a>
                    <a href="auth/register.php"
                        class="border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-green-700 transition-colors flex items-center">
                        <i class="fas fa-hands-helping mr-2"></i>
                        Rejoindre l'aventure
                    </a>
                </div>
            </div>
        </div>

        <!-- Particules animées -->
        <div id="particles"></div>
    </section>

    <!-- ========================================= -->
    <!-- STATISTIQUES D'IMPACT -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    L'impact StudyBuddy en chiffres
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Depuis notre lancement, la communauté ne cesse de grandir.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-counter mb-2">+2,500</div>
                    <div class="text-2xl text-green-600 mb-2">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1">Heures de mentorat</h3>
                    <p class="text-gray-600 text-sm">Données bénévolement</p>
                </div>

                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-counter mb-2">+850</div>
                    <div class="text-2xl text-blue-600 mb-2">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1">Étudiants aidés</h3>
                    <p class="text-gray-600 text-sm">Dans toute la France</p>
                </div>

                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stats-counter mb-2">+150</div>
                    <div class="text-2xl text-purple-600 mb-2">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1">Mentors actifs</h3>
                    <p class="text-gray-600 text-sm">Vérifiés et engagés</p>
                </div>

                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stats-counter mb-2">35+</div>
                    <div class="text-2xl text-yellow-600 mb-2">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1">Universités</h3>
                    <p class="text-gray-600 text-sm">Représentées</p>
                </div>
            </div>

            <!-- Témoignage chiffré -->
            <div class="mt-12 bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-8 text-center" data-aos="zoom-in">
                <div
                    class="inline-flex items-center bg-green-200 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-chart-line mr-2"></i>
                    Progression
                </div>
                <div class="text-4xl font-bold text-gray-800 mb-3">
                    +245% <span class="text-lg font-normal text-gray-600">de croissance en 2025</span>
                </div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    L'entraide étudiante n'a jamais été aussi forte. Rejoignez le mouvement !
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- NOTRE HISTOIRE - TIMELINE -->
    <!-- ========================================= -->
    <section id="story" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2" data-aos="fade-right">
                    <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Notre histoire</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-6">
                        D'une idée simple à un mouvement national
                    </h2>

                    <div class="space-y-8">
                        <div class="timeline-item">
                            <span class="text-sm font-bold text-green-600">2023 - Les débuts</span>
                            <p class="text-gray-700 mt-1">
                                Deux étudiants en master, Thomas et Sophie, constatent que beaucoup de leurs camarades
                                abandonnent faute de soutien académique. Ils créent un simple groupe WhatsApp pour
                                s'entraider.
                            </p>
                        </div>

                        <div class="timeline-item">
                            <span class="text-sm font-bold text-green-600">2024 - Lancement officiel</span>
                            <p class="text-gray-700 mt-1">
                                Face au succès (300 étudiants en 3 mois), ils développent la première version de
                                StudyBuddy
                                avec l'aide de bénévoles. La plateforme est lancée en septembre 2024.
                            </p>
                        </div>

                        <div class="timeline-item">
                            <span class="text-sm font-bold text-green-600">2025 - Expansion</span>
                            <p class="text-gray-700 mt-1">
                                StudyBuddy s'étend à 15 universités partenaires. Le système de badges est introduit pour
                                valoriser l'engagement des mentors. Première levée de fonds associative.
                            </p>
                        </div>

                        <div class="timeline-item">
                            <span class="text-sm font-bold text-green-600">2026 - Aujourd'hui</span>
                            <p class="text-gray-700 mt-1">
                                Plus de 150 mentors actifs, 2500 heures de bénévolat, et une équipe de 12 bénévoles
                                permanents. Notre objectif : toucher 10 000 étudiants d'ici 2027.
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 bg-white p-6 rounded-xl shadow-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-quote-right text-green-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-700 italic">
                                    "StudyBuddy n'est pas juste une plateforme, c'est une communauté qui prouve
                                    que la solidarité étudiante peut changer des vies."
                                </p>
                                <p class="text-sm font-semibold text-gray-800 mt-2">
                                    — Thomas Martin, co-fondateur
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2" data-aos="fade-left">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all">
                                <div class="text-3xl mb-2">🎓</div>
                                <h4 class="font-bold text-gray-800">15+</h4>
                                <p class="text-xs text-gray-600">Universités partenaires</p>
                            </div>
                            <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all">
                                <div class="text-3xl mb-2">🌍</div>
                                <h4 class="font-bold text-gray-800">6</h4>
                                <p class="text-xs text-gray-600">Pays francophones</p>
                            </div>
                        </div>
                        <div class="space-y-4 mt-8">
                            <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all">
                                <div class="text-3xl mb-2">🤝</div>
                                <h4 class="font-bold text-gray-800">30+</h4>
                                <p class="text-xs text-gray-600">Partenaires associatifs</p>
                            </div>
                            <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all">
                                <div class="text-3xl mb-2">🏆</div>
                                <h4 class="font-bold text-gray-800">2</h4>
                                <p class="text-xs text-gray-600">Prix de l'innovation sociale</p>
                            </div>
                        </div>
                    </div>

                    <!-- Illustration symbolique -->
                    <div class="mt-8 bg-gradient-to-br from-green-600 to-blue-600 rounded-2xl p-8 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold mb-2">100%</p>
                                <p class="text-sm opacity-90">Bénévolat & gratuité</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold mb-2">0€</p>
                                <p class="text-sm opacity-90">Jamais de frais</p>
                            </div>
                            <div class="text-4xl">
                                <i class="fas fa-heart text-red-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- NOS VALEURS FONDAMENTALES -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Notre ADN</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                    Des valeurs qui nous guident
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Chaque décision, chaque fonctionnalité est pensée à travers le prisme de ces 5 valeurs
                    fondamentales.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Valeur 1 - Gratuité -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-euro-sign text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Gratuité absolue</h3>
                    <p class="text-gray-600">
                        Pas de frais cachés, pas de commission, pas d'abonnement. StudyBuddy est et restera
                        100% gratuit. Nous refusons tout modèle payant qui exclurait des étudiants.
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-semibold text-green-600 uppercase">Pilier fondateur</span>
                    </div>
                </div>

                <!-- Valeur 2 - Solidarité -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-hands-helping text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Solidarité</h3>
                    <p class="text-gray-600">
                        L'entraide est au cœur de notre projet. Nous croyons que chacun a quelque chose
                        à apporter et à recevoir. La réussite des uns nourrit celle des autres.
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-semibold text-blue-600 uppercase">Notre raison d'être</span>
                    </div>
                </div>

                <!-- Valeur 3 - Confiance -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Confiance</h3>
                    <p class="text-gray-600">
                        Tous nos mentors sont vérifiés. Nous construisons un environnement sûr où chacun
                        peut apprendre en toute sérénité, sans crainte d'arnaques ou de mauvaises expériences.
                    </p>
                </div>

                <!-- Valeur 4 - Excellence -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="400">
                    <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-star text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Excellence</h3>
                    <p class="text-gray-600">
                        Nous visons la qualité dans chaque session de mentorat. Notre système d'évaluation
                        et de badges encourage l'amélioration continue des mentors.
                    </p>
                </div>

                <!-- Valeur 5 - Accessibilité -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="500">
                    <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-universal-access text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Accessibilité</h3>
                    <p class="text-gray-600">
                        Notre plateforme est conçue pour être utilisable par tous, quel que soit le niveau
                        en informatique, le handicap ou les moyens techniques.
                    </p>
                </div>

                <!-- Valeur 6 - Innovation -->
                <div class="value-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="600">
                    <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-lightbulb text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Innovation sociale</h3>
                    <p class="text-gray-600">
                        Nous expérimentons constamment de nouvelles façons de faciliter l'entraide.
                        Visioconférence intégrée, badges, gamification : la technologie au service du lien humain.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- ÉQUIPE FONDATRICE ET MEMBRES CLÉS -->
    <!-- ========================================= 
    <section class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">L'équipe</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                    Des passionnés au service des étudiants
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Derrière StudyBuddy, une équipe 100% bénévole d'étudiants et de jeunes diplômés.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
               
    <div class="team-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="relative">
            <div class="h-64 bg-gradient-to-br from-green-400 to-green-600 flex items-end justify-center pb-4">
                <div
                    class="w-32 h-32 bg-white rounded-full border-4 border-white shadow-xl overflow-hidden flex items-center justify-center">
                    <i class="fas fa-user-graduate text-5xl text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="p-6 text-center">
            <h3 class="text-xl font-bold text-gray-800">Thomas Martin</h3>
            <p class="text-green-600 font-medium text-sm mb-2">Co-fondateur & CEO</p>
            <p class="text-gray-600 text-sm">
                M2 Mathématiques Appliquées, Sorbonne Université. Ancien mentor, aujourd'hui il coordonne
                l'équipe.
            </p>
            <div class="team-social mt-4 flex justify-center space-x-3">
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-green-100 transition-colors">
                    <i class="fab fa-linkedin-in text-gray-600"></i>
                </a>
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-green-100 transition-colors">
                    <i class="fab fa-twitter text-gray-600"></i>
                </a>
            </div>
        </div>
    </div>

  
    <div class="team-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="200">
        <div class="relative">
            <div class="h-64 bg-gradient-to-br from-blue-400 to-blue-600 flex items-end justify-center pb-4">
                <div
                    class="w-32 h-32 bg-white rounded-full border-4 border-white shadow-xl overflow-hidden flex items-center justify-center">
                    <i class="fas fa-laptop-code text-5xl text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="p-6 text-center">
            <h3 class="text-xl font-bold text-gray-800">Sophie Dubois</h3>
            <p class="text-blue-600 font-medium text-sm mb-2">Co-fondatrice & CTO</p>
            <p class="text-gray-600 text-sm">
                L3 Informatique, Université Paris Cité. Développe la plateforme et coordonne les
                contributeurs techniques.
            </p>
            <div class="team-social mt-4 flex justify-center space-x-3">
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-blue-100 transition-colors">
                    <i class="fab fa-github text-gray-600"></i>
                </a>
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-blue-100 transition-colors">
                    <i class="fab fa-linkedin-in text-gray-600"></i>
                </a>
            </div>
        </div>
    </div>

   
    <div class="team-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="300">
        <div class="relative">
            <div class="h-64 bg-gradient-to-br from-purple-400 to-purple-600 flex items-end justify-center pb-4">
                <div
                    class="w-32 h-32 bg-white rounded-full border-4 border-white shadow-xl overflow-hidden flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-5xl text-purple-600"></i>
                </div>
            </div>
        </div>
        <div class="p-6 text-center">
            <h3 class="text-xl font-bold text-gray-800">Lucas Petit</h3>
            <p class="text-purple-600 font-medium text-sm mb-2">Responsable Mentorat</p>
            <p class="text-gray-600 text-sm">
                M1 Économie, Dauphine. Vérifie les profils mentors et anime la communauté des bénévoles.
            </p>
            <div class="team-social mt-4 flex justify-center space-x-3">
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-purple-100 transition-colors">
                    <i class="fab fa-linkedin-in text-gray-600"></i>
                </a>
            </div>
        </div>
    </div>

   
    <div class="team-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="400">
        <div class="relative">
            <div class="h-64 bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-end justify-center pb-4">
                <div
                    class="w-32 h-32 bg-white rounded-full border-4 border-white shadow-xl overflow-hidden flex items-center justify-center">
                    <i class="fas fa-shield-alt text-5xl text-yellow-600"></i>
                </div>
            </div>
        </div>
        <div class="p-6 text-center">
            <h3 class="text-xl font-bold text-gray-800">Emma Roussel</h3>
            <p class="text-yellow-600 font-medium text-sm mb-2">Modération & Support</p>
            <p class="text-gray-600 text-sm">
                L2 Droit, Assas. Garantit le respect de la charte et accompagne les utilisateurs.
            </p>
            <div class="team-social mt-4 flex justify-center space-x-3">
                <a href="#"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-yellow-100 transition-colors">
                    <i class="fab fa-linkedin-in text-gray-600"></i>
                </a>
            </div>
        </div>
    </div>
    </div>

    
    <div class="mt-12 text-center" data-aos="fade-up">
        <p class="text-gray-600 mb-4">
            <i class="fas fa-users text-green-500 mr-2"></i>
            Et plus de 8 contributeurs réguliers • Designers, développeurs, community managers
        </p>
        <a href="#rejoindre" class="inline-flex items-center text-green-600 font-medium hover:text-green-700">
            <i class="fas fa-hand-peace mr-2"></i>
            Rejoindre l'équipe bénévole
            <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
    </div>
    </section>
    -->
    <!-- ========================================= -->
    <!-- TÉMOIGNAGES - IMPACT HUMAIN -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Témoignages</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                    Ce que disent nos étudiants
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Des histoires vraies, des parcours transformés.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Témoignage 1 -->
                <div class="bg-gray-50 rounded-2xl p-8 relative" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-quote-left absolute top-6 right-6 text-gray-300 text-4xl"></i>
                    <div class="flex items-center mb-4">
                        <div
                            class="w-14 h-14 bg-green-200 rounded-full flex items-center justify-center text-green-700 font-bold text-xl">
                            MJ
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-800">Marie-Jeanne</h4>
                            <p class="text-xs text-gray-500">L1 Droit, Yaounde 1</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">
                        "J'étais perdue en droit constitutionnel, au point d'envisager de me réorienter.
                        Grâce à Paul, mon mentor, j'ai non seulement réussi mon partiel, mais j'ai surtout
                        repris confiance en moi. StudyBuddy m'a sauvé mon année !"
                    </p>
                    <div class="mt-4 flex items-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <!-- Témoignage 2 -->
                <div class="bg-gray-50 rounded-2xl p-8 relative" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-quote-left absolute top-6 right-6 text-gray-300 text-4xl"></i>
                    <div class="flex items-center mb-4">
                        <div
                            class="w-14 h-14 bg-blue-200 rounded-full flex items-center justify-center text-blue-700 font-bold text-xl">
                            K
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-800">Karim</h4>
                            <p class="text-xs text-gray-500">M1 Informatique, Douala</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">
                        "Je suis mentor depuis 8 mois. C'est tellement gratifiant de voir mes 'élèves'
                        progresser ! J'ai moi-même amélioré ma pédagogie et ça m'aide dans mes stages.
                        On reçoit bien plus qu'on ne donne."
                    </p>
                    <div class="mt-4 flex items-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <!-- Témoignage 3 -->
                <div class="bg-gray-50 rounded-2xl p-8 relative" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-quote-left absolute top-6 right-6 text-gray-300 text-4xl"></i>
                    <div class="flex items-center mb-4">
                        <div
                            class="w-14 h-14 bg-purple-200 rounded-full flex items-center justify-center text-purple-700 font-bold text-xl">
                            C
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-800">Claire</h4>
                            <p class="text-xs text-gray-500">L2 Médecine, IUT FV</p>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">
                        "Étudiante en médecine, j'ai peu de temps mais j'adore aider en SVT.
                        StudyBuddy me permet de donner des sessions quand je peux, sans pression.
                        C'est flexible, bienveillant, et ça me fait du bien !"
                    </p>
                    <div class="mt-4 flex items-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Lien vers tous les avis -->
            <div class="text-center mt-8">
                <a href="#" class="inline-flex items-center text-gray-600 hover:text-green-600 transition-colors">
                    <span>Voir tous les témoignages</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- PARTENAIRES ET SOUTIENS -->
    <!-- =========================================
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-8" data-aos="fade-up">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Ils nous soutiennent</h3>
                <p class="text-gray-600">Merci à nos partenaires et universités</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 items-center justify-center"
                data-aos="fade-up">
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">Sorbonne</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">Paris Cité</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">Dauphine</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">Assas</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">ENS Lyon</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-center h-20">
                    <span class="text-gray-800 font-bold text-lg">Centrale</span>
                </div>
            </div>

            <div class="mt-8 text-center text-sm text-gray-500">
                <i class="fas fa-handshake mr-1"></i>
                Et 30 autres établissements partenaires
            </div>
        </div>
    </section>
 -->
    <!-- ========================================= -->
    <!-- ENGAGEMENTS ET TRANSPARENCE -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2" data-aos="fade-right">
                    <div class="bg-green-50 rounded-2xl p-8 border border-green-100">
                        <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Notre
                            engagement</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-2 mb-4">
                            Une transparence totale
                        </h3>

                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-check text-green-700 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Aucune donnée vendue</h4>
                                    <p class="text-sm text-gray-600">Nous ne commercialisons pas vos données. Point.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-check text-green-700 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Open source</h4>
                                    <p class="text-sm text-gray-600">Notre code est public, vérifiable et améliorable
                                        par tous sur GitHub.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-check text-green-700 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Rapports d'impact</h4>
                                    <p class="text-sm text-gray-600">Nous publions chaque année nos statistiques et
                                        comptes.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 bg-white p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Budget 2025</span>
                                <span class="text-sm text-gray-600">100% dons & subventions</span>
                            </div>
                            <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
                                <div class="w-3/4 h-2 bg-green-500 rounded-full"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>75% Développement</span>
                                <span>15% Hébergement</span>
                                <span>10% Communication</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2" data-aos="fade-left">
                    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-8 text-white">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-hand-holding-heart text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Vous voulez nous aider ?</h3>
                        </div>

                        <p class="text-gray-300 mb-6">
                            Plusieurs façons de contribuer, selon vos talents et votre disponibilité.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition-colors">
                                <i class="fas fa-chalkboard-teacher text-green-400 mb-2"></i>
                                <h4 class="font-bold text-white">Devenir mentor</h4>
                                <p class="text-xs text-gray-400">Partagez vos connaissances</p>
                            </div>
                            <div class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition-colors">
                                <i class="fas fa-code text-blue-400 mb-2"></i>
                                <h4 class="font-bold text-white">Contribuer au code</h4>
                                <p class="text-xs text-gray-400">Développeurs bienvenus</p>
                            </div>
                            <div class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition-colors">
                                <i class="fas fa-megaphone text-yellow-400 mb-2"></i>
                                <h4 class="font-bold text-white">Ambassadeur</h4>
                                <p class="text-xs text-gray-400">Promouvoir dans votre fac</p>
                            </div>
                            <div class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition-colors">
                                <i class="fas fa-euro-sign text-purple-400 mb-2"></i>
                                <h4 class="font-bold text-white">Faire un don</h4>
                                <p class="text-xs text-gray-400">Soutenir financièrement</p>
                            </div>
                        </div>

                        <a href="#rejoindre"
                            class="mt-6 inline-block w-full bg-green-500 text-white text-center py-3 rounded-lg font-bold hover:bg-green-600 transition-colors">
                            Je veux contribuer
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CONTACT & NEWSLETTER -->
    <!-- ========================================= -->
    <section id="contact" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10" data-aos="fade-up">
                    <span class="text-green-600 font-semibold text-sm uppercase tracking-wider">Restons en
                        contact</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-4">
                        Une question ? Une idée ?
                    </h2>
                    <p class="text-xl text-gray-600">
                        Notre équipe est à votre écoute.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up">
                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-green-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Email</h3>
                        <p class="text-sm text-gray-600 mb-3">Réponse sous 24h</p>
                        <a href="mailto:contact@studybuddy.com" class="text-green-600 font-medium hover:underline">
                            contact@studybuddy.com
                        </a>
                    </div>

                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-comment-dots text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Chat en direct</h3>
                        <p class="text-sm text-gray-600 mb-3">Lun-Ven, 9h-18h</p>
                        <a href="#" class="text-blue-600 font-medium hover:underline">
                            Démarrer
                        </a>
                    </div>

                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                        <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-hashtag text-purple-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Réseaux</h3>
                        <p class="text-sm text-gray-600 mb-3">Suivez notre actu</p>
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-gray-600 hover:text-green-600">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-600 hover:text-green-600">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="text-gray-600 hover:text-green-600">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="mt-10 bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-8 text-white"
                    data-aos="zoom-in">
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="mb-6 md:mb-0 md:mr-6">
                            <h3 class="text-2xl font-bold mb-2">Ne manquez rien !</h3>
                            <p class="text-green-100">
                                Recevez nos actualités et nouvelles fonctionnalités.
                            </p>
                        </div>
                        <form class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                            <input type="email" placeholder="Votre email"
                                class="px-5 py-3 rounded-lg text-gray-900 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit"
                                class="bg-white text-green-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors whitespace-nowrap">
                                <i class="fas fa-paper-plane mr-2"></i>
                                S'abonner
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- FOOTER -->
    <!-- ========================================= -->
    <?php include 'partials/footer.php'; ?>


    <!-- ========================================= -->
    <!-- SCRIPTS -->
    <!-- ========================================= -->
    <script>
    // Initialisation AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });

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

        // Animation des compteurs
        function animateNumbers() {
            $('.stats-counter').each(function() {
                var $this = $(this);
                var countTo = parseInt($this.text().replace(/[^0-9]/g, ''));

                $({
                    count: 0
                }).animate({
                    count: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        var num = Math.floor(this.count);
                        $this.text('+' + num.toLocaleString('fr-FR'));
                    },
                    complete: function() {
                        var num = this.count;
                        $this.text('+' + num.toLocaleString('fr-FR'));
                    }
                });
            });
        }

        // Déclencher l'animation quand la section est visible
        var statsVisible = false;
        $(window).scroll(function() {
            var statsSection = $('.stats-counter').first();
            if (statsSection.length && !statsVisible) {
                var scrollPos = $(window).scrollTop() + $(window).height();
                var sectionPos = statsSection.offset().top;

                if (scrollPos > sectionPos + 100) {
                    animateNumbers();
                    statsVisible = true;
                }
            }
        });

        // Génération des particules
        function createParticles() {
            var particlesContainer = document.getElementById('particles');
            if (particlesContainer) {
                for (var i = 0; i < 50; i++) {
                    var particle = document.createElement('div');
                    particle.className = 'particle';
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.top = Math.random() * 100 + '%';
                    particle.style.animation = 'float ' + (Math.random() * 10 + 10) + 's linear infinite';
                    particle.style.animationDelay = Math.random() * 5 + 's';
                    particle.style.width = Math.random() * 6 + 2 + 'px';
                    particle.style.height = particle.style.width;
                    particle.style.opacity = Math.random() * 0.3 + 0.1;
                    particlesContainer.appendChild(particle);
                }
            }
        }
        createParticles();

        // Animation float
        $('<style>')
            .prop('type', 'text/css')
            .html(
                '@keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }'
            )
            .appendTo('head');
    });
    </script>
</body>

</html>