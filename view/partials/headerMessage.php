<?php 
require_once '../../model/headerMentor.php';
?>

<!DOCTYPE html>
<html lang="fr" class="h-full <?php echo $theme_class; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="StudyBuddy - Plateforme d'entraide étudiante gratuite pour mentor">
    <title>StudyBuddy - Plateforme d'Entraide Étudiante</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            900: '#064e3b',
                        }
                    },
                    screens: {
                        'xs': '375px',
                        'sm': '640px',
                        'md': '768px',
                        'lg': '1024px',
                        'xl': '1280px',
                        '2xl': '1536px',
                    },
                    fontSize: {
                        'xxs': '0.625rem', // 10px
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Styles responsives globaux */
        html {
            -webkit-text-size-adjust: 100%; /* Prévenir ajustement automatique iOS */
            text-size-adjust: 100%;
        }
        
        body {
            min-height: 100vh;
            min-height: -webkit-fill-available; /* Pour Safari mobile */
        }
        
        /* Optimisations pour mobile */
        @media (max-width: 768px) {
            html {
                font-size: 15px; /* Base légèrement plus petite pour mobile */
            }
            
            /* Prévention des débordements horizontaux */
            img, video, iframe, table {
                max-width: 100%;
                height: auto;
            }
        }
        
        @media (max-width: 640px) {
            html {
                font-size: 14px;
            }
        }
        
        @media (max-width: 480px) {
            html {
                font-size: 13px;
            }
        }
        
        /* Support tactiles amélioré */
        @media (hover: none) and (pointer: coarse) {
            button, 
            a:not([class*="btn"]), 
            [role="button"],
            .clickable {
                min-height: 44px;
                min-width: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            /* Meilleure expérience de scrolling sur iOS */
            * {
                -webkit-overflow-scrolling: touch;
            }
        }
        
        /* Prévention du zoom sur les inputs mobiles */
        @media (max-width: 768px) {
            input[type="text"],
            input[type="email"],
            input[type="password"],
            input[type="number"],
            input[type="tel"],
            input[type="date"],
            input[type="time"],
            input[type="search"],
            select,
            textarea {
                font-size: 16px !important;
            }
        }
        
        /* Support orientation paysage */
        @media (max-height: 480px) and (orientation: landscape) {
            .landscape-optimized {
                padding-top: 8px !important;
                padding-bottom: 8px !important;
            }
            
            .landscape-hide {
                display: none !important;
            }
        }
        
        /* Optimisations pour les très petits écrans */
        @media (max-width: 320px) {
            .xs-optimized {
                padding-left: 8px !important;
                padding-right: 8px !important;
            }
            
            .xs-text-sm {
                font-size: 0.75rem !important; /* 12px */
            }
            
            .xs-hidden {
                display: none !important;
            }
        }
        
        /* Support dark mode optimisé */
        @media (prefers-color-scheme: dark) {
            .dark-scheme-fallback {
                background-color: #1f2937;
                color: #f9fafb;
            }
        }
        
        /* Animations optimisées pour mobile */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* Fix pour iOS Safari 100vh */
        @supports (-webkit-touch-callout: none) {
            .min-h-screen {
                min-height: -webkit-fill-available;
            }
        }
        
        /* Prévention du débordement horizontal */
        .overflow-x-fix {
            overflow-x: hidden;
            width: 100%;
            max-width: 100%;
        }
        
        /* Classes utilitaires responsive */
        .responsive-container {
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        @media (min-width: 640px) {
            .responsive-container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .responsive-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        
        @media (min-width: 1280px) {
            .responsive-container {
                max-width: 1280px;
            }
        }
    </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- FullCalendar -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

    <!-- OneSignal SDK -->
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "e6ccf1c3-e869-4e5a-8a56-d9378c52bfd3",
            });
        });
        
        // Définir l'ID utilisateur pour le tracker de session
        window.userId = <?php echo $_SESSION['user_id'] ?? 'null'; ?>;
        
        // Détection d'appareil et fonctionnalités
        window.deviceInfo = {
            isMobile: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
            isTablet: /iPad|Android(?!.*Mobile)|Tablet|Silk/i.test(navigator.userAgent),
            isTouch: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
            isIOS: /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream,
            isAndroid: /Android/.test(navigator.userAgent),
            isSafari: /^((?!chrome|android).)*safari/i.test(navigator.userAgent),
            prefersReducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            prefersDark: window.matchMedia('(prefers-color-scheme: dark)').matches,
            screenWidth: window.screen.width,
            screenHeight: window.screen.height,
            viewportWidth: window.innerWidth,
            viewportHeight: window.innerHeight
        };
        
        // Classes responsives dynamiques
        function getResponsiveClasses(type = 'all') {
            const classes = {
                'container': 'px-3 xs:px-4 sm:px-5 md:px-6 lg:px-8',
                'text': {
                    'title': 'text-lg xs:text-xl sm:text-2xl md:text-3xl',
                    'subtitle': 'text-sm xs:text-base sm:text-lg md:text-xl',
                    'body': 'text-xs xs:text-sm sm:text-base',
                    'small': 'text-xxs xs:text-xs sm:text-sm',
                    'tiny': 'text-[10px] xs:text-xxs sm:text-xs'
                },
                'spacing': {
                    'p': 'p-2 xs:p-3 sm:p-4 md:p-6',
                    'py': 'py-2 xs:py-3 sm:py-4 md:py-6',
                    'px': 'px-2 xs:px-3 sm:px-4 md:px-6',
                    'm': 'm-1 xs:m-2 sm:m-3 md:m-4',
                    'gap': 'gap-1 xs:gap-2 sm:gap-3 md:gap-4 lg:gap-6',
                    'spaceX': 'space-x-1 xs:space-x-2 sm:space-x-3 md:space-x-4',
                    'spaceY': 'space-y-1 xs:space-y-2 sm:space-y-3 md:space-y-4'
                },
                'buttons': {
                    'base': 'px-2 py-1 xs:px-3 xs:py-1.5 sm:px-4 sm:py-2',
                    'text': 'text-xs xs:text-sm sm:text-base',
                    'icon': 'text-sm xs:text-base sm:text-lg',
                    'mobile': deviceInfo.isTouch ? 'min-h-[44px] min-w-[44px]' : ''
                },
                'images': {
                    'avatar': 'w-6 h-6 xs:w-8 xs:h-8 sm:w-10 sm:h-10 md:w-12 md:h-12',
                    'icon': 'w-4 h-4 xs:w-5 xs:h-5 sm:w-6 sm:h-6',
                    'logo': 'w-8 h-8 xs:w-10 xs:h-10 sm:w-12 sm:h-12'
                },
                'layout': {
                    'gridCols': {
                        '1': 'grid-cols-1',
                        '2': 'grid-cols-1 xs:grid-cols-2',
                        '3': 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
                        '4': 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
                        'responsive': 'grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5'
                    },
                    'flexDirection': {
                        'col': 'flex-col',
                        'row': 'flex-row',
                        'responsive': 'flex-col xs:flex-row'
                    }
                }
            };
            
            return type === 'all' ? classes : (classes[type] || {});
        }
        
        // Appliquer des optimisations en fonction de l'appareil
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            const html = document.documentElement;
            
            // Ajouter des classes en fonction du type d'appareil
            if (deviceInfo.isMobile) {
                body.classList.add('is-mobile');
                if (deviceInfo.isTouch) {
                    body.classList.add('touch-device');
                }
            }
            
            if (deviceInfo.isTablet) {
                body.classList.add('is-tablet');
            }
            
            if (deviceInfo.isIOS) {
                body.classList.add('ios-device');
                // Corrections spécifiques iOS
                html.style.setProperty('--ios-safe-area-inset-bottom', 'env(safe-area-inset-bottom)');
            }
            
            if (deviceInfo.isAndroid) {
                body.classList.add('android-device');
            }
            
            if (deviceInfo.prefersReducedMotion) {
                body.classList.add('reduced-motion');
            }
            
            if (deviceInfo.prefersDark && !body.classList.contains('dark')) {
                body.classList.add('dark-scheme-fallback');
            }
            
            // Optimiser pour les appareils à faible RAM
            if (deviceInfo.isMobile && deviceInfo.screenWidth <= 480) {
                body.classList.add('low-memory-device');
            }
            
            // Détecter l'orientation initiale
            const orientation = window.matchMedia("(orientation: portrait)");
            if (orientation.matches) {
                body.classList.add('portrait');
            } else {
                body.classList.add('landscape');
            }
            
            // Gestion du changement d'orientation
            orientation.addListener(function(mql) {
                if (mql.matches) {
                    body.classList.remove('landscape');
                    body.classList.add('portrait');
                } else {
                    body.classList.remove('portrait');
                    body.classList.add('landscape');
                }
            });
            
            // Prévenir le zoom sur les inputs en focus sur mobile
            if (deviceInfo.isMobile) {
                let viewport = document.querySelector('meta[name="viewport"]');
                window.addEventListener('focusin', function() {
                    if (viewport) {
                        viewport.setAttribute('content', 'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no');
                    }
                });
                
                window.addEventListener('focusout', function() {
                    if (viewport) {
                        viewport.setAttribute('content', 'width=device-width, initial-scale=1.0, maximum-scale=5.0');
                    }
                });
            }
        });
        
        // Fonction utilitaire pour les médias queries
        function responsiveBreakpoint(breakpoint) {
            const breakpoints = {
                'xs': 375,
                'sm': 640,
                'md': 768,
                'lg': 1024,
                'xl': 1280,
                '2xl': 1536
            };
            
            return window.innerWidth >= (breakpoints[breakpoint] || breakpoint);
        }
        
        // Exposer les utilitaires globalement
        window.responsiveUtils = {
            deviceInfo,
            getResponsiveClasses,
            responsiveBreakpoint
        };
    </script>
</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 flex flex-col transition-colors duration-300 min-h-screen landscape-optimized xs-optimized overflow-x-fix">