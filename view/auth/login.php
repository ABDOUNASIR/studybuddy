<?php
require_once '../../config/config.php';

// Vérifier si l'utilisateur est déjà connecté
// if (isset($_SESSION['user_id'])) {
//     header('Location: dashboard.php');
//     exit;
// }

// Récupérer les messages
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
$email = $_SESSION['login_email'] ?? '';

// Nettoyer les messages de session
unset($_SESSION['success']);
unset($_SESSION['error']);
unset($_SESSION['login_email']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter - <?php echo APP_NAME; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        .form-card {
            transition: all 0.3s ease;
        }
        .form-card:hover {
            transform: translateY(-2px);
        }
        .role-selector {
            transition: all 0.3s ease;
        }
        .role-selector.active {
            border-color: #10B981;
            background-color: #F0FDF4;
        }
        @media (max-width: 640px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
        }
    </style>
</head>
<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-3 sm:px-4">
            <div class="flex justify-between items-center py-3 sm:py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="../" class="flex items-center space-x-2 sm:space-x-3">
                        <div class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg">
                            <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                        </div>
                        <div>
                            <span class="text-lg sm:text-xl font-bold text-gray-800"><?php echo APP_NAME; ?></span>
                            <div class="text-green-600 text-xs sm:text-sm font-medium hidden sm:block">Entraide étudiante gratuite</div>
                        </div>
                    </a>
                </div>

                <!-- Register Link -->
                <div>
                    <a href="register" class="text-gray-600 hover:text-green-600 font-medium text-sm sm:text-base">
                        <span class="hidden sm:inline">Pas de compte ? </span><span class="text-green-500 font-semibold">S'inscrire</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center py-6 sm:py-8 px-3 sm:px-4">
        <div class="max-w-md w-full mx-3 sm:mx-auto">
            <!-- Header -->
            <div class="text-center mb-6 sm:mb-8">
                <div class="bg-green-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-sign-in-alt text-green-600 text-2xl sm:text-3xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Connectez-vous</h1>
                <p class="text-gray-600 text-sm sm:text-base">Accédez à votre compte <?php echo APP_NAME; ?></p>
            </div>

            <!-- Messages d'erreur/succès -->
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-3 sm:px-4 py-2 sm:py-3 rounded mb-3 sm:mb-4 text-sm sm:text-base">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-3 sm:px-4 py-2 sm:py-3 rounded mb-3 sm:mb-4 text-sm sm:text-base">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Login Card -->
            <div class="form-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 md:p-8 border border-gray-100">
                <form method="POST" action="../../model/login.php" class="space-y-3 sm:space-y-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Email *</label>
                        <input type="email" name="email" required 
                               value="<?php echo htmlspecialchars($email); ?>"
                               class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base"
                               placeholder="votre@email.universitaire.fr">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Mot de passe *</label>
                        <div class="relative">
                            <input type="password" name="password" id="loginPassword" required 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base pr-10">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 toggle-password">
                                <i class="fas fa-eye text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-0">
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" name="remember" id="remember" 
                                   class="rounded border-gray-300 text-green-600 focus:ring-green-500 h-4 w-4">
                            <label for="remember" class="text-xs sm:text-sm text-gray-600">Se souvenir de moi</label>
                        </div>
                        <a href="forgot-password" class="text-xs sm:text-sm text-green-600 hover:text-green-700 font-medium">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-green-500 hover:bg-green-600 text-white py-3 sm:py-4 rounded-lg font-semibold transition-colors shadow-lg text-sm sm:text-base">
                        <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                    </button>

                    <!-- Comptes de démonstration (optionnel) -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4 mt-3 sm:mt-4">
                        <h3 class="text-xs sm:text-sm font-semibold text-gray-800 mb-1 sm:mb-2 text-center">Comptes de test</h3>
                        <div class="space-y-1.5 sm:space-y-2 text-xs">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-1">
                                <span class="text-gray-600 text-xs">Étudiant :</span>
                                <button type="button" class="demo-account text-green-600 font-mono hover:text-green-700 text-left text-xs sm:text-sm truncate max-w-[180px] sm:max-w-none" data-email="etudiant@studybuddy.fr">
                                    etudiant@studybuddy.fr
                                </button>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-1">
                                <span class="text-gray-600 text-xs">Mentor :</span>
                                <button type="button" class="demo-account text-green-600 font-mono hover:text-green-700 text-left text-xs sm:text-sm truncate max-w-[180px] sm:max-w-none" data-email="mentor@studybuddy.fr">
                                    mentor@studybuddy.fr
                                </button>
                            </div>
                            <div class="text-center text-gray-500 mt-1 text-xs">
                                Mot de passe : <span class="font-mono">demo123</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Register Link -->
            <div class="text-center mt-4 sm:mt-6">
                <p class="text-gray-600 text-sm sm:text-base">
                    Pas encore de compte ? 
                    <a href="register" class="text-green-600 hover:text-green-700 font-semibold">S'inscrire gratuitement</a>
                </p>
            </div>

            <!-- Features -->
            <div class="features-grid grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 mt-6 sm:mt-8 text-center">
                <div class="bg-white p-3 sm:p-4 rounded-lg shadow-sm border border-gray-100">
                    <i class="fas fa-clock text-green-500 text-lg sm:text-xl mb-1 sm:mb-2"></i>
                    <div class="text-xs text-gray-600">Accès immédiat</div>
                </div>
                <div class="bg-white p-3 sm:p-4 rounded-lg shadow-sm border border-gray-100">
                    <i class="fas fa-lock text-green-500 text-lg sm:text-xl mb-1 sm:mb-2"></i>
                    <div class="text-xs text-gray-600">100% sécurisé</div>
                </div>
                <div class="bg-white p-3 sm:p-4 rounded-lg shadow-sm border border-gray-100 col-span-2 sm:col-span-1">
                    <i class="fas fa-heart text-green-500 text-lg sm:text-xl mb-1 sm:mb-2"></i>
                    <div class="text-xs text-gray-600">Gratuit</div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        $(document).ready(function() {
            // Toggle password visibility
            $('.toggle-password').click(function() {
                const input = $(this).closest('.relative').find('input');
                const icon = $(this).find('i');
                
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // Auto-remplir les comptes de démonstration
            $('.demo-account').click(function() {
                const email = $(this).data('email');
                $('input[name="email"]').val(email);
                $('input[name="password"]').val('demo123');
                $('input[name="remember"]').prop('checked', true);
                
                // Afficher un message
                showNotification(`Compte "${email}" chargé.`, 'info');
            });

            function showNotification(message, type = 'info') {
                const bgColor = type === 'info' ? 'bg-blue-500' : 'bg-green-500';
                const notification = $(`
                    <div class="fixed top-3 sm:top-4 right-3 sm:right-4 ${bgColor} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform text-sm sm:text-base">
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-${type === 'info' ? 'info-circle' : 'check-circle'} text-xs sm:text-sm"></i>
                            <span>${message}</span>
                        </div>
                    </div>
                `);
                
                $('body').append(notification);
                
                setTimeout(() => {
                    notification.removeClass('translate-x-full');
                }, 100);
                
                setTimeout(() => {
                    notification.addClass('translate-x-full');
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }

            // Focus sur le champ email au chargement
            if ($('input[name="email"]').val() === '') {
                $('input[name="email"]').focus();
            }
        });
    </script>
</body>
</html>