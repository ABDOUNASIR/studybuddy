<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation de StudyBuddy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media (max-width: 640px) {
            .install-card {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-2 sm:p-4">
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl w-full max-w-lg overflow-hidden install-card">
        <!-- Header -->
        <div class="bg-blue-600 p-4 sm:p-6 text-center">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 text-blue-600 text-xl sm:text-2xl">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-white">Installation StudyBuddy</h1>
            <p class="text-blue-100 mt-1 sm:mt-2 text-sm sm:text-base">Configuration de la base de données</p>
        </div>

        <!-- Formulaire -->
        <div class="p-4 sm:p-6 md:p-8">
            <div id="alertBox" class="hidden mb-3 sm:mb-4 p-3 sm:p-4 rounded-lg text-xs sm:text-sm"></div>

            <form id="installForm" class="space-y-3 sm:space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hôte (Serveur)</label>
                    <input type="text" name="host" value="localhost" 
                           class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base" 
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur BDD</label>
                    <input type="text" name="user" value="root" 
                           class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base" 
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe BDD</label>
                    <input type="password" name="pass" placeholder="Laisser vide si aucun" 
                           class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la Base</label>
                    <input type="text" name="dbname" value="studybuddy" 
                           class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base" 
                           required>
                </div>

                <div class="pt-3 sm:pt-4">
                    <button type="submit" id="btnInstall" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 sm:py-3 rounded-lg transition-colors flex items-center justify-center text-sm sm:text-base">
                        <i class="fas fa-cogs mr-1 sm:mr-2 text-sm sm:text-base"></i> 
                        <span>Installer la Base de Données</span>
                    </button>
                </div>
            </form>

            <!-- Informations additionnelles -->
            <div class="mt-4 sm:mt-6 pt-3 sm:pt-4 border-t border-gray-200">
                <div class="bg-gray-50 rounded-lg p-3 sm:p-4">
                    <h3 class="font-medium text-gray-700 mb-2 text-sm sm:text-base">
                        <i class="fas fa-info-circle text-blue-500 mr-1 sm:mr-2"></i>
                        Informations importantes
                    </h3>
                    <ul class="text-xs sm:text-sm text-gray-600 space-y-1 sm:space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-0.5 text-xs"></i>
                            <span>L'utilisateur MySQL doit avoir les droits de création de base</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-0.5 text-xs"></i>
                            <span>Le serveur doit autoriser les connexions externes si nécessaire</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-0.5 text-xs"></i>
                            <span>Le fichier config.php sera créé automatiquement</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-2 mt-0.5 text-xs"></i>
                            <span>Assurez-vous d'avoir les droits d'écriture dans le dossier config/</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('installForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnInstall');
            const alertBox = document.getElementById('alertBox');
            const btnText = btn.querySelector('span');
            const originalText = btnText.textContent;
            
            // UI Loading
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btnText.innerHTML = 'Installation en cours...';
            btn.querySelector('i').className = 'fas fa-spinner fa-spin mr-1 sm:mr-2 text-sm sm:text-base';
            alertBox.classList.add('hidden');

            const formData = new FormData(this);

            try {
                const response = await fetch('setup.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();

                alertBox.classList.remove('hidden');
                if (result.success) {
                    alertBox.className = 'mb-3 sm:mb-4 p-3 sm:p-4 rounded-lg text-xs sm:text-sm bg-green-100 text-green-700 border border-green-200';
                    alertBox.innerHTML = `<div class="flex items-center"><i class="fas fa-check-circle mr-2 text-green-500"></i> ${result.message}</div>`;
                    
                    btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                    btn.classList.add('bg-green-600');
                    btn.querySelector('i').className = 'fas fa-check mr-1 sm:mr-2 text-sm sm:text-base';
                    btnText.textContent = 'Succès !';
                    
                    // Redirection après 2 secondes - CORRECTION DU CHEMIN
                    setTimeout(() => {
                        window.location.href = '../index.php'; // Chemin corrigé
                    }, 2000);
                } else {
                    throw new Error(result.error || 'Erreur inconnue');
                }

            } catch (error) {
                alertBox.className = 'mb-3 sm:mb-4 p-3 sm:p-4 rounded-lg text-xs sm:text-sm bg-red-100 text-red-700 border border-red-200';
                alertBox.innerHTML = `<div class="flex items-center"><i class="fas fa-exclamation-circle mr-2 text-red-500"></i> ${error.message}</div>`;
                
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                btn.querySelector('i').className = 'fas fa-cogs mr-1 sm:mr-2 text-sm sm:text-base';
                btnText.textContent = originalText;
                alertBox.classList.remove('hidden');
                
                // Focus sur le premier champ en erreur
                document.querySelector('input[name="host"]').focus();
            }
        });

        // Gestion responsive des champs
        function handleResponsive() {
            const isMobile = window.innerWidth < 640;
            const inputs = document.querySelectorAll('input');
            
            inputs.forEach(input => {
                if (isMobile) {
                    input.setAttribute('autocomplete', 'off');
                    input.setAttribute('autocorrect', 'off');
                    input.setAttribute('autocapitalize', 'none');
                } else {
                    input.removeAttribute('autocomplete');
                    input.removeAttribute('autocorrect');
                    input.removeAttribute('autocapitalize');
                }
            });
        }

        // Appliquer au chargement et au redimensionnement
        window.addEventListener('load', handleResponsive);
        window.addEventListener('resize', handleResponsive);

        // Focus sur le premier champ au chargement
        document.querySelector('input[name="host"]').focus();

        // Ajouter un indicateur visuel pour les champs requis
        const requiredInputs = document.querySelectorAll('input[required]');
        requiredInputs.forEach(input => {
            const label = input.previousElementSibling;
            if (label && label.tagName === 'LABEL') {
                const span = document.createElement('span');
                span.className = 'text-red-500 ml-1';
                span.textContent = '*';
                label.appendChild(span);
            }
        });
    </script>
</body>
</html>