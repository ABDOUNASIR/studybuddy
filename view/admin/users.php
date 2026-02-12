<?php include_once '../partials/headerMentor.php'; ?>
<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <?php include_once 'partials/sidebar.php'; ?>
    <main class="flex-1 md:ml-56 lg:ml-64 p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6 dark:text-white">Gestion des Utilisateurs</h1>
        
        <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-xl shadow mb-4 sm:mb-6 flex flex-col sm:flex-row gap-3 sm:gap-4">
            <input type="text" id="search" placeholder="Rechercher..." 
                   class="border p-2 sm:p-3 rounded flex-1 dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <select id="roleFilter" 
                    class="border p-2 sm:p-3 rounded dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Tous les rôles</option>
                <option value="student">Étudiant</option>
                <option value="mentor">Mentor</option>
            </select>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-gray-600 dark:text-gray-300">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                        <tr>
                            <th class="p-3 sm:p-4 text-xs sm:text-sm font-semibold">Nom</th>
                            <th class="p-3 sm:p-4 text-xs sm:text-sm font-semibold">Email</th>
                            <th class="p-3 sm:p-4 text-xs sm:text-sm font-semibold">Rôle</th>
                            <th class="p-3 sm:p-4 text-xs sm:text-sm font-semibold">Statut</th>
                            <th class="p-3 sm:p-4 text-xs sm:text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersList"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script>
    function loadUsers() {
        const search = $('#search').val();
        const role = $('#roleFilter').val();
        $.get('../../model/admin/api_users.php?action=list', {search, role}, function(res) {
            if(res.users && res.users.length > 0) {
                $('#usersList').html(res.users.map(u => `
                    <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-3 sm:p-4 font-semibold text-sm sm:text-base">
                            <div class="font-medium dark:text-white">${u.first_name} ${u.last_name}</div>
                        </td>
                        <td class="p-3 sm:p-4 text-xs sm:text-sm">
                            <div class="truncate max-w-[120px] sm:max-w-full" title="${u.email}">${u.email}</div>
                        </td>
                        <td class="p-3 sm:p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold ${u.role==='mentor'?'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300':'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300'}">${u.role}</span>
                        </td>
                        <td class="p-3 sm:p-4">
                            ${u.is_active == 1 
                                ? '<span class="text-green-500 dark:text-green-400 text-xs sm:text-sm"><i class="fas fa-circle text-[10px] mr-1"></i> Actif</span>' 
                                : '<span class="text-red-500 dark:text-red-400 text-xs sm:text-sm"><i class="fas fa-circle text-[10px] mr-1"></i> Inactif</span>'}
                        </td>
                        <td class="p-3 sm:p-4">
                            <div class="flex flex-wrap gap-1 sm:gap-2 items-center">
                                <a href="../profil.php?mentor_profil=${u.id}" title="Voir" class="text-blue-500 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300 p-1.5 sm:p-2 rounded-full hover:bg-blue-50 dark:hover:bg-blue-900/20">
                                    <i class="fas fa-eye text-sm sm:text-base"></i>
                                </a>
                                <button onclick="toggleUser(${u.id}, ${u.is_active ? 0 : 1})" title="Activer/Désactiver" class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300 p-1.5 sm:p-2 rounded-full hover:bg-yellow-50 dark:hover:bg-yellow-900/20">
                                    <i class="fas fa-ban text-sm sm:text-base"></i>
                                </button>
                                <button onclick="resetPassword(${u.id})" title="Réinitialiser mot de passe" class="text-indigo-500 hover:text-indigo-600 dark:text-indigo-400 dark:hover:text-indigo-300 p-1.5 sm:p-2 rounded-full hover:bg-indigo-50 dark:hover:bg-indigo-900/20">
                                    <i class="fas fa-key text-sm sm:text-base"></i>
                                </button>
                                <button onclick="openNotifyModal(${u.id})" title="Envoyer notification" class="text-teal-500 hover:text-teal-600 dark:text-teal-400 dark:hover:text-teal-300 p-1.5 sm:p-2 rounded-full hover:bg-teal-50 dark:hover:bg-teal-900/20">
                                    <i class="fas fa-envelope text-sm sm:text-base"></i>
                                </button>
                                <button onclick="toggleRole(${u.id}, '${u.role === 'admin' ? 'student' : 'admin'}')" title="Promouvoir/Démouvoir" class="text-purple-500 hover:text-purple-600 dark:text-purple-400 dark:hover:text-purple-300 p-1.5 sm:p-2 rounded-full hover:bg-purple-50 dark:hover:bg-purple-900/20">
                                    <i class="fas fa-user-shield text-sm sm:text-base"></i>
                                </button>
                                <button onclick="deleteUser(${u.id})" class="text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300 p-1.5 sm:p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20" title="Supprimer">
                                    <i class="fas fa-trash text-sm sm:text-base"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join(''));
            } else {
                $('#usersList').html(`
                    <tr>
                        <td colspan="5" class="p-6 sm:p-8 text-center text-gray-500 dark:text-gray-400 text-sm sm:text-base">
                            ${search || role ? 'Aucun utilisateur trouvé.' : 'Aucun utilisateur enregistré.'}
                        </td>
                    </tr>
                `);
            }
        }, 'json').fail(function() {
            $('#usersList').html(`
                <tr>
                    <td colspan="5" class="p-6 sm:p-8 text-center text-red-500 dark:text-red-400 text-sm sm:text-base">
                        Erreur de chargement des utilisateurs.
                    </td>
                </tr>
            `);
        });
    }
    
    function toggleUser(id, status) {
        $.post('../../model/admin/api_users.php', {action: 'toggle', id, status}, loadUsers, 'json');
    }

    function deleteUser(id) {
        if(confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
            $.post('../../model/admin/api_users.php', {action: 'delete', id}, loadUsers, 'json');
        }
    }

    function resetPassword(id) {
        if (!confirm('Réinitialiser le mot de passe et envoyer la notification à l\'utilisateur ?')) return;
        $.post('../../model/admin/api_users.php', {action: 'reset_password', id}, function(res) {
            if (res && res.success) showToast('Mot de passe réinitialisé et notifié', 'success');
            else showToast(res.error || 'Erreur', 'error');
            loadUsers();
        }, 'json');
    }

    function openNotifyModal(id) {
        $('#notifyUserId').val(id);
        $('#notifyTitle').val('Message de l\'administration');
        $('#notifyMessage').val('');
        $('#notifyModal').removeClass('hidden');
    }

    function closeNotify() { $('#notifyModal').addClass('hidden'); }

    function sendNotification() {
        const id = $('#notifyUserId').val();
        const title = $('#notifyTitle').val();
        const message = $('#notifyMessage').val();
        if (!message.trim()) { showToast('Message vide', 'error'); return; }
        $.post('../../model/admin/api_users.php', {action: 'notify', id, title, message}, function(res) {
            if (res && res.success) { showToast('Notification envoyée', 'success'); closeNotify(); }
            else showToast(res.error || 'Erreur', 'error');
        }, 'json');
    }

    function toggleRole(id, role) {
        if (!confirm('Confirmer changement de rôle ?')) return;
        $.post('../../model/admin/api_users.php', {action: 'promote', id, role}, function(res) {
            if (res && res.success) showToast('Rôle modifié', 'success'); else showToast(res.error || 'Erreur', 'error');
            loadUsers();
        }, 'json');
    }

    function showToast(message, type = 'info') {
        const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-gray-800' };
        const toast = $(`<div class="fixed bottom-4 sm:bottom-6 right-2 sm:right-6 p-2 sm:p-3 text-white rounded shadow ${colors[type] || colors.info} text-xs sm:text-sm z-50">${message}</div>`);
        $('body').append(toast);
        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }

    $('#search, #roleFilter').on('input change', loadUsers);
    loadUsers();
</script>

<!-- Notify modal -->
<div id="notifyModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-2 sm:p-4">
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg w-full max-w-md max-h-[90vh] overflow-y-auto">
        <input type="hidden" id="notifyUserId" />
        <h3 class="font-bold mb-3 text-lg sm:text-xl dark:text-white">Envoyer une notification</h3>
        <input id="notifyTitle" class="w-full p-2 sm:p-3 border rounded mb-3 dark:bg-gray-700 dark:text-white text-sm sm:text-base" placeholder="Titre" />
        <textarea id="notifyMessage" class="w-full p-2 sm:p-3 border rounded mb-4 dark:bg-gray-700 dark:text-white text-sm sm:text-base" rows="4" placeholder="Message"></textarea>
        <div class="flex flex-col sm:flex-row justify-end gap-2">
            <button onclick="closeNotify()" class="px-3 sm:px-4 py-2 rounded border text-sm sm:text-base hover:bg-gray-50 dark:hover:bg-gray-700 dark:text-gray-300">Annuler</button>
            <button onclick="sendNotification()" class="px-3 sm:px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white text-sm sm:text-base transition-colors">Envoyer</button>
        </div>
    </div>
</div>