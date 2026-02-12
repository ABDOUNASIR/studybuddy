<?php include_once '../partials/headerMentor.php'; ?>
<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <?php include_once 'partials/sidebar.php'; ?>
    <main class="flex-1 md:ml-56 lg:ml-64 p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6 dark:text-white">Paramètres Système</h1>
        
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 lg:p-8 max-w-full sm:max-w-2xl mx-auto">
            <form id="settingsForm" class="space-y-4 sm:space-y-6">
                <div>
                    <label class="block text-sm sm:text-base font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Nom de la plateforme</label>
                    <input type="text" name="platform_name" class="w-full border p-2 sm:p-3 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm sm:text-base font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Email de contact</label>
                    <input type="email" name="contact_email" class="w-full border p-2 sm:p-3 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm sm:text-base font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Note minimum pour affichage public</label>
                    <input type="number" step="0.1" name="min_rating_public" class="w-full border p-2 sm:p-3 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-bold text-sm sm:text-base transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Enregistrer
                </button>
            </form>
        </div>
    </main>
</div>
<script>
    $(document).ready(function() {
        $.get('../../model/admin/api_settings.php?action=get', function(res) {
            if(res.success) {
                $('input[name="platform_name"]').val(res.settings.platform_name || '');
                $('input[name="contact_email"]').val(res.settings.contact_email || '');
                $('input[name="min_rating_public"]').val(res.settings.min_rating_public || '');
            }
        }, 'json');

        $('#settingsForm').submit(function(e) {
            e.preventDefault();
            const data = {};
            $(this).serializeArray().forEach(item => data[item.name] = item.value);
            $.post('../../model/admin/api_settings.php', {action: 'update', settings: data}, function(response) {
                if(response && response.success) {
                    showToast('Paramètres sauvegardés avec succès', 'success');
                } else {
                    showToast(response.error || 'Erreur lors de la sauvegarde', 'error');
                }
            }, 'json').fail(function() {
                showToast('Erreur de connexion au serveur', 'error');
            });
        });
    });

    // Fonction toast réutilisable
    function showToast(message, type = 'info') {
        const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-gray-800' };
        const toast = $(`<div class="fixed bottom-4 sm:bottom-6 right-2 sm:right-6 p-2 sm:p-3 text-white rounded shadow ${colors[type] || colors.info} text-xs sm:text-sm z-50">${message}</div>`);
        $('body').append(toast);
        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
</script>