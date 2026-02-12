<?php
// view/blog.php
// Blog - Actualités, conseils et histoires de la communauté StudyBuddy
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    /* Styles personnalisés */
    .hero-blog {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #2D3B4F 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-blog::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0iYSIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoMzApIj48cGF0aCBkPSJNMzAgMzBhMjAgMjAgMCAwIDEgMjAgMjAgMjAgMjAgMCAwIDEtMjAgMjAgMjAgMjAgMCAwIDEtMjAtMjAgMjAgMjAgMCAwIDEgMjAtMjB6IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDMiLz48L3BhdHRlcm4+PC9kZWZzPjxwYXRoIGQ9Ik0wIDBoNjAwdjYwMEgweiIgZmlsbD0idXJsKCNhKSIvPjwvc3ZnPg==');
        opacity: 0.2;
    }

    .blog-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(229, 231, 235, 0.5);
    }

    .blog-card:hover {
        transform: translateY(-8px);
        border-color: #10b981;
        box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.25);
    }

    .blog-card:hover .blog-image img {
        transform: scale(1.1);
    }

    .blog-image {
        overflow: hidden;
        position: relative;
    }

    .blog-image img {
        transition: transform 0.6s ease;
    }

    .blog-category {
        position: absolute;
        top: 1rem;
        left: 1rem;
        z-index: 10;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .category-actualite {
        background: #3b82f6;
        color: white;
    }

    .category-conseil {
        background: #10b981;
        color: white;
    }

    .category-temoignage {
        background: #8b5cf6;
        color: white;
    }

    .category-evenement {
        background: #f59e0b;
        color: white;
    }

    .category-innovation {
        background: #ec4899;
        color: white;
    }

    .featured-post {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        border: 2px solid transparent;
        transition: all 0.4s ease;
    }

    .featured-post:hover {
        border-color: #10b981;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
    }

    .pagination-item {
        transition: all 0.3s ease;
    }

    .pagination-item.active {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }

    .mobile-menu {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .mobile-menu.open {
        transform: translateX(0);
    }

    .newsletter-input {
        transition: all 0.3s ease;
    }

    .newsletter-input:focus {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
    }

    .author-avatar {
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .author-avatar:hover {
        border-color: #10b981;
        transform: scale(1.1);
    }

    .tag {
        transition: all 0.2s ease;
    }

    .tag:hover {
        background: #10b981;
        color: white;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    .trending-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    .loading-skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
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
                        <span
                            class="hidden sm:inline ml-2 px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full">
                            Blog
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
                    <a href="blog" class="text-green-600 font-medium border-b-2 border-green-500 pb-1">
                        Blog
                    </a>
                    <a href="contact" class="text-gray-600 hover:text-green-600 font-medium transition-colors">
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
                        <a href="blog" class="block py-2 text-green-600 font-medium bg-green-50 -mx-2 px-2 rounded-lg">
                            <i class="fas fa-newspaper w-6 text-green-600"></i>
                            Blog
                        </a>
                        <a href="contact" class="block py-2 text-gray-600 hover:text-green-600 font-medium">
                            <i class="fas fa-envelope w-6 text-orange-500"></i>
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
    <!-- HERO SECTION - BLOG -->
    <!-- ========================================= -->
    <section class="hero-blog text-white py-20 md:py-28 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-6 py-2 mb-6">
                    <i class="fas fa-newspaper text-green-300 mr-2"></i>
                    <span class="font-medium">Le blog StudyBuddy - Actualités, conseils & histoires</span>
                </div>

                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Au cœur de
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-blue-300">
                        l'entraide étudiante
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-2xl mx-auto">
                    Découvrez nos articles, conseils pour réussir vos études, et les histoires inspirantes de notre
                    communauté.
                </p>

                <!-- Barre de recherche -->
                <div class="max-w-xl mx-auto">
                    <div class="flex items-center bg-white rounded-full p-1 shadow-2xl">
                        <input type="text" placeholder="Rechercher un article, une thématique..."
                            class="flex-1 px-6 py-4 rounded-full text-gray-900 focus:outline-none">
                        <button
                            class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-full hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105 font-medium">
                            <i class="fas fa-search mr-2"></i>
                            Rechercher
                        </button>
                    </div>
                </div>

                <!-- Tags populaires -->
                <div class="flex flex-wrap justify-center gap-2 mt-8">
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Méthodologie
                    </span>
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Examens
                    </span>
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Orientation
                    </span>
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Mentorat
                    </span>
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Témoignages
                    </span>
                    <span
                        class="px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-sm hover:bg-white/20 transition-colors cursor-pointer">
                        #Bien-être
                    </span>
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
    <!-- FILTRES ET CATÉGORIES -->
    <!-- ========================================= -->
    <section class="py-8 bg-white border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <!-- Catégories -->
                <div class="flex flex-wrap gap-2 mb-4 md:mb-0">
                    <button
                        class="px-5 py-2 bg-green-500 text-white rounded-full text-sm font-medium hover:bg-green-600 transition-colors">
                        Tous les articles
                    </button>
                    <button
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                        Actualités
                    </button>
                    <button
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                        Conseils
                    </button>
                    <button
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                        Témoignages
                    </button>
                    <button
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                        Événements
                    </button>
                </div>

                <!-- Tri -->
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">Trier par :</span>
                    <select
                        class="px-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option>Plus récents</option>
                        <option>Plus anciens</option>
                        <option>Plus lus</option>
                        <option>Mieux notés</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- ARTICLE À LA UNE -->
    <!-- ========================================= -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></span>
                        <h2 class="text-2xl font-bold text-gray-800">À la une</h2>
                    </div>
                    <span class="px-3 py-1 bg-red-100 text-red-600 text-xs rounded-full font-semibold trending-pulse">
                        🔥 Tendances
                    </span>
                </div>

                <!-- Article featured -->
                <div class="featured-post rounded-3xl overflow-hidden p-6 md:p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                        <div class="order-2 lg:order-1">
                            <div class="flex items-center space-x-2 mb-4">
                                <span class="px-3 py-1 bg-blue-500 text-white text-xs rounded-full">Actualité</span>
                                <span class="text-sm text-gray-500">• 12 févr. 2026</span>
                                <span class="text-sm text-yellow-500">⭐ 4.8 (234 lectures)</span>
                            </div>

                            <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight">
                                StudyBuddy dépasse les 10 000 étudiants accompagnés !
                            </h3>

                            <p class="text-gray-600 mb-6 text-lg">
                                Une étape majeure pour notre communauté d'entraide. Découvrez notre impact,
                                les nouveaux partenariats universitaires et ce que cette croissance signifie pour vous.
                            </p>

                            <div class="flex items-center mb-6">
                                <div class="flex items-center mr-6">
                                    <div
                                        class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        TM
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">Thomas Martin</p>
                                        <p class="text-xs text-gray-500">Co-fondateur & CEO</p>
                                    </div>
                                </div>
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-clock mr-2"></i>
                                    <span class="text-sm">5 min de lecture</span>
                                </div>
                            </div>

                            <a href="#"
                                class="inline-flex items-center bg-green-500 text-white px-8 py-4 rounded-xl font-bold hover:bg-green-600 transition-colors shadow-lg group">
                                Lire l'article
                                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>

                        <div class="order-1 lg:order-2">
                            <div class="relative">
                                <div
                                    class="absolute -top-6 -right-6 w-32 h-32 bg-green-500 rounded-full opacity-10 animate-pulse">
                                </div>
                                <div
                                    class="absolute -bottom-6 -left-6 w-32 h-32 bg-blue-500 rounded-full opacity-10 animate-pulse">
                                </div>
                                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format"
                                    alt="Étudiants qui étudient ensemble"
                                    class="rounded-2xl shadow-2xl relative z-10 w-full h-auto object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- ARTICLES RÉCENTS -->
    <!-- ========================================= -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                            Articles récents
                        </h2>
                        <p class="text-gray-600">
                            Découvrez les dernières publications de notre communauté.
                        </p>
                    </div>
                    <a href="#" class="text-green-600 font-medium hover:text-green-700 flex items-center">
                        Voir tout
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Article 1 -->
                    <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-sm">
                        <div class="blog-image relative h-48">
                            <span class="blog-category category-conseil">Conseil</span>
                            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600&auto=format"
                                alt="Méthodologie" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-xs text-gray-500 mb-3">
                                <span>19 janv. 2026</span>
                                <span class="mx-2">•</span>
                                <span>6 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 hover:text-green-600 transition-colors">
                                <a href="#">
                                    10 techniques de mémorisation rapide pour réviser efficacement
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                Découvrez les méthodes de mnémotechnique et d'apprentissage accéléré utilisées par les
                                meilleurs étudiants.
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-user text-gray-600 text-xs"></i>
                                    </div>
                                    <span class="text-xs font-medium text-gray-700">Sophie Dubois</span>
                                </div>
                                <div class="flex items-center text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span class="text-xs text-gray-600 ml-1">4.7</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Article 2 -->
                    <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-sm">
                        <div class="blog-image relative h-48">
                            <span class="blog-category category-temoignage">Témoignage</span>
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&auto=format"
                                alt="Témoignage mentor" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-xs text-gray-500 mb-3">
                                <span>15 janv. 2026</span>
                                <span class="mx-2">•</span>
                                <span>8 min de lecture</span>
                                <span
                                    class="ml-2 px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">Nouveau</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 hover:text-green-600 transition-colors">
                                <a href="#">
                                    "J'ai aidé 30 étudiants en maths et ça a changé ma vie" - Thomas
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                Ancien élève en difficulté, Thomas est devenu l'un des mentors les plus appréciés. Il
                                partage son parcours.
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div
                                        class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-chalkboard-teacher text-green-600 text-xs"></i>
                                    </div>
                                    <span class="text-xs font-medium text-gray-700">Thomas Martin</span>
                                </div>
                                <div class="flex items-center text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="text-xs text-gray-600 ml-1">5.0</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Article 3 -->
                    <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-sm">
                        <div class="blog-image relative h-48">
                            <span class="blog-category category-evenement">Événement</span>
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&auto=format"
                                alt="Conférence" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-xs text-gray-500 mb-3">
                                <span>10 janv. 2026</span>
                                <span class="mx-2">•</span>
                                <span>3 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 hover:text-green-600 transition-colors">
                                <a href="#">
                                    Hackathon StudyBuddy 2026 : 48h pour innover dans l'éducation
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                Inscriptions ouvertes ! Rejoignez-nous les 15-16 mars pour créer les outils de demain.
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-200 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-calendar-alt text-blue-600 text-xs"></i>
                                    </div>
                                    <span class="text-xs font-medium text-gray-700">Équipe Events</span>
                                </div>
                                <span class="px-2 py-1 bg-orange-100 text-orange-700 text-xs rounded-full">
                                    📅 15-16 mars
                                </span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- ARTICLES POPULAIRES + SIDEBAR -->
    <!-- ========================================= -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Grille principale - 2 colonnes -->
                    <div class="lg:col-span-2">
                        <div class="flex items-center mb-6">
                            <i class="fas fa-fire text-orange-500 text-2xl mr-3"></i>
                            <h2 class="text-2xl font-bold text-gray-800">Les plus populaires</h2>
                        </div>

                        <div class="space-y-6">
                            <!-- Article populaire 1 -->
                            <div
                                class="flex flex-col sm:flex-row gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                <div class="sm:w-1/3">
                                    <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=400&auto=format"
                                        alt="Étudiant qui étudie" class="w-full h-32 object-cover rounded-lg">
                                </div>
                                <div class="sm:w-2/3">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded-full">Innovation</span>
                                        <span class="text-xs text-gray-500">• 45k lectures</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-green-600">
                                        <a href="#">Comment l'IA peut-elle aider (sans remplacer) les étudiants ?</a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-2">
                                        Outils, limites et bonnes pratiques pour utiliser l'intelligence artificielle
                                        dans vos études.
                                    </p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">Par Lucas Petit</span>
                                        <span class="text-xs text-green-600 font-medium">4.9/5 (189 avis)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Article populaire 2 -->
                            <div
                                class="flex flex-col sm:flex-row gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                <div class="sm:w-1/3">
                                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&auto=format"
                                        alt="Bibliothèque" class="w-full h-32 object-cover rounded-lg">
                                </div>
                                <div class="sm:w-2/3">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">Méthodologie</span>
                                        <span class="text-xs text-gray-500">• 32k lectures</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-green-600">
                                        <a href="#">Les 7 habitudes des étudiants qui réussissent (sans sacrifier leur
                                            sommeil)</a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-2">
                                        Organisation, discipline et équilibre : les secrets d'une réussite durable.
                                    </p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">Par Emma Roussel</span>
                                        <span class="text-xs text-green-600 font-medium">4.8/5 (256 avis)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Article populaire 3 -->
                            <div
                                class="flex flex-col sm:flex-row gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                <div class="sm:w-1/3">
                                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=400&auto=format"
                                        alt="Stress examens" class="w-full h-32 object-cover rounded-lg">
                                </div>
                                <div class="sm:w-2/3">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full">Bien-être</span>
                                        <span class="text-xs text-gray-500">• 28k lectures</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-green-600">
                                        <a href="#">Gérer son stress avant les partiels : techniques de respiration et
                                            mindfulness</a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-2">
                                        Exercices simples et efficaces pour aborder sereinement vos examens.
                                    </p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">Par Claire Moreau</span>
                                        <span class="text-xs text-green-600 font-medium">4.9/5 (312 avis)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bouton charger plus -->
                        <div class="mt-8 text-center">
                            <button
                                class="inline-flex items-center px-6 py-3 border border-green-500 text-green-600 rounded-lg hover:bg-green-50 transition-colors font-medium">
                                <i class="fas fa-spinner mr-2"></i>
                                Charger plus d'articles
                            </button>
                        </div>
                    </div>

                    <!-- Sidebar droite -->
                    <div class="lg:col-span-1">
                        <!-- Newsletter -->
                        <div class="bg-gradient-to-br from-green-600 to-blue-600 rounded-2xl p-6 text-white mb-6">
                            <div class="text-center mb-4">
                                <i class="fas fa-envelope-open-text text-4xl mb-3"></i>
                                <h3 class="text-xl font-bold mb-2">Newsletter</h3>
                                <p class="text-sm text-green-100">
                                    Recevez nos meilleurs articles chaque semaine.
                                </p>
                            </div>
                            <form class="space-y-3">
                                <input type="email" placeholder="Votre email"
                                    class="w-full px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                                <button
                                    class="w-full bg-white text-green-700 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors">
                                    S'abonner
                                </button>
                            </form>
                            <p class="text-xs text-green-200 mt-3 text-center">
                                Désinscription à tout moment. Gratuit.
                            </p>
                        </div>

                        <!-- Catégories -->
                        <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-folder text-green-500 mr-2"></i>
                                Catégories
                            </h3>
                            <div class="space-y-2">
                                <div
                                    class="flex justify-between items-center p-2 hover:bg-white rounded-lg transition-colors">
                                    <span class="text-gray-700">📰 Actualités</span>
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">12</span>
                                </div>
                                <div
                                    class="flex justify-between items-center p-2 hover:bg-white rounded-lg transition-colors">
                                    <span class="text-gray-700">💡 Conseils</span>
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">24</span>
                                </div>
                                <div
                                    class="flex justify-between items-center p-2 hover:bg-white rounded-lg transition-colors">
                                    <span class="text-gray-700">❤️ Témoignages</span>
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">18</span>
                                </div>
                                <div
                                    class="flex justify-between items-center p-2 hover:bg-white rounded-lg transition-colors">
                                    <span class="text-gray-700">🎓 Mentorat</span>
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">15</span>
                                </div>
                                <div
                                    class="flex justify-between items-center p-2 hover:bg-white rounded-lg transition-colors">
                                    <span class="text-gray-700">🧠 Psychologie</span>
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">9</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tags populaires -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-tags text-green-500 mr-2"></i>
                                Tags populaires
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Révisions</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Examens</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Stress</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Organisation</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Mémoire</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Maths</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Français</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#IA</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Orientation</span>
                                <span
                                    class="tag px-3 py-1 bg-white rounded-full text-sm text-gray-700 cursor-pointer">#Stages</span>
                            </div>
                        </div>

                        <!-- Article sponsorisé / Partenaire -->
                        <div
                            class="mt-6 bg-gradient-to-br from-yellow-50 to-orange-50 border border-yellow-200 rounded-2xl p-5">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-star text-yellow-500 mr-2"></i>
                                <span class="text-xs font-semibold text-yellow-700 uppercase">Partenaire</span>
                            </div>
                            <h4 class="font-bold text-gray-800 mb-2">Webinaire gratuit</h4>
                            <p class="text-sm text-gray-600 mb-3">
                                "Réussir sa L1 sans se perdre" - 25 février à 18h
                            </p>
                            <a href="#" class="text-sm text-green-600 font-medium hover:underline flex items-center">
                                Je m'inscris
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- TÉMOIGNAGES BLOG -->
    <!-- ========================================= -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                    Ce que nos lecteurs en pensent
                </h2>
                <p class="text-gray-600">
                    Des milliers d'étudiants nous lisent chaque mois.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-sm mb-4 italic">
                        "Les articles sur les méthodes de révision m'ont vraiment aidée. J'ai gagné 3 points de moyenne
                        ce semestre !"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-200 rounded-full flex items-center justify-center mr-3">
                            <span class="font-bold text-green-700">MJ</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Marie-Jeanne</p>
                            <p class="text-xs text-gray-500">L1 Droit</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-sm mb-4 italic">
                        "Je suis mentor et je partage systématiquement les articles du blog avec mes étudiants. Une mine
                        d'or !"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center mr-3">
                            <span class="font-bold text-blue-700">AL</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Antoine L.</p>
                            <p class="text-xs text-gray-500">Mentor en Maths</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-sm mb-4 italic">
                        "Le témoignage de Thomas m'a donné envie de devenir mentor. Maintenant, j'accompagne 5 étudiants
                        !"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center mr-3">
                            <span class="font-bold text-purple-700">CL</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Clara L.</p>
                            <p class="text-xs text-gray-500">M2 Info</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- NEWSLETTER BLOG -->
    <!-- ========================================= -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div
                    class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-3xl p-10 text-white text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-green-500 opacity-10 rounded-full -mt-20 -mr-20">
                    </div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500 opacity-10 rounded-full -mb-20 -ml-20">
                    </div>

                    <div class="relative z-10">
                        <i class="fas fa-bolt text-yellow-400 text-5xl mb-4"></i>
                        <h3 class="text-3xl font-bold mb-4">Ne manquez aucun article</h3>
                        <p class="text-gray-300 mb-8 max-w-lg mx-auto">
                            Recevez chaque semaine les meilleurs conseils, actualités et témoignages directement dans
                            votre boîte mail.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
                            <input type="email" placeholder="Votre adresse email"
                                class="flex-1 px-6 py-4 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 newsletter-input">
                            <button
                                class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-xl font-bold hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105 whitespace-nowrap">
                                S'abonner
                            </button>
                        </div>

                        <p class="text-xs text-gray-400 mt-4">
                            📚 +3 000 abonnés • 1 email/semaine • Désinscription 1 clic
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- PAGINATION -->
    <!-- ========================================= -->
    <section class="py-8 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-center">
                <nav class="flex items-center space-x-2" aria-label="Pagination">
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-500 text-white font-medium pagination-item active">
                        1
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors pagination-item">
                        2
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors pagination-item">
                        3
                    </a>
                    <span class="px-2 text-gray-500">...</span>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors pagination-item">
                        8
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </nav>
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
                    </div>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Blog</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Derniers articles</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Tendances</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Témoignages</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Devenir auteur</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Ressources</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="documentation" class="hover:text-white transition-colors">Guide étudiant</a>
                        </li>
                        <li><a href="#" class="hover:text-white transition-colors">Guide mentor</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="contact" class="hover:text-white transition-colors">Contact</a></li>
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
                <p>&copy; 2024-2026 StudyBuddy Blog - Tous droits réservés.</p>
                <p class="mt-2 text-xs">
                    ISSN 2823-4567 - Publication mensuelle de l'association StudyBuddy.
                </p>
            </div>
        </div>
    </footer>

    <!-- ========================================= -->
    <!-- SCRIPTS -->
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

        // Simulation de chargement pour "Charger plus"
        $('.fa-spinner').parent().click(function() {
            const btn = $(this);
            btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> Chargement...');

            setTimeout(() => {
                btn.html('<i class="fas fa-check mr-2"></i> Plus d\'articles chargés !');
                setTimeout(() => {
                    btn.html(
                        '<i class="fas fa-spinner mr-2"></i> Charger plus d\'articles'
                    );
                }, 2000);
            }, 1500);
        });

        // Animation au scroll
        function animateOnScroll() {
            $('.blog-card').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('scale-[1.02]').removeClass('scale-100');
                } else {
                    $(this).removeClass('scale-[1.02]').addClass('scale-100');
                }
            });
        }

        $(window).on('scroll', animateOnScroll);

        // Newsletter simulation
        $('.newsletter-input').parent().submit(function(e) {
            e.preventDefault();
            const input = $(this).find('input[type="email"]');
            const btn = $(this).find('button');

            if (input.val().includes('@') && input.val().includes('.')) {
                btn.html('<i class="fas fa-check mr-2"></i> Abonné !');
                btn.removeClass('from-green-500 to-green-600').addClass('from-green-600 to-green-700');
                input.val('');

                setTimeout(() => {
                    btn.html('S\'abonner');
                    btn.removeClass('from-green-600 to-green-700').addClass(
                        'from-green-500 to-green-600');
                }, 3000);
            } else {
                alert('Veuillez entrer une adresse email valide.');
            }
        });
    });
    </script>
</body>

</html>