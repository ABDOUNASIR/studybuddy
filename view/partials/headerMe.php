<?php 
require_once '../model/headerMe.php';
?>

<!DOCTYPE html>
<html lang="fr" class="h-full <?php echo $theme_class; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="StudyBuddy - Plateforme d'entraide étudiante gratuite">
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
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Styles responsives globaux */
        @media (max-width: 768px) {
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
            a, 
            .clickable {
                min-height: 44px;
                min-width: 44px;
            }
            
            input[type="text"],
            input[type="email"],
            input[type="password"],
            select,
            textarea {
                font-size: 16px !important;
            }
        }
        
        /* Support orientation paysage */
        @media (max-height: 480px) and (orientation: landscape) {
            .landscape-optimized {
                padding-top: 8px;
                padding-bottom: 8px;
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
            select,
            textarea {
                font-size: 16px !important;
            }
        }
        
        /* Optimisations pour les très petits écrans */
        @media (max-width: 320px) {
            .xs-optimized {
                padding-left: 8px;
                padding-right: 8px;
            }
        }
        
        /* Animations optimisées pour mobile */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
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
        
        // Détection d'appareil mobile
        window.isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        window.isTablet = /iPad|Android(?!.*Mobile)|Tablet|Silk/i.test(navigator.userAgent);
        window.isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
        
        // Utilitaire pour les classes responsives
        function getResponsiveClasses() {
            return {
                'container': 'px-3 sm:px-4 md:px-6 lg:px-8',
                'text': {
                    'title': 'text-xl sm:text-2xl md:text-3xl',
                    'subtitle': 'text-base sm:text-lg md:text-xl',
                    'body': 'text-sm sm:text-base',
                    'small': 'text-xs sm:text-sm',
                    'tiny': 'text-[10px] sm:text-xs'
                },
                'spacing': {
                    'p': 'p-3 sm:p-4 md:p-6',
                    'py': 'py-3 sm:py-4 md:py-6',
                    'px': 'px-3 sm:px-4 md:px-6',
                    'm': 'm-2 sm:m-3 md:m-4',
                    'gap': 'gap-2 sm:gap-3 md:gap-4 lg:gap-6'
                },
                'buttons': {
                    'small': 'px-2 py-1 text-xs',
                    'medium': 'px-3 py-1.5 text-sm',
                    'large': 'px-4 py-2 text-base',
                    'mobile': window.isMobile ? 'min-h-[44px] min-w-[44px]' : ''
                }
            };
        }
        
        // Appliquer des optimisations en fonction de l'appareil
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            
            // Ajouter des classes en fonction du type d'appareil
            if (window.isMobile) {
                body.classList.add('is-mobile');
                if (window.isTouchDevice) {
                    body.classList.add('touch-device');
                }
            }
            
            if (window.isTablet) {
                body.classList.add('is-tablet');
            }
            
            // Optimiser pour les appareils à faible RAM
            if (/Android|iPhone/.test(navigator.userAgent)) {
                body.classList.add('low-memory-device');
            }
        });
    </script>
</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 flex flex-col transition-colors duration-300 min-h-screen landscape-optimized xs-optimized">