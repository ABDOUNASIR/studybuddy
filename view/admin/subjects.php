<?php include_once '../partials/headerMentor.php'; ?>
<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <?php include_once 'partials/sidebar.php'; ?>
    <main class="flex-1 md:ml-56 lg:ml-64 p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6 dark:text-white">Matières</h1>
        
        <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-xl shadow mb-6 sm:mb-8">
            <h2 class="font-bold mb-3 sm:mb-4 dark:text-white text-lg sm:text-xl">Ajouter une matière</h2>
            <form id="addSubjectForm" class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <input type="text" name="name" placeholder="Nom de la matière" required 
                       class="border p-2 sm:p-3 rounded flex-1 dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <select name="category" 
                        class="border p-2 sm:p-3 rounded dark:bg-gray-700 dark:text-white text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="sciences">Sciences</option>
                    <option value="lettres">Lettres</option>
                    <option value="langues">Langues</option>
                    <option value="gestion">Gestion</option>
                    <option value="informatique">Informatique</option>
                </select>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded font-bold text-sm sm:text-base transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Ajouter
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4" id="subjectsGrid"></div>
    </main>
</div>
<script>
    function loadSubjects() {
        $.get('../../model/admin/api_subjects.php?action=list', function(res) {
            if(res.subjects && res.subjects.length > 0) {
                $('#subjectsGrid').html(res.subjects.map(s => `
                    <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-lg shadow flex justify-between items-center hover:shadow-md transition-shadow">
                        <div class="min-w-0 flex-1 mr-3">
                            <h3 class="font-bold dark:text-white text-sm sm:text-base truncate">${s.name}</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">${s.category}</span>
                        </div>
                        <button onclick="deleteSubject(${s.id})" 
                                class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 p-1 sm:p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">
                            <i class="fas fa-trash text-sm sm:text-base"></i>
                        </button>
                    </div>
                `).join(''));
            } else {
                $('#subjectsGrid').html('<p class="col-span-full text-center text-gray-500 dark:text-gray-400 p-4 sm:p-6 text-sm sm:text-base">Aucune matière enregistrée.</p>');
            }
        }, 'json').fail(function() {
            $('#subjectsGrid').html('<p class="col-span-full text-center text-red-500 dark:text-red-400 p-4 sm:p-6 text-sm sm:text-base">Erreur de chargement.</p>');
        });
    }

    $('#addSubjectForm').submit(function(e) {
        e.preventDefault();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.post('../../model/admin/api_subjects.php', $(this).serialize() + '&action=add', function(res) {
            if(res && res.success) {
                loadSubjects();
                $('#addSubjectForm')[0].reset();
                showToast('Matière ajoutée avec succès', 'success');
            } else {
                showToast(res.error || 'Erreur lors de l\'ajout', 'error');
            }
        }, 'json').always(function() {
            submitBtn.prop('disabled', false).html(originalText);
        });
    });

    function deleteSubject(id) {
        if(confirm('Êtes-vous sûr de vouloir supprimer cette matière ?')) {
            $.post('../../model/admin/api_subjects.php', {action: 'delete', id}, function(res) {
                if(res && res.success) {
                    loadSubjects();
                    showToast('Matière supprimée avec succès', 'success');
                } else {
                    showToast(res.error || 'Erreur lors de la suppression', 'error');
                }
            }, 'json');
        }
    }

    // Fonction toast réutilisable
    function showToast(message, type = 'info') {
        const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-gray-800' };
        const toast = $(`<div class="fixed bottom-4 sm:bottom-6 right-2 sm:right-6 p-2 sm:p-3 text-white rounded shadow ${colors[type] || colors.info} text-xs sm:text-sm z-50">${message}</div>`);
        $('body').append(toast);
        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }

    loadSubjects();
</script>