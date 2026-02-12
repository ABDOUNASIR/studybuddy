<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation de StudyBuddy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-blue-600 p-6 text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600 text-2xl">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Installation StudyBuddy</h1>
            <p class="text-blue-100 mt-2">Configuration de la base de données</p>
        </div>

        <!-- Formulaire -->
        <div class="p-8">
            <div id="alertBox" class="hidden mb-4 p-4 rounded-lg text-sm"></div>

            <form id="installForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hôte (Serveur)</label>
                    <input type="text" name="host" value="localhost" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur BDD</label>
                    <input type="text" name="user" value="root" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe BDD</label>
                    <input type="password" name="pass" placeholder="Laisser vide si aucun" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la Base</label>
                    <input type="text" name="dbname" value="studybuddy" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div class="pt-4">
                    <button type="submit" id="btnInstall" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-colors flex items-center justify-center">
                        <i class="fas fa-cogs mr-2"></i> Installer la Base de Données
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('installForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnInstall');
            const alertBox = document.getElementById('alertBox');
            
            // UI Loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Installation en cours...';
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
                    alertBox.className = 'mb-4 p-4 rounded-lg text-sm bg-green-100 text-green-700 border border-green-200';
                    alertBox.innerHTML = `<i class="fas fa-check-circle mr-2"></i> ${result.message}`;
                    btn.innerHTML = '<i class="fas fa-check mr-2"></i> Succès !';
                    
                    // Redirection après 2 secondes
                    setTimeout(() => {
                        window.location.href = '../index.php'; // Retour à l'accueil
                    }, 2000);
                } else {
                    throw new Error(result.error);
                }

            } catch (error) {
                alertBox.className = 'mb-4 p-4 rounded-lg text-sm bg-red-100 text-red-700 border border-red-200';
                alertBox.innerHTML = `<i class="fas fa-exclamation-circle mr-2"></i> ${error.message}`;
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-cogs mr-2"></i> Réessayer';
                alertBox.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>