<?php
require_once '../../config/config.php';

// Récupérer les données du formulaire en cas d'erreur
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

// Récupérer les messages
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success']);
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - StudyBuddy</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    .password-strength {
        height: 4px;
        transition: all 0.3s ease;
    }

    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-3 sm:px-4">
            <div class="flex justify-between items-center py-3 sm:py-4">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="../" class="flex items-center space-x-2 sm:space-x-3">
                        <div class="bg-green-500 text-white p-1.5 sm:p-2 rounded-lg">
                            <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                        </div>
                        <div>
                            <span class="text-lg sm:text-xl font-bold text-gray-800">StudyBuddy</span>
                            <div class="text-green-600 text-xs sm:text-sm font-medium hidden sm:block">Entraide
                                étudiante gratuite</div>
                        </div>
                    </a>
                </div>
                <div>
                    <a href="login" class="text-gray-600 hover:text-green-600 font-medium text-sm sm:text-base">
                        <span class="hidden sm:inline">Déjà un compte ? </span><span
                            class="text-green-500 font-semibold">Se connecter</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center py-4 sm:py-8 px-3 sm:px-4">
        <div class="max-w-md w-full mx-3 sm:mx-auto">
            <!-- Header -->
            <div class="text-center mb-6 sm:mb-8">
                <div
                    class="bg-green-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-user-graduate text-green-600 text-2xl sm:text-3xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Rejoignez StudyBuddy</h1>
                <p class="text-gray-600 text-sm sm:text-base">Créez votre compte étudiant en 2 minutes</p>
            </div>

            <!-- Messages d'erreur/succès -->
            <?php if ($success): ?>
            <div
                class="bg-green-100 border border-green-400 text-green-700 px-3 sm:px-4 py-2 sm:py-3 rounded mb-3 sm:mb-4 text-sm sm:text-base">
                <?php echo $success; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div
                class="bg-red-100 border border-red-400 text-red-700 px-3 sm:px-4 py-2 sm:py-3 rounded mb-3 sm:mb-4 text-sm sm:text-base">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <!-- Formulaire -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 md:p-8 border border-gray-100">
                <form method="POST" action="../../model/register.php" class="space-y-3 sm:space-y-4">
                    <!-- Champs du formulaire -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 form-grid">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Prénom *</label>
                            <input type="text" name="first_name" required
                                value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>"
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Nom *</label>
                            <input type="text" name="last_name" required
                                value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>"
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Email universitaire
                            *</label>
                        <input type="email" name="email" required
                            value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base"
                            placeholder="prenom.nom@etudiant.univ.fr">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 form-grid">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Université *</label>
                            <select name="university" required
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base">
                                <option value="">Choisissez</option>
                                <option value="IUT FOTSO VICTOR DE BANDJOUN"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'IUT FOTSO VICTOR DE BANDJOUN') ? 'selected' : ''; ?>>
                                    IUT FOTSO VICTOR DE BANDJOUN</option>
                                <option value="UNIVERSITE DE DSCHANG"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE DSCHANG') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE DSCHANG</option>
                                <option value="Université de YAOUNDE I"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE YAOUNDE I') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE YAOUNDE I</option>
                                <option value="Université de YAOUNDE II"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE YAOUNDE II') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE YAOUNDE II</option>
                                <option value="Université DOUALA"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE DOUALA') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE DOUALA</option>
                                <option value="Université de BUEA"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE BUEA') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE BUEA</option>
                                <option value="Université de LIMBE"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE LIMBE') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE LIMBE</option>
                                <option value="Université de NGAOUNDERE"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE NGAOUNDERE') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE NGAOUNDERE</option>
                                <option value="Université de MAROUA"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE MAROUA') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE MAROUA</option>
                                <option value="Université de GAROUA"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'UNIVERSITE DE GAROUA') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE GAROUA</option>
                                <option value="Université de BAMENDA"
                                    <?php echo (isset($form_data  ['university']) && $form_data['university'] == 'UNIVERSITE DE BAMENDA') ? 'selected' : ''; ?>>
                                    UNIVERSITE DE BAMENDA</option>

                                <option value="autres"
                                    <?php echo (isset($form_data['university']) && $form_data['university'] == 'autres') ? 'selected' : ''; ?>>
                                    Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Année *</label>
                            <select name="year_of_study" required
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base">
                                <option value="">Niveau</option>
                                <option value="1"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '1') ? 'selected' : ''; ?>>
                                    L1</option>
                                <option value="2"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '2') ? 'selected' : ''; ?>>
                                    L2</option>
                                <option value="3"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '3') ? 'selected' : ''; ?>>
                                    L3</option>
                                <option value="4"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '4') ? 'selected' : ''; ?>>
                                    M1</option>
                                <option value="5"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '5') ? 'selected' : ''; ?>>
                                    M2</option>
                                <option value="6"
                                    <?php echo (isset($form_data['year_of_study']) && $form_data['year_of_study'] == '6') ? 'selected' : ''; ?>>
                                    Doctorat</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Filière *</label>
                        <input type="text" name="field_of_study" required
                            value="<?php echo htmlspecialchars($form_data['field_of_study'] ?? ''); ?>"
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base"
                            placeholder="Mathématiques, Informatique...">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Mot de passe *</label>
                        <div class="relative">
                            <input type="password" name="password" id="studentPassword" required
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base pr-10">
                            <button type="button"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 toggle-password">
                                <i class="fas fa-eye text-sm sm:text-base"></i>
                            </button>
                        </div>
                        <div class="password-strength mt-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="password-strength-bar h-full bg-red-500 w-0"></div>
                        </div>
                        <ul class="text-xs text-gray-500 mt-2 space-y-1">
                            <li class="password-requirement" data-requirement="length">• 8 caractères minimum</li>
                            <li class="password-requirement" data-requirement="uppercase">• 1 lettre majuscule</li>
                            <li class="password-requirement" data-requirement="number">• 1 chiffre</li>
                        </ul>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Confirmer le mot de passe
                            *</label>
                        <div class="relative">
                            <input type="password" name="confirm_password" required
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-sm sm:text-base pr-10">
                            <button type="button"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 toggle-password">
                                <i class="fas fa-eye text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-start space-x-2 sm:space-x-3">
                        <input type="checkbox" name="terms" id="studentTerms" required
                            class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500 h-4 w-4 flex-shrink-0"
                            <?php echo isset($form_data['terms']) ? 'checked' : ''; ?>>
                        <label for="studentTerms" class="text-xs sm:text-sm text-gray-600">
                            J'accepte les <a href="#" class="text-green-600 hover:text-green-700">conditions
                                d'utilisation</a> *
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-green-500 hover:bg-green-600 text-white py-3 sm:py-4 rounded-lg font-semibold transition-colors shadow-lg text-sm sm:text-base">
                        <i class="fas fa-user-plus mr-1 sm:mr-2"></i>Créer mon compte étudiant
                    </button>
                </form>
            </div>

            <!-- Login Link -->
            <div class="text-center mt-4 sm:mt-6">
                <p class="text-gray-600 text-sm sm:text-base">
                    Déjà un compte ?
                    <a href="login" class="text-green-600 hover:text-green-700 font-semibold">Se connecter</a>
                </p>
            </div>
        </div>
    </div>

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

        // Password strength indicator
        $('#studentPassword').on('input', function() {
            const password = $(this).val();
            const strengthBar = $(this).closest('div').find('.password-strength-bar');
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password)
            };

            // Update strength bar
            let strength = 0;
            if (requirements.length) strength += 33;
            if (requirements.uppercase) strength += 33;
            if (requirements.number) strength += 34;

            strengthBar.css('width', strength + '%');

            if (strength < 50) {
                strengthBar.css('background-color', '#EF4444');
            } else if (strength < 80) {
                strengthBar.css('background-color', '#F59E0B');
            } else {
                strengthBar.css('background-color', '#10B981');
            }

            // Update requirement indicators
            $('.password-requirement').each(function() {
                const req = $(this).data('requirement');
                if (requirements[req]) {
                    $(this).addClass('text-green-600').removeClass('text-gray-500');
                } else {
                    $(this).removeClass('text-green-600').addClass('text-gray-500');
                }
            });
        });

        // Validate form before submission
        $('form').on('submit', function(e) {
            const password = $('#studentPassword').val();
            const confirmPassword = $('input[name="confirm_password"]').val();

            // Check password requirements
            if (password.length < 8) {
                e.preventDefault();
                showNotification('Le mot de passe doit contenir au moins 8 caractères.', 'error');
                return;
            }

            if (!/[A-Z]/.test(password)) {
                e.preventDefault();
                showNotification('Le mot de passe doit contenir au moins une majuscule.', 'error');
                return;
            }

            if (!/[0-9]/.test(password)) {
                e.preventDefault();
                showNotification('Le mot de passe doit contenir au moins un chiffre.', 'error');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                showNotification('Les mots de passe ne correspondent pas.', 'error');
                return;
            }

            if (!$('#studentTerms').prop('checked')) {
                e.preventDefault();
                showNotification('Veuillez accepter les conditions d\'utilisation.', 'error');
                return;
            }
        });

        function showNotification(message, type = 'info') {
            const bgColor = type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const notification = $(`
                    <div class="fixed top-3 sm:top-4 right-3 sm:right-4 ${bgColor} text-white px-3 sm:px-4 py-2 sm:py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform text-xs sm:text-sm">
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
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

        // Focus on first input
        $('input[name="first_name"]').focus();
    });
    </script>
</body>

</html>